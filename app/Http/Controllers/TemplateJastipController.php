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
        return view('dashboard-jastip.template-setting-tambah');
    }

    // ===== UC-14 (Widda) =====
    public function validasiDataTemplate(Request $request): RedirectResponse
    {
        $dataValid = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'lokasi' => ['required'],
            'lokasi.*' => ['string', 'max:255'],
            'ongkir' => ['required', 'numeric', 'min:0'],
            'foto' => ['nullable', 'string', 'max:255'],
            'batas_waktu' => ['nullable', 'date_format:H:i'],
            'tag' => ['nullable', 'string', 'max:255'],
            'menu' => ['required', 'array', 'min:1'],
            'menu.*.nama_produk' => ['required', 'string', 'max:255'],
            'menu.*.harga' => ['required', 'numeric', 'min:0'],
        ]);

        $menu = $dataValid['menu'];
        $data_template = Arr::except($dataValid, ['menu']);
        $data_template['lokasi'] = Arr::wrap($data_template['lokasi']);

        $this->simpanTemplate($data_template, $menu);

        return redirect()->route('template.index')->with('ok', 'Template tersimpan.');
    }

    // ===== UC-14 (Widda) =====
    public function simpanTemplate(array $data_template, array $menu): bool
    {
        DB::transaction(function () use ($data_template, $menu) {
            $template = TemplateJastip::create([
                'user_id' => Auth::id(),
                'judul' => $data_template['judul'],
                'deskripsi' => $data_template['deskripsi'] ?? null,
                'ongkir' => $data_template['ongkir'],
                'foto' => $data_template['foto'] ?? null,
                'batas_waktu' => $data_template['batas_waktu'] ?? null,
                'tag' => $data_template['tag'] ?? null,
            ]);

            $template->lokasiTemplateJastip()->createMany(
                array_map(fn ($nama) => ['nama_lokasi' => $nama], $data_template['lokasi'])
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
}