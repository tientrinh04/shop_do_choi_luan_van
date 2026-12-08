<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Shop Đồ Chơi')</title>

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
    body {
        background-color: #fffdf7;
    }
    .navbar-brand {
        font-size: 1.4rem;
    }
    .nav-link.active {
        font-weight: bold; 
    }

    .nav-btn {
        width: 120px;
        text-align: center;
    }

    @media (max-width: 991px) {
        .nav-btn {
            width: 120px; 
            margin-left: 0 !important;
            margin-top: 10px;
        }
    }

    .alibaba-search-form{
        border: 2px solid #ff69b4;
        border-radius: 50px;
        padding: 5px 20px;
        display: flex;
        align-items: center;
        background: #fff;
    }
    .input-wrapper {
        display: flex;
        flex-direction: column;
        flex-grow: 1;
        padding-right: 10px;
    }
    .alibaba-search-input {
        border: none !important;
        box-shadow: none !important;
        font-size: 16px;
    }
    .image-search-trigger {
        display: flex;
        align-items: center;
        font-size: 14px;
        color: #666;
        cursor: pointer;
        padding-top: 10px; 
    }
    .camera-icon{
        font-size:20px;
        margin-right:8px;
        line-height:1;
        padding: 0px 0px 5px 10px;
    }
    .btn-search-alibaba{
        background: linear-gradient(90deg, #ff69b4, #ff1493);
        color: white;
        border: none;
        border-radius: 50px;
        padding: 8px 30px;
        font-weight: bold;
    }
    /* Hiệu ứng đổi màu chữ khi di chuột vào */
    .image-search-trigger:hover, 
    .image-search-trigger:hover .camera-icon {
        color: #ff1493 !important;
    }

    /* Khu vực tải ảnh ẩn mặc định */
    #upload-area {
        display: none;
        margin-top: -33px;
        padding: 10px;
        border-top: 1px solid #eee;
        text-align: center;
        animation: fade .3s;
    }

    @keyframes fade{
        from{
            opacity:0;
            transform:translateY(-10px);
        }
        to{
            opacity:1;
            transform:translateY(0);
        }
    }

    /* --- CSS CHO TRỢ LÝ ẢO (AI CHATBOT) --- */
    .chatbot-toggler {
        position: fixed;
        bottom: 25px;
        right: 25px;
        outline: none;
        border: none;
        height: 55px;
        width: 55px;
        display: flex;
        cursor: grab; /* Thay đổi con trỏ thành bàn tay nắm để thể hiện có thể kéo */
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: linear-gradient(135deg, #ff69b4, #ff1493);
        color: white;
        box-shadow: 0 4px 15px rgba(255, 20, 147, 0.4);
        z-index: 9999;
        user-select: none;
        touch-action: none;
        transition: transform 0.2s ease;
    }
    .chatbot-toggler:active {
        cursor: grabbing;
    }
    .chatbot-toggler:hover {
        transform: scale(1.08);
    }
    .chatbot-toggler i {
        font-size: 26px;
    }
    .chatbot-container {
        position: fixed;
        bottom: 95px;
        right: 25px;

        width: 350px;
        height: 400px;

        min-width: 300px;
        min-height: 350px;

        max-width: 90vw;
        max-height: 85vh;

        background: #fff;
        border-radius: 15px;
        overflow: hidden;

        box-shadow: 0 5px 25px rgba(0, 0, 0, 0.15);
        z-index: 9999;
        display: none;

        /* Cho phép kéo giãn khung chat */
        resize: both;
    }
    .chatbot-header {
        background: linear-gradient(135deg, #ff69b4, #ff1493);
        color: white;
        padding: 12px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        cursor: grab;
        user-select: none;
        touch-action: none;
    }
    .chatbot-header:active {
        cursor: grabbing;
    }
    .chatbot-body {
        height: calc(100% - 110px);
        padding: 15px;
        overflow-y: auto;
        background: #fffdf7;
        font-size: 14px;
    }
    .chat-message {
        margin-bottom: 10px;
        display: flex;
    }
    .chat-message.bot {
        justify-content: flex-start;
    }
    .chat-message.user {
        justify-content: flex-end;
    }
    .chat-bubble {
        max-width: 80%;
        padding: 8px 12px;
        border-radius: 12px;
        word-wrap: break-word;
    }
    .chat-message.bot .chat-bubble {
        background: #f1f0f0;
        color: #333;
        border-bottom-left-radius: 2px;
    }
    .chat-message.user .chat-bubble {
        background: #ff1493;
        color: white;
        border-bottom-right-radius: 2px;
    }
    .chatbot-footer {
        padding: 10px;
        background: #fff;
        border-top: 1px solid #eee;
        display: flex;
        gap: 8px;
    }
    .chatbot-footer input {
        border-radius: 20px;
        font-size: 14px;
    }
    .chatbot-footer button {
        border-radius: 50%;
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #ff1493;
        border: none;
        color: white;
    }
    .chatbot-container {
        display: none;
        flex-direction: column;
    }

    .chatbot-container[style*="display: flex"] {
        display: flex !important;
    }

    .chatbot-header {
        flex-shrink: 0;
    }

    .chatbot-footer {
        flex-shrink: 0;
    }
</style>

</head>
<body>
    {{-- Header --}}
    <header>
        <nav class="navbar navbar-expand-lg navbar-light flex-column" style="background-color: #f8c8dc;">
            <div class="container-fluid px-4 w-100">
                <!-- Logo bên trái -->
                <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('home') }}">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" style="height: 80px;" class="me-2 rounded-circle"> 
                    Shop Đồ Chơi
                </a>

                <!-- Toggler cho mobile -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Navbar nội dung -->
                <div class="collapse navbar-collapse w-100" id="navbarNav">
                    <ul class="navbar-nav mx-auto fs-5">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Trang chủ</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('product') ? 'active' : '' }}" href="{{ route('product') }}">Sản phẩm</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('promotions') ? 'active' : '' }}" href="{{ route('promotions') }}">Khuyến mãi</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link 
                                {{ request()->routeIs('orders.index') 
                                || request()->routeIs('order.history.detail') 
                                || request()->routeIs('order.review') 
                                || request()->routeIs('order.review.submit') 
                                    ? 'active' : '' }}"
                            href="{{ route('orders.index') }}">
                            Xem lịch sử mua hàng
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('cart') ? 'active' : '' }}" href="{{ route('cart') }}">
                                <i class="bi bi-cart3 fs-5"></i> Giỏ hàng 
                            </a>
                        </li>
                    </ul>

                    <!-- Tài khoản bên phải -->
                    <ul class="navbar-nav ms-auto">
                       @php
                            $kh = Auth::guard('khachhang')->user();
                        @endphp
                            @if($kh)
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle fs-5 fw-semibold" href="#" role="button" data-bs-toggle="dropdown">
                                        <i class="bi bi-person-circle fs-3 me-1"></i> {{ $kh->KH_TEN }}
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end p-2">
                                        <li>
                                            <form action="{{ route('auth.logout') }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-danger w-100 text-center" style="border:none;">
                                                    Đăng xuất
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </li>
                            @else
                                <li class="nav-item">
                                    <a class="btn btn-outline-primary nav-btn" href="{{ route('register') }}">
                                        Đăng ký
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="btn btn-outline-success nav-btn ms-4" href="{{ route('login') }}">
                                        Đăng nhập
                                    </a>
                                </li>
                            @endif
                    </ul>
                </div>
            </div>

            <div class="container-fluid px-3 py-2 d-flex justify-content-center">
                <form class="alibaba-search-form w-50" action="{{ route('product') }}" method="GET" autocomplete="off">
                    
                    <div class="input-wrapper">
                        <input class="form-control alibaba-search-input" type="search" name="search" placeholder="Tìm kiếm sản phẩm (Ví dụ: Sách, Ô tô đồ chơi,...)">
                        
                        <div class="image-search-trigger" onclick="toggleImageSearch()">
                            <span class="camera-icon">📷</span>
                            <span>Tìm kiếm bằng hình ảnh</span>
                        </div>
                    </div>

                    <button class="btn btn-search-alibaba" type="submit">Tìm kiếm</button>
                    
                    <div id="suggestions" class="list-group position-absolute w-100" style="top:110%; left:0; z-index:1000;"></div>
                </form>
            </div>
        </nav>
    </header>
    <div id="upload-area" class="container py-3" style="display:none;">
    <div class="w-50 mx-auto">

       <form action="{{ route('image.search') }}"
            method="POST"
            enctype="multipart/form-data"
            class="card shadow-sm p-3">

            @csrf

            <h5 class="mb-3 text-center">
                Tìm kiếm bằng hình ảnh
            </h5>

            <input type="file"
                name="image"
                accept="image/*"
                class="form-control mb-3"
                required>

            <button type="submit" class="btn btn-search-alibaba w-100">
                Tìm bằng hình ảnh
            </button>

        </form>
    </div>
</div>
    
    {{-- Nội dung --}}
    <main class="container py-4">
        @yield('content')
    </main>

    {{-- Trợ lý ảo Widget (Nút tròn có thể kéo thả) --}}
    <button class="chatbot-toggler" id="chatbotToggler" title="Trợ lý ảo hỗ trợ">
        <i class="bi bi-robot"></i>
    </button>

    <div class="chatbot-container" id="chatbotContainer">
        <div class="chatbot-header" id="chatbotHeader">
            <h6 class="mb-0 fw-bold"><i class="bi bi-stars me-1"></i> Trợ lý Shop Đồ Chơi</h6>
            <button type="button" class="btn-close btn-close-white" onclick="toggleChatbot()"></button>
        </div>
        <div class="chatbot-body" id="chatbotBody">
            <div class="chat-message bot">
                <div class="chat-bubble">Xin chào! Em là trợ lý ảo của Shop Đồ Chơi. Em có thể giúp gì cho anh/chị ạ? 😊</div>
            </div>
        </div>
        <div class="chatbot-footer">
            <input type="text" id="chatInput" class="form-control form-control-sm" placeholder="Nhập tin nhắn..." onkeypress="handleChatEnter(event)">
            <button type="button" onclick="sendChatMessage()"><i class="bi bi-send-fill"></i></button>
        </div>
    </div>

    {{-- Footer --}}
    <footer class="bg-white text-dark pt-5 pb-3 mt-2 border-top shadow-sm">
        <div class="container-fluid px-3 px-md-5">
            <div class="row row-cols-1 row-cols-md-4 g-4 text-center text-md-start align-items-stretch">

                <!-- Cột 1: Về chúng tôi -->
                <div class="col d-flex flex-column h-100">
                    <div class="flex-grow-1">
                        <h5 class="text-uppercase mb-3">Về chúng tôi</h5>
                    <p class="small mb-1 d-flex align-items-center">
                            <img src="{{ asset('images/logo.png') }}" alt="Logo" style="height: 60px;" class="me-2 rounded-circle">
                            <strong class="mb-0">Shop Đồ Chơi Trẻ Em</strong>
                        </p>
                        <p class="small mb-0">
                            Cung cấp đồ chơi an toàn, phát triển trí tuệ và sáng tạo cho trẻ. Giao hàng toàn quốc.
                        </p>
                    </div>
                </div>

                <!-- Cột 2: Liên hệ -->
                <div class="col d-flex flex-column h-100">
                    <div class="flex-grow-1">
                        <h5 class="text-uppercase mb-3">Liên hệ</h5>
                        <ul class="list-unstyled small mb-0">
                            <li><i class="bi bi-geo-alt-fill me-2"></i> Đường 3/2, Ninh Kiều, Cần Thơ</li>
                            <li><i class="bi bi-telephone-fill me-2"></i> 0123 456 789</li>
                            <li><i class="bi bi-envelope-fill me-2"></i> tienb2203478@student.ctu.edu.vn</li>
                            <li><i class="bi bi-clock-fill me-2"></i> T2 - CN: 7:00 - 21:00</li>
                        </ul>
                    </div>
                </div>

                <!-- Cột 3: Mạng xã hội -->
                <div class="col d-flex flex-column h-100">
                    <div class="flex-grow-1">
                        <h5 class="text-uppercase mb-3">Mạng xã hội</h5>
                        <div class="d-flex justify-content-center justify-content-md-start gap-3 fs-4 align-items-center">
                            <a href="https://facebook.com" class="text-primary" target="_blank" title="Facebook">
                                <i class="bi bi-facebook"></i>
                            </a>
                            <a href="https://zalo.me" style="color: #0180cf;" target="_blank" title="Zalo">
                                <i class="bi bi-chat-dots-fill"></i>
                            </a>
                            <a href="https://tiktok.com" class="text-dark" target="_blank" title="TikTok">
                                <i class="bi bi-tiktok"></i>
                            </a>
                            <a href="https://youtube.com" class="text-danger" target="_blank" title="YouTube">
                                <i class="bi bi-youtube"></i>
                            </a>
                            <a href="https://instagram.com" style="color: #e1306c;" target="_blank" title="Instagram">
                                <i class="bi bi-instagram"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Cột 4: Đăng ký -->
                <div class="col d-flex flex-column h-100">
                    <div class="flex-grow-1 d-flex flex-column justify-content-between">
                        <h5 class="text-uppercase mb-3">Đăng ký để mua sắm</h5>
                        <form action="{{ route('subscribe') }}" method="POST" class="d-flex flex-column h-100">
                            @csrf
                            <p class="small mb-2">Nhập email để trải nghiệm ưu đãi hấp dẫn và cập nhật sản phẩm mới nhất.</p>
                            <div class="mb-2">
                                <input type="email" name="email" class="form-control form-control-sm" placeholder="Nhập email của bạn" required>
                            </div>
                            <button type="submit" class="btn btn-dark btn-sm w-100 mt-auto">Đăng ký</button>
                        </form>
                    </div>
                </div>

            </div>

            <hr class="my-4 border-secondary">

            <div class="row">
                <div class="col-12 text-center small">
                    © {{ date('Y') }} Shop Đồ Chơi Trẻ Em. All rights reserved.
                </div>
            </div>
        </div>
    </footer>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
function toggleImageSearch() {
    let area = document.getElementById("upload-area");
    let trigger = document.querySelector(".image-search-trigger");

    if (area.style.display == "none" || area.style.display == "") {
        area.style.display = "block";
        trigger.style.color = "#ff1493";
        trigger.querySelector(".camera-icon").style.color = "#ff1493";
    } else {
        area.style.display = "none";
        trigger.style.color = "#666";
        trigger.querySelector(".camera-icon").style.color = "#666";
    }
}

// Bấm ra ngoài thì tự đóng phần tìm kiếm ảnh
document.addEventListener("click", function (e) {
    let area = document.getElementById("upload-area");
    let trigger = document.querySelector(".image-search-trigger");

    if (area.style.display == "block") {
        if (!area.contains(e.target) && !trigger.contains(e.target)) {
            area.style.display = "none";
            trigger.style.color = "#666";
            trigger.querySelector(".camera-icon").style.color = "#666";
        }
    }
});

// --- SCRIPT CHO TRỢ LÝ ẢO ---
const chatbotContainer = document.getElementById("chatbotContainer");
const chatbotToggler = document.getElementById("chatbotToggler");

let isChatboxOpen = false;

// Hàm mở/đóng khung chat kèm theo việc căn chỉnh vị trí khung chat đi theo nút tròn khi nút tròn bị kéo đi nơi khác
function toggleChatbot() {
    let box = chatbotContainer;
    if (box.style.display === "none" || box.style.display === "") {
        box.style.display = "block";
        isChatboxOpen = true;
        updateChatboxPosition();
    } else {
        box.style.display = "none";
        isChatboxOpen = false;
    }
}

// Tự động neo khung chat nằm ngay phía trên nút tròn khi nút tròn được kéo đi vị trí mới
function updateChatboxPosition() {
    const togglerRect = chatbotToggler.getBoundingClientRect();
    chatbotContainer.style.left = (togglerRect.left - 300) + "px"; // Canh chỉnh khung chat lệch sang trái một chút cho gọn
    chatbotContainer.style.top = (togglerRect.top - 315) + "px";  // Đặt khung chat nổi lên trên nút tròn
    chatbotContainer.style.bottom = "auto";
    chatbotContainer.style.right = "auto";
}

function sendChatMessage() {
    let input = document.getElementById("chatInput");
    let text = input.value.trim();
    if (!text) return;

    let body = document.getElementById("chatbotBody");

    // Hiển thị tin nhắn của người dùng lên khung chat
    body.innerHTML += `<div class="chat-message user"><div class="chat-bubble">${escapeHtml(text)}</div></div>`;
    input.value = "";
    body.scrollTop = body.scrollHeight;

    // Hiển thị trạng thái đang suy nghĩ của trợ lý ảo
    let loadingId = "loading-" + Date.now();
    body.innerHTML += `<div class="chat-message bot" id="${loadingId}"><div class="chat-bubble text-muted"><em>Đang suy nghĩ...</em></div></div>`;
    body.scrollTop = body.scrollHeight;

    // Gửi yêu cầu AJAX tới Laravel Backend
    fetch("{{ route('chat.send') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({ message: text })
    })
    .then(response => response.json())
    .then(data => {
        // Xóa dòng "Đang suy nghĩ..."
        document.getElementById(loadingId).remove();

        // Thêm câu trả lời từ AI vào khung chat
        body.innerHTML += `<div class="chat-message bot"><div class="chat-bubble">${data.reply}</div></div>`;
        body.scrollTop = body.scrollHeight;
    })
    .catch(error => {
        document.getElementById(loadingId).remove();
        body.innerHTML += `<div class="chat-message bot"><div class="chat-bubble">Dạ, có lỗi kết nối rồi ạ, anh/chị thử lại giúp em nhé!</div></div>`;
        body.scrollTop = body.scrollHeight;
    });
}
function handleChatEnter(e) {
    if (e.key === "Enter") {
        sendChatMessage();
    }
}

function escapeHtml(text) {
    let map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, function(m) { return map[m]; });
}

// --- TÍNH NĂNG KÉO THẢ CHUNG (DÙNG CHO CẢ NÚT TRÒN VÀ KHUNG CHAT) ---
function makeDraggable(element, handleElement, onDragCallback) {
    let isDragging = false;
    let startX, startY, initialLeft, initialTop;
    let animationFrameId = null;
    let hasMoved = false; // Phân biệt giữa bấm để click mở chat hay bấm để kéo

    function startDrag(clientX, clientY) {
        isDragging = true;
        hasMoved = false;
        startX = clientX;
        startY = clientY;

        const rect = element.getBoundingClientRect();
        element.style.left = rect.left + "px";
        element.style.top = rect.top + "px";
        element.style.bottom = "auto";
        element.style.right = "auto";

        initialLeft = parseFloat(element.style.left);
        initialTop = parseFloat(element.style.top);
    }

    function onDrag(clientX, clientY) {
        if (!isDragging) return;
        const dx = clientX - startX;
        const dy = clientY - startY;

        if (Math.abs(dx) > 3 || Math.abs(dy) > 3) {
            hasMoved = true; // Đã di chuyển chuột kha khá -> tính là đang kéo
        }

        if (animationFrameId) {
            cancelAnimationFrame(animationFrameId);
        }

        animationFrameId = requestAnimationFrame(() => {
            element.style.left = (initialLeft + dx) + "px";
            element.style.top = (initialTop + dy) + "px";
            if (onDragCallback) onDragCallback();
        });
    }

    function stopDrag() {
        isDragging = false;
        if (animationFrameId) {
            cancelAnimationFrame(animationFrameId);
        }
    }

    // Sự kiện chuột (Mouse Events)
    handleElement.addEventListener("mousedown", (e) => {
        startDrag(e.clientX, e.clientY);
        function onMouseMove(e) { onDrag(e.clientX, e.clientY); }
        function onMouseUp(e) {
            stopDrag();
            document.removeEventListener("mousemove", onMouseMove);
            document.removeEventListener("mouseup", onMouseUp);
        }
        document.addEventListener("mousemove", onMouseMove);
        document.addEventListener("mouseup", onMouseUp);
    });

    // Sự kiện cảm ứng (Touch Events)
    handleElement.addEventListener("touchstart", (e) => {
        if (e.touches.length === 1) {
            startDrag(e.touches[0].clientX, e.touches[0].clientY);
            function onTouchMove(e) { 
                if (e.touches.length === 1) onDrag(e.touches[0].clientX, e.touches[0].clientY); 
            }
            function onTouchEnd(e) {
                stopDrag();
                document.removeEventListener("touchmove", onTouchMove);
                document.removeEventListener("touchend", onTouchEnd);
            }
            document.addEventListener("touchmove", onTouchMove, { passive: false });
            document.addEventListener("touchend", onTouchEnd);
        }
    });

    return {
        hasMoved: () => hasMoved
    };
}

// 1. Kéo thả cho khung chat (kéo bằng thanh tiêu đề)
makeDraggable(chatbotContainer, document.getElementById("chatbotHeader"));

// 2. Kéo thả cho nút tròn (kéo bằng chính nút tròn)
const togglerDrag = makeDraggable(chatbotToggler, chatbotToggler, () => {
    // Khi nút tròn đang được kéo, nếu khung chat đang mở thì dịch chuyển khung chat theo luôn
    if (isChatboxOpen) {
        updateChatboxPosition();
    }
});

// Chặn việc click mở chat nếu người dùng đang thực hiện thao tác kéo nút tròn
chatbotToggler.addEventListener("click", (e) => {
    if (togglerDrag.hasMoved()) {
        e.stopImmediatePropagation();
        e.preventDefault();
    } else {
        toggleChatbot();
    }
});
</script>
</body>
</html>