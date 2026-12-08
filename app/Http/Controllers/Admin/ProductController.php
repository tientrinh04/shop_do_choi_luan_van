<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use App\Models\SanPham;
use App\Models\LoaiSanPham;
use App\Models\NhaSanXuat;
use App\Models\GiaiDoanPhatTrien;
use Carbon\Carbon;

class ProductController extends Controller
{
    private const GOC_CHUP_MAC_DINH = ['Trước', 'Sau', 'Trái', 'Phải'];

    private const MAP_TEN_GOC = [
        'Trước' => 'truoc',
        'Sau'   => 'sau',
        'Trái'  => 'trai',
        'Phải'  => 'phai',
    ];

    private const MAX_FILE_SIZE_KB = 5120; // 5 MB mỗi ảnh

    // Tự động lấy mã lớn nhất trong SANPHAM và tăng lên +1 (vd: SP001 -> SP002)
    private function taoMaSanPhamTuDong(): string
    {
        $prefix = 'SP';
        $soChuSo = 5 - strlen($prefix); // Tổng tối đa 5 ký tự theo CHAR(5)

        $maCuoi = DB::table('SANPHAM')
            ->where('SP_MA', 'like', $prefix . '%')
            ->orderByRaw('CAST(SUBSTRING(SP_MA, ' . (strlen($prefix) + 1) . ') AS UNSIGNED) DESC')
            ->value('SP_MA');

        $soTiepTheo = $maCuoi ? ((int) preg_replace('/\D/', '', $maCuoi) + 1) : 1;

        return $prefix . str_pad((string) $soTiepTheo, $soChuSo, '0', STR_PAD_LEFT);
    }

    // Lấy số thứ tự tiếp theo trong HINHANHSANPHAM (vd: HA001 -> 2)
    private function laySoThuTuHinhAnhTiepTheo(): int
    {
        $prefix = 'HA';

        $maCuoi = DB::table('HINHANHSANPHAM')
            ->where('HA_MA', 'like', $prefix . '%')
            ->orderByRaw('CAST(SUBSTRING(HA_MA, ' . (strlen($prefix) + 1) . ') AS UNSIGNED) DESC')
            ->value('HA_MA');

        return $maCuoi ? ((int) preg_replace('/\D/', '', $maCuoi) + 1) : 1;
    }

    // Định dạng mã hình ảnh 5 ký tự (vd: 1 -> HA001)
    private function dinhDangMaHinhAnh(int $soThuTu): string
    {
        $prefix = 'HA';
        $soChuSo = 5 - strlen($prefix);

        return $prefix . str_pad((string) $soThuTu, $soChuSo, '0', STR_PAD_LEFT);
    }

    // Validate dữ liệu sản phẩm và đổi tên trường ảnh theo góc (Trước, Sau, Trái, Phải)
    private function validateSanPhamRequest(Request $request, bool $isCreate): array
    {
        $rules = [
            'SP_TEN'        => 'required|string|max:100',
            'SP_GIA'        => 'required|numeric|min:0',
            'SP_SOLUONGTON' => 'required|integer|min:0',
            'LSP_MA'        => 'required|exists:LOAISANPHAM,LSP_MA',
            'NSX_MA'        => 'required|exists:NHASANXUAT,NSX_MA',
            'SP_GIOITINH'   => 'nullable|in:Bé trai,Bé gái,Cả hai',
            'SP_HINHANH'    => 'nullable|array',
            'SP_HINHANH.*'  => 'image|mimes:jpg,jpeg,png,webp|max:' . self::MAX_FILE_SIZE_KB,
            'GOC_ANH.*'     => 'nullable|in:Trước,Sau,Trái,Phải',
            'SP_MOTA'       => 'nullable|string|max:200',
            'GDPT_MA'       => 'nullable|exists:GIAIDOANPHATTRIEN,GDPT_MA',
        ];

        if ($isCreate) {
            $rules['SP_MA'] = 'required|string|max:5';
        }

        $validator = Validator::make($request->all(), $rules);

        $files = Arr::wrap($request->file('SP_HINHANH', []));
        $gocGuiLen = Arr::wrap($request->input('GOC_ANH', []));

        $attributeNames = [];
        foreach ($files as $index => $file) {
            $goc = $gocGuiLen[$index] ?? (self::GOC_CHUP_MAC_DINH[$index] ?? 'Trước');
            if (!array_key_exists($goc, self::MAP_TEN_GOC)) {
                $goc = self::GOC_CHUP_MAC_DINH[$index] ?? 'Trước';
            }

            $attributeNames["SP_HINHANH.{$index}"] = "ảnh góc {$goc}";
            $attributeNames["GOC_ANH.{$index}"] = "góc của ảnh thứ " . ($index + 1);
        }

        $validator->setAttributeNames($attributeNames);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return $validator->validated();
    }

    // Lưu hoặc cập nhật ảnh theo 4 góc: Trước, Sau, Trái, Phải
    private function luuDanhSachHinhAnh(Request $request, SanPham $product, bool $isUpdate = false): void
    {
        if (!$request->hasFile('SP_HINHANH')) {
            return;
        }

        $files = Arr::wrap($request->file('SP_HINHANH'));
        $gocChupGuiLen = Arr::wrap($request->input('GOC_ANH', []));

        $dir = public_path('images/products');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $soThuTu = $this->laySoThuTuHinhAnhTiepTheo();
        $maSpLower = strtolower(trim($product->SP_MA));

        $anhHienTaiTheoGoc = DB::table('HINHANHSANPHAM')
            ->where('SP_MA', $product->SP_MA)
            ->get()
            ->keyBy('HA_GOCCHUP');

        foreach (array_values($files) as $index => $file) {
            if (!$file || !$file->isValid()) {
                continue;
            }

            $gocChup = $gocChupGuiLen[$index] ?? (self::GOC_CHUP_MAC_DINH[$index] ?? 'Trước');
            if (!array_key_exists($gocChup, self::MAP_TEN_GOC)) {
                $gocChup = self::GOC_CHUP_MAC_DINH[$index] ?? 'Trước';
            }

            $tenGoc = self::MAP_TEN_GOC[$gocChup];
            $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = "{$maSpLower}_{$tenGoc}.{$extension}";
            $duongDanMoi = 'images/products/' . $filename;

            $anhCu = $anhHienTaiTheoGoc->get($gocChup);
            if ($isUpdate && $anhCu && $anhCu->HA_DUONGDAN && $anhCu->HA_DUONGDAN !== $duongDanMoi) {
                $duongDanFileCu = public_path($anhCu->HA_DUONGDAN);
                if (file_exists($duongDanFileCu)) {
                    @unlink($duongDanFileCu);
                }
            }

            $file->move($dir, $filename);

            if ($isUpdate && $anhCu) {
                DB::table('HINHANHSANPHAM')
                    ->where('HA_MA', $anhCu->HA_MA)
                    ->update([
                        'HA_DUONGDAN' => $duongDanMoi,
                        'HA_GOCCHUP'  => $gocChup,
                        'HA_VECTOR'   => null,
                    ]);
            } else {
                DB::table('HINHANHSANPHAM')->insert([
                    'HA_MA'       => $this->dinhDangMaHinhAnh($soThuTu),
                    'SP_MA'       => $product->SP_MA,
                    'HA_DUONGDAN' => $duongDanMoi,
                    'HA_GOCCHUP'  => $gocChup,
                    'HA_VECTOR'   => null,
                ]);
                $soThuTu++;
            }
        }
    }

    // Lưu hoặc cập nhật giá theo ngày hiện tại trong GIASANPHAM
    private function luuGiaTheoNgay(string $spMa, $gia): void
    {
        $today = Carbon::now()->toDateString();

        DB::table('THOIDIEM')->updateOrInsert(
            ['TD_NGAY' => $today],
            ['TD_NGAY' => $today]
        );

        DB::table('GIASANPHAM')->updateOrInsert(
            [
                'SP_MA'   => $spMa,
                'TD_NGAY' => $today,
            ],
            [
                'GSP_DG'  => (int) $gia,
            ]
        );
    }

    // Hiển thị danh sách sản phẩm
    public function index(Request $request)
    {
        $query = SanPham::with([
            'loaiSanPham',
            'nhaSanXuat',
            'giaiDoanPhatTrien',
            'giaSanPham',
            'hinhAnh',
            'chiTietPN.phieuNhap',
        ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('SP_MA', 'like', '%' . $search . '%')
                    ->orWhere('SP_TEN', 'like', '%' . $search . '%');
            });
        }

        $product = $query->get();
        $loaiSP = LoaiSanPham::all();

        return view('admin.products.index', compact('product', 'loaiSP'));
    }

    // Hiển thị form tạo sản phẩm mới
    public function create()
    {
        $loaiSP = LoaiSanPham::all();
        $nhaSX = NhaSanXuat::all();
        $giaiDoanPhatTrien = GiaiDoanPhatTrien::all();
        $maSP = $this->taoMaSanPhamTuDong();

        return view('admin.products.create', compact('loaiSP', 'nhaSX', 'giaiDoanPhatTrien', 'maSP'));
    }

    // Lưu sản phẩm mới
    public function store(Request $request)
    {
        $maSP = $request->filled('SP_MA') ? strtoupper(trim($request->SP_MA)) : $this->taoMaSanPhamTuDong();

        if (SanPham::where('SP_MA', $maSP)->exists()) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Sản phẩm với mã ' . $maSP . ' đã tồn tại!');
        }

        $request->merge(['SP_MA' => $maSP]);
        $this->validateSanPhamRequest($request, true);

        DB::transaction(function () use ($request) {
            $product = new SanPham();
            $product->SP_MA = $request->SP_MA;
            $product->SP_TEN = $request->SP_TEN;
            $product->SP_SOLUONGTON = $request->SP_SOLUONGTON;
            $product->LSP_MA = $request->LSP_MA;
            $product->NSX_MA = $request->NSX_MA;
            $product->SP_MOTA = $request->SP_MOTA;
            $product->GDPT_MA = $request->GDPT_MA;
            $product->SP_GIOITINH = $request->SP_GIOITINH;
            $product->save();

            $this->luuGiaTheoNgay($product->SP_MA, $request->SP_GIA);
            $this->luuDanhSachHinhAnh($request, $product, false);
        });

        return redirect()->route('admin.products.index')
            ->with('success', 'Thêm sản phẩm thành công!');
    }

    public function edit(SanPham $product)
    {
        $loaiSP = LoaiSanPham::all();
        $nhaSX = NhaSanXuat::all();
        $giaiDoanPhatTrien = GiaiDoanPhatTrien::all();

        return view('admin.products.edit', compact('product', 'loaiSP', 'nhaSX', 'giaiDoanPhatTrien'));
    }

    public function show(SanPham $product)
    {
        $product->load(['loaiSanPham', 'nhaSanXuat', 'giaiDoanPhatTrien', 'giaSanPham', 'hinhAnh', 'chiTietPN.phieuNhap']);

        return view('admin.products.show', compact('product'));
    }

    public function update(Request $request, SanPham $product)
    {
        $this->validateSanPhamRequest($request, false);

        DB::transaction(function () use ($request, $product) {
            $product->SP_TEN = $request->SP_TEN;
            $product->SP_SOLUONGTON = $request->SP_SOLUONGTON;
            $product->LSP_MA = $request->LSP_MA;
            $product->NSX_MA = $request->NSX_MA;
            $product->SP_MOTA = $request->SP_MOTA;
            $product->GDPT_MA = $request->GDPT_MA;
            $product->SP_GIOITINH = $request->SP_GIOITINH;
            $product->save();

            $this->luuGiaTheoNgay($product->SP_MA, $request->SP_GIA);
            $this->luuDanhSachHinhAnh($request, $product, true);
        });

        return redirect()->route('admin.products.index')
            ->with('success', 'Cập nhật sản phẩm thành công!');
    }

    public function destroy(SanPham $product)
    {
        DB::transaction(function () use ($product) {
            foreach ($product->hinhAnh as $anh) {
                if ($anh->HA_DUONGDAN && file_exists(public_path($anh->HA_DUONGDAN))) {
                    @unlink(public_path($anh->HA_DUONGDAN));
                }
            }

            $product->hinhAnh()->delete();
            $product->giaSanPham()->delete();
            $product->chiTietPN()->delete();
            $product->danhGia()->delete();

            $product->delete();
        });

        return redirect()->route('admin.products.index')
            ->with('success', 'Xóa sản phẩm thành công!');
    }
}