@extends('layouts.admin')
@section('title', 'Mã khuyến mãi')
@section('page_title', 'Mã khuyến mãi')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <p class="text-muted mb-0">Tạo và quản lý mã giảm giá dành cho khách hàng.</p>
    <a href="{{ route('admin.promotions.create') }}" class="btn btn-primary">Tạo mã</a>
</div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
<thead><tr><th>Mã</th><th>Mức giảm</th><th>Đơn tối thiểu</th><th>Lượt dùng</th><th>Thời hạn</th><th>Trạng thái</th><th></th></tr></thead><tbody>
@forelse($promotions as $promotion)
<tr>
    <td class="fw-bold">{{ $promotion->code }}</td>
    <td>{{ $promotion->discount_type === 'percent' ? rtrim(rtrim(number_format($promotion->discount_value, 2), '0'), '.') . '%' : number_format($promotion->discount_value, 0, ',', '.') . 'đ' }}</td>
    <td>{{ number_format($promotion->minimum_order_amount, 0, ',', '.') }}đ</td>
    <td>{{ $promotion->used_count }} / {{ $promotion->usage_limit ?? '∞' }}</td>
    <td>{{ $promotion->starts_at?->format('d/m/Y') ?? 'Ngay' }} – {{ $promotion->ends_at?->format('d/m/Y') ?? 'Không hạn' }}</td>
    <td><span class="badge {{ $promotion->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $promotion->is_active ? 'Đang bật' : 'Đã tắt' }}</span></td>
    <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.promotions.edit', $promotion) }}">Sửa</a>
        <form class="d-inline" method="POST" action="{{ route('admin.promotions.destroy', $promotion) }}" onsubmit="return confirm('Xóa mã này?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Xóa</button></form>
    </td>
</tr>
@empty<tr><td colspan="7" class="text-center text-muted py-4">Chưa có mã khuyến mãi.</td></tr>@endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $promotions->links('pagination::bootstrap-5') }}</div>
@endsection
