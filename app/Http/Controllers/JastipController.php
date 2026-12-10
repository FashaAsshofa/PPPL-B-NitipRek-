<?php

namespace App\Http\Controllers;

use App\Models\ItemJastip;
use App\Models\MetodePembayaran;
use App\Models\PostinganJastip;
use App\Models\TemplateJastip;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
    public function bukaFormBuatTitipan(): View
    {
        // Draf dikosongkan saat form dibuka baru. Draf tetap ada setelah validasi gagal.
        if (! session()->hasOldInput()) {
            session()->forget(['jastip_menu', 'jastip_data_postingan', 'jastip_list_metode', 'jastip_foto']);
        }

        return $this->tampilkanForm();
    }

    private function tampilkanForm(array $isian = []): View
    {
        return view('tambah-jastip.tambah-titip', [
            'daftarTemplate' => TemplateJastip::getBySeller(Auth::id()),
            'menu' => session('jastip_menu', []),
            'isian' => $isian,
        ]);
    }

    // ===== UC-15 (Widda) =====
    public function terapkanTemplateJastip(int $id_template): View
    {
        $data_template = TemplateJastip::find($id_template);

        // Hanya template milik pengguna yang sedang login.
        abort_if($data_template === null || $data_template->user_id !== Auth::id(), 404);

        $menu = $data_template->itemTemplateJastip
            ->map(fn ($item) => ['nama_produk' => $item->nama_item, 'harga' => (float) $item->harga])
            ->all();

        session(['jastip_menu' => $menu, 'jastip_foto' => $data_template->foto]);

        // Batas waktu template hanya berisi jam, jadi dipasang ke hari ini (atau besok bila sudah lewat).
        $batas = null;
        if ($data_template->batas_waktu) {
            $batas = Carbon::parse($data_template->batas_waktu);
            $batas = ($batas->isPast() ? $batas->addDay() : $batas)->format('Y-m-d\TH:i');
        }

        return $this->tampilkanForm([
            'judul' => $data_template->judul,
            'deskripsi' => $data_template->deskripsi,
            'lokasi' => $data_template->lokasiTemplateJastip->pluck('nama_lokasi')->all(),
            'ongkir' => (float) $data_template->ongkir,
            'batas_waktu' => $batas,
            'tag' => $data_template->tag,
        ]);
    }

    // ===== UC-15 (Widda) =====
    public function tambahMenuJastip(Request $request): View|RedirectResponse
    {
        $isian = $request->except(['_token', 'foto', 'nama_produk', 'harga', 'hapus_menu']);
        $menu = session('jastip_menu', []);

        if ($request->has('hapus_menu')) {
            unset($menu[(int) $request->input('hapus_menu')]);
        } else {
            $validator = Validator::make($request->all(), [
                'nama_produk' => ['required', 'string', 'max:255'],
                'harga' => ['required', 'numeric', 'min:0'],
            ]);

            if ($validator->fails()) {
                return redirect()->route('jastip.create')->withInput($isian)->withErrors($validator);
            }

            $menu[] = $validator->validated();
        }

        session(['jastip_menu' => array_values($menu)]);

        return $this->tampilkanForm($isian);
    }

    // ===== UC-15 (Widda) =====
    public function validasiDataPostingan(Request $request): View|RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'lokasi' => ['required', 'array', 'min:1'],
            'lokasi.*' => ['required', 'string', 'max:255'],
            'ongkir' => ['required', 'numeric', 'min:0'],
            'batas_waktu' => ['required', 'date', 'after:now'],
            'foto' => ['nullable', 'image', 'max:2048'],
            'tag' => ['nullable', 'string', 'max:255'],
        ], ['batas_waktu.after' => 'Batas waktu jastip harus setelah waktu sekarang.']);

        $validator->after(function ($validator) {
            if (session('jastip_menu', []) === []) {
                $validator->errors()->add('menu', 'Tambahkan minimal satu menu.');
            }
        });

        // Alamat tujuan ditulis eksplisit karena halaman sebelumnya bisa berupa hasil POST.
        if ($validator->fails()) {
            return redirect()->route('jastip.create')
                ->withInput($request->except(['_token', 'foto']))
                ->withErrors($validator);
        }

        $data_postingan = $validator->validated();
        $data_postingan['foto'] = $request->file('foto')?->store('foto-jastip', 'public') ?? session('jastip_foto');
        session(['jastip_data_postingan' => $data_postingan]);

        return $this->tampilkanMetodePembayaran();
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
    public function unggahQris(Request $request): View|RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'gambar_qris' => ['required', 'image', 'max:2048'],
        ]);

        if ($validator->fails()) {
            return redirect()->route('jastip.metode')->withErrors($validator);
        }

        $gambar_qris = $request->file('gambar_qris')->store('qris', 'public');

        // Satu postingan hanya punya satu QRIS, unggahan baru menggantikan yang lama.
        $list_metode = array_values(array_filter(session('jastip_list_metode', []), fn ($m) => $m['jenis'] !== 'qris'));
        $list_metode[] = ['jenis' => 'qris', 'gambar_qris' => $gambar_qris];
        session(['jastip_list_metode' => $list_metode]);

        return $this->tampilkanMetodePembayaran();
    }

    // ===== UC-15 (Widda) =====
    public function tambahBankEwallet(Request $request): View|RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'nama_bank' => ['required', 'string', 'max:255'],
            'no_rekening' => ['required', 'string', 'max:255'],
        ]);

        if ($validator->fails()) {
            return redirect()->route('jastip.metode')->withErrors($validator);
        }

        $bank = $validator->validated();
        $list_metode = session('jastip_list_metode', []);
        $list_metode[] = [
            'jenis' => 'transfer',
            'nomor_rekening' => $bank['nama_bank'].' - '.$bank['no_rekening'],
        ];
        session(['jastip_list_metode' => $list_metode]);

        return $this->tampilkanMetodePembayaran();
    }

    // ===== UC-15 (Widda) =====
    public function validasiMetodePembayaran(): View|RedirectResponse
    {
        if (! session()->has('jastip_data_postingan')) {
            return redirect()->route('jastip.create');
        }

        $list_metode = session('jastip_list_metode', []);

        if (! MetodePembayaran::validasi($list_metode)) {
            return redirect()->route('jastip.metode')
                ->withErrors(['list_metode' => 'Tambahkan QRIS atau rekening terlebih dahulu.']);
        }

        $this->simpanPostinganJastip(
            session('jastip_data_postingan'),
            session('jastip_menu', []),
            $list_metode
        );

        session()->forget(['jastip_menu', 'jastip_data_postingan', 'jastip_list_metode', 'jastip_foto']);

        return view('tambah-jastip.tambah-titip-3');
    }

    // ===== UC-15 (Widda) =====
    public function simpanPostinganJastip(array $data_postingan, array $menu, array $list_metode): int
    {
        return DB::transaction(function () use ($data_postingan, $menu, $list_metode) {
            $id_jastip = PostinganJastip::create(Auth::id(), $data_postingan);
            ItemJastip::createMany($id_jastip, $menu);
            MetodePembayaran::createMany($id_jastip, $list_metode);

            return $id_jastip;
        });
    }

    // ===== UC-16 (Widda): tombol "Tutup Jastip" di tab Calon Pembeli =====
    public function tutupJastip(int $id_jastip): RedirectResponse
    {
        Auth::user()->postinganJastip()->findOrFail($id_jastip)->update(['status_jastip' => 'tutup']);

        return redirect()->route('dashboard.jastip', ['status' => 'proses']);
    }
}
