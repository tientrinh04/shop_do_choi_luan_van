@extends('admin.layout')

@section('title', 'Chỉnh sửa sản phẩm')

@section('content')
<h2><i class="bi bi-pencil-square"></i> Chỉnh sửa sản phẩm</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<form action="{{ route('admin.products.update', $product->SP_MA) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="row">
        <!-- Tên sản phẩm -->
        <div class="col-md-6 mb-3">
            <label for="SP_TEN" class="form-label">Tên sản phẩm</label>
            <input type="text" class="form-control" id="SP_TEN" name="SP_TEN" value="{{ old('SP_TEN', $product->SP_TEN) }}" required>
        </div>

        <!-- Giá -->
        <div class="col-md-6 mb-3">
            <label for="SP_GIA" class="form-label">Giá (VNĐ)</label>
            @php
                $latestPrice = $product->giaSanPham()->orderBy('TD_NGAY', 'desc')->first();
                $currentPrice = $latestPrice ? $latestPrice->GSP_DG : 0;
            @endphp
            <input type="number" class="form-control" id="SP_GIA" name="SP_GIA" min="0" value="{{ old('SP_GIA', $currentPrice) }}" required>
        </div>

        <!-- Số lượng tồn -->
        <div class="col-md-6 mb-3">
            <label for="SP_SOLUONGTON" class="form-label">Số lượng tồn</label>
            <input type="number" class="form-control" id="SP_SOLUONGTON" name="SP_SOLUONGTON" min="0" value="{{ old('SP_SOLUONGTON', $product->SP_SOLUONGTON) }}" required>
        </div>

        <!-- Loại sản phẩm -->
        <div class="col-md-6 mb-3">
            <label for="LSP_MA" class="form-label">Loại sản phẩm</label>
            <select name="LSP_MA" class="form-select" required>
                @foreach($loaiSP as $loai)
                    <option value="{{ $loai->LSP_MA }}"
                        @if(old('LSP_MA', $product->LSP_MA) == $loai->LSP_MA) selected @endif>
                        {{ $loai->LSP_TEN }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Nhà sản xuất -->
        <div class="col-md-6 mb-3">
            <label for="NSX_MA" class="form-label">Nhà sản xuất</label>
            <select name="NSX_MA" class="form-select">
                @foreach($nhaSX as $nsx)
                    <option value="{{ $nsx->NSX_MA }}"
                        @if(old('NSX_MA', $product->NSX_MA) == $nsx->NSX_MA) selected @endif>
                        {{ $nsx->NSX_TEN }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Giới tính -->
        <div class="col-md-6 mb-3">
            <label for="SP_GIOITINH" class="form-label">Giới tính</label>
            <select name="SP_GIOITINH" class="form-select">
                <option value="Cả hai" @if(old('SP_GIOITINH', $product->SP_GIOITINH) == 'Cả hai') selected @endif>Cả hai</option>
                <option value="Bé trai" @if(old('SP_GIOITINH', $product->SP_GIOITINH) == 'Bé trai') selected @endif>Bé trai</option>
                <option value="Bé gái" @if(old('SP_GIOITINH', $product->SP_GIOITINH) == 'Bé gái') selected @endif>Bé gái</option>
            </select>
        </div>

        <!-- Độ tuổi / Giai đoạn phát triển -->
        <div class="col-md-6 mb-3">
            <label for="GDPT_MA" class="form-label">Độ tuổi / Giai đoạn phát triển</label>
            <select name="GDPT_MA" class="form-select">
                <option value="">-- Chọn độ tuổi --</option>
                @foreach($giaiDoanPhatTrien ?? [] as $gdpt)
                    <option value="{{ $gdpt->GDPT_MA }}"
                        @if(old('GDPT_MA', $product->GDPT_MA) == $gdpt->GDPT_MA) selected @endif>
                        {{ $gdpt->GDPT_TEN }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Hình ảnh sản phẩm hiện tại & Thêm hình mới -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Hình ảnh hiện tại</label>
            <div class="d-flex flex-wrap gap-2 mb-3">
                @if(isset($product->hinhAnh) && $product->hinhAnh->count() > 0)
                    @foreach($product->hinhAnh as $img)
                        <div class="border p-2 rounded bg-light text-center" style="width: 110px;">
                            <img src="{{ asset($img->HA_DUONGDAN) }}" width="80" height="80" class="rounded d-block mx-auto mb-1" style="object-fit: cover;" alt="Ảnh SP" onerror="this.src='https://via.placeholder.com/80?text=Loi+Anh'">
                            @if(!empty($img->HA_GOC))
                                <small class="text-muted d-block">{{ $img->HA_GOC }}</small>
                            @endif
                        </div>
                    @endforeach
                @else
                    <span class="text-muted">Không có hình ảnh</span>
                @endif
            </div>

            <label class="form-label">Thêm hình ảnh mới</label>
            <input type="file" id="SP_HINHANH_PICKER" class="form-control" accept="image/*" multiple>
            <input type="file" name="SP_HINHANH[]" id="SP_HINHANH_REAL" class="d-none" accept="image/*" multiple>
            <div id="imagePreviewContainer" class="d-flex flex-wrap gap-3 mt-2"></div>
        </div>

        <!-- Mô tả -->
        <div class="col-md-12 mb-3">
            <label class="form-label">Mô tả</label>
            <textarea name="SP_MOTA" class="form-control" rows="3">{{ old('SP_MOTA', $product->SP_MOTA) }}</textarea>
        </div>
    </div>

    <button type="submit" class="btn btn-success">Cập nhật</button>
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Quay lại</a>
</form>

<script>
const editPickerInput = document.getElementById('SP_HINHANH_PICKER');
const editRealInput = document.getElementById('SP_HINHANH_REAL');
const editPreviewContainer = document.getElementById('imagePreviewContainer');
const editGocMacDinh = ['Trước', 'Sau', 'Trái', 'Phải'];

let editSelectedItems = [];

function syncEditFilesToInput() {
    const dt = new DataTransfer();
    editSelectedItems.forEach(item => dt.items.add(item.file));
    editRealInput.files = dt.files;
}

function renderEditPreviews() {
    editPreviewContainer.innerHTML = '';

    editSelectedItems.forEach((item, idx) => {
        const wrapper = document.createElement('div');
        wrapper.className = 'position-relative text-center border rounded p-2';
        wrapper.style.width = '130px';

        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.className = 'btn btn-sm btn-danger position-absolute top-0 end-0 py-0 px-1';
        removeBtn.textContent = '×';
        removeBtn.title = 'Xóa ảnh này';
        removeBtn.onclick = () => {
            URL.revokeObjectURL(item.previewUrl);
            editSelectedItems.splice(idx, 1);
            syncEditFilesToInput();
            renderEditPreviews();
        };

        const img = document.createElement('img');
        img.src = item.previewUrl;
        img.alt = item.file.name;
        img.style.width = '100px';
        img.style.height = '100px';
        img.style.objectFit = 'contain';
        img.className = 'd-block mx-auto mb-1';

        const select = document.createElement('select');
        select.name = 'GOC_ANH[]';
        select.className = 'form-select form-select-sm';

        ['Trước', 'Sau', 'Trái', 'Phải'].forEach(goc => {
            const option = document.createElement('option');
            option.value = goc;
            option.textContent = goc;
            if (item.goc === goc) {
                option.selected = true;
            }
            select.appendChild(option);
        });

        select.addEventListener('change', (e) => {
            item.goc = e.target.value;
        });

        wrapper.appendChild(removeBtn);
        wrapper.appendChild(img);
        wrapper.appendChild(select);
        editPreviewContainer.appendChild(wrapper);
    });
}

editPickerInput.addEventListener('change', (event) => {
    Array.from(event.target.files).forEach((file) => {
        const nextIndex = editSelectedItems.length;
        editSelectedItems.push({
            file: file,
            previewUrl: URL.createObjectURL(file),
            goc: editGocMacDinh[nextIndex] ?? 'Trước'
        });
    });

    editPickerInput.value = '';
    syncEditFilesToInput();
    renderEditPreviews();
});
</script>
@endsection