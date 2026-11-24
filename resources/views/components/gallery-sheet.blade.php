{{-- Isi popup galeri "Terbaru": sel pertama = kamera, sisanya foto. $fotos = daftar nama file di public/images --}}
<div class="overlay">
    <div class="sheet !pt-5 !pb-5">
        <div class="gallery-head">
            @include('components.icon', ['name' => 'chevron-down', 'class' => 'size-[17px]'])
            <span>Terbaru</span>
        </div>
        <div class="gallery-grid">
            <button type="button" class="gallery-cell gallery-cell--camera" aria-label="Ambil foto">
                @include('components.icon', ['name' => 'camera', 'class' => 'size-8'])
            </button>
            @foreach ($fotos as $foto)
                <img src="{{ asset('images/'.$foto) }}" alt="" class="gallery-cell">
            @endforeach
        </div>
    </div>
</div>
