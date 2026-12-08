@extends('layouts.app')

@section('title', 'Trang chủ | Shop Đồ Chơi')

@section('content')

@if(session('success') || session('error'))
<script>
    alert("{{ session('success') ?? session('error') }}");
</script>
@endif

{{-- Banner --}}
<section class="bg-warning text-center py-5">
    <div class="container">
        <h1 class="display-4 fw-bold">Chào mừng đến với Shop Đồ Chơi Trẻ Em</h1>
        <p class="lead">Nơi mang đến những món đồ chơi an toàn, sáng tạo và giáo dục cho bé yêu.</p>
        <a href="{{ route('product') }}" class="btn btn-danger btn-lg mt-3">Mua ngay</a>
    </div>
</section>

{{-- Danh mục nổi bật --}}
<section class="py-5">
    <div class="container">
        <h2 class="mb-4 text-center">Danh mục nổi bật</h2>
        <div class="row text-center g-4">
            {{-- Xếp hình --}}
            <div class="col-md-4">
                <div class="p-4 border rounded shadow-sm h-100">
                    <img src="{{ asset('images/xephinh.jpg') }}" class="mb-3 img-fluid rounded" alt="Xếp hình">
                    <h4>Xếp hình</h4>
                    <p>Đồ chơi xếp hình giúp bé phát triển khả năng tư duy, trí tưởng tượng và kỹ năng giải quyết vấn đề. Bao gồm các bộ xếp hình đa dạng, từ cơ bản đến nâng cao, phù hợp nhiều độ tuổi.</p>
                </div>
            </div>

            {{-- Giáo dục --}}
            <div class="col-md-4">
                <div class="p-4 border rounded shadow-sm h-100">
                    <img src="{{ asset('images/giaoduc.jpg')}}" class="mb-3 img-fluid rounded" alt="Giáo dục">
                    <h4>Giáo dục</h4>
                    <p>Đồ chơi giáo dục giúp bé học thông qua trò chơi. Bao gồm đồ chơi STEM, bộ chữ số, bảng học chữ cái, giúp phát triển trí thông minh, khả năng tư duy logic và sáng tạo cho bé.</p>
                </div>
            </div>

            {{-- Búp bê & Thú bông --}}
            <div class="col-md-4">
                <div class="p-4 border rounded shadow-sm h-100">
                    <img src="{{ asset('images/bb_tb.jpg') }}" class="mb-3 img-fluid rounded" alt="Búp bê & Thú bông">
                    <h4>Búp bê & Thú bông</h4>
                    <p>Búp bê và thú bông là những người bạn đồng hành lý tưởng của bé. Giúp phát triển kỹ năng giao tiếp, tình cảm và sự chăm sóc. Bao gồm nhiều loại búp bê và thú bông mềm mại, an toàn cho trẻ nhỏ.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Hiển thị từ khóa tìm kiếm nếu có --}}
@if(!empty($search))
<section class="py-3">
    <div class="container">
        <h5>Kết quả tìm kiếm cho: <strong>{{ $search }}</strong></h5>
    </div>
</section>
@endif

{{-- Sản phẩm mới / Kết quả tìm kiếm (Cố định chuẩn col-md-3 giống trang sản phẩm) --}}
<section class="pt-2 pb-4 bg-light">
    <div class="container">
        <h2 class="mb-4 text-center">Sản phẩm nổi bật</h2>
        <div class="row">
            @forelse ($sanPhams as $sp)
                @php
                    // Xử lý ảnh đại diện (Ưu tiên góc 'Trước', nếu không lấy ảnh đầu tiên)
                    $hinhAnhDaiDien = $sp->hinhAnh ? $sp->hinhAnh->firstWhere('HA_GOCCHUP', 'Trước') : null;
                    if (!$hinhAnhDaiDien &&$sp->hinhAnh) {
                        $hinhAnhDaiDien =$sp->hinhAnh->first();
                    }
                    $duongDan =$hinhAnhDaiDien ? $hinhAnhDaiDien->HA_DUONGDAN : ($sp->SP_HINHANH ?? null);
                    $anhDaiDienUrl = $duongDan ? asset($duongDan) : 'https://via.placeholder.com/300x200?text=No+Image';

                    // Lấy toàn bộ danh sách ảnh để bỏ vào Slider Modal chi tiết
                    $listImages =$sp->hinhAnh ? $sp->hinhAnh->map(function ($ha) {
                        return $ha->HA_DUONGDAN ? asset($ha->HA_DUONGDAN) : 'https://via.placeholder.com/300x200?text=No+Image';
                    })->toArray() : [];

                    if (empty($listImages)) {
                        $listImages = [$anhDaiDienUrl];
                    }

                    // Lấy giá mới nhất
                    $giaMoiNhat = $sp->giaSanPham ? $sp->giaSanPham->sortByDesc('TD_NGAY')->first() : null;
                    $giaSp =$giaMoiNhat ? $giaMoiNhat->GSP_DG : ($sp->SP_GIA ?? 0);

                    // Lấy tên độ tuổi
                    $tenDoTuoi = $sp->giaiDoanPhatTrien ? $sp->giaiDoanPhatTrien->GDPT_TEN : ('Đang cập nhật');

                    // Lấy đánh giá chuẩn cấu trúc
                    $reviews =$sp->danhGias ? $sp->danhGias->map(function($dg){
                        return [
                            'sao' => $dg->DG_SAO ?? 5,
                            'noidung' => $dg->DG_NOIDUNG ?? '',
                            'phanhois' => $dg->phanHois ? $dg->phanHois->map(function($ph){
                                return [
                                    'noidung' => $ph->PH_NOIDUNG ?? '',
                                    'ngay' => $ph->PH_NGAY ?? ''
                                ];
                            }) : []
                        ];
                    }) : [];
                @endphp

                <div class="col-md-3 mb-4">
                    <div class="card h-100 shadow-sm">
                        <img src="{{ $anhDaiDienUrl }}" class="card-img-top" alt="{{ $sp->SP_TEN }}" style="height: 200px; object-fit: contain;">
                        
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $sp->SP_TEN }}</h5>
                            <p class="card-text text-danger fw-bold">
                                {{ number_format($giaSp, 0, ',', '.') }} VND
                            </p>
                            <p class="card-text"><small>Độ tuổi: {{ $tenDoTuoi }} | Giới tính: {{ $sp->SP_GIOITINH }}</small></p>

                            <div class="mt-auto d-flex gap-2">
                                <button type="button" class="btn btn-outline-primary flex-grow-1"
                                    data-bs-toggle="modal"
                                    data-bs-target="#productModal"
                                    data-name="{{ $sp->SP_TEN }}"
                                    data-price="{{ number_format($giaSp,0,',','.') }} VND"
                                    data-age="{{ $tenDoTuoi }}"
                                    data-gender="{{ $sp->SP_GIOITINH }}"
                                    data-images='@json($listImages)'
                                    data-reviews='@json($reviews)'>
                                    Xem chi tiết
                                </button>

                                <form action="{{ route('cart.add', $sp->SP_MA) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-success">
                                        <i class="bi bi-cart-plus"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p>Không tìm thấy sản phẩm nào cho từ khóa "{{ $search ?? 'mới' }}"</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- Modal Chi tiết sản phẩm (Slider ảnh đầy đủ + Thumbnail đồng bộ viền xanh + Đánh giá) --}}
<div class="modal fade" id="productModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Chi tiết sản phẩm</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="row">
            {{-- Cột chứa Slider Ảnh & Thumbnail --}}
            <div class="col-md-6">
                <div id="productCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner rounded border p-2 bg-light" id="carouselInner" style="height: 320px;">
                        {{-- Dữ liệu ảnh chạy slider được nạp tự động qua JavaScript --}}
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>

                {{-- Các ảnh nhỏ (thumbnail) bên dưới để bấm chuyển nhanh --}}
                <div class="d-flex gap-2 mt-3 justify-content-center overflow-auto" id="thumbnailContainer">
                    {{-- Dữ liệu thumbnail nạp tự động qua JavaScript --}}
                </div>
            </div>

            {{-- Cột thông tin chi tiết & đánh giá --}}
            <div class="col-md-6">
                <h3 id="modalName"></h3>
                <p class="text-danger fw-bold fs-4" id="modalPrice"></p>
                <p><strong>Độ tuổi:</strong> <span id="modalAge"></span></p>
                <p><strong>Giới tính:</strong> <span id="modalGender"></span></p>
                <hr>
                <h5>Đánh giá & Phản hồi</h5>
                <div id="modalReviews" style="max-height: 220px; overflow-y: auto;"></div>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- JavaScript xử lý sự kiện hiển thị Modal, Slider và đồng bộ viền xanh thumbnail --}}
<script>
var productModal = document.getElementById('productModal');
productModal.addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;
    var name = button.getAttribute('data-name');
    var price = button.getAttribute('data-price');
    var age = button.getAttribute('data-age');
    var gender = button.getAttribute('data-gender');
    var images = JSON.parse(button.getAttribute('data-images'));
    var reviews = JSON.parse(button.getAttribute('data-reviews'));

    productModal.querySelector('.modal-title').textContent = name;
    productModal.querySelector('#modalName').textContent = name;
    productModal.querySelector('#modalPrice').textContent = price;
    productModal.querySelector('#modalAge').textContent = age;
    productModal.querySelector('#modalGender').textContent = gender;

    var carouselInner = document.getElementById('carouselInner');
    var thumbnailContainer = document.getElementById('thumbnailContainer');
    carouselInner.innerHTML = '';
    thumbnailContainer.innerHTML = '';

    images.forEach((imgSrc, index) => {
        let activeClass = index === 0 ? 'active' : '';
        
        // Đổ ảnh vào khung Carousel chính
        carouselInner.innerHTML += `
            <div class="carousel-item ${activeClass} h-100 text-center">
                <img src="${imgSrc}" class="d-block mx-auto h-100 img-fluid rounded" style="object-fit: contain;" alt="Slide ${index}">
            </div>
        `;

        // Đổ ảnh vào danh sách Thumbnail nhỏ bên dưới kèm class nhận diện
        thumbnailContainer.innerHTML += `
            <img src="${imgSrc}" class="img-thumbnail thumb-item ${index === 0 ? 'border-primary border-2' : ''}" 
                 style="width: 65px; height: 65px; object-fit: cover; cursor: pointer;" 
                 data-bs-target="#productCarousel" data-bs-slide-to="${index}" alt="Thumb ${index}">
        `;
    });

    // Xử lý sự kiện chuyển slide để tự động cập nhật viền xanh sang thumbnail tương ứng
    var myCarousel = document.getElementById('productCarousel');
    var newCarousel = myCarousel.cloneNode(true);
    myCarousel.parentNode.replaceChild(newCarousel, myCarousel);

    var bsCarousel = new bootstrap.Carousel(newCarousel);

    newCarousel.addEventListener('slid.bs.carousel', function (e) {
        var currentIndex = e.relatedTarget ? Array.from(newCarousel.querySelectorAll('.carousel-item')).indexOf(e.relatedTarget) : 0;
        
        var thumbs = document.querySelectorAll('#thumbnailContainer .thumb-item');
        thumbs.forEach((thumb, idx) => {
            if (idx === currentIndex) {
                thumb.classList.add('border-primary', 'border-2');
            } else {
                thumb.classList.remove('border-primary', 'border-2');
            }
        });
    });

    // Hiển thị danh sách đánh giá kèm phản hồi
    var reviewsEl = document.getElementById('modalReviews');
    reviewsEl.innerHTML = '';

    if(reviews && reviews.length > 0){
        reviews.forEach(r => {
            var div = document.createElement('div');
            div.className = 'mb-3 border-bottom pb-2';
            div.innerHTML = `<p class="mb-1"><strong>⭐ ${r.sao}/5</strong></p>
                             <p class="mb-1">${r.noidung}</p>`;
            if(r.phanhois && r.phanhois.length > 0){
                r.phanhois.forEach(ph => {
                    div.innerHTML += `<div class="ms-3 text-muted bg-light p-2 rounded mt-1"><small><strong>Phản hồi:</strong> ${ph.noidung} <br><em>(${ph.ngay})</em></small></div>`;
                });
            }
            reviewsEl.appendChild(div);
        });
    } else {
        reviewsEl.innerHTML = '<p class="text-muted">Chưa có đánh giá nào cho sản phẩm này.</p>';
    }
});
</script>

@endsection