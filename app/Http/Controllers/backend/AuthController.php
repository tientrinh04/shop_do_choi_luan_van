<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KhachHang;
use App\Models\NhanVien;
use App\Models\GioHang;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    // Hiển thị form login
    public function showLoginForm()
    {
        return view('backend.login');
    }

    // Xử lý login
    public function login(Request $request)
    {
        if (!$request->email || !$request->password) {
            return back()->with('error', 'Vui lòng điền đầy đủ email và mật khẩu.')->withInput();
        }

        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        // 1. Kiểm tra khách hàng trước
        $user = KhachHang::where('KH_EMAIL', $request->email)->first();
        if ($user) {
            if ($request->password !== $user->KH_MATKHAU) {
                return back()->with('error', 'Email hoặc mật khẩu không chính xác.')->withInput();
            }

            // Lấy giỏ hàng đang có trong session của khách vãng lai trước khi regenerate session
            $oldCart = session()->get('cart', []);

            Auth::guard('khachhang')->login($user);
            $request->session()->regenerate();

            // GỘP GIỎ HÀNG TỪ SESSION VÀO DATABASE (GỘP CHỨ KHÔNG XÓA ĐỒ CŨ)
            if (!empty($oldCart)) {
                $gioHang = GioHang::where('KH_MA', $user->KH_MA)->first();
                if (!$gioHang) {
                    $lastGH = GioHang::selectRaw('MAX(CAST(SUBSTRING(GH_MA,3) AS UNSIGNED)) as max_number')->first();
                    $newGHNumber = $lastGH->max_number ? $lastGH->max_number + 1 : 1;
                    $gh_ma = 'GH' . str_pad($newGHNumber, 3, '0', STR_PAD_LEFT);

                    $gioHang = GioHang::create([
                        'GH_MA' => $gh_ma,
                        'KH_MA' => $user->KH_MA,
                    ]);
                }

                foreach ($oldCart as $spMa => $item) {
                    $exist = DB::table('chitiet_gh')
                        ->where('GH_MA', $gioHang->GH_MA)
                        ->where('SP_MA', $spMa)
                        ->first();

                    if ($exist) {
                        // Nếu sản phẩm đã có sẵn trong giỏ hàng DB -> Cộng dồn số lượng lên
                        DB::table('chitiet_gh')
                            ->where('GH_MA', $gioHang->GH_MA)
                            ->where('SP_MA', $spMa)
                            ->update(['CTGH_SL' => $exist->CTGH_SL + $item['qty']]);
                    } else {
                        // Nếu là sản phẩm mới từ session -> Thêm vào giỏ hàng DB (giữ nguyên các món cũ khác)
                        DB::table('chitiet_gh')->insert([
                            'GH_MA' => $gioHang->GH_MA,
                            'SP_MA' => $spMa,
                            'CTGH_SL' => $item['qty'],
                            'CTGH_DG' => $item['price']
                        ]);
                    }
                }
                session()->forget('cart'); // Xóa giỏ hàng tạm sau khi đã đẩy vào DB thành công
            }

            return redirect('/home')->with('success', 'Đăng nhập thành công với tư cách Khách hàng!');
        }

        // 2. Kiểm tra nhân viên
        $nhanvien = NhanVien::where('NV_EMAIL', $request->email)->first();
        if ($nhanvien) {
            if ($request->password !== $nhanvien->NV_MATKHAU) {
                return back()->with('error', 'Email hoặc mật khẩu không chính xác.')->withInput();
            }

            Auth::guard('nhanvien')->login($nhanvien);
            $request->session()->regenerate();

            if ($nhanvien->CV_MA === 'CV000') {
                return redirect()->route('admin.dashboard')->with('success', 'Đăng nhập thành công với tư cách Admin!');
            } else {
                return redirect()->route('admin.dashboard')->with('success', 'Đăng nhập thành công với tư cách Nhân viên!');
            }
        }

        return back()->with('error', 'Email hoặc mật khẩu không chính xác.')->withInput();
    }

    // Logout
    public function logout(Request $request)
    {
        if (Auth::guard('khachhang')->check()) {
            Auth::guard('khachhang')->logout();
        }
        if (Auth::guard('nhanvien')->check()) {
            Auth::guard('nhanvien')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/home')->with('success', 'Đăng xuất thành công!');
    }

    // Hiển thị form đăng ký
    public function showSignupForm()
    {
        return view('backend.register');
    }

    // Xử lý đăng ký
    public function handleSignup(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:KHACHHANG,KH_EMAIL',
            'password' => 'required|string|confirmed|min:6',
        ], [
            'email.unique' => 'Email này đã được đăng ký.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
            'password.min' => 'Mật khẩu phải từ 6 ký tự.',
        ]);

        $lastNumber = KhachHang::selectRaw('MAX(CAST(SUBSTRING(KH_MA,3) AS UNSIGNED)) as max_number')
            ->first()
            ->max_number;

        $newNumber = $lastNumber ? $lastNumber + 1 : 1;
        $kh_ma = 'KH' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);

        $khachhang = KhachHang::create([
            'KH_MA' => $kh_ma,
            'KH_TEN' => trim($request->name),
            'KH_EMAIL' => trim($request->email),
            'KH_MATKHAU' => $request->password,
            'KH_NGAYDK' => now(),
            'KH_AVATAR' => null,
            'KH_DIACHI' => $request->address ?? null,
            'KH_SDT' => $request->phone ?? null,
        ]);

        $lastGH = GioHang::selectRaw('MAX(CAST(SUBSTRING(GH_MA,3) AS UNSIGNED)) as max_number')->first();
        $newGHNumber = $lastGH->max_number ? $lastGH->max_number + 1 : 1;
        $gh_ma = 'GH' . str_pad($newGHNumber, 3, '0', STR_PAD_LEFT);

        GioHang::create([
            'GH_MA' => $gh_ma,
            'KH_MA' => $khachhang->KH_MA,
        ]);

        return redirect()->route('login')->with('success', 'Đăng ký thành công và giỏ hàng đã được tạo tự động!');
    }
}