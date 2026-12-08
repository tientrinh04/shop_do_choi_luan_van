<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\NhaVanChuyen;
use App\Models\NhaSanXuat;
use App\Models\DonVanChuyen;
use Illuminate\Support\Facades\Auth;

class PartnerController extends Controller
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

    public function index(Request $request)
    {
        $this->checkAdmin();
        // Lấy giá trị tìm kiếm từ request
        $searchProducer = $request->input('searchProducer');
        $searchShipper  = $request->input('searchShipper');
        $searchDonVi    = $request->input('searchDonVi');

        // Danh sách Nhà sản xuất
        $producers = NhaSanXuat::query()
            ->when($searchProducer, fn($q) => $q->where('NSX_TEN', 'like', "%$searchProducer%"))
            ->orderBy('NSX_MA')
            ->get();

        // Danh sách Nhà vận chuyển
        $shippers = NhaVanChuyen::query()
            ->when($searchShipper, fn($q) => $q->where('NVC_TEN', 'like', "%$searchShipper%"))
            ->orderBy('NVC_MA')
            ->get();

        // Danh sách Đơn vận chuyển
        $donvanchuyen = DonVanChuyen::query()
            ->when($searchDonVi, fn($q) => $q->where('DVC_TEN', 'like', "%$searchDonVi%"))
            ->orderBy('DVC_MA') 
            ->get();


        return view('admin.partners.index', compact(
            'producers',
            'shippers',
            'donvanchuyen',
            'searchProducer',
            'searchShipper',
            'searchDonVi'
        ));
    }
}
