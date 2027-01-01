<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\PostinganJastip;
use App\Services\GeokodeAlamat;
use App\Services\ProgresPengantaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class PesananController extends Controller
{
    // ===== UC-06 (Aiman) =====
    public function show_kustomisasi(int $id): View
    {
        // Sequence "Memesan Jastip"
        // 1.1.1 show_kustomisasi(id)

        // 1.1.1.1 Ambil data jastip yang tersedia
        $jastip = PostinganJastip::with('itemJastip')->findOrFail($id);

        // 1.1.1.2 Load view pop_up_kustomisasi
        return view('pesen-jastip.popup-titip-sekarang', [
            'jastip' => $jastip,
            'itemJastipTersedia' => $jastip->itemJastip,
            'alamatTerakhir' => Auth::user()->alamatPengantaran()->latest('id')->first(),
        ]);
    }

    // ===== UC-06 (Aiman) =====
    public function store_pesanan(Request $request): RedirectResponse
    {
        // Sequence "Memesan Jastip"
        // 3.1.1 store_pesanan(request)

        // Menu dengan jumlah 0 berarti tidak dipesan.
        $request->merge(['items' => array_values(array_filter(
            (array) $request->input('items', []),
            fn ($item) => (int) ($item['jumlah'] ?? 0) > 0
        ))]);

        // 3.1.1.1 Validasi pesanan
        if (! $this->validasiPesanan($request)) {
            return back()->withInput()->withErrors(['items' => 'Pilih minimal satu menu.']);
        }

        $user = $request->user();
        $postingan = PostinganJastip::findOrFail($request->input('postingan_jastip_id'));

        if (! $postingan->masihBuka() || $postingan->user_id === $user->id) {
            return back()->withErrors(['items' => 'Jastip ini tidak bisa dipesan.']);
        }

        // Alamat pengantaran: dari isian popup, atau alamat terakhir milik pembeli.
        $isian = trim((string) $request->input('alamat'));
        $alamat = $isian === ''
            ? $user->alamatPengantaran()->latest('id')->first()
            : ($user->alamatPengantaran()->where('detail_alamat', $isian)->first()
                ?? $user->alamatPengantaran()->create(['label' => 'Pengantaran', 'penerima' => $user->name, 'detail_alamat' => $isian]));

        if (! $alamat) {
            return back()->withInput()->withErrors(['alamat' => 'Isi alamat pengantaran.']);
        }

        // Tambahan UC-10 (Anggi - Melihat Status Pesanan): geocode koordinat alamat
        // saat pesanan baru dibuat agar status GPS & peta live berfungsi.
        (new GeokodeAlamat)->isi($alamat);

        // 3.1.1.2 Menyimpan pesanan dan 3.1.1.3 Menyimpan item pesanan
        // dilakukan dalam satu transaksi (Eloquent di dalam DB::transaction).
        $pesanan = DB::transaction(function () use ($request, $user, $postingan, $alamat) {
            $total = (float) $postingan->biaya_jasa;
            $baris = [];

            foreach ($request->input('items') as $input) {
                // Item harus milik postingan yang dipesan.
                $item = $postingan->itemJastip()->findOrFail($input['item_jastip_id']);
                $jumlah = (int) $input['jumlah'];
                $subtotal = (float) $item->harga * $jumlah;
                $total += $subtotal;

                $baris[] = [
                    'item_jastip_id' => $item->id,
                    'jumlah' => $jumlah,
                    'catatan' => $input['catatan'] ?? $request->input('catatan_umum'),
                    'subtotal' => $subtotal,
                ];
            }

            // 3.1.1.2 Menyimpan pesanan
            $pesanan = $user->pesanan()->create([
                'postingan_jastip_id' => $postingan->id,
                'alamat_pengantaran_id' => $alamat->id,
                'status' => 'menunggu',
                'total_bayar' => $total,
                'tgl_pesan' => now(),
            ]);

            // 3.1.1.3 Menyimpan item pesanan
            $pesanan->itemPesanan()->createMany($baris);

            return $pesanan;
        });

        // 3.1.1.4 Redirect ke route GET /pesanan/{id}/pembayaran
        // 3.1.1.4.1 Kontrol diteruskan ke use case pembayaran (UC-07)
        return redirect()->route('pembayaran.show', $pesanan->id);
    }

    // ===== UC-06 (Aiman) =====
    private function validasiPesanan(Request $request): bool
    {
        return Validator::make($request->all(), [
            'postingan_jastip_id' => ['required', 'integer', 'exists:postingan_jastip,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_jastip_id' => ['required', 'integer', 'exists:item_jastip,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
            'items.*.catatan' => ['nullable', 'string', 'max:255'],
        ])->passes();
    }

    // ===== UC-10 (Anggi) =====
    public function getStatusProgress(int $id_pesanan): View
    {
        // 2.1.1: getStatusProgress(id_pesanan)
        // Hanya pesanan milik pembeli yang sedang login.
        // 2.1.1.1: Ambil data pesanan
        $pesanan = Auth::user()->pesanan()
            ->with(['postinganJastip.user', 'itemPesanan.itemJastip', 'alamatPengantaran', 'reviewJastiper'])
            ->findOrFail($id_pesanan);

        // 2.1.1.1.1.1: Load view progress_jastip
        return view('pesanan.progres', [
            'pesanan' => $pesanan,
            'lokasiJastiper' => app(ProgresPengantaran::class)->lokasiTerakhir($pesanan->id),
        ]);
    }

    // ===== UC-11 (Anggi) =====
    public function getCalonPembeli(int $id_jastip): View
    {
        // 1.1.1: getCalonPembeli(id_jastip)
        // Hanya jastip milik pengguna yang sedang login.
        $jastip = Auth::user()->postinganJastip()->findOrFail($id_jastip);

        // 1.1.1.1: Ambil data_pesanan berdasarkan id_jastip
        // Calon pembeli = pesanan yang belum diverifikasi. Yang sudah diverifikasi ada di tab Pembeli.
        $daftarPesanan = $jastip->pesanan()
            ->where('status', 'menunggu')
            // 1.1.1.1.1.1: Ambil data_bukti_bayar berdasarkan id_pesanan
            ->with(['user', 'pembayaran', 'itemPesanan.itemJastip'])
            ->whereDoesntHave('pembayaran', fn ($query) => $query->where('status_verifikasi', 'terverifikasi'))
            ->latest()
            ->get();

        // 1.1.1.1.1.1.1.1: Load view detail_jastip_calon_pembeli
        return view('dashboard-jastip.detail-jastip-calon-pembeli', [
            'jastip' => $jastip,
            'daftarPesanan' => $daftarPesanan,
        ]);
    }

    // ===== UC-13 (Widda) =====
    public function index(): View
    {
        // Sequence "Melihat riwayat pesanan" (UC-13)
        // 1.1.1 index()

        // 1.1.1.1 getByPembeli(id_akun)
        $list_pesanan = Pesanan::getByPembeli(Auth::id());
        // 1.1.1.1.1 list_pesanan

        // 1.1.1.2 load view halaman_pesanan(list_pesanan)
        return view('pesanan.riwayat', ['list_pesanan' => $list_pesanan]);
        // 1.1.1.2.1 tampilkan daftar pesanan
    }

    // ===== UC-13 (Widda) =====
    public function filterStatus(string $status): View
    {
        // Sequence "Melihat riwayat pesanan" (UC-13)
        // 2 Pilih tab Belum / Dalam proses / Selesai / Batal, 2.1 Panggil method filter pesanan per status
        // 2.1.1 filterStatus(status)

        // Tab di UI: belum, proses, selesai, batal. Nilai di database: menunggu, diproses, diantar, selesai, batal.
        // Tambahan UC-10 (Anggi): status diantar ikut masuk tab proses.
        $statusDatabase = ['belum' => 'menunggu', 'proses' => ['diproses', 'diantar']][$status] ?? $status;

        // 2.1.1.1 getByPembeliStatus(id_akun, status)
        $list_pesanan = Pesanan::getByPembeliStatus(Auth::id(), $statusDatabase);
        // 2.1.1.1.1 list_pesanan

        // 2.1.1.2 load view halaman_pesanan(list_pesanan)
        return view('pesanan.riwayat', ['list_pesanan' => $list_pesanan, 'status' => $status]);
        // 2.1.1.2.1 tampilkan pesanan sesuai tab
    }

    // ===== UC-10: tombol "Cancel Pembelian" =====
    public function batalkanPesanan(int $id_pesanan): RedirectResponse
    {
        $pesanan = Auth::user()->pesanan()->findOrFail($id_pesanan);

        // Hanya bisa dibatalkan selama pembayaran belum diverifikasi jastiper.
        if ($pesanan->status === 'menunggu') {
            $pesanan->update(['status' => 'batal']);
        }

        return redirect()->route('pesanan.status', 'batal');
    }
}
