@extends('layouts.app')

@section('title', 'Giỏ hàng | Shop Đồ Chơi')

@section('content')
<div class="container py-4">
    <h1 class="mb-4 text-center">Giỏ hàng của bạn</h1>

    @if(session('order_summary'))
        @php
            $order = session('order_summary');
            $ptttLower = mb_strtolower($order['pttt_ten'] ?? '');
            $isQrOrder = str_contains($ptttLower, 'qr')
                || str_contains($ptttLower, 'chuyển khoản')
                || str_contains($ptttLower, 'chuyen khoan')
                || str_contains($ptttLower, 'ngân hàng')
                || str_contains($ptttLower, 'ngan hang');
            $daXacNhanCk = !empty($order['da_xac_nhan_ck']) || (($order['trang_thai'] ?? '') === 'Đã thanh toán');
        @endphp

        <div class="card border-success shadow-sm mb-4">
            <div class="card-header bg-success text-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
                <div>
                    <h5 class="mb-0 fw-bold">✅ Đặt hàng thành công!</h5>
                    <small>Đơn hàng của anh/chị đã được ghi nhận và đang chờ xác nhận.</small>
                </div>
                <div class="text-md-end">
                    <span class="badge bg-white text-success fs-6 px-3 py-2">Mã đơn: {{ $order['hd_ma'] }}</span>
                    <div class="small mt-1">Trạng thái: <strong id="orderStatusBadgeText">{{ $order['trang_thai'] }}</strong></div>
                </div>
            </div>

            <div class="card-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded border h-100 small">
                            <div class="fw-bold mb-2 text-uppercase text-secondary">📍 Thông tin nhận hàng</div>
                            <div class="mb-1"><strong>Người nhận:</strong> {{ $order['kh_ten'] }}</div>
                            <div class="mb-1"><strong>Số điện thoại:</strong> {{ $order['kh_sdt'] }}</div>
                            <div class="mb-1"><strong>Địa chỉ giao:</strong> {{ $order['dia_chi'] }}</div>
                            @if(!empty($order['ghi_chu']))
                                <div class="mt-1 text-muted"><strong>Ghi chú:</strong> {{ $order['ghi_chu'] }}</div>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded border h-100 small">
                            <div class="fw-bold mb-2 text-uppercase text-secondary">🚚 Vận chuyển & Thanh toán</div>
                            <div class="mb-1"><strong>Mã vận chuyển:</strong> {{ $order['dvc_ma'] }}</div>
                            <div class="mb-1"><strong>Đơn vị vận chuyển:</strong> {{ $order['nvc_ten'] }}</div>
                            <div class="mb-1"><strong>Phương thức thanh toán:</strong> {{ $order['pttt_ten'] }}</div>
                            <div><strong>Thời gian đặt:</strong> {{ $order['ngay_lap'] }}</div>
                        </div>
                    </div>
                </div>

                @if($isQrOrder)
                    <div class="p-3 mb-3 rounded border border-primary bg-light">
                        <div class="row align-items-center g-3">
                            <div class="col-sm-4 text-center">
                                <img src="{{ asset('images/qr-payment.png') }}"
                                     alt="Mã QR thanh toán đơn {{ $order['hd_ma'] }}"
                                     class="img-fluid rounded border bg-white p-2"
                                     style="max-width: 170px;"
                                     data-fallback-qr="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{ urlencode($order['hd_ma'] . '|' . $order['tong_tien']) }}"
                                     onerror="if(!this.dataset.tried){this.dataset.tried='1';this.src=this.dataset.fallbackQr;}">
                            </div>
                            <div class="col-sm-8 small">
                                <div class="fw-bold text-primary fs-6 mb-1">📱 Quét mã QR thanh toán đơn {{ $order['hd_ma'] }}</div>
                                <div class="mb-1"><strong>Chủ tài khoản:</strong> SHOP ĐỒ CHƠI TRẺ EM</div>
                                <div class="mb-1"><strong>Số tiền cần chuyển:</strong> <span class="text-danger fw-bold fs-6">{{ number_format($order['tong_tien'], 0, ',', '.') }} VND</span></div>
                                <div class="mb-1"><strong>Nội dung chuyển khoản:</strong> <code class="fs-6">{{ $order['hd_ma'] }} {{ $order['kh_sdt'] }}</code></div>
                                <div class="text-muted mt-1">Vui lòng giữ đúng nội dung <strong>{{ $order['hd_ma'] }}</strong> để hệ thống đối soát nhanh nhất.</div>
                                <div class="mt-2">
                                    <button type="button"
                                            class="btn btn-sm btn-outline-primary"
                                            id="btnConfirmTransferred"
                                            data-hd-ma="{{ $order['hd_ma'] }}"
                                            {{ $daXacNhanCk ? 'disabled' : '' }}>
                                        {{ $daXacNhanCk ? 'Đã xác nhận thanh toán' : 'Tôi đã chuyển khoản xong' }}
                                    </button>
                                    <span id="transferAckText" class="text-success fw-semibold ms-2 {{ $daXacNhanCk ? '' : 'd-none' }}">
                                        Đã cập nhật trạng thái thanh toán cho đơn {{ $order['hd_ma'] }}!
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="table-responsive mb-3">
                    <table class="table table-sm table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Sản phẩm đã đặt</th>
                                <th class="text-center" style="width: 90px;">Số lượng</th>
                                <th class="text-end" style="width: 150px;">Đơn giá</th>
                                <th class="text-end" style="width: 160px;">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order['items'] as $orderedItem)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ $orderedItem['hinh_anh'] ? asset($orderedItem['hinh_anh']) : 'https://via.placeholder.com/50' }}"
                                                 width="48" height="48" class="rounded border" style="object-fit: cover;" alt="{{ $orderedItem['sp_ten'] }}">
                                            <span class="fw-semibold">{{ $orderedItem['sp_ten'] }}</span>
                                        </div>
                                    </td>
                                    <td class="text-center">{{ $orderedItem['so_luong'] }}</td>
                                    <td class="text-end">{{ number_format($orderedItem['don_gia'], 0, ',', '.') }} VND</td>
                                    <td class="text-end fw-semibold">{{ number_format($orderedItem['thanh_tien'], 0, ',', '.') }} VND</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="row justify-content-end">
                    <div class="col-md-5 small">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Tổng sản phẩm:</span>
                            <span class="fw-semibold">{{ number_format($order['tien_hang'], 0, ',', '.') }} VND</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Phí vận chuyển:</span>
                            <span>{{ number_format($order['phi_van_chuyen'], 0, ',', '.') }} VND</span>
                        </div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between fw-bold fs-6">
                            <span>Tổng thanh toán:</span>
                            <span class="text-success">{{ number_format($order['tong_tien'], 0, ',', '.') }} VND</span>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-end gap-2 mt-3 pt-2 border-top">
                    <a href="{{ url('/') }}" class="btn btn-primary px-4">Tiếp tục mua sắm</a>
                </div>
            </div>
        </div>
    @endif

    @if(!isset($cart) || count($cart) === 0)
        @if(!session('order_summary'))
            <div class="text-center py-5">
                <p class="fs-5 text-muted">Giỏ hàng của bạn đang trống!</p>
                <a href="{{ url('/') }}" class="btn btn-primary mt-2">Tiếp tục mua sắm</a>
            </div>
        @endif
    @else
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th><input type="checkbox" id="checkAll"> Chọn tất cả</th>
                        <th>Hình</th>
                        <th>Sản phẩm & Khuyến mãi</th>
                        <th>Đơn giá</th>
                        <th>Số lượng</th>
                        <th>Thành tiền</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cart as $id => $item)
                        @php
                            $price = (float)($item['price'] ?? 0);
                            $finalPricePerItem = (float)($item['final_price'] ?? $price);
                            $qty = (int)($item['qty'] ?? 1);
                            $lineTotal = $finalPricePerItem * $qty;
                        @endphp
                        <tr data-id="{{ $id }}">
                            <td>
                                <input type="checkbox" class="checkItem" name="selected[]" value="{{ $id }}" data-id="{{ $id }}" checked>
                            </td>
                            <td>
                                <img src="{{ $item['image'] ? asset($item['image']) : 'https://via.placeholder.com/80' }}"
                                     width="80" class="rounded" alt="{{ $item['name'] }}">
                            </td>
                            <td>
                                <div class="fw-bold">{{ $item['name'] }}</div>

                                <div class="mt-2 p-2 bg-light rounded border border-warning" style="font-size: 13px; max-width: 320px;">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-danger fw-semibold">🎟️ Voucher sản phẩm</span>
                                        <select class="form-select form-select-sm product-km-select" data-id="{{ $id }}">
                                            <option value="">-- Chọn mã giảm giá --</option>
                                            @if(isset($item['available_promotions']) && count($item['available_promotions']) > 0)
                                                @foreach($item['available_promotions'] as $promo)
                                                    <option value="{{ $promo->KM_MA }}" {{ (isset($item['selected_km']) && $item['selected_km'] == $promo->KM_MA) ? 'selected' : '' }}>
                                                        {{ $promo->KM_TEN }} (Giảm {{ $promo->KM_TLGIAM }}%)
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                    @if(isset($item['selected_km_message']) && $item['selected_km_message'] !== '')
                                        <small class="text-success d-block mt-1 fw-semibold">{{ $item['selected_km_message'] }}</small>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if(isset($item['discount']) && $item['discount'] > 0)
                                    <span class="text-decoration-line-through text-muted small">{{ number_format($price, 0, ',', '.') }} VND</span><br>
                                    <span class="text-danger fw-bold price" data-price="{{ $finalPricePerItem }}">{{ number_format($finalPricePerItem, 0, ',', '.') }} VND</span>
                                @else
                                    <span class="price" data-price="{{ $price }}">{{ number_format($price, 0, ',', '.') }} VND</span>
                                @endif
                            </td>
                            <td>
                                <input type="number" class="form-control qty-input" data-id="{{ $id }}" value="{{ $qty }}" min="1" style="width:70px">
                            </td>
                            <td class="line-total" data-id="{{ $id }}" data-raw="{{ $lineTotal }}">
                                {{ number_format($lineTotal, 0, ',', '.') }} VND
                            </td>
                            <td>
                                <button type="button"
                                        class="btn btn-danger btn-sm btn-open-delete-modal"
                                        data-action="{{ route('cart.remove', $id) }}"
                                        data-name="{{ $item['name'] }}">
                                    Xóa
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <hr class="my-4">

        <form action="{{ route('cart.checkout') }}" method="POST" id="checkoutForm">
            @csrf
            <input type="hidden" name="selected_products" id="selected_products" value="">

            @auth('khachhang')
                <div class="d-flex justify-content-center mt-4">
                    <div class="card shadow-sm p-4 w-100" style="max-width: 650px;">
                        <h4 class="fw-bold mb-3 text-center">Thông tin đặt hàng</h4>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tên khách hàng</label>
                            <input type="text" name="KH_TEN" id="customerNameInput" class="form-control" value="{{ Auth::guard('khachhang')->user()->KH_TEN }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="KH_EMAIL" class="form-control" value="{{ Auth::guard('khachhang')->user()->KH_EMAIL }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Số điện thoại</label>
                            <input type="text" name="KH_SDT" id="customerPhoneInput" class="form-control" value="{{ Auth::guard('khachhang')->user()->KH_SDT ?? '' }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Địa chỉ giao hàng</label>
                            <input type="text" name="diachi" class="form-control" value="{{ Auth::guard('khachhang')->user()->KH_DIACHI ?? '' }}" placeholder="Nhập số nhà, tên đường, phường/xã..." required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nhà vận chuyển</label>
                            <select name="nvc_ma" id="nvcSelect" class="form-select" required>
                                <option value="" data-fee="0">-- Chọn nhà vận chuyển --</option>
                                @foreach($nhaVanChuyen as $nvc)
                                    @php $fee = (float)($nvc->NVC_CHIPHI ?? 0); @endphp
                                    <option value="{{ $nvc->NVC_MA }}" data-fee="{{ $fee }}">
                                        {{ $nvc->NVC_TEN }} ({{ number_format($fee, 0, ',', '.') }} VND)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Phương thức thanh toán</label>
                            <select name="payment" id="paymentSelect" class="form-select" required>
                                <option value="">-- Chọn phương thức thanh toán --</option>
                                @foreach($phuongThucThanhToan as $pttt)
                                    <option value="{{ $pttt->PTTT_MA }}" data-name="{{ mb_strtolower($pttt->PTTT_TEN) }}">
                                        {{ $pttt->PTTT_TEN }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div id="qrPaymentBox" class="p-3 mb-3 rounded border border-primary bg-light d-none">
                            <div class="fw-bold text-primary mb-2">📱 Quét mã QR để thanh toán</div>
                            <div id="qrZeroWarning" class="alert alert-warning py-2 px-3 small d-none">
                                Tổng thanh toán hiện đang là <strong>0 VND</strong>. Vui lòng tick chọn sản phẩm trước khi quét QR.
                            </div>
                            <div class="row align-items-center g-3">
                                <div class="col-sm-5 text-center">
                                    <img id="qrImagePreview"
                                         src="{{ asset('images/qr-payment.png') }}"
                                         alt="Mã QR thanh toán"
                                         class="img-fluid rounded border bg-white p-2"
                                         style="max-width: 170px;"
                                         onerror="this.src='https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=SHOPDOCHOI_CANTHO';">
                                </div>
                                <div class="col-sm-7 small">
                                    <div class="mb-1"><strong>Chủ tài khoản:</strong> SHOP ĐỒ CHƠI TRẺ EM</div>
                                    <div class="mb-1"><strong>Số tiền cần chuyển:</strong> <span id="qrAmountText" class="text-danger fw-bold">0 VND</span></div>
                                    <div class="mb-1"><strong>Nội dung CK:</strong> <code id="qrTransferNote">THANH TOAN DON HANG</code></div>
                                    <div class="text-muted mt-1">Sau khi bấm <b>Đặt hàng ngay</b>, mã đơn cụ thể sẽ xuất hiện ở phiếu xác nhận.</div>
                                </div>
                            </div>
                        </div>

                        <div id="codPaymentBox" class="p-3 mb-3 rounded border border-secondary bg-light d-none small">
                            <div class="fw-semibold text-dark mb-1">💵 Thanh toán khi nhận hàng (COD)</div>
                            <div class="text-muted">Anh/chị sẽ thanh toán trực tiếp cho nhân viên giao hàng khi nhận đủ sản phẩm.</div>
                        </div>

                        <div id="otherPaymentBox" class="p-3 mb-3 rounded border border-info bg-light d-none small">
                            <div class="fw-semibold text-info mb-1">💳 Phương thức đã chọn: <span id="otherPaymentName"></span></div>
                            <div class="text-muted">Vui lòng bấm <b>Đặt hàng ngay</b> để hệ thống ghi nhận đơn hàng và hướng dẫn thanh toán.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Ghi chú đơn hàng (Tùy chọn)</label>
                            <textarea name="note" class="form-control" rows="2" placeholder="Ghi chú cho đơn vị giao hàng..."></textarea>
                        </div>

                        <div class="bg-light p-3 rounded mb-3 border">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="text-muted">Tổng sản phẩm:</span>
                                <span id="itemsTotalText" class="fw-semibold">0 VND</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center small text-muted mb-2">
                                <span>Phí vận chuyển:</span>
                                <span id="shippingFeeText">0 VND</span>
                            </div>
                            <hr class="my-2">
                            <div class="d-flex justify-content-between align-items-center fw-bold fs-5">
                                <span>Tổng thanh toán:</span>
                                <span id="finalTotal" class="text-success">0 VND</span>
                            </div>
                        </div>

                        <div>
                            <button type="submit" class="btn btn-success w-100 py-2 fw-semibold fs-5">
                                Đặt hàng ngay
                            </button>
                        </div>
                    </div>
                </div>
            @else
                <div class="alert alert-warning text-center mt-4 p-4">
                    <h5 class="fw-bold mb-2">Bạn cần đăng nhập để tiến hành đặt hàng</h5>
                    <a href="{{ route('login') }}" class="btn btn-primary px-4 py-2 mt-2">Đăng nhập ngay</a>
                </div>
            @endauth
        </form>
    @endif
</div>

<div class="modal fade" id="deleteCartItemModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Xác nhận xóa sản phẩm</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>
            <div class="modal-body">
                Bạn có chắc muốn xóa <strong id="deleteItemName">sản phẩm này</strong> khỏi giỏ hàng?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <form id="deleteCartItemForm" method="POST" action="">
                    @csrf
                    <button type="submit" class="btn btn-danger">Xóa</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
const cartFlashMessages = {
    success: <?php echo (session('success') && !session('order_summary')) ? json_encode(session('success')) : 'null'; ?>,
    error: <?php echo session('error') ? json_encode(session('error')) : 'null'; ?>
};

document.addEventListener('DOMContentLoaded', function(){
    if (cartFlashMessages.success) {
        alert(cartFlashMessages.success);
    }
    if (cartFlashMessages.error) {
        alert(cartFlashMessages.error);
    }

    const checkAll = document.getElementById('checkAll');
    const checkItems = document.querySelectorAll('.checkItem');
    const selectedInput = document.getElementById('selected_products');
    const nvcSelect = document.getElementById('nvcSelect');
    const paymentSelect = document.getElementById('paymentSelect');
    const qrPaymentBox = document.getElementById('qrPaymentBox');
    const qrZeroWarning = document.getElementById('qrZeroWarning');
    const codPaymentBox = document.getElementById('codPaymentBox');
    const otherPaymentBox = document.getElementById('otherPaymentBox');
    const otherPaymentName = document.getElementById('otherPaymentName');
    const qrAmountText = document.getElementById('qrAmountText');
    const qrTransferNote = document.getElementById('qrTransferNote');
    const phoneInput = document.getElementById('customerPhoneInput');

    let currentFinalTotal = 0;

    if (checkAll && checkItems.length > 0) {
        checkAll.checked = Array.from(checkItems).every(el => el.checked);
    }

    function getShippingFee() {
        if (!nvcSelect || !nvcSelect.selectedOptions.length) return 0;
        return parseFloat(nvcSelect.selectedOptions[0].dataset.fee) || 0;
    }

    function updatePaymentDetails() {
        if (!paymentSelect) return;

        const selectedOption = paymentSelect.selectedOptions[0];
        const value = selectedOption ? selectedOption.value : '';
        const labelText = selectedOption ? selectedOption.text.trim() : '';
        const lowerName = selectedOption ? (selectedOption.dataset.name || '') : '';

        qrPaymentBox?.classList.add('d-none');
        codPaymentBox?.classList.add('d-none');
        otherPaymentBox?.classList.add('d-none');

        if (!value) return;

        const isQrOrTransfer = lowerName.includes('qr')
            || lowerName.includes('chuyen khoan')
            || lowerName.includes('chuyển khoản')
            || lowerName.includes('ngan hang')
            || lowerName.includes('ngân hàng');

        const isCod = lowerName.includes('cod')
            || lowerName.includes('tien mat')
            || lowerName.includes('tiền mặt')
            || lowerName.includes('nhan hang')
            || lowerName.includes('nhận hàng');

        if (isQrOrTransfer) {
            qrPaymentBox?.classList.remove('d-none');
            if (qrZeroWarning) {
                qrZeroWarning.classList.toggle('d-none', currentFinalTotal > 0);
            }
            if (qrAmountText) {
                qrAmountText.innerText = currentFinalTotal.toLocaleString('vi-VN') + ' VND';
            }
            if (qrTransferNote) {
                const sdt = (phoneInput?.value || '').trim();
                qrTransferNote.innerText = sdt ? `DOCHOI ${sdt}` : 'THANH TOAN DO CHOI';
            }
        } else if (isCod) {
            codPaymentBox?.classList.remove('d-none');
        } else {
            otherPaymentBox?.classList.remove('d-none');
            if (otherPaymentName) {
                otherPaymentName.innerText = labelText;
            }
        }
    }

    function updateTotal(){
        let itemsTotal = 0;
        let selected = [];

        checkItems.forEach(el => {
            if(el.checked){
                const row = el.closest('tr');
                let lineTotal = parseFloat(row.querySelector('.line-total').dataset.raw) || 0;
                itemsTotal += lineTotal;
                selected.push(el.dataset.id);
            }
        });

        const shippingFee = selected.length > 0 ? getShippingFee() : 0;
        const finalTotal = itemsTotal + shippingFee;
        currentFinalTotal = finalTotal;

        const itemsTotalEl = document.getElementById('itemsTotalText');
        if (itemsTotalEl) {
            itemsTotalEl.innerText = itemsTotal.toLocaleString('vi-VN') + ' VND';
        }

        const feeEl = document.getElementById('shippingFeeText');
        if (feeEl) {
            feeEl.innerText = shippingFee.toLocaleString('vi-VN') + ' VND';
        }

        const totalEl = document.getElementById('finalTotal');
        if(totalEl) {
            totalEl.innerText = finalTotal.toLocaleString('vi-VN') + ' VND';
        }
        if(selectedInput) {
            selectedInput.value = selected.join(',');
        }
        if (checkAll && checkItems.length > 0) {
            checkAll.checked = selected.length === checkItems.length;
        }

        updatePaymentDetails();
    }

    if(checkAll){
        checkAll.addEventListener('change', function(){
            checkItems.forEach(el => el.checked = this.checked);
            updateTotal();
        });
    }

    checkItems.forEach(el => el.addEventListener('change', updateTotal));

    if(nvcSelect){
        nvcSelect.addEventListener('change', updateTotal);
    }

    if(paymentSelect){
        paymentSelect.addEventListener('change', updatePaymentDetails);
    }

    if(phoneInput){
        phoneInput.addEventListener('input', updatePaymentDetails);
    }

    document.querySelectorAll('.qty-input').forEach(input => {
        let timeout = null;

        input.addEventListener('input', function() {
            let row = this.closest('tr');
            let price = parseFloat(row.querySelector('.price').dataset.price) || 0;
            let qty = parseInt(this.value) || 0;
            if (qty < 1) qty = 1;
            let lineTotal = price * qty;

            let lineTotalEl = row.querySelector('.line-total');
            lineTotalEl.innerText = lineTotal.toLocaleString('vi-VN') + ' VND';
            lineTotalEl.dataset.raw = lineTotal;
            updateTotal();
        });

        input.addEventListener('change', function() {
            let productId = this.dataset.id;
            let qty = parseInt(this.value);

            if (isNaN(qty) || qty < 1) {
                qty = 1;
                this.value = 1;
            }

            clearTimeout(timeout);
            timeout = setTimeout(() => {
                fetch(`/cart/update/${productId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ qty: qty })
                })
                .then(res => res.json())
                .then(data => {
                    if(!data.success){
                        alert('Không thể cập nhật số lượng!');
                        location.reload();
                    }
                })
                .catch(() => {
                    alert('Có lỗi xảy ra khi kết nối server!');
                });
            }, 400);
        });
    });

    document.querySelectorAll('.product-km-select').forEach(select => {
        select.addEventListener('change', function(){
            let productId = this.dataset.id;
            let kmCode = this.value;

            fetch(`/cart/apply-product-promotion`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ product_id: productId, km_code: kmCode })
            })
            .then(res => res.json())
            .then(data => {
                if(data.success){
                    location.reload();
                } else {
                    alert(data.message || 'Không thể áp dụng mã giảm giá!');
                }
            })
            .catch(error => {
                console.error('Lỗi:', error);
                alert('Có lỗi xảy ra khi áp dụng mã giảm giá!');
            });
        });
    });

    const deleteModalEl = document.getElementById('deleteCartItemModal');
    const deleteFormEl = document.getElementById('deleteCartItemForm');
    const deleteNameEl = document.getElementById('deleteItemName');
    const deleteModal = (deleteModalEl && typeof bootstrap !== 'undefined')
        ? new bootstrap.Modal(deleteModalEl)
        : null;

    document.querySelectorAll('.btn-open-delete-modal').forEach(btn => {
        btn.addEventListener('click', function () {
            const action = this.dataset.action || '';
            const itemName = this.dataset.name || 'sản phẩm này';

            if (deleteModal && deleteFormEl) {
                deleteFormEl.action = action;
                if (deleteNameEl) {
                    deleteNameEl.innerText = itemName;
                }
                deleteModal.show();
            } else if (action) {
                const tempForm = document.createElement('form');
                tempForm.method = 'POST';
                tempForm.action = action;

                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = '{{ csrf_token() }}';
                tempForm.appendChild(csrfInput);

                document.body.appendChild(tempForm);
                tempForm.submit();
            }
        });
    });

    updateTotal();

    const btnConfirmTransferred = document.getElementById('btnConfirmTransferred');
    if (btnConfirmTransferred) {
        btnConfirmTransferred.addEventListener('click', function () {
            const hdMa = this.dataset.hdMa || '';
            if (!hdMa) return;

            btnConfirmTransferred.disabled = true;
            btnConfirmTransferred.innerText = 'Đang xác nhận...';

            fetch("{{ route('cart.confirmQrPayment') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ hd_ma: hdMa })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const statusBadge = document.getElementById('orderStatusBadgeText');
                    if (statusBadge && data.trang_thai) {
                        statusBadge.innerText = data.trang_thai;
                    }
                    const ackEl = document.getElementById('transferAckText');
                    if (ackEl) {
                        ackEl.innerText = data.message || 'Đã cập nhật trạng thái thanh toán!';
                        ackEl.classList.remove('d-none');
                    }
                    btnConfirmTransferred.innerText = 'Đã xác nhận thanh toán';
                } else {
                    btnConfirmTransferred.disabled = false;
                    btnConfirmTransferred.innerText = 'Tôi đã chuyển khoản xong';
                    alert(data.message || 'Không thể xác nhận thanh toán!');
                }
            })
            .catch(() => {
                btnConfirmTransferred.disabled = false;
                btnConfirmTransferred.innerText = 'Tôi đã chuyển khoản xong';
                alert('Có lỗi xảy ra khi kết nối server!');
            });
        });
    }

    const checkoutForm = document.getElementById('checkoutForm');
    if(checkoutForm){
        checkoutForm.addEventListener('submit', function(e){
            updateTotal();
            if(!selectedInput.value){
                e.preventDefault();
                alert('Vui lòng chọn ít nhất một sản phẩm để đặt hàng!');
            }
        });
    }
});
</script>
@endsection