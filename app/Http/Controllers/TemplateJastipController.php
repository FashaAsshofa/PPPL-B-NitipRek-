<?php

namespace App\Http\Controllers;

use App\Models\TemplateJastip;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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
    public function tampilkanFormTemplate(): View
    {
        return view('dashboard-jastip.template-setting-tambah', ['template' => null]);
    }

    // ===== UC-14 (Widda) =====
    public function validasiDataTemplate(Request $request, ?int $id_template = null): View|RedirectResponse
    {
        $template = $id_template ? $this->templateMilikSaya($id_template) : null;

        // Muat ulang halaman hasil simpan mengirim ulang form yang sama: jangan simpan dua kali.
        $token = $request->input('form_token');
        if (! $template && $token && session()->has("template_token.$token")) {
            return $this->index();
        }

        $dataValid = $request->validate([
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

        $menu = array_values($dataValid['menu']);
        $data_template = Arr::except($dataValid, ['menu', 'foto']);
        $data_template['foto'] = $request->file('foto')?->store('foto-jastip', 'public') ?? $template?->foto;

        $this->simpanTemplate($data_template, $menu, $template);

        // Edit template (di luar sequence diagram) memakai PUT, jadi diarahkan kembali ke daftar.
        if ($template) {
            return redirect()->route('template.index')->with('status', 'Template tersimpan.');
        }

        if ($token) {
            session()->put("template_token.$token", true);
        }
        session()->now('status', 'Template tersimpan.');

        return $this->index();
    }

    // ===== UC-14 (Widda) =====
    private function simpanTemplate(array $data_template, array $menu, ?TemplateJastip $template = null): bool
    {
        DB::transaction(function () use ($data_template, $menu, $template) {
            if ($template === null) {
                $id_template = TemplateJastip::create(Auth::id(), $data_template);
            } else {
                // Edit: data diperbarui, lokasi dan menu lama diganti dengan isian terbaru.
                $template->update(Arr::except($data_template, ['lokasi']));
                $template->lokasiTemplateJastip()->delete();
                $template->itemTemplateJastip()->delete();
                $template->lokasiTemplateJastip()->createMany(
                    array_map(fn ($nama) => ['nama_lokasi' => $nama], array_values($data_template['lokasi']))
                );
                $id_template = $template->id;
            }

            TemplateJastip::createMany($id_template, $menu);
        });

        return true;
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
