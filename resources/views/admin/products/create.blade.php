@extends('admin.layout')

@section('title', 'Thêm sản phẩm')

@section('content')
<h2 class="mb-3">Thêm sản phẩm mới</h2>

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

<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="row g-3">
    @csrf

    {{-- Mã sản phẩm --}}
    <div class="col-md-4">
        <label class="form-label">Mã sản phẩm</label>
        <input type="text" name="SP_MA" class="form-control" value="{{ old('SP_MA', $maSP ?? '') }}" maxlength="5" required>
    </div>

    {{-- Tên sản phẩm --}}
    <div class="col-md-4">
        <label class="form-label">Tên sản phẩm</label>
        <input type="text" name="SP_TEN" class="form-control" value="{{ old('SP_TEN') }}" maxlength="100" required>
    </div>

    {{-- Loại sản phẩm --}}
    <div class="col-md-4">
        <label class="form-label">Loại sản phẩm</label>
        <select name="LSP_MA" class="form-select" required>
            <option value="">-- Chọn loại --</option>
            @foreach($loaiSP as $loai)
                <option value="{{ $loai->LSP_MA }}" {{ old('LSP_MA') == $loai->LSP_MA ? 'selected' : '' }}>
                    {{ $loai->LSP_TEN }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Nhà sản xuất --}}
    <div class="col-md-4">
        <label class="form-label">Nhà sản xuất</label>
        <select name="NSX_MA" class="form-select" required>
            <option value="">-- Chọn nhà sản xuất --</option>
            @foreach($nhaSX as $nsx)
                <option value="{{ $nsx->NSX_MA }}" {{ old('NSX_MA') == $nsx->NSX_MA ? 'selected' : '' }}>
                    {{ $nsx->NSX_TEN }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Giới tính --}}
    <div class="col-md-4">
        <label class="form-label">Giới tính</label>
        <select name="SP_GIOITINH" class="form-select" required>
            <option value="">-- Chọn giới tính --</option>
            <option value="Bé trai" {{ old('SP_GIOITINH') == 'Bé trai' ? 'selected' : '' }}>Bé trai</option>
            <option value="Bé gái" {{ old('SP_GIOITINH') == 'Bé gái' ? 'selected' : '' }}>Bé gái</option>
            <option value="Cả hai" {{ old('SP_GIOITINH') == 'Cả hai' ? 'selected' : '' }}>Cả hai</option>
        </select>
    </div>

    {{-- Độ tuổi / Giai đoạn phát triển --}}
    <div class="col-md-4">
        <label class="form-label">Độ tuổi (Giai đoạn phát triển)</label>
        <select name="GDPT_MA" class="form-select">
            <option value="">-- Chọn độ tuổi --</option>
            @foreach($giaiDoanPhatTrien as $gd)
                @php
                    $khoangThang = ($gd->GDPT_DT_MIN !== null && $gd->GDPT_DT_MAX !== null)
                        ? " ({$gd->GDPT_DT_MIN} – {$gd->GDPT_DT_MAX} tháng)"
                        : '';
                @endphp
                <option value="{{ $gd->GDPT_MA }}" {{ old('GDPT_MA') == $gd->GDPT_MA ? 'selected' : '' }}>
                    {{ $gd->GDPT_TEN }}{{ $khoangThang }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Giá sản phẩm --}}
    <div class="col-md-4">
        <label class="form-label">Giá</label>
        <input type="number" name="SP_GIA" class="form-control" min="0" step="1" value="{{ old('SP_GIA') }}" required>
    </div>

    {{-- Số lượng tồn --}}
    <div class="col-md-4">
        <label class="form-label">Số lượng tồn</label>
        <input type="number" name="SP_SOLUONGTON" class="form-control" min="0" step="1" value="{{ old('SP_SOLUONGTON') }}" required>
    </div>

    {{-- Mô tả --}}
    <div class="col-md-12">
        <label class="form-label">Mô tả</label>
        <textarea name="SP_MOTA" class="form-control" rows="2" maxlength="200">{{ old('SP_MOTA') }}</textarea>
    </div>

    {{-- Hình ảnh --}}
    <div class="col-md-8">
        <label class="form-label">Hình ảnh</label>
        <input type="file" id="SP_HINHANH_PICKER" class="form-control" accept="image/*" multiple>
        <input type="file" name="SP_HINHANH[]" id="SP_HINHANH_REAL" class="d-none" accept="image/*" multiple>
        <div id="preview-list" class="d-flex flex-wrap gap-3 mt-2"></div>
    </div>

    {{-- Nút submit --}}
    <div class="col-12 mt-3">
        <button type="submit" class="btn btn-success">Thêm sản phẩm</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Quay lại</a>
    </div>
</form>

<script>
const pickerInput = document.getElementById('SP_HINHANH_PICKER');
const realInput = document.getElementById('SP_HINHANH_REAL');
const previewList = document.getElementById('preview-list');
const gocMacDinh = ['Trước', 'Sau', 'Trái', 'Phải'];

let selectedItems = [];

function syncFilesToInput() {
    const dt = new DataTransfer();
    selectedItems.forEach(item => dt.items.add(item.file));
    realInput.files = dt.files;
}

function renderPreviews() {
    previewList.innerHTML = '';

    selectedItems.forEach((item, idx) => {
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
            selectedItems.splice(idx, 1);
            syncFilesToInput();
            renderPreviews();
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
        previewList.appendChild(wrapper);
    });
}

pickerInput.addEventListener('change', (event) => {
    Array.from(event.target.files).forEach((file) => {
        const nextIndex = selectedItems.length;
        selectedItems.push({
            file: file,
            previewUrl: URL.createObjectURL(file),
            goc: gocMacDinh[nextIndex] ?? 'Trước'
        });
    });

    pickerInput.value = '';
    syncFilesToInput();
    renderPreviews();
});
</script>
@endsection