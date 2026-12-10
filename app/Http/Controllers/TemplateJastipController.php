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
        $list_template = TemplateJastip::getBySeller(Auth::id());

        return view('dashboard-jastip.template-setting', ['list_template' => $list_template]);
    }

    // ===== UC-14 (Widda) =====
    public function create(): View
    {
        return view('dashboard-jastip.template-setting-tambah', ['template' => null]);
    }

    // ===== UC-14 (Widda) =====
    public function store(Request $request): View
    {
        // Muat ulang halaman hasil simpan mengirim ulang form yang sama: jangan simpan dua kali.
        $token = $request->input('form_token');
        if ($token && session()->has("template_token.$token")) {
            return $this->index();
        }

        $validator = $this->validasiTemplate($request);

        if ($validator->fails()) {
            session()->now('_old_input', $request->except(['_token', 'foto']));

            return $this->create()->withErrors($validator);
        }

        [$data_template, $menu] = $this->pisahkanData($request, $validator->validated());

        DB::transaction(function () use ($data_template, $menu) {
            $id_template = TemplateJastip::create(Auth::id(), $data_template);
            ItemTemplateJastip::createMany($id_template, $menu);
        });

        if ($token) {
            session()->put("template_token.$token", true);
        }
        session()->now('status', 'Template tersimpan.');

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
