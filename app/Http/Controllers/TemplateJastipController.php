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
        $daftarTemplate = Auth::user()->templateJastip()
            ->with(['lokasiTemplateJastip', 'itemTemplateJastip'])
            ->latest()
            ->get();

        return view('dashboard-jastip.template-setting', ['daftarTemplate' => $daftarTemplate]);
    }

    // ===== UC-14 (Widda) =====
    public function tampilkanFormTemplate(): View
    {
        return view('dashboard-jastip.template-setting-tambah', ['template' => null]);
    }

    // ===== UC-14 (Widda) =====
    public function validasiDataTemplate(Request $request, ?int $id_template = null): RedirectResponse
    {
        $template = $id_template ? $this->templateMilikSaya($id_template) : null;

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

        return redirect()->route('template.index')->with('status', 'Template tersimpan.');
    }

    // ===== UC-14 (Widda) =====
    private function simpanTemplate(array $data_template, array $menu, ?TemplateJastip $template = null): bool
    {
        DB::transaction(function () use ($data_template, $menu, $template) {
            $template ??= new TemplateJastip(['user_id' => Auth::id()]);

            $template->fill([
                'judul' => $data_template['judul'],
                'deskripsi' => $data_template['deskripsi'] ?? null,
                'ongkir' => $data_template['ongkir'],
                'foto' => $data_template['foto'] ?? null,
                'batas_waktu' => $data_template['batas_waktu'] ?? null,
                'tag' => $data_template['tag'] ?? null,
            ])->save();

            // Saat edit, lokasi dan menu lama diganti dengan isian terbaru.
            $template->lokasiTemplateJastip()->delete();
            $template->itemTemplateJastip()->delete();

            $template->lokasiTemplateJastip()->createMany(
                array_map(fn ($nama) => ['nama_lokasi' => $nama], array_values($data_template['lokasi']))
            );

            $template->itemTemplateJastip()->createMany(
                array_map(fn ($item) => [
                    'nama_item' => $item['nama_produk'],
                    'harga' => $item['harga'],
                ], $menu)
            );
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
