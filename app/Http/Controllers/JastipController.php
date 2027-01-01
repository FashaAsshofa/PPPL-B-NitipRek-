<?php

namespace App\Http\Controllers;

use App\Models\ItemJastip;
use App\Models\MetodePembayaran;
use App\Models\PostinganJastip;
use App\Models\TemplateJastip;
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
        // Sequence "Melihat Spesifikasi dan Harga Jastip"
        // 1.1.1 index_timeline()
        // Alur dan kodenya sama dengan UC-04 (index) milik Fasha; disalin ke sini
        // supaya UC-05 berdiri sendiri sesuai Sequence Diagram-nya.

        // 1.1.1.1 Ambil data postingan jastip
        $daftarJastip = PostinganJastip::with(['user.reviewDiterima', 'lokasiPostinganJastip', 'itemJastip'])
            ->latest()
            ->get();
        // 1.1.1.1.1 data postingan jastip ($daftarJastip)

        // 1.1.1.2 Load view halaman_timeline
        return view('pesen-jastip.timeline', ['daftarJastip' => $daftarJastip]);
        // 1.1.1.2.1 (tampilan timeline dikembalikan ke Buyer)
    }

    // ===== UC-05 (Aiman) =====
    public function show_timeline(int $id): View
    {
        // Sequence "Melihat Spesifikasi dan Harga Jastip"
        // 2.1.1 show_timeline(id)

        // 2.1.1.1 Request detail jastip
        $jastip = PostinganJastip::with(['user', 'lokasiPostinganJastip', 'itemJastip'])->findOrFail($id);
        // 2.1.1.1.1 Detail request jastip ($jastip)

        // 2.1.1.2 Load view halaman_detail_jastip
        return view('pesen-jastip.detail-jastip', [
            'jastip' => $jastip,
            'itemJastipTersedia' => $jastip->itemJastip,
        ]);
        // 2.1.1.2.1 (tampilan detail dikembalikan ke Buyer)
    }

    // ===== UC-09 (Anggi) =====
    public function getJastipSaya(Request $request): View
    {
        // 2.1.1: getJastipSaya()
        $status = $request->query('status', 'tersedia');

        // 2.1.1.1: ambil data postingan milik user
        $daftarJastip = Auth::user()->postinganJastip()
            ->with(['lokasiPostinganJastip', 'pesanan'])
            ->latest()
            ->get()
            // 2.1.1.1.1: daftar jastip milik user
            ->filter(fn (PostinganJastip $jastip) => $jastip->kelompokDashboard() === $status)
            ->values();

        // 2.1.1.1.1.1: Load view dashboard_jastip
        return view('dashboard-jastip.dashboard-jastip', [
            'daftarJastip' => $daftarJastip,
            'status' => $status,
        ]);
    }

    // ===== UC-12 (Anggi) =====
    public function getDetailJastip(int $id_jastip): View
    {
        // 1.1.1: getDetailJastip(id_jastip)
        // Hanya jastip milik pengguna yang sedang login.
        // 1.1.1.1: ambil data postingan berdasarkan id_jastip
        $jastip = Auth::user()->postinganJastip()
            // 1.1.1.1.1.1: Ambil data item_jastip berdasarkan id_jastip
            ->with(['user', 'lokasiPostinganJastip', 'itemJastip'])
            ->findOrFail($id_jastip);

        // 1.1.1.1.1.1.1.1: Load View detail_jastip
        return view('dashboard-jastip.detail-jastip', [
            'jastip' => $jastip,
            'daftarItem' => $jastip->itemJastip,
        ]);
    }

    // ===== UC-15 (Widda) =====
    public function create(): View
    {
        session()->forget(['jastip_menu', 'jastip_data_postingan', 'jastip_qris', 'jastip_foto']);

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
    public function terapkanTemplate(int $id_template): View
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
    public function validasiTitipan(Request $request): View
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
            'menu' => ['required', 'array', 'min:1'],
            'menu.*.nama_produk' => ['required', 'string', 'max:255'],
            'menu.*.harga' => ['required', 'numeric', 'min:0'],
        ], ['batas_waktu.after' => 'Batas waktu jastip harus setelah waktu sekarang.']);

        if ($validator->fails()) {
            session()->now('_old_input', $request->except(['_token', 'foto']));

            return $this->tampilkanForm()->withErrors($validator);
        }

        $data_postingan = Arr::except($validator->validated(), ['menu', 'foto']);
        $data_postingan['foto'] = $request->file('foto')?->store('foto-jastip', 'public') ?? session('jastip_foto');

        $this->simpanDraft($data_postingan, array_values($validator->validated()['menu']));

        return $this->halamanMetode();
    }

    // ===== UC-15 (Widda) =====
    private function simpanDraft(array $data_postingan, array $menu): void
    {
        session(['jastip_data_postingan' => $data_postingan, 'jastip_menu' => $menu]);
    }

    // ===== UC-15 (Widda) =====
    public function unggahQris(Request $request): View|RedirectResponse
    {
        if (! session()->has('jastip_data_postingan')) {
            return redirect()->route('jastip.create');
        }

        // Rekening yang sudah ditambahkan di halaman ikut ditampilkan kembali.
        session()->now('_old_input', $request->only('metode'));

        $validator = Validator::make($request->all(), ['file_qris' => ['required', 'image', 'max:2048']]);

        if ($validator->fails()) {
            return $this->halamanMetode()->withErrors($validator);
        }

        session(['jastip_qris' => $request->file('file_qris')->store('qris', 'public')]);

        return $this->halamanMetode();
    }

    // ===== UC-15 (Widda) =====
    public function store(Request $request): View|RedirectResponse
    {
        if (! session()->has('jastip_data_postingan')) {
            return redirect()->route('jastip.create');
        }

        // metode[]: rekening dari halaman, ditambah QRIS yang sudah diunggah.
        $metode = [];
        foreach ((array) $request->input('metode', []) as $baris) {
            if (filled($baris['nama_bank'] ?? null) && filled($baris['no_rekening'] ?? null)) {
                $metode[] = ['jenis' => 'transfer', 'nomor_rekening' => $baris['nama_bank'].' - '.$baris['no_rekening']];
            }
        }
        if ($qris = session('jastip_qris')) {
            $metode[] = ['jenis' => 'qris', 'gambar_qris' => $qris];
        }

        if (! $this->validasiMetode($metode)) {
            return $this->halamanMetode()->withErrors(['metode' => 'Tambahkan QRIS atau rekening terlebih dahulu.']);
        }

        [$data_postingan, $menu] = $this->getDraft();

        DB::transaction(function () use ($data_postingan, $menu, $metode) {
            $id_jastip = PostinganJastip::create(Auth::id(), $data_postingan);
            ItemJastip::createMany($id_jastip, $menu);
            MetodePembayaran::createMany($id_jastip, $metode);
        });

        session()->forget(['jastip_menu', 'jastip_data_postingan', 'jastip_qris', 'jastip_foto']);

        return view('tambah-jastip.tambah-titip-3');
    }

    // ===== UC-15 (Widda) =====
    private function validasiMetode(array $metode): bool
    {
        return Validator::make(['metode' => $metode], [
            'metode' => ['required', 'array', 'min:1'],
            'metode.*.nomor_rekening' => ['nullable', 'string', 'max:255'],
        ])->passes();
    }

    // ===== UC-15 (Widda) =====
    private function getDraft(): array
    {
        return [session('jastip_data_postingan'), session('jastip_menu', [])];
    }

    private function halamanMetode(): View
    {
        $gambar_qris = session('jastip_qris');

        return view($gambar_qris ? 'tambah-jastip.tambah-titip-2-qris' : 'tambah-jastip.tambah-titip-2', [
            'gambar_qris' => $gambar_qris,
        ]);
    }

    // ===== UC-16 (Widda): tombol "Tutup Jastip" di tab Calon Pembeli =====
    public function tutupJastip(int $id_jastip): RedirectResponse
    {
        Auth::user()->postinganJastip()->findOrFail($id_jastip)->update(['status_jastip' => 'tutup']);

        return redirect()->route('dashboard.jastip', ['status' => 'proses']);
    }
}
