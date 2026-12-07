@extends('layouts.app')
@section('title', 'Buat Pesanan')

@section('content')
<h3 class="mb-3">Buat Pesanan</h3>
<form method="POST" action="{{ route('orders.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm"><div class="card-body">

                <div class="mb-3">
                    <label class="form-label">Layanan</label>
                    <select name="service_id" id="service" class="form-select @error('service_id') is-invalid @enderror" required>
                        <option value="">-- pilih layanan --</option>
                        @foreach ($services as $s)
                            <option value="{{ $s->id }}" data-price="{{ $s->price }}" data-unit="{{ $s->unit }}"
                                    data-days="{{ $s->estimated_days }}" @selected($selected == $s->id)>
                                {{ $s->name }} (Rp {{ number_format($s->price, 0, ',', '.') }}/{{ $s->unit }})
                            </option>
                        @endforeach
                    </select>
                    @error('service_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah / berat (<span id="unitLabel">kg</span>)</label>
                    <input type="number" step="0.5" min="0.5" name="quantity" id="qty"
                           value="{{ old('quantity', 1) }}" class="form-control @error('quantity') is-invalid @enderror" required>
                    @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label d-block">Metode</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="delivery_method" value="antar_sendiri" id="m1"
                               @checked(old('delivery_method', 'antar_sendiri') === 'antar_sendiri')>
                        <label class="form-check-label" for="m1">Antar sendiri ke gerai</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="delivery_method" value="dijemput" id="m2"
                               @checked(old('delivery_method') === 'dijemput')>
                        <label class="form-check-label" for="m2">Dijemput kurir</label>
                    </div>
                </div>

                <div class="mb-3" id="addressBox" style="display:none">
                    <label class="form-label">Alamat penjemputan</label>
                    <textarea name="pickup_address" rows="2" class="form-control @error('pickup_address') is-invalid @enderror">{{ old('pickup_address', auth()->user()->address) }}</textarea>
                    @error('pickup_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Kode promo (opsional)</label>
                    <div class="input-group">
                        <input type="text" name="promo_code" id="promo" value="{{ old('promo_code') }}"
                               class="form-control @error('promo_code') is-invalid @enderror">
                        <button type="button" class="btn btn-outline-primary" id="applyPromo">Terapkan</button>
                        @error('promo_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-text" id="promoMsg"></div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Catatan</label>
                    <textarea name="notes" rows="2" class="form-control" placeholder="Contoh: pisahkan pakaian putih">{{ old('notes') }}</textarea>
                </div>

                <div class="mb-0">
                    <label class="form-label">Foto kondisi pakaian (opsional, maks. 5 foto)</label>
                    <input type="file" name="photos[]" multiple accept="image/*"
                           class="form-control @error('photos.*') is-invalid @enderror">
                    @error('photos.*') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

            </div></div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm"><div class="card-body">
                <h5 class="mb-3">Ringkasan Biaya</h5>
                <dl class="row mb-0">
                    <dt class="col-6 fw-normal text-muted">Tarif</dt><dd class="col-6 text-end" id="sTarif">-</dd>
                    <dt class="col-6 fw-normal text-muted">Jumlah</dt><dd class="col-6 text-end" id="sQty">-</dd>
                    <dt class="col-6 fw-normal text-muted">Subtotal</dt><dd class="col-6 text-end" id="sSub">Rp 0</dd>
                    <dt class="col-6 fw-normal text-muted">Diskon</dt><dd class="col-6 text-end" id="sDisc">- Rp 0</dd>
                    <dt class="col-6 border-top pt-2">Total</dt><dd class="col-6 text-end border-top pt-2 fw-bold fs-5" id="sTotal">Rp 0</dd>
                </dl>
                <p class="small text-muted mt-2" id="sDays"></p>
                <button class="btn btn-primary w-100">Proses Pesanan</button>
            </div></div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
const rupiah = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');
const el = id => document.getElementById(id);
let discount = 0;

function recalc() {
    const opt = el('service').selectedOptions[0];
    const price = parseFloat(opt?.dataset.price || 0);
    const qty = parseFloat(el('qty').value || 0);
    const sub = price * qty;
    const total = Math.max(sub - discount, 0);

    el('unitLabel').textContent = opt?.dataset.unit || 'kg';
    el('sTarif').textContent = price ? rupiah(price) + ' / ' + opt.dataset.unit : '-';
    el('sQty').textContent = qty ? qty + ' ' + (opt.dataset.unit || '') : '-';
    el('sSub').textContent = rupiah(sub);
    el('sDisc').textContent = '- ' + rupiah(discount);
    el('sTotal').textContent = rupiah(total);
    el('sDays').textContent = opt?.dataset.days ? 'Estimasi selesai: ' + opt.dataset.days + ' hari' : '';
}

function toggleAddress() {
    el('addressBox').style.display =
        document.querySelector('input[name=delivery_method]:checked').value === 'dijemput' ? 'block' : 'none';
}

el('applyPromo').addEventListener('click', async () => {
    const opt = el('service').selectedOptions[0];
    const subtotal = parseFloat(opt?.dataset.price || 0) * parseFloat(el('qty').value || 0);
    const res = await fetch('{{ route('promo.check') }}', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'Accept': 'application/json',
                  'X-CSRF-TOKEN': '{{ csrf_token() }}'},
        body: JSON.stringify({code: el('promo').value, subtotal})
    });
    const data = await res.json();
    discount = data.valid ? data.discount : 0;
    el('promoMsg').textContent = data.message || '';
    el('promoMsg').className = 'form-text ' + (data.valid ? 'text-success' : 'text-danger');
    recalc();
});

['service', 'qty'].forEach(id => el(id).addEventListener('input', () => { discount = 0; el('promoMsg').textContent = ''; recalc(); }));
document.querySelectorAll('input[name=delivery_method]').forEach(r => r.addEventListener('change', toggleAddress));
recalc(); toggleAddress();
</script>
@endpush 