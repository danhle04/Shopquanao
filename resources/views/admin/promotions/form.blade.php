@php($promotion = $promotion ?? null)
<div class="card"><div class="card-body row g-3">
    @if($errors->any())<div class="col-12 alert alert-danger mb-0">{{ $errors->first() }}</div>@endif
    <div class="col-md-6"><label class="form-label">Mã khuyến mãi</label><input class="form-control text-uppercase" name="code" maxlength="50" required value="{{ old('code', $promotion?->code) }}" placeholder="KINETIC10"></div>
    <div class="col-md-3"><label class="form-label">Loại giảm</label><select class="form-select" name="discount_type"><option value="percent" @selected(old('discount_type', $promotion?->discount_type) === 'percent')>Phần trăm</option><option value="fixed" @selected(old('discount_type', $promotion?->discount_type) === 'fixed')>Số tiền</option></select></div>
    <div class="col-md-3"><label class="form-label">Giá trị giảm</label><input class="form-control" type="number" min="0.01" step="0.01" name="discount_value" required value="{{ old('discount_value', $promotion?->discount_value) }}"></div>
    <div class="col-md-4"><label class="form-label">Đơn tối thiểu (đ)</label><input class="form-control" type="number" min="0" step="1000" name="minimum_order_amount" value="{{ old('minimum_order_amount', $promotion?->minimum_order_amount ?? 0) }}" required></div>
    <div class="col-md-4"><label class="form-label">Giảm tối đa (đ, tùy chọn)</label><input class="form-control" type="number" min="0.01" step="1000" name="maximum_discount_amount" value="{{ old('maximum_discount_amount', $promotion?->maximum_discount_amount) }}"></div>
    <div class="col-md-4"><label class="form-label">Giới hạn lượt dùng</label><input class="form-control" type="number" min="1" name="usage_limit" value="{{ old('usage_limit', $promotion?->usage_limit) }}" placeholder="Để trống là không giới hạn"></div>
    <div class="col-md-6"><label class="form-label">Bắt đầu</label><input class="form-control" type="datetime-local" name="starts_at" value="{{ old('starts_at', $promotion?->starts_at?->format('Y-m-d\TH:i')) }}"></div>
    <div class="col-md-6"><label class="form-label">Kết thúc</label><input class="form-control" type="datetime-local" name="ends_at" value="{{ old('ends_at', $promotion?->ends_at?->format('Y-m-d\TH:i')) }}"></div>
    <div class="col-12 form-check ms-2"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $promotion?->is_active ?? true))><label class="form-check-label" for="is_active">Đang áp dụng</label></div>
    <div class="col-12"><button class="btn btn-primary">Lưu mã</button> <a class="btn btn-outline-secondary" href="{{ route('admin.promotions.index') }}">Quay lại</a></div>
</div></div>
