{{-- Pesan sukses dan error validasi --}}
@if (session('status') || session('ok'))
    <p class="mx-4 mb-2 rounded-[12px] bg-white p-3 text-[12px] font-semibold text-ok" role="status">{{ session('status') ?? session('ok') }}</p>
@endif
@if (session('error'))
    <p class="mx-4 mb-2 rounded-[12px] bg-white p-3 text-[12px] font-semibold text-danger" role="alert">{{ session('error') }}</p>
@endif
@if ($errors->any())
    <div class="mx-4 mb-2 rounded-[12px] bg-white p-3 text-[12px] font-semibold text-danger" role="alert">
        @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
    </div>
@endif
