<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SanPhamController;
use App\Http\Controllers\backend\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\KhuyenMaiController;
use App\Http\Controllers\OrderController;


//Trang chủ
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/home', [HomeController::class, 'index'])->name('home');

//Trang sản phẩm
Route::get('/product', [SanPhamController::class, 'index'])->name('product');
Route::get('/product/{spMa}', [SanPhamController::class, 'show'])->name('product.show');

//Gựi ý sản phẩm khi tìm kiếm
Route::get('/search-suggestions', [SanPhamController::class, 'searchSuggestions'])->name('search.suggestions');

//Trang khuyến mãi
Route::get('/promotions', [KhuyenMaiController::class, 'index'])->name('promotions');


// Xem giỏ hàng
Route::get('/cart', [CartController::class, 'index'])->name('cart');

// Các thao tác thêm, sửa, xóa sản phẩm trong giỏ hàng
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/update/{id}', [CartController::class, 'updateQty'])->name('cart.updateQty');

// === BỔ SUNG ROUTE NÀY CHO TÍNH NĂNG MÃ GIẢM GIÁ SẢN PHẨM ===
Route::post('/cart/apply-product-promotion', [CartController::class, 'applyProductPromotion'])->name('cart.applyProductPromotion')
;
Route::post('/cart/confirm-qr-payment', [\App\Http\Controllers\CartController::class, 'confirmQrPayment'])
    ->name('cart.confirmQrPayment');

// Xử lý đặt hàng trực tiếp (dành cho khách hàng đã đăng nhập)
Route::post('/cart/checkout', [CartController::class, 'checkout'])
    ->middleware('auth:khachhang')
    ->name('cart.checkout');
    
//Xem lịch sử mua hàng
Route::middleware(['auth:khachhang'])->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/order-history/{id}', [OrderController::class, 'show'])->name('order.history.detail');
    Route::patch('/orders/{id}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

    // Route đánh giá
    Route::get('/order-review/{id}', [OrderController::class, 'review'])->name('order.review');
    Route::post('/order-review/{id}', [OrderController::class, 'submitReview'])->name('order.review.submit');
});


// Đăng nhập
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');     
Route::post('/login', [AuthController::class, 'login'])->name('auth.login.submit');  

//Đăng xuất  
Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

// Đăng ký
Route::get('/register', [AuthController::class, 'showSignupForm'])->name('register');
Route::post('/register', [AuthController::class, 'handleSignup'])->name('register.submit');



use Illuminate\Http\Request;

Route::post('/subscribe', function (Request $request) {
    $email = $request->input('email');
    return redirect()->route('register', ['email' => $email]);
})->name('subscribe');

// đăng nhập admin
Route::prefix('admin')->middleware('auth:nhanvien')->group(function () {
    Route::get('/layout', function () {
        return view('admin.layout'); 
    })->name('admin.layout');
});

//Trang chủ
use App\Http\Controllers\Admin\DashboardController;

Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->name('admin.dashboard')
    ->middleware('auth:nhanvien');


// Quản lý báo cáo
use App\Http\Controllers\Admin\ReportController;

Route::prefix('admin')
    ->middleware('auth:nhanvien')
    ->name('admin.')
    ->group(function () {

        // Trang báo cáo
        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports');

        // Xuất PDF
        Route::get('/reports_pdf', [ReportController::class, 'exportPdf'])
            ->name('reports_pdf');
});

use App\Http\Controllers\Admin\StaffController;

// Quản lý tài khoản cá nhân
Route::prefix('admin')->middleware('auth:nhanvien')->name('admin.')->group(function () {
    // Profile admin trước
    Route::get('staffs/profile', [StaffController::class, 'profile'])->name('staffs.profile');
    Route::post('staffs/profile/update', [StaffController::class, 'updateProfile'])->name('staffs.profile.update');
});

// QL Nhân viên
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('staffs', StaffController::class)->only([
        'index', 'create', 'store', 'edit', 'update', 'destroy', 'show'
    ]);
});


//QL Khách hàng
use App\Http\Controllers\Admin\CustomerController;

Route::prefix('admin')
    ->middleware('auth:nhanvien')
    ->name('admin.')
    ->group(function () {

        Route::get('/customers', [CustomerController::class, 'index'])
            ->name('customers.index');

        Route::get('/customers/{KH_MA}/edit', [CustomerController::class, 'edit'])
            ->name('customers.edit');

        Route::put('/customers/{KH_MA}', [CustomerController::class, 'update'])
            ->name('customers.update');

        Route::delete('/customers/{KH_MA}', [CustomerController::class, 'destroy'])
            ->name('customers.destroy');

        Route::get('/customers/{KH_MA}/history', [CustomerController::class, 'history'])
            ->name('customers.history');
    });

//QL Sản phẩm
use App\Http\Controllers\Admin\ProductController;

Route::prefix('admin')->name('admin.')->group(function() {
    Route::resource('products', ProductController::class);
});
Route::get('admin/products/{product}', [ProductController::class, 'show'])->name('admin.products.show');

// QL hóa đơn
use App\Http\Controllers\Admin\InvoiceController;

Route::prefix('admin')->name('admin.')->group(function () {

    Route::resource('invoices', InvoiceController::class);

    Route::get('invoices/{HD_MA}/process',
        [InvoiceController::class,'process'])
        ->name('invoices.process');

    Route::post('invoices/{HD_MA}/process',
        [InvoiceController::class,'updateProcess'])
        ->name('invoices.updateProcess');

    Route::get('invoices/revenue/payment',
        [InvoiceController::class,'revenueByPayment'])
        ->name('invoices.revenue');

});

Route::get('/invoices/{HD_MA}/print', [InvoiceController::class, 'print'])->name('admin.invoices.print');

//QL khuyến mãi
use App\Http\Controllers\Admin\PromotionController;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('promotions', PromotionController::class);
});

//QL kho
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\StockController;

Route::prefix('admin/inventory')->name('admin.inventory.')->group(function () {
    Route::get('/', [InventoryController::class, 'index'])->name('index');

    // Phiếu nhập
    Route::get('receipts', [InventoryController::class, 'receipts'])->name('receipts.index');
    Route::get('receipts/create', [InventoryController::class, 'createReceipt'])->name('receipts.create');
    Route::post('receipts', [InventoryController::class, 'storeReceipt'])->name('receipts.store');
    
    // 👇 THÊM 2 ROUTE NÀY CHO CHỨC NĂNG SỬA PHIẾU NHẬP
    Route::get('receipts/{PN_STT}/edit', [InventoryController::class, 'editReceipt'])->name('receipts.edit');
    Route::put('receipts/{PN_STT}', [InventoryController::class, 'updateReceipt'])->name('receipts.update');

    Route::get('receipts/{PN_STT}', [InventoryController::class, 'receiptDetails'])->name('receipts.show');
    Route::delete('receipts/{PN_STT}', [InventoryController::class, 'destroyReceipt'])->name('receipts.destroy');

    // Nhà phân phối: index, create, store, show, edit, update, destroy
    Route::resource('suppliers', SupplierController::class);

    // Tồn kho: chỉ xem danh sách
    Route::get('stock', [StockController::class, 'index'])->name('stock.index');
    Route::get('stock/export-pdf', [StockController::class, 'exportPdf'])->name('stock.exportPdf');
    
    Route::get('receipts/{PN_STT}/export-pdf', [InventoryController::class, 'exportReceiptPdf'])
    ->name('receipts.exportPdf');
});



// QL đối tác
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\NhaVanChuyenController;
use App\Http\Controllers\Admin\DonVanChuyenController;
use App\Http\Controllers\Admin\NhaSanXuatController;

Route::prefix('admin')
    ->middleware('auth:nhanvien')
    ->name('admin.')
    ->group(function () {

        // dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // partners page
        Route::get('partners', [PartnerController::class,'index'])
            ->name('partners.index');

        // ✅ CRUD producer
        Route::resource('producer', NhaSanXuatController::class);

        // shipping
        Route::resource('shipping', NhaVanChuyenController::class);

        // shipping order
        Route::resource('shipping_order', DonVanChuyenController::class);

        // customers
        Route::get('/customers', [CustomerController::class, 'index'])
            ->name('customers.index');

        // products
        Route::resource('products', ProductController::class);

        // invoices
        Route::resource('invoices', InvoiceController::class);

        // promotions
        Route::resource('promotions', PromotionController::class);
    });

    
//Route::resource chỉ tự động tạo 7 route CRUD cơ bản 
//(index, create, store, show, edit, update, destroy)
 
//Tìm kiếm bằng hình ảnh
use App\Http\Controllers\ImageSearchController;

Route::post('/image-search',
    [ImageSearchController::class,'search'])
    ->name('image.search');


use App\Http\Controllers\ChatbotController;

Route::post('/chatbot/send', [ChatbotController::class, 'handleChat'])->name('chat.send');

