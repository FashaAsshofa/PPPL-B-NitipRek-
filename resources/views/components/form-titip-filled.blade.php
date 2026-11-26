{{-- Form "Buat Titian" yang sudah terisi (langkah 1.3.1). $foto = nama file di public/images (opsional). --}}
<form class="form-card" onsubmit="return false">
    <h2 class="form-title form-title--filled">Keliling Keputih</h2>
    <div class="form-sep"></div>
    <p class="form-desc form-desc--filled">Keliling keputih sambil beli makan</p>
    <div class="form-sep !mt-0"></div>

    <div class="form-row"><div class="field-row form-row--filled"><span>Mie Ayam Malaka</span><span>Rp. 15.000</span></div></div>
    <div class="form-row"><div class="field-row form-row--filled"><span>Es Teh Maniez</span><span>Rp. 5.000</span></div></div>

    <div class="form-sep"></div>
    <div class="form-row"><div class="field-row form-row--filled"><span>Harga ongkir</span><span>Rp. 2.000</span></div></div>

    <div class="form-sep"></div>
    <div class="form-row">
        <div class="field-row form-row--filled">
            <span>Jastip dibuka sampai</span>
            <span>@include('components.icon', ['name' => 'clock', 'class' => 'size-[17px]'])19.00</span>
        </div>
    </div>

    <div class="form-tags">
        @foreach (['Makanan', 'Minuman', 'Jajanan'] as $tag)
            <span class="chip">{{ $tag }}</span>
        @endforeach
    </div>

    @isset($foto)
        <img src="{{ asset('images/'.$foto) }}" alt="Foto jastip" class="form-photo">
    @endisset

    <div class="form-actions">
        <a href="{{ route('tambah-jastip.popup-galeri-foto') }}" class="btn btn-soft">
            @include('components.icon', ['name' => 'image', 'class' => 'size-[22px] text-ink'])
            Tambahkan Foto
        </a>
        <a href="{{ route('tambah-jastip.popup-template') }}" class="btn btn-outline">Template Jastip</a>
        <a href="{{ route('tambah-titip-2') }}" class="btn btn-primary">Lanjut</a>
    </div>
</form>
