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
        $pesanan = Pesanan::with(['user', 'pembayaran.metodePembayaran', 'itemPesanan.itemJastip'])
            ->whereHas('postinganJastip', fn ($query) => $query->where('user_id', Auth::id()))
            ->findOrFail($id_pesanan);

        $dataBuktiPembayaran = $pesanan->pembayaran()->latest('id')->first();

        return view('dashboard-jastip.popup-pembayaran-detail-pesanan', [
            'pesanan' => $pesanan,
            'dataBuktiPembayaran' => $dataBuktiPembayaran,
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
    public function verifikasiPembayaran(int $id_pesanan): RedirectResponse
    {
        // Hanya pesanan pada postingan milik jastiper yang sedang login.
        $pesanan = Pesanan::whereHas('postinganJastip', fn ($query) => $query->where('user_id', Auth::id()))
            ->findOrFail($id_pesanan);

        $pembayaran = $pesanan->pembayaran()->where('status_verifikasi', 'menunggu')->latest('id')->first();

        if ($pesanan->status !== 'menunggu' || ! $pembayaran) {
            return redirect()->route('dashboard.calon-pembeli', $pesanan->postingan_jastip_id)
                ->withErrors(['verifikasi' => 'Belum ada bukti pembayaran yang bisa diverifikasi.']);
        }

        DB::transaction(function () use ($pesanan, $pembayaran) {
            $pembayaran->update(['status_verifikasi' => 'terverifikasi']);

            $id_pembeli = $this->ubahStatusPesanan($pesanan->id);

            $this->kirimNotifikasiKeBuyer($id_pembeli, $pesanan->id);
        });

        return redirect()->route('dashboard.pembeli', $pesanan->postingan_jastip_id);
    }

    // ===== UC-16 (Widda) =====
    private function ubahStatusPesanan(int $id_pesanan): int
    {
        $pesanan = Pesanan::findOrFail($id_pesanan);
        $pesanan->update(['status' => 'diproses']);

        return $pesanan->user_id;
    }

    // ===== UC-16 (Widda) =====
    private function kirimNotifikasiKeBuyer(int $id_pembeli, int $id_pesanan): bool
    {
        Notifikasi::create([
            'user_id' => $id_pembeli,
            'pesanan_id' => $id_pesanan,
            'judul' => 'Jastip di ACC!',
            'pesan' => 'Pembayaran diverifikasi. Pesananmu sedang diproses.',
            'tipe' => 'status_pesanan',
            'is_read' => false,
        ]);

        return true;
    }
}
