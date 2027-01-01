<?php

namespace App\Http\Controllers;

use App\Models\ItemTemplateJastip;
use App\Models\TemplateJastip;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class TemplateJastipController extends Controller
{
    // ===== UC-14 (Widda) =====
    public function index(): View
    {
        // Sequence "Menambahkan Template Jastip" (UC-14)
        // 1 Klik Template jastip, 1.1 Buka halaman template jastip
        // 1.1.1 index()

        // 1.1.1.1 getBySeller(id_akun)
        $list_template = TemplateJastip::getBySeller(Auth::id());
        // 1.1.1.1.1 list_template

        // 1.1.1.2 load view halaman_template_jastip(list_template)
        return view('dashboard-jastip.template-setting', ['list_template' => $list_template]);
        // 1.1.1.2.1 tampilkan daftar template
    }

    // ===== UC-14 (Widda) =====
    public function create(): View
    {
        // 2 Klik Tambah Template Jastip, 2.1 Buka form template jastip
        // 2.1.1 create()

        // 2.1.1.1 load view form_template_jastip
        return view('dashboard-jastip.template-setting-tambah', ['template' => null]);
        // 2.1.1.1.1 tampilkan form template
    }

    // ===== UC-14 (Widda) =====
    public function store(Request $request): View
    {
        // 3 Isi form, klik Tambah Template Jastip, 3.1 Panggil method simpan template
        // 3.1.1 store(data_template, menu[])

        // Muat ulang halaman hasil simpan mengirim ulang form yang sama: jangan simpan dua kali.
        $token = $request->input('form_token');
        if ($token && session()->has("template_token.$token")) {
            return $this->index();
        }

        // 3.1.1.1 validasiTemplate(data_template, menu[])
        $validator = $this->validasiTemplate($request);

        // alt [data tidak valid]
        if ($validator->fails()) {
            session()->now('_old_input', $request->except(['_token', 'foto']));

            // 3.1.1.2 load view form_template_jastip (pesan kesalahan)
            return $this->create()->withErrors($validator);
            // 3.1.1.2.1 tampilkan pesan kesalahan
        }

        // alt [data valid]
        [$data_template, $menu] = $this->pisahkanData($request, $validator->validated());

        DB::transaction(function () use ($data_template, $menu) {
            // 3.1.1.3 create(id_akun, data_template)
            $id_template = TemplateJastip::create(Auth::id(), $data_template);
            // 3.1.1.3.1 id_template

            // 3.1.1.4 createMany(id_template, menu[])
            ItemTemplateJastip::createMany($id_template, $menu);
            // 3.1.1.4.1 sukses
        });

        if ($token) {
            session()->put("template_token.$token", true);
        }
        session()->now('status', 'Template tersimpan.');

        // 3.1.1.5 index() -> getBySeller -> load view halaman_template_jastip (3.1.1.5.1 s.d. 3.1.1.5.2.1)
        return $this->index();
    }

    // ===== UC-14 (Widda): edit template, tombolnya ada di storyboard =====
    public function update(Request $request, int $id_template): RedirectResponse
    {
        $template = $this->templateMilikSaya($id_template);
        $validator = $this->validasiTemplate($request);

        if ($validator->fails()) {
            return redirect()->route('template.edit', $id_template)->withInput($request->except('foto'))->withErrors($validator);
        }

        [$data_template, $menu] = $this->pisahkanData($request, $validator->validated(), $template->foto);

        DB::transaction(function () use ($template, $data_template, $menu) {
            // Lokasi dan menu lama diganti dengan isian terbaru.
            $template->update(Arr::except($data_template, ['lokasi']));
            $template->lokasiTemplateJastip()->delete();
            $template->itemTemplateJastip()->delete();
            $template->lokasiTemplateJastip()->createMany(
                array_map(fn ($nama) => ['nama_lokasi' => $nama], array_values($data_template['lokasi']))
            );
            ItemTemplateJastip::createMany($template->id, $menu);
        });

        return redirect()->route('template.index')->with('status', 'Template tersimpan.');
    }

    // ===== UC-14 (Widda) =====
    private function validasiTemplate(Request $request): \Illuminate\Validation\Validator
    {
        return Validator::make($request->all(), [
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'lokasi' => ['required', 'array', 'min:1'],
            'lokasi.*' => ['required', 'string', 'max:255'],
            'ongkir' => ['required', 'numeric', 'min:0'],
            'foto' => ['nullable', 'image', 'max:2048'],
            'batas_waktu' => ['nullable', 'date_format:H:i'],
            'tag' => ['nullable', 'string', 'max:255'],
            'menu' => ['required', 'array', 'min:1'],
            'menu.*.nama_produk' => ['required', 'string', 'max:255'],
            'menu.*.harga' => ['required', 'numeric', 'min:0'],
        ]);
    }

    /** Pisahkan data template dari daftar menu, sekaligus simpan foto bila ada. */
    private function pisahkanData(Request $request, array $dataValid, ?string $fotoLama = null): array
    {
        $data_template = Arr::except($dataValid, ['menu', 'foto']);
        $data_template['foto'] = $request->file('foto')?->store('foto-jastip', 'public') ?? $fotoLama;

        return [$data_template, array_values($dataValid['menu'])];
    }

    // ===== UC-14 (Widda) =====
    public function tampilkanDetailTemplate(int $id_template): View
    {
        return view('dashboard-jastip.template-setting-detail', ['template' => $this->templateMilikSaya($id_template)]);
    }

    // ===== UC-14 (Widda) =====
    public function tampilkanFormEdit(int $id_template): View
    {
        return view('dashboard-jastip.template-setting-tambah', ['template' => $this->templateMilikSaya($id_template)]);
    }

    // ===== UC-14 (Widda) =====
    public function hapusTemplate(int $id_template): RedirectResponse
    {
        $this->templateMilikSaya($id_template)->delete();

        return redirect()->route('template.index')->with('status', 'Template dihapus.');
    }

    private function templateMilikSaya(int $id_template): TemplateJastip
    {
        return Auth::user()->templateJastip()
            ->with(['lokasiTemplateJastip', 'itemTemplateJastip'])
            ->findOrFail($id_template);
    }
}
