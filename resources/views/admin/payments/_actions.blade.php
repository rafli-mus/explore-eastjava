{{-- Tombol verifikasi / tolak pembayaran. Dipakai di daftar pembayaran & detail pesanan. --}}
<div class="flex flex-wrap items-start justify-end gap-2">
    <form method="POST" action="{{ route('admin.payments.verify', $payment) }}" data-confirm="Verifikasi pembayaran @rupiah($payment->amount) ini?">
        @csrf @method('PATCH')
        <button class="btn btn-primary btn-sm">Verifikasi</button>
    </form>

    <button type="button" data-toggle="#reject-{{ $payment->id }}" class="btn btn-secondary btn-sm">Tolak</button>

    <div id="reject-{{ $payment->id }}" class="{{ $errors->has('admin_note') && old('payment_id') == $payment->id ? '' : 'hidden' }} w-full min-w-64">
    <form method="POST" action="{{ route('admin.payments.reject', $payment) }}" class="flex gap-2">
        @csrf @method('PATCH')
        <input type="hidden" name="payment_id" value="{{ $payment->id }}">
        <input type="text" name="admin_note" placeholder="Alasan penolakan" maxlength="255" class="input py-1.5 text-xs" required>
        <button class="btn btn-danger btn-sm">Kirim</button>
    </form>
    </div>
    @if ($errors->has('admin_note') && old('payment_id') == $payment->id)
        <p class="error-text w-full text-right text-xs">{{ $errors->first('admin_note') }}</p>
    @endif
</div>
