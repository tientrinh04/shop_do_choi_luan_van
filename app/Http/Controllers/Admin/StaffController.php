<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\NhanVien;
use Illuminate\Support\Facades\Auth;

class StaffController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:nhanvien'); 
    }

    // Chỉ admin CV000 được thao tác
    private function checkAdmin()
    {
        $user = Auth::guard('nhanvien')->user();
        if (!$user || $user->CV_MA !== 'CV000') {
            abort(403, 'Chỉ admin mới được phép truy cập.');
        }
    }

    // QL NHÂN VIÊN 

    public function index(Request $request)
    {
        $this->checkAdmin();

        $search = $request->query('search');
        $query = NhanVien::query();

        if ($search) {
            $query->where('NV_TEN', 'like', "%{$search}%")
                  ->orWhere('NV_MA', 'like', "%{$search}%");
        }
        $nhanviens = $query->orderBy('NV_MA')->paginate(10);

        return view('admin.staffs.index', compact('nhanviens', 'search'));

    }

    public function create()
    {
        $this->checkAdmin();
        return view('admin.staffs.create');
    }

    public function store(Request $request)
    {
        $this->checkAdmin();

        $request->validate([
            'NV_MA' => 'required|unique:NHANVIEN,NV_MA|max:10',
            'NV_TEN' => 'required|string|max:255',
            'CV_MA' => 'required|string',
            'NV_EMAIL' => 'required|email|unique:NHANVIEN,NV_EMAIL',
            'NV_TENDANGNHAP' => 'required|unique:NHANVIEN,NV_TENDANGNHAP',
            'NV_MATKHAU' => 'required|string|min:6',
            'NV_AVATAR' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = $request->only(['NV_MA','CV_MA','NV_TEN','NV_DIACHI','NV_SDT','NV_EMAIL','NV_NGAYSINH','NV_TENDANGNHAP']);

        $data['NV_MATKHAU'] = $request->NV_MATKHAU;

        // Xử lý ảnh
        if ($request->hasFile('NV_AVATAR')) {
            $file = $request->file('NV_AVATAR');
            $filename = $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $data['NV_AVATAR'] = 'images/' . $filename;
        }

        NhanVien::create($data);

        return redirect()->route('admin.staffs.index')
                        ->with('success', 'Thêm nhân viên thành công!');
    }

    public function edit($NV_MA)
    {
        $this->checkAdmin();

        $staff = NhanVien::findOrFail($NV_MA);
        return view('admin.staffs.edit', compact('staff'));
    }

    public function update(Request $request, $NV_MA)
    {
        $this->checkAdmin();

        $staff = NhanVien::findOrFail($NV_MA);

        $request->validate([
            'NV_TEN' => 'required|string|max:255',
            'CV_MA' => 'required|string',
            'NV_EMAIL' => "required|email|unique:NHANVIEN,NV_EMAIL,{$staff->NV_MA},NV_MA",
            'NV_TENDANGNHAP' => "required|unique:NHANVIEN,NV_TENDANGNHAP,{$staff->NV_MA},NV_MA",
            'NV_MATKHAU' => 'nullable|string|min:6',
            'NV_AVATAR' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = $request->only([
            'NV_TEN','CV_MA','NV_DIACHI','NV_SDT','NV_EMAIL','NV_NGAYSINH','NV_TENDANGNHAP'
        ]);

        if ($request->filled('NV_MATKHAU')) {
            $data['NV_MATKHAU'] = $request->NV_MATKHAU;
        }

        if ($request->hasFile('NV_AVATAR')) {
            if ($staff->NV_AVATAR && file_exists(public_path($staff->NV_AVATAR))) {
                unlink(public_path($staff->NV_AVATAR));
            }
            $file = $request->file('NV_AVATAR');
            $filename = $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $data['NV_AVATAR'] = 'images/' . $filename;
        }

        $staff->fill($data);
        $staff->save();

        return redirect()->route('admin.staffs.index')
                         ->with('success', 'Cập nhật nhân viên thành công!');
    }

    public function destroy($NV_MA)
    {
        $this->checkAdmin();

        $staff = NhanVien::findOrFail($NV_MA);

        if ($staff->NV_AVATAR && file_exists(public_path($staff->NV_AVATAR))) {
            unlink(public_path($staff->NV_AVATAR));
        }

        $staff->delete();

        return redirect()->route('admin.staffs.index')
                         ->with('success', 'Xóa nhân viên thành công!');
    }

    public function show($NV_MA)
    {
        $this->checkAdmin();

        $staff = NhanVien::findOrFail($NV_MA);
        return view('admin.staffs.show', compact('staff'));
    }

    // QL TÀI KHOẢN NHÂN VIÊN là nhân viên(admin, nhanvien)

    public function profile()
    {
        $user = auth('nhanvien')->user();
        return view('admin.staffs.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth('nhanvien')->user();

        $request->validate([
            'NV_TEN' => 'required|string|max:255',
            'NV_EMAIL' => "required|email|unique:NHANVIEN,NV_EMAIL,{$user->NV_MA},NV_MA",
            'NV_SDT' => 'nullable|string|max:20',
            'NV_MATKHAU' => 'nullable|string|min:6',
            'NV_AVATAR' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = $request->only(['NV_TEN','NV_EMAIL','NV_SDT']);

        if ($request->filled('NV_MATKHAU')) {
            $data['NV_MATKHAU'] = $request->NV_MATKHAU;
        }

        if ($request->hasFile('NV_AVATAR')) {
            if ($user->NV_AVATAR && file_exists(public_path($user->NV_AVATAR))) {
                unlink(public_path($user->NV_AVATAR));
            }
            $file = $request->file('NV_AVATAR');
            $filename = $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $data['NV_AVATAR'] = 'images/' . $filename;
        }

        /** @var \App\Models\NhanVien $user */
        $user->update($data);

        return redirect()->route('admin.staffs.profile')
                        ->with('success', 'Cập nhật thông tin cá nhân thành công!');
    }
}

/* 

@var \App\Models\NhanVien $user
là PHPDoc annotation (chú thích kiểu dữ liệu), không phải lệnh thực thi. 
Nó chỉ có tác dụng với IDE (như PhpStorm, VSCode) hoặc các công cụ phân tích tĩnh của PHP.

Cụ thể:

Mục đích chính: giúp IDE biết biến $user là đối tượng của class \App\Models\NhanVien. Nhờ đó:

IDE sẽ gợi ý các phương thức và thuộc tính của model NhanVien khi bạn gõ $user->....

IDE sẽ cảnh báo lỗi nếu bạn gọi phương thức không tồn tại trên $user.

Không ảnh hưởng đến runtime: PHP vẫn chạy bình thường dù không có dòng này.

Khi nào cần:

Khi biến được gán theo cách mà IDE không chắc chắn kiểu dữ liệu, ví dụ: auth('nhanvien')->user(). 
IDE chỉ biết đây là một object, nhưng không biết chắc là NhanVien.

Khi bạn muốn tăng khả năng đọc và bảo trì code, đặc biệt trong team.
*/
