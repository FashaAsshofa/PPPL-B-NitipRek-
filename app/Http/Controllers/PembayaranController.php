<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class PembayaranController extends Controller
{
    // ===== UC-07 (Aiman) =====
    public function show_detail_pembayaran(int $id): View
    {
        // Hanya pesanan milik pembeli yang sedang login.
        $pesanan = Auth::user()->pesanan()->with('postinganJastip.metodePembayaran')->findOrFail($id);

        return view('pesen-jastip.bayar-jastip', [
            'pesanan' => $pesanan,
            'daftarMetodePembayaran' => $pesanan->postinganJastip->metodePembayaran,
            'totalBayar' => $pesanan->total_bayar,
        ]);
    }

    // ===== UC-07 (Aiman) =====
    public function show_pilih_foto(int $id): View
    {
        $pesanan = Auth::user()->pesanan()->findOrFail($id);

        return view('pesen-jastip.popup-bukti-pembayaran', ['pesanan' => $pesanan]);
    }

    // ===== UC-07 (Aiman) =====
    public function store_pembayaran(Request $request, int $id): RedirectResponse
    {
        $pesanan = $request->user()->pesanan()->with(['postinganJastip', 'pembayaran'])->findOrFail($id);

        // Pesanan yang batal, sudah diproses, atau buktinya masih diperiksa tidak menerima bukti baru.
        if ($pesanan->status !== 'menunggu' || $pesanan->pembayaran->contains('status_verifikasi', 'menunggu')) {
            return redirect()->route('pesanan.progres', $pesanan->id);
        }

        $foto = $request->file('bukti_bayar');

        if (! $this->validasiFoto($foto)) {
            return back()->withErrors(['bukti_bayar' => 'Unggah foto JPG atau PNG, maksimal 2 MB.']);
        }

        $bukti_bayar = $foto->store('bukti-bayar', 'public');

        // Metode bayar: dari input form bila ada, jika tidak memakai metode pertama milik postingan.
        $metodePembayaran = $request->filled('metode_pembayaran_id')
            ? $pesanan->postinganJastip->metodePembayaran()->findOrFail($request->input('metode_pembayaran_id'))
            : $pesanan->postinganJastip->metodePembayaran()->firstOrFail();

        Pembayaran::create([
            'pesanan_id' => $pesanan->id,
            'metode_pembayaran_id' => $metodePembayaran->id,
            'nominal' => $pesanan->total_bayar,
            'bukti_bayar' => $bukti_bayar,
            'status_verifikasi' => 'menunggu',
            'tgl_bayar' => now(),
        ]);

        session(['pesanan_tunggu' => $pesanan->id]);

        return redirect()->route('pesen-jastip.tunggu');
    }

    // ===== UC-07 (Aiman) =====
    private function validasiFoto(?UploadedFile $file): bool
    {
        if ($file === null) {
            return false;
        }

        return Validator::make(
            ['foto' => $file],
            ['foto' => ['file', 'image', 'mimes:jpg,jpeg,png', 'max:2048']]
        )->passes();
    }

    // ===== UC-16 (Widda) =====
    public function bukaBuktiPembayaran(int $id_pesanan): View
    {
        // Hanya pesanan pada postingan milik jastiper yang sedang login.
        $pesanan = Pesanan::with(['user', 'itemPesanan.itemJastip'])
            ->whereHas('postinganJastip', fn ($query) => $query->where('user_id', Auth::id()))
            ->findOrFail($id_pesanan);

        $data_bukti_pembayaran = Pembayaran::getByPesanan($id_pesanan);

        return view('dashboard-jastip.popup-pembayaran-detail-pesanan', [
            'pesanan' => $pesanan,
            'data_bukti_pembayaran' => $data_bukti_pembayaran,
        ]);
    }

    // ===== UC-16 (Widda) =====
    public function hubungiPembeli(int $id_pembeli): View
    {
        // Hanya pembeli yang memesan di postingan milik jastiper yang sedang login.
        $pembeli = User::whereHas('pesanan.postinganJastip', fn ($query) => $query->where('user_id', Auth::id()))
            ->findOrFail($id_pembeli);

        return view('dashboard-jastip.chat-inside-pov-seller', ['pembeli' => $pembeli]);
    }

    // ===== UC-16 (Widda) =====
    public function verifikasiPembayaran(int $id_pesanan): View|RedirectResponse
    {
        // Hanya pesanan pada postingan milik jastiper yang sedang login.
        $pesanan = Pesanan::whereHas('postinganJastip', fn ($query) => $query->where('user_id', Auth::id()))
            ->findOrFail($id_pesanan);

        $berhasil = DB::transaction(function () use ($id_pesanan) {
            // Baris pesanan dikunci supaya dua klik bersamaan tidak memverifikasi dua kali.
            $terkunci = Pesanan::lockForUpdate()->findOrFail($id_pesanan);

            if ($terkunci->status !== 'menunggu' || Pembayaran::getByPesanan($id_pesanan)?->status_verifikasi !== 'menunggu') {
                return false;
            }

            Pembayaran::updateStatus($id_pesanan, 'terverifikasi');
            $id_pembeli = $this->ubahStatusPesanan($id_pesanan);
            $this->kirimNotifikasiKeBuyer($id_pembeli, $id_pesanan);

            return true;
        });

        if (! $berhasil) {
            return redirect()->route('dashboard.calon-pembeli', $pesanan->postingan_jastip_id)
                ->withErrors(['verifikasi' => 'Belum ada bukti pembayaran yang bisa diverifikasi.']);
        }

        $jastip = $pesanan->postinganJastip;
        $daftarPembeli = $jastip->pesanan()
            ->with(['user', 'alamatPengantaran', 'itemPesanan.itemJastip'])
            ->whereHas('pembayaran', fn ($query) => $query->where('status_verifikasi', 'terverifikasi'))
            ->get();

        return view('dashboard-jastip.detail-jastip-pembeli', [
            'jastip' => $jastip,
            'daftarPembeli' => $daftarPembeli,
            // Halaman ini hasil POST: alamat di browser diganti agar muat ulang tidak mengirim ulang form.
            'urlHalaman' => route('dashboard.pembeli', $jastip->id),
        ]);
    }

    // ===== UC-16 (Widda) =====
    private function ubahStatusPesanan(int $id_pesanan): int
    {
        // Nilai "dalam proses" pada diagram disimpan sebagai 'diproses', nilai yang dipakai seluruh aplikasi.
        return Pesanan::updateStatus($id_pesanan, 'diproses');
    }

    // ===== UC-16 (Widda) =====
    private function kirimNotifikasiKeBuyer(int $id_pembeli, ?int $id_pesanan = null): bool
    {
        return Notifikasi::create($id_pembeli, 'Pembayaran diverifikasi. Pesananmu sedang diproses.', $id_pesanan);
    }
}
