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
        // Sequence "Melakukan pembayaran"
        // 1.1.1 show_detail_pembayaran(id)

        // 1.1.1.1 Ambil metode pembayaran (QRIS/bank/e-wallet) dan pesanan
        // Hanya pesanan milik pembeli yang sedang login.
        $pesanan = Auth::user()->pesanan()->with('postinganJastip.metodePembayaran')->findOrFail($id);

        // 1.1.1.2 Ambil total harga pesanan ($pesanan->total_bayar)
        // 1.1.1.3 Load view halaman pembayaran
        return view('pesen-jastip.bayar-jastip', [
            'pesanan' => $pesanan,
            'daftarMetodePembayaran' => $pesanan->postinganJastip->metodePembayaran,
            'totalBayar' => $pesanan->total_bayar,
        ]);
    }

    // ===== UC-07 (Aiman) =====
    public function show_pilih_foto(int $id): View
    {
        // Sequence "Melakukan pembayaran"
        // 2.1.1 show_pilih_foto(id)
        $pesanan = Auth::user()->pesanan()->findOrFail($id);

        // 2.1.1.1 Load view pop_up_pilih_foto_bukti
        return view('pesen-jastip.popup-bukti-pembayaran', ['pesanan' => $pesanan]);
    }

    // ===== UC-07 (Aiman) =====
    public function store_pembayaran(Request $request, int $id): RedirectResponse
    {
        // Sequence "Melakukan pembayaran"
        // 4.1.1 store_pembayaran(request, id)
        $pesanan = $request->user()->pesanan()->with(['postinganJastip', 'pembayaran'])->findOrFail($id);

        // Pesanan yang batal, sudah diproses, atau buktinya masih diperiksa tidak menerima bukti baru.
        if ($pesanan->status !== 'menunggu' || $pesanan->pembayaran->contains('status_verifikasi', 'menunggu')) {
            return redirect()->route('pesanan.progres', $pesanan->id);
        }

        $foto = $request->file('bukti_bayar');

        // 4.1.1.1 Memvalidasi & menyimpan foto bukti
        if (! $this->validasiFoto($foto)) {
            return back()->withErrors(['bukti_bayar' => 'Unggah foto JPG atau PNG, maksimal 2 MB.']);
        }

        $bukti_bayar = $foto->store('bukti-bayar', 'public');

        // Metode bayar: dari input form bila ada, jika tidak memakai metode pertama milik postingan.
        $metodePembayaran = $request->filled('metode_pembayaran_id')
            ? $pesanan->postinganJastip->metodePembayaran()->findOrFail($request->input('metode_pembayaran_id'))
            : $pesanan->postinganJastip->metodePembayaran()->firstOrFail();

        // 4.1.1.2 Menyimpan bukti pembayaran
        Pembayaran::create([
            'pesanan_id' => $pesanan->id,
            'metode_pembayaran_id' => $metodePembayaran->id,
            'nominal' => $pesanan->total_bayar,
            'bukti_bayar' => $bukti_bayar,
            'status_verifikasi' => 'menunggu',
            'tgl_bayar' => now(),
        ]);

        session(['pesanan_tunggu' => $pesanan->id]);

        // 4.1.1.3 Load view halaman menunggu konfirmasi jastiper (lewat redirect)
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
    public function show(int $id_pesanan): View
    {
        // Sequence "Memverifikasi pembayaran" (UC-16), setelah "Melihat detail jastip sendiri"
        // opt [membuka bukti pembayaran]
        // 1 Klik Bukti Pembayaran, 1.1 Buka pop up bukti pembayaran(id_pesanan)
        // 1.1.1 show(id_pesanan)
        // Hanya pesanan pada postingan milik jastiper yang sedang login.
        $pesanan = Pesanan::with(['user', 'itemPesanan.itemJastip'])
            ->whereHas('postinganJastip', fn ($query) => $query->where('user_id', Auth::id()))
            ->findOrFail($id_pesanan);

        // 1.1.1.1 getByPesanan(id_pesanan)
        $data_bukti_pembayaran = Pembayaran::getByPesanan($id_pesanan);
        // 1.1.1.1.1 data_bukti_pembayaran

        // 1.1.1.2 load view popup_bukti_pembayaran(data_bukti_pembayaran)
        return view('dashboard-jastip.popup-pembayaran-detail-pesanan', [
            'pesanan' => $pesanan,
            'data_bukti_pembayaran' => $data_bukti_pembayaran,
        ]);
        // 1.1.1.2.1 tampilkan bukti pembayaran
    }

    // ===== UC-16 (Widda) =====
    public function hubungiPembeli(int $id_pembeli): View
    {
        // opt [menghubungi pembeli]
        // 5 Klik Hubungi Pembeli, 5.1 Buka halaman chat(id_pembeli), lalu ref "Menggunakan fitur chat"
        // Hanya pembeli yang memesan di postingan milik jastiper yang sedang login.
        $pembeli = User::whereHas('pesanan.postinganJastip', fn ($query) => $query->where('user_id', Auth::id()))
            ->findOrFail($id_pembeli);

        return view('dashboard-jastip.chat-inside-pov-seller', ['pembeli' => $pembeli]);
    }

    // ===== UC-16 (Widda) =====
    public function verifikasi(int $id_pembayaran): View|RedirectResponse
    {
        // alt [verifikasi di tab Calon Pembeli]: 2 Klik Verifikasi, 2.1 Panggil method verifikasi(id_pembayaran)
        // alt [verifikasi di pop-up pembayaran]:  3 Klik Verifikasi, 3.1 Panggil method verifikasi(id_pembayaran)
        // 4 verifikasi(id_pembayaran)
        // Hanya pembayaran untuk postingan milik jastiper yang sedang login.
        $pembayaran = Pembayaran::whereHas('pesanan.postinganJastip', fn ($query) => $query->where('user_id', Auth::id()))
            ->findOrFail($id_pembayaran);
        $pesanan = $pembayaran->pesanan;

        $berhasil = DB::transaction(function () use ($id_pembayaran, $pesanan) {
            // Baris pesanan dikunci supaya dua klik bersamaan tidak memverifikasi dua kali.
            $terkunci = Pesanan::lockForUpdate()->findOrFail($pesanan->id);
            $terbaru = Pembayaran::getByPesanan($pesanan->id);

            if ($terkunci->status !== 'menunggu' || $terbaru->id !== $id_pembayaran || $terbaru->status_verifikasi !== 'menunggu') {
                return false;
            }

            // Nilai "Terverifikasi" dan "Diproses" pada diagram disimpan huruf kecil, sesuai seluruh aplikasi.
            // 4.1 updateStatus(id_pembayaran, "Terverifikasi")
            $id_pesanan = Pembayaran::updateStatus($id_pembayaran, 'terverifikasi');
            // 4.1.1 id_pesanan

            // 4.2 updateStatus(id_pesanan, "Diproses")
            $id_pembeli = Pesanan::updateStatus($id_pesanan, 'diproses');
            // 4.2.1 id_pembeli

            // 4.3 create(id_pembeli, "Jastip telah di ACC!")
            Notifikasi::create($id_pembeli, 'Jastip telah di ACC!', $id_pesanan);
            // 4.3.1 sukses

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

        // 4.4 load view halaman_detail_jastip_saya (pesan: pembayaran terverifikasi)
        return view('dashboard-jastip.detail-jastip-pembeli', [
            'jastip' => $jastip,
            'daftarPembeli' => $daftarPembeli,
            // Halaman ini hasil POST: alamat di browser diganti agar muat ulang tidak mengirim ulang form.
            'urlHalaman' => route('dashboard.pembeli', $jastip->id),
        ]);
        // 4.4.1 tampilkan pembayaran terverifikasi
    }
}
