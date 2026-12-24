{{-- Chip tag dan tombol "Tambahkan Foto" sesuai Figma. $tag = tag yang sedang terpilih. --}}
@php
    $pilihan = ['Makanan', 'Minuman', 'Jajanan'];
    if ($tag && ! in_array(strtolower($tag), array_map('strtolower', $pilihan))) {
        $pilihan[] = $tag;
    }
@endphp
<fieldset class="form-tags" aria-label="Tag item">
    @foreach ($pilihan as $nama)
        <label class="form-chip">
            <input type="radio" name="tag" value="{{ $nama }}" class="sr-only" @checked(strcasecmp((string) $tag, $nama) === 0)>
            <span>{{ $nama }}</span>
        </label>
    @endforeach
</fieldset>
<label class="btn btn-soft mt-[15px] cursor-pointer">
    @include('components.icon', ['name' => 'image', 'class' => 'size-[22px] text-ink'])
    <span data-nama-foto>Tambahkan Foto</span>
    <input name="foto" type="file" accept="image/*" class="sr-only">
</label>
