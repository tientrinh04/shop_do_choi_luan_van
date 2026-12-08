@extends('admin.layout')

@section('title', 'Chỉnh sửa phiếu nhập')

@section('content')
<div class="container">
    <h2>Chỉnh sửa phiếu nhập: {{ $receipt->PN_STT }}</h2>

    {{-- Hiển thị thông báo lỗi --}}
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
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('admin.inventory.receipts.update', $receipt->PN_STT) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Thông tin chung phiếu nhập --}}
        <div class="row">
            <div class="col-md-3 mb-3">
                <label for="PN_STT" class="form-label">Mã phiếu nhập</label>
                <input type="text" name="PN_STT" id="PN_STT" class="form-control" value="{{ $receipt->PN_STT }}" readonly>
            </div>

            <div class="col-md-3 mb-3">
                <label for="PN_NGAYNHAP" class="form-label">Ngày nhập</label>
                <input type="date" name="PN_NGAYNHAP" id="PN_NGAYNHAP" class="form-control" value="{{ old('PN_NGAYNHAP', $receipt->PN_NGAYNHAP) }}" required>
            </div>

            <div class="col-md-3 mb-3">
                <label for="NV_MA" class="form-label">Nhân viên lập</label>
                <select name="NV_MA" id="NV_MA" class="form-select" required>
                    <option value="">-- Chọn nhân viên --</option>
                    @foreach($employees as $e)
                        <option value="{{ $e->NV_MA }}" {{ old('NV_MA', $receipt->NV_MA) ==$e->NV_MA ? 'selected' : '' }}>
                            {{ $e->NV_TEN }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3 mb-3">
                <label for="NPP_MASO" class="form-label">Nhà phân phối</label>
                <select name="NPP_MASO" id="NPP_MASO" class="form-select" required>
                    <option value="">-- Chọn nhà phân phối --</option>
                    @foreach($suppliers as $s)
                        <option value="{{ $s->NPP_MASO }}" {{ old('NPP_MASO', $receipt->NPP_MASO) ==$s->NPP_MASO ? 'selected' : '' }}>
                            {{ $s->NPP_TEN }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <hr>
        <h5>Chi tiết sản phẩm nhập</h5>
        <table class="table table-bordered" id="detailsTable">
            <thead class="table-secondary text-center">
                <tr>
                    <th>Sản phẩm</th>
                    <th style="width: 120px;">Số lượng</th>
                    <th style="width: 150px;">Giá nhập</th>
                    <th style="width: 80px;">Xóa</th>
                </tr>
            </thead>
            <tbody>
                @foreach($receipt->chiTiet as $index =>$detail)
                <tr>
                    <td>
                        <select name="details[{{ $index }}][SP_MA]" class="form-select" required>
                            <option value="">-- Chọn sản phẩm --</option>
                            @foreach($products as $p)
                                <option value="{{ $p->SP_MA }}" {{ $detail->SP_MA ==$p->SP_MA ? 'selected' : '' }}>
                                    {{ $p->SP_TEN }}
                                </option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <input type="number" name="details[{{ $index }}][CTPN_SL]" class="form-control text-center" min="1" value="{{ $detail->CTPN_SL }}" required>
                    </td>
                    <td>
                        <input type="number" name="details[{{ $index }}][CTPN_DG]" class="form-control text-end" min="0" step="0.01" value="{{ $detail->CTPN_DG }}" required>
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-danger btn-sm deleteRow">Xóa</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Nút chức năng --}}
        <div class="mt-4 d-flex justify-content-between">
            <div>
                <button type="button" id="addRow" class="btn btn-primary">+ Thêm sản phẩm</button>
            </div>
            <div>
                <button type="submit" class="btn btn-success">Cập nhật phiếu nhập</button>
                <a href="{{ route('admin.inventory.receipts.index') }}" class="btn btn-secondary">Hủy thao tác</a>
            </div>
        </div>
    </form>
</div>

{{-- Vùng chứa dữ liệu truyền từ PHP sang JS an toàn (tránh lỗi cú pháp trong script) --}}
<div id="receipt-data" 
     data-count="{{ count($receipt->chiTiet) }}" 
     data-products='@json($products)'>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const holder = document.getElementById('receipt-data');
    const products = JSON.parse(holder.dataset.products);
    let rowIndex = parseInt(holder.dataset.count);

    const tbody = document.querySelector('#detailsTable tbody');
    const addRowBtn = document.getElementById('addRow');

    function createProductOptions() {
        return products.map(p => `<option value="${p.SP_MA}">${p.SP_TEN}</option>`).join('');
    }

    addRowBtn.addEventListener('click', function() {
        const newRow = document.createElement('tr');
        newRow.innerHTML = `
            <td>
                <select name="details[${rowIndex}][SP_MA]" class="form-select" required>
                    <option value="">-- Chọn sản phẩm --</option>
                    ${createProductOptions()}
                </select>
            </td>
            <td>
                <input type="number" name="details[${rowIndex}][CTPN_SL]" class="form-control text-center" min="1" value="1" required>
            </td>
            <td>
                <input type="number" name="details[${rowIndex}][CTPN_DG]" class="form-control text-end" min="0" step="0.01" value="0" required>
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-danger btn-sm deleteRow">Xóa</button>
            </td>
        `;
        tbody.appendChild(newRow);
        rowIndex++;
    });

    tbody.addEventListener('click', function(e) {
        if (e.target.classList.contains('deleteRow')) {
            if (tbody.querySelectorAll('tr').length > 1) {
                e.target.closest('tr').remove();
            } else {
                alert("Phải giữ lại ít nhất một sản phẩm trong phiếu nhập!");
            }
        }
    });
});
</script>
@endpush
@endsection