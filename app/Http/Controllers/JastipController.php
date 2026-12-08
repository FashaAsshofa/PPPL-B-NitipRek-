<?php

namespace App\Http\Controllers;

use App\Models\PostinganJastip;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class JastipController extends Controller
{
    // ===== UC-04 (Fasha) =====
    public function index(): View
    {
        $daftarJastip = PostinganJastip::with(['user', 'lokasiPostinganJastip', 'itemJastip'])
            ->latest()
            ->get();

        return view('pesen-jastip.timeline', ['daftarJastip' => $daftarJastip]);
    }

    // ===== UC-05 (Aiman) =====
    public function index_timeline(): View
    {
        return $this->index();
    }

    // ===== UC-05 (Aiman) =====
    public function show_timeline(int $id): View
    {
        $jastip = PostinganJastip::with(['user', 'lokasiPostinganJastip', 'itemJastip'])->findOrFail($id);

        return view('pesen-jastip.detail-jastip', [
            'jastip' => $jastip,
            'itemJastipTersedia' => $jastip->itemJastip,
        ]);
    }

    // ===== UC-09 (Anggi) =====
    public function getJastipSaya(Request $request): View
    {
        $status = $request->query('status', 'tersedia');

        $query = Auth::user()->postinganJastip()
            ->latest();

        $statusMap = [
            'tersedia' => ['buka', 'tersedia'],
            'proses' => ['proses', 'dalam_proses'],
            'selesai' => ['selesai'],
            'gagal' => ['gagal'],
            'refund' => ['refund'],
        ];

        if (isset($statusMap[$status])) {
            $query->whereIn('status_jastip', $statusMap[$status]);
        }

        $daftarJastip = $query->get();

        return view('dashboard-jastip.dashboard-jastip', [
            'daftarJastip' => $daftarJastip,
            'status' => $status,
        ]);
    }

    // ===== UC-12 (Anggi) =====
    public function getDetailJastip(int $id_jastip): View
    {
        // Hanya jastip milik pengguna yang sedang login.
        $jastip = Auth::user()->postinganJastip()
            ->with(['user', 'lokasiPostinganJastip', 'itemJastip'])
            ->findOrFail($id_jastip);

        return view('dashboard-jastip.detail-jastip', [
            'jastip' => $jastip,
            'daftarItem' => $jastip->itemJastip,
        ]);
    }

    // ===== UC-15 (Widda) =====
    public function bukaFormBuatTitipan(): View
    {
        session()->forget(['jastip_menu', 'jastip_data_postingan', 'jastip_list_metode']);

        $daftarTemplate = Auth::user()->templateJastip()->get();

        return view('tambah-jastip.tambah-titip', ['daftarTemplate' => $daftarTemplate, 'menu' => []]);
    }

    // ===== UC-15 (Widda) =====
    public function terapkanTemplateJastip(int $id_template): View
    {
        // Hanya template milik pengguna yang sedang login.
        $dataTemplate = Auth::user()->templateJastip()
            ->with(['itemTemplateJastip', 'lokasiTemplateJastip'])
            ->findOrFail($id_template);

        $menu = $dataTemplate->itemTemplateJastip
            ->map(fn ($item) => ['nama_produk' => $item->nama_item, 'harga' => $item->harga])
            ->all();

        session(['jastip_menu' => $menu]);

        return view('tambah-jastip.tambah-titip-1', ['dataTemplate' => $dataTemplate, 'menu' => $menu]);
    }

    // ===== UC-15 (Widda) =====
    public function tambahMenuJastip(Request $request): View
    {
        $menuBaru = $request->validate([
            'nama_produk' => ['required', 'string', 'max:255'],
            'harga' => ['required', 'numeric', 'min:0'],
        ]);

        $menu = session('jastip_menu', []);
        $menu[] = $menuBaru;
        session(['jastip_menu' => $menu]);

        return view('tambah-jastip.tambah-titip-1', ['menu' => $menu]);
    }

    // ===== UC-15 (Widda) =====
    public function validasiDataPostingan(Request $request): View
    {
        $data_postingan = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'lokasi' => ['required'],
            'lokasi.*' => ['string', 'max:255'],
            'ongkir' => ['required', 'numeric', 'min:0'],
            'batas_waktu' => ['required', 'date'],
            'foto' => ['nullable', 'string', 'max:255'],
            'tag' => ['nullable', 'string', 'max:255'],
        ]);

        $data_postingan['lokasi'] = Arr::wrap($data_postingan['lokasi']);
        session(['jastip_data_postingan' => $data_postingan]);

        return $this->tampilkanMetodePembayaran();
    }

    // ===== UC-15 (Widda) =====
    public function tampilkanMetodePembayaran(): View
    {
        return view('tambah-jastip.tambah-titip-2', ['list_metode' => session('jastip_list_metode', [])]);
    }

    // ===== UC-15 (Widda) =====
    public function unggahQris(Request $request): View
    {
        $request->validate([
            'gambar_qris' => ['required', 'image', 'max:2048'],
        ]);

        $gambar_qris = $request->file('gambar_qris')->store('qris', 'public');

        $list_metode = session('jastip_list_metode', []);
        $list_metode[] = ['jenis' => 'qris', 'gambar_qris' => $gambar_qris];
        session(['jastip_list_metode' => $list_metode]);

        return view('tambah-jastip.tambah-titip-2-qris', [
            'gambar_qris' => $gambar_qris,
            'list_metode' => $list_metode,
        ]);
    }

    // ===== UC-15 (Widda) =====
    public function tambahBankEwallet(Request $request): View
    {
        $bank = $request->validate([
            'nama_bank' => ['required', 'string', 'max:255'],
            'no_rekening' => ['required', 'string', 'max:255'],
        ]);

        $list_metode = session('jastip_list_metode', []);
        $list_metode[] = [
            'jenis' => 'transfer',
            'nomor_rekening' => $bank['nama_bank'].' - '.$bank['no_rekening'],
        ];
        session(['jastip_list_metode' => $list_metode]);

        return view('tambah-jastip.tambah-titip-2', ['list_metode' => $list_metode]);
    }

    // ===== UC-15 (Widda) =====
    public function validasiMetodePembayaran(): View
    {
        $list_metode = session('jastip_list_metode', []);

        Validator::make(
            ['list_metode' => $list_metode],
            ['list_metode' => ['required', 'array', 'min:1']]
        )->validate();

        $this->simpanPostinganJastip(
            session('jastip_data_postingan', []),
            session('jastip_menu', []),
            $list_metode
        );

        session()->forget(['jastip_menu', 'jastip_data_postingan', 'jastip_list_metode']);

        return view('tambah-jastip.tambah-titip-3');
    }

    // ===== UC-15 (Widda) =====
    public function simpanPostinganJastip(array $data_postingan, array $menu, array $list_metode): int
    {
        return DB::transaction(function () use ($data_postingan, $menu, $list_metode) {
            $user = Auth::user();

            $postingan = PostinganJastip::create([
                'user_id' => $user->id,
                'judul' => $data_postingan['judul'],
                'deskripsi' => $data_postingan['deskripsi'],
                'foto' => $data_postingan['foto'] ?? null,
                'deadline' => Carbon::parse($data_postingan['batas_waktu']),
                'biaya_jasa' => $data_postingan['ongkir'],
                'status_jastip' => 'buka',
                'tag' => $data_postingan['tag'] ?? null,
            ]);

            $postingan->lokasiPostinganJastip()->createMany(
                array_map(fn ($nama) => ['nama_lokasi' => $nama], $data_postingan['lokasi'])
            );

            $postingan->itemJastip()->createMany(
                array_map(fn ($item) => [
                    'nama_item' => $item['nama_produk'],
                    'harga' => $item['harga'],
                ], $menu)
            );

            $postingan->metodePembayaran()->createMany(
                array_map(fn ($metode) => [
                    'nama_penerima' => $user->name,
                    'jenis' => $metode['jenis'],
                    'nomor_rekening' => $metode['nomor_rekening'] ?? null,
                    'gambar_qris' => $metode['gambar_qris'] ?? null,
                ], $list_metode)
            );

            return $postingan->id;
        });
    }
}
