@extends('layouts.admin')
@section('title', 'Sản phẩm')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-box-seam me-2"></i>Sản phẩm</h4>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Thêm sản phẩm
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th>Danh mục</th>
                    <th>Giá gốc</th>
                    <th>Size / SL</th>
                    <th>Trạng thái</th>
                    <th class="text-end">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td style="width:70px">
                        @if($product->images->first())
                            <img src="{{ $product->images->first()->image_url }}"
                                 class="rounded" style="width:56px;height:56px;object-fit:cover">
                        @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                 style="width:56px;height:56px">
                                <i class="bi bi-image text-muted"></i>
                            </div>
                        @endif
                    </td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name ?? '—' }}</td>
                    <td>{{ number_format($product->base_price, 0, ',', '.') }}₫</td>
                    <td>
                        @if($product->sizes->count())
                            @foreach($product->sizes->take(3) as $size)
                                <span class="badge bg-light text-dark border me-1">
                                    {{ $size->name }}
                                    <span class="text-muted">({{ $size->stock_quantity }})</span>
                                </span>
                            @endforeach
                            @if($product->sizes->count() > 3)
                                <span class="text-muted" style="font-size:0.8rem">+{{ $product->sizes->count() - 3 }} size</span>
                            @endif
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td>
                        @if($product->is_active)
                            <span class="badge bg-success">Hoạt động</span>
                        @else
                            <span class="badge bg-secondary">Ẩn</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                              class="d-inline" onsubmit="return confirm('Xóa sản phẩm này?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4 text-muted">Chưa có sản phẩm nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $products->links('pagination::bootstrap-5') }}</div>
<!-- <div class="mt-3">{{ $products->links() }}</div> -->
@endsection
