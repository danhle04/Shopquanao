@extends('layouts.admin')
@section('title', 'Sửa sản phẩm')

@section('content')
<div class="d-flex align-items-center mb-4 gap-2">
    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h4 class="mb-0">Sửa sản phẩm</h4>
</div>

<form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
@csrf @method('PUT')
<div class="row g-4">

    {{-- Cột trái: thông tin sản phẩm --}}
    <div class="col-lg-7">
        <div class="card shadow-sm mb-4">
            <div class="card-header fw-semibold">Thông tin sản phẩm</div>
            <div class="card-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Tên sản phẩm <span class="text-danger">*</span></label>
                        <input type="text" name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $product->name) }}">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Danh mục <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                            <option value="">-- Chọn --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Giá gốc (₫) <span class="text-danger">*</span></label>
                    <input type="number" name="base_price" min="0" step="1000"
                           class="form-control @error('base_price') is-invalid @enderror"
                           value="{{ old('base_price', $product->base_price) }}">
                    <div class="form-text">Giá chung. Mỗi size có thể cộng thêm phụ giá riêng.</div>
                    @error('base_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Mô tả</label>
                    <textarea name="description" rows="4" class="form-control">{{ old('description', $product->description) }}</textarea>
                </div>

                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active"
                           {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Kích hoạt sản phẩm</label>
                </div>
            </div>
        </div>

        {{-- Ảnh hiện tại --}}
        @if($product->images->count())
        <div class="card shadow-sm mb-4">
            <div class="card-header fw-semibold">Ảnh hiện tại</div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2">
                    @foreach($product->images as $img)
                    <div class="position-relative">
                        <img src="{{ $img->image_url }}"
                             style="width:90px;height:90px;object-fit:cover;border-radius:6px;border:1px solid #dee2e6">
                        <div class="position-absolute top-0 end-0 m-1">
                            <input type="checkbox" name="delete_images[]" value="{{ $img->id }}"
                                   class="form-check-input bg-danger border-danger"
                                   title="Tích để xóa ảnh này" style="width:18px;height:18px;cursor:pointer">
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="form-text text-danger mt-2">
                    <i class="bi bi-info-circle me-1"></i>Tích vào ô góc phải ảnh để xóa khi lưu.
                </div>
            </div>
        </div>
        @endif

        {{-- Upload ảnh mới --}}
        <div class="card shadow-sm">
            <div class="card-header fw-semibold">Thêm ảnh mới</div>
            <div class="card-body">
                <input type="file" name="new_images[]" id="newImageInput" class="form-control" multiple accept="image/*">
                <div class="form-text">Tối đa 10 ảnh, mỗi ảnh ≤ 5MB</div>
                <div id="newImagePreview" class="d-flex flex-wrap gap-2 mt-2"></div>
            </div>
        </div>
    </div>

    {{-- Cột phải: quản lý size --}}
    <div class="col-lg-5">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Size & Số lượng</span>
                <button type="button" class="btn btn-sm btn-primary" id="addSizeBtn">
                    <i class="bi bi-plus-lg me-1"></i>Thêm size
                </button>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width:80px">Size</th>
                            <th style="width:90px">Phụ giá (₫)</th>
                            <th style="width:80px">SL</th>
                            <th style="width:50px">Hiện</th>
                            <th style="width:36px"></th>
                        </tr>
                    </thead>
                    <tbody id="sizeBody">

                        {{-- Sizes đã có → cho phép sửa hoặc xóa --}}
                        @foreach($product->sizes as $size)
                        <tr class="existing-size-row" data-id="{{ $size->id }}">
                            <td>
                                <input type="hidden" name="existing_sizes[{{ $loop->index }}][id]" value="{{ $size->id }}">
                                <input type="text" name="existing_sizes[{{ $loop->index }}][name]"
                                       class="form-control form-control-sm"
                                       value="{{ old("existing_sizes.{$loop->index}.name", $size->name) }}" required>
                            </td>
                            <td>
                                <input type="number" name="existing_sizes[{{ $loop->index }}][extra_price]"
                                       class="form-control form-control-sm" min="0" step="1000"
                                       value="{{ old("existing_sizes.{$loop->index}.extra_price", $size->extra_price) }}">
                            </td>
                            <td>
                                <input type="number" name="existing_sizes[{{ $loop->index }}][stock_quantity]"
                                       class="form-control form-control-sm" min="0"
                                       value="{{ old("existing_sizes.{$loop->index}.stock_quantity", $size->stock_quantity) }}">
                            </td>
                            <td class="text-center">
                                <input type="hidden" name="existing_sizes[{{ $loop->index }}][is_active]" value="0">
                                <input type="checkbox" name="existing_sizes[{{ $loop->index }}][is_active]" value="1"
                                       class="form-check-input"
                                       {{ old("existing_sizes.{$loop->index}.is_active", $size->is_active) ? 'checked' : '' }}>
                            </td>
                            <td>
                                <button type="button" class="btn btn-outline-danger btn-sm px-1 py-0 deleteExistingSize"
                                        data-id="{{ $size->id }}" title="Xóa size này">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach

                    </tbody>
                </table>
                <div id="noSizeMsg" class="text-center text-muted py-3"
                     style="font-size:0.85rem; {{ $product->sizes->count() > 0 ? 'display:none' : '' }}">
                    Chưa có size nào. Nhấn "+ Thêm size" để thêm.
                </div>
            </div>
        </div>
        {{-- Hidden inputs cho sizes bị xóa --}}
        <div id="deleteSizeInputs"></div>
    </div>

</div>

<div class="mt-4">
    <button type="submit" class="btn btn-primary px-4">
        <i class="bi bi-save me-1"></i>Cập nhật
    </button>
</div>
</form>
@endsection

@push('scripts')
<script>
let newSizeIndex = 0;

function updateNoSizeMsg() {
    const rows = document.querySelectorAll('#sizeBody tr');
    document.getElementById('noSizeMsg').style.display = rows.length === 0 ? 'block' : 'none';
}

// Thêm size mới (chưa có trong DB)
function addNewSizeRow() {
    const i = newSizeIndex++;
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td><input type="text" name="sizes[${i}][name]" class="form-control form-control-sm" placeholder="S, M, L..." required></td>
        <td><input type="number" name="sizes[${i}][extra_price]" class="form-control form-control-sm" value="0" min="0" step="1000"></td>
        <td><input type="number" name="sizes[${i}][stock_quantity]" class="form-control form-control-sm" value="0" min="0"></td>
        <td class="text-center">
            <input type="hidden" name="sizes[${i}][is_active]" value="0">
            <input type="checkbox" name="sizes[${i}][is_active]" value="1" class="form-check-input" checked>
        </td>
        <td>
            <button type="button" class="btn btn-outline-danger btn-sm px-1 py-0 removeNewSize">
                <i class="bi bi-trash"></i>
            </button>
        </td>`;
    document.getElementById('sizeBody').appendChild(tr);
    tr.querySelector('.removeNewSize').addEventListener('click', () => { tr.remove(); updateNoSizeMsg(); });
    updateNoSizeMsg();
}

document.getElementById('addSizeBtn').addEventListener('click', addNewSizeRow);

// Xóa size đã có trong DB
document.querySelectorAll('.deleteExistingSize').forEach(btn => {
    btn.addEventListener('click', function () {
        const sizeId = this.dataset.id;
        const tr = this.closest('tr');

        // Thêm hidden input để gửi id cần xóa lên server
        const hidden = document.createElement('input');
        hidden.type = 'hidden';
        hidden.name = 'delete_sizes[]';
        hidden.value = sizeId;
        document.getElementById('deleteSizeInputs').appendChild(hidden);

        tr.remove();
        updateNoSizeMsg();
    });
});

// Preview ảnh mới
document.getElementById('newImageInput').addEventListener('change', function () {
    const preview = document.getElementById('newImagePreview');
    preview.innerHTML = '';
    [...this.files].forEach(file => {
        const reader = new FileReader();
        reader.onload = e => {
            const img = document.createElement('img');
            img.src = e.target.result;
            img.style = 'width:80px;height:80px;object-fit:cover;border-radius:6px;border:1px solid #dee2e6';
            preview.appendChild(img);
        };
        reader.readAsDataURL(file);
    });
});

updateNoSizeMsg();
</script>
@endpush
