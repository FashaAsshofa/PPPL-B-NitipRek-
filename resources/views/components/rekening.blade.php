<div class="pay-accounts !mt-[14px]">
    @foreach ($list_metode as $metode)
        @if ($metode['jenis'] === 'transfer')
            @php [$bank, $nomor] = array_pad(explode(' - ', $metode['nomor_rekening'], 2), 2, ''); @endphp
            <div class="pay-account"><span>{{ $bank }}</span><span>{{ $nomor }}</span></div>
        @endif
    @endforeach
</div>
<form method="post" action="{{ route('jastip.bank') }}" class="mt-3 flex flex-col gap-2">
    @csrf
    <input name="nama_bank" class="field-row" placeholder="Nama Bank/e-Wallet" required>
    <input name="no_rekening" class="field-row" placeholder="Nomor rekening" inputmode="numeric" required>
    <button class="btn btn-outline">Tambahkan Bank/e-Wallet</button>
</form>
<form method="post" action="{{ route('jastip.store') }}" class="pay-actions">
    @csrf
    <button class="btn btn-primary">Lanjut</button>
</form>
