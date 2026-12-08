@extends('layouts.app')

@section('title', 'Danh sách sản phẩm | Shop Đồ Chơi')

@section('content')

@if(session('success'))
<script>
    alert("{{ session('success') }}");
</script>
@endif

@if(session('search_fail'))
    <div class="text-center py-5">
        <p class="fs-4 text-secondary mb-0">Không có sản phẩm nào phù hợp.</p>
    </div>
@else
    <h2 class="mb-4">Danh sách sản phẩm</h2>

    {{-- Form Lọc sản phẩm --}}
    <form method="GET" action="{{ route('product') }}" class="mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <select name="loai" class="form-select">
                    <option value="">-- Chọn loại sản phẩm --</option>
                    @foreach($loaiSPs as $loai)
                        <option value="{{ $loai->LSP_MA }}" {{ request('loai') == $loai->LSP_MA ? 'selected' : '' }}>
                            {{ $loai->LSP_TEN }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <input type="text" name="dotuoi" class="form-control" placeholder="Độ tuổi" value="{{ request('dotuoi') }}">
            </div>
            <div class="col-md-3">
                <select name="gioitinh" class="form-select">
                    <option value="">-- Giới tính --</option>
                    <option value="Bé trai" {{ request('gioitinh')=='Bé trai'?'selected':'' }}>Bé trai</option>
                    <option value="Bé gái" {{ request('gioitinh')=='Bé gái'?'selected':'' }}>Bé gái</option>
                    <option value="Cả hai" {{ request('gioitinh')=='Cả hai'?'selected':'' }}>Cả hai</option>
                </select>
            </div>
            <div class="col-md-3 d-grid">
                <button class="btn btn-primary">Lọc</button>
            </div>
        </div>
    </form>

    {{-- Danh sách sản phẩm chính (Hiển thị sản phẩm được chọn từ Chatbot) --}}
    <div class="row">
        @forelse($sanPhams as $sp)
        <div class="col-md-3">
            <div class="card h-100 shadow-sm">
                <img src="{{ $sp->SP_HINHANH }}" class="card-img-top" alt="{{ $sp->SP_TEN }}" style="height: 200px; object-fit: contain;">
                
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $sp->SP_TEN }}</h5>
                    <p class="card-text text-danger fw-bold">{{ number_format($sp->SP_GIA,0,',','.') }} VND</p>
                    <p class="card-text"><small>Độ tuổi: {{ $sp->SP_DOTUOI }} | Giới tính: {{ $sp->SP_GIOITINH }}</small></p>

                    <div class="mt-auto d-flex gap-2">
                        <button type="button" class="btn btn-outline-primary flex-grow-1" 
                            data-bs-toggle="modal" 
                            data-bs-target="#productModal"
                            data-name="{{ $sp->SP_TEN }}"
                            data-price="{{ number_format($sp->SP_GIA,0,',','.') }} VND"
                            data-age="{{ $sp->SP_DOTUOI }}"
                            data-gender="{{ $sp->SP_GIOITINH }}"
                            data-images='@json($sp->listImages)'
                            data-reviews='@json($sp->formatted_reviews)'>
                            Xem chi tiết
                        </button>

                        <form action="{{ route('cart.add', $sp->SP_MA) }}" method="POST">
                            @csrf
                            <button class="btn btn-outline-success"><i class="bi bi-cart-plus"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
            <p>Không có sản phẩm nào phù hợp.</p>
        @endforelse
    </div>

    {{-- PHẦN BỔ SUNG: Hiển thị các sản phẩm khác cùng độ tuổi (Khi bấm từ Chatbot) --}}
    @if(isset($otherProductsForAge) &&$otherProductsForAge->count() > 0)
        <div class="mt-5 pt-3 border-top">
            <h4 class="mb-4 text-secondary">Ngoài ra còn có các sản phẩm phù hợp với độ tuổi:</h4>
            <div class="row">
                @foreach($otherProductsForAge as $p)
                <div class="col-md-3 mb-4">
                    <div class="card h-100 shadow-sm">
                        <img src="{{ $p->SP_HINHANH }}" class="card-img-top" alt="{{ $p->SP_TEN }}" style="height: 200px; object-fit: contain;">
                        
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $p->SP_TEN }}</h5>
                            <p class="card-text text-danger fw-bold">{{ number_format($p->SP_GIA,0,',','.') }} VND</p>
                            <p class="card-text"><small>Độ tuổi: {{ $p->SP_DOTUOI ?? 'Đang cập nhật' }} | Giới tính: {{ $p->SP_GIOITINH }}</small></p>

                            <div class="mt-auto">
                                <a href="{{ route('product') . '?focus_sp=' . $p->SP_MA }}" class="btn btn-outline-primary w-100">Xem sản phẩm này</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    @endif

@endif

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

{{-- JavaScript xử lý sự kiện hiển thị Modal và đồng bộ viền xanh thumbnail --}}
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