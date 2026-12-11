@extends('layouts.admin')
@section('title', 'Thêm sản phẩm')

@section('content')
<div class="d-flex align-items-center mb-4 gap-2">
    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h4 class="mb-0">Thêm sản phẩm</h4>
</div>

<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
@csrf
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
                               value="{{ old('name') }}">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Danh mục <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                            <option value="">-- Chọn --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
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
                           value="{{ old('base_price', 0) }}">
                    <div class="form-text">Giá chung cho sản phẩm. Mỗi size có thể cộng thêm phụ giá riêng.</div>
                    @error('base_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Mô tả</label>
                    <textarea name="description" rows="4"
                              class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active"
                           {{ old('is_active', '1') ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Kích hoạt sản phẩm</label>
                </div>
            </div>
        </div>

        {{-- Ảnh sản phẩm --}}
        <div class="card shadow-sm">
            <div class="card-header fw-semibold">Ảnh sản phẩm</div>
            <div class="card-body">
                <input type="file" name="images[]" id="imageInput" class="form-control" multiple accept="image/*">
                <div class="form-text">Tối đa 10 ảnh, mỗi ảnh ≤ 5MB (JPEG / PNG / WebP)</div>
                <div id="imagePreview" class="d-flex flex-wrap gap-2 mt-2"></div>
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
                <table class="table table-sm align-middle mb-0" id="sizeTable">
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
                        {{-- rows added by JS --}}
                    </tbody>
                </table>
                <div id="noSizeMsg" class="text-center text-muted py-3" style="font-size:0.85rem">
                    Chưa có size nào. Nhấn "+ Thêm size" để thêm.
                </div>
            </div>
        </div>
    </div>

</div>

<div class="mt-4">
    <button type="submit" class="btn btn-primary px-4">
        <i class="bi bi-save me-1"></i>Lưu sản phẩm
    </button>
</div>
</form>
@endsection

@push('scripts')
<script>
let sizeIndex = 0;

function updateNoSizeMsg() {
    const rows = document.querySelectorAll('#sizeBody tr');
    document.getElementById('noSizeMsg').style.display = rows.length === 0 ? 'block' : 'none';
}

function addSizeRow(name = '', extra = 0, qty = 0, active = true) {
    const i = sizeIndex++;
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td><input type="text" name="sizes[${i}][name]" class="form-control form-control-sm" value="${name}" placeholder="S, M, L..." required></td>
        <td><input type="number" name="sizes[${i}][extra_price]" class="form-control form-control-sm" value="${extra}" min="0" step="1000"></td>
        <td><input type="number" name="sizes[${i}][stock_quantity]" class="form-control form-control-sm" value="${qty}" min="0"></td>
        <td class="text-center">
            <input type="hidden" name="sizes[${i}][is_active]" value="0">
            <input type="checkbox" name="sizes[${i}][is_active]" value="1" class="form-check-input" ${active ? 'checked' : ''}>
        </td>
        <td>
            <button type="button" class="btn btn-outline-danger btn-sm px-1 py-0 removeSizeBtn"><i class="bi bi-trash"></i></button>
        </td>`;
    document.getElementById('sizeBody').appendChild(tr);
    tr.querySelector('.removeSizeBtn').addEventListener('click', () => { tr.remove(); updateNoSizeMsg(); });
    updateNoSizeMsg();
}

document.getElementById('addSizeBtn').addEventListener('click', () => addSizeRow());

// Preview ảnh
document.getElementById('imageInput').addEventListener('change', function () {
    const preview = document.getElementById('imagePreview');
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
