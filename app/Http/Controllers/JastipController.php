<?php

namespace App\Http\Controllers;

use App\Models\PostinganJastip;
use Illuminate\Http\RedirectResponse;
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
        $daftarJastip = PostinganJastip::with(['user.reviewDiterima', 'lokasiPostinganJastip', 'itemJastip'])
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

        $daftarJastip = Auth::user()->postinganJastip()
            ->with(['lokasiPostinganJastip', 'pesanan'])
            ->latest()
            ->get()
            ->filter(fn (PostinganJastip $jastip) => $jastip->kelompokDashboard() === $status)
            ->values();

        return view('dashboard-jastip.dashboard-jastip', ['daftarJastip' => $daftarJastip, 'status' => $status]);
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
    public function bukaFormBuatTitipan(Request $request): View
    {
        // Draf dikosongkan saat form dibuka baru. Draf tetap ada setelah tambah menu atau validasi gagal.
        if (! $request->session()->hasOldInput()) {
            session()->forget(['jastip_menu', 'jastip_data_postingan', 'jastip_list_metode', 'jastip_foto']);
        }

        return $this->tampilkanForm();
    }

    private function tampilkanForm(array $isian = []): View
    {
        return view('tambah-jastip.tambah-titip', [
            'daftarTemplate' => Auth::user()->templateJastip()->latest()->get(),
            'menu' => session('jastip_menu', []),
            'isian' => $isian,
        ]);
    }

    // ===== UC-15 (Widda) =====
    public function terapkanTemplateJastip(int $id_template): View
    {
        // Hanya template milik pengguna yang sedang login.
        $dataTemplate = Auth::user()->templateJastip()
            ->with(['itemTemplateJastip', 'lokasiTemplateJastip'])
            ->findOrFail($id_template);

        $menu = $dataTemplate->itemTemplateJastip
            ->map(fn ($item) => ['nama_produk' => $item->nama_item, 'harga' => (float) $item->harga])
            ->all();

        session(['jastip_menu' => $menu, 'jastip_foto' => $dataTemplate->foto]);

        // Batas waktu template hanya berisi jam, jadi dipasang ke hari ini (atau besok bila sudah lewat).
        $batas = null;
        if ($dataTemplate->batas_waktu) {
            $batas = Carbon::parse($dataTemplate->batas_waktu);
            $batas = ($batas->isPast() ? $batas->addDay() : $batas)->format('Y-m-d\TH:i');
        }

        return $this->tampilkanForm([
            'judul' => $dataTemplate->judul,
            'deskripsi' => $dataTemplate->deskripsi,
            'lokasi' => $dataTemplate->lokasiTemplateJastip->pluck('nama_lokasi')->all(),
            'ongkir' => (float) $dataTemplate->ongkir,
            'batas_waktu' => $batas,
            'tag' => $dataTemplate->tag,
        ]);
    }

    // ===== UC-15 (Widda) =====
    public function tambahMenuJastip(Request $request): RedirectResponse
    {
        $kembali = redirect()->route('jastip.create')->withInput($request->except(['_token', 'foto', 'nama_produk', 'harga', 'hapus_menu']));
        $menu = session('jastip_menu', []);

        if ($request->has('hapus_menu')) {
            unset($menu[(int) $request->input('hapus_menu')]);
        } else {
            $validator = Validator::make($request->all(), [
                'nama_produk' => ['required', 'string', 'max:255'],
                'harga' => ['required', 'numeric', 'min:0'],
            ]);

            if ($validator->fails()) {
                return $kembali->withErrors($validator);
            }

            $menu[] = $validator->validated();
        }

        session(['jastip_menu' => array_values($menu)]);

        return $kembali;
    }

    // ===== UC-15 (Widda) =====
    public function validasiDataPostingan(Request $request): RedirectResponse
    {
        $data_postingan = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'lokasi' => ['required', 'array', 'min:1'],
            'lokasi.*' => ['required', 'string', 'max:255'],
            'ongkir' => ['required', 'numeric', 'min:0'],
            'batas_waktu' => ['required', 'date', 'after:now'],
            'foto' => ['nullable', 'image', 'max:2048'],
            'tag' => ['nullable', 'string', 'max:255'],
        ], ['batas_waktu.after' => 'Batas waktu jastip harus setelah waktu sekarang.']);

        if (session('jastip_menu', []) === []) {
            return back()->withInput()->withErrors(['menu' => 'Tambahkan minimal satu menu.']);
        }

        $data_postingan['foto'] = $request->file('foto')?->store('foto-jastip', 'public') ?? session('jastip_foto');
        session(['jastip_data_postingan' => $data_postingan]);

        return redirect()->route('jastip.metode');
    }

    // ===== UC-15 (Widda) =====
    public function tampilkanMetodePembayaran(): View|RedirectResponse
    {
        if (! session()->has('jastip_data_postingan')) {
            return redirect()->route('jastip.create');
        }

        $list_metode = session('jastip_list_metode', []);
        $qris = collect($list_metode)->firstWhere('jenis', 'qris');

        return view($qris ? 'tambah-jastip.tambah-titip-2-qris' : 'tambah-jastip.tambah-titip-2', [
            'gambar_qris' => $qris['gambar_qris'] ?? null,
            'list_metode' => $list_metode,
        ]);
    }

    // ===== UC-15 (Widda) =====
    public function unggahQris(Request $request): RedirectResponse
    {
        $request->validate([
            'gambar_qris' => ['required', 'image', 'max:2048'],
        ]);

        $gambar_qris = $request->file('gambar_qris')->store('qris', 'public');

        // Satu postingan hanya punya satu QRIS, unggahan baru menggantikan yang lama.
        $list_metode = array_values(array_filter(session('jastip_list_metode', []), fn ($m) => $m['jenis'] !== 'qris'));
        $list_metode[] = ['jenis' => 'qris', 'gambar_qris' => $gambar_qris];
        session(['jastip_list_metode' => $list_metode]);

        return redirect()->route('jastip.metode');
    }

    // ===== UC-15 (Widda) =====
    public function tambahBankEwallet(Request $request): RedirectResponse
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

        return redirect()->route('jastip.metode');
    }

    // ===== UC-15 (Widda) =====
    public function validasiMetodePembayaran(): RedirectResponse
    {
        if (! session()->has('jastip_data_postingan')) {
            return redirect()->route('jastip.create');
        }

        $list_metode = session('jastip_list_metode', []);

        Validator::make(
            ['list_metode' => $list_metode],
            ['list_metode' => ['required', 'array', 'min:1']],
            ['list_metode.required' => 'Tambahkan QRIS atau rekening terlebih dahulu.']
        )->validate();

        $this->simpanPostinganJastip(
            session('jastip_data_postingan'),
            session('jastip_menu', []),
            $list_metode
        );

        session()->forget(['jastip_menu', 'jastip_data_postingan', 'jastip_list_metode', 'jastip_foto']);

        return redirect()->route('tambah-titip-3');
    }

    // ===== UC-15 (Widda) =====
    private function simpanPostinganJastip(array $data_postingan, array $menu, array $list_metode): int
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

    // ===== UC-16 (Widda): tombol "Tutup Jastip" di tab Calon Pembeli =====
    public function tutupJastip(int $id_jastip): RedirectResponse
    {
        Auth::user()->postinganJastip()->findOrFail($id_jastip)->update(['status_jastip' => 'tutup']);

        return redirect()->route('dashboard.jastip', ['status' => 'proses']);
    }
}
