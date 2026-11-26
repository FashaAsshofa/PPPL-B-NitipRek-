{{-- Isi form kosong "Buat Titian" / "Template Jastip". $aksi = blok tombol di bagian bawah. --}}
<form class="form-card" onsubmit="return false">
    <input type="text" class="form-title" placeholder="Tambahkan judul....">
    <div class="form-sep"></div>
    <textarea class="form-desc" placeholder="Tambahkan deskripsi...."></textarea>

    @foreach (['Tambahkan menu', 'Tambahkan lokasi', 'Tambahkan harga ongkir', 'Tambahkan batas waktu jastip', 'Tambahkan tag item'] as $label)
        <div class="form-sep"></div>
        <button type="button" class="field-row field-row--hint form-row">
            <span>{{ $label }}</span>
            @include('components.icon', ['name' => 'plus', 'class' => 'field-row__plus size-[15px]'])
        </button>
    @endforeach

    <div class="form-actions">
        <a href="{{ route('tambah-jastip.popup-galeri-foto') }}" class="btn btn-soft">
            @include('components.icon', ['name' => 'image', 'class' => 'size-[22px] text-ink'])
            Tambahkan Foto
        </a>
        {!! $aksi !!}
    </div>
</form>
