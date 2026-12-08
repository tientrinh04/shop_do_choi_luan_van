<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    /**
     * Trang danh sách tồn kho sản phẩm
     */
    public function index(Request $request)
    {
        $maxQty = $this->resolveMaxQty($request);
        $products = $this->buildStockQuery($request, $maxQty)->get();
        $summary = $this->calculateSummary($products, $maxQty);
        $filterLabel = $this->buildFilterLabel($request, $maxQty);

        return view('admin.inventory.stock.index', array_merge(
            compact('products', 'filterLabel', 'maxQty'),
            $summary
        ));
    }

    /**
     * Xuất file PDF báo cáo tồn kho
     */
    public function exportPdf(Request $request)
    {
        $maxQty = $this->resolveMaxQty($request);
        $products = $this->buildStockQuery($request, $maxQty)->get();
        $summary = $this->calculateSummary($products, $maxQty);
        $filterLabel = $this->buildFilterLabel($request, $maxQty);

        $pdf = Pdf::loadView('admin.inventory.stock.stockPDF', array_merge(
            compact('products', 'filterLabel', 'maxQty'),
            $summary
        ))->setPaper('a4', 'landscape');

        $fileName = 'bao-cao-ton-kho-' . now()->format('Y-m-d') . '.pdf';

        return $pdf->download($fileName);
    }

    /**
     * Lấy mốc số lượng tồn kho (mặc định 20)
     */
    private function resolveMaxQty(Request $request): int
    {
        $raw = $request->input('max_qty', $request->input('threshold', 20));
        if (!is_numeric($raw) || (int) $raw < 0) {
            return 20;
        }

        return (int) $raw;
    }

    /**
     * Truy vấn tồn kho kèm loại SP, thương hiệu và đơn giá mới nhất theo TD_NGAY
     */
    private function buildStockQuery(Request $request, int $maxQty)
    {
        $latestPriceSub = DB::table('GIASANPHAM as g1')
            ->select('g1.SP_MA', 'g1.GSP_DG')
            ->whereRaw('g1.TD_NGAY = (
                SELECT MAX(g2.TD_NGAY)
                FROM GIASANPHAM as g2
                WHERE g2.SP_MA = g1.SP_MA
                  AND g2.TD_NGAY <= CURDATE()
            )');

        $query = DB::table('SANPHAM as sp')
            ->leftJoin('LOAISANPHAM as lsp', 'sp.LSP_MA', '=', 'lsp.LSP_MA')
            ->leftJoin('NHASANXUAT as nsx', 'sp.NSX_MA', '=', 'nsx.NSX_MA')
            ->leftJoinSub($latestPriceSub, 'gia', function ($join) {
                $join->on('sp.SP_MA', '=', 'gia.SP_MA');
            })
            ->select(
                'sp.SP_MA',
                'sp.SP_TEN',
                'sp.SP_SOLUONGTON',
                'lsp.LSP_TEN',
                'nsx.NSX_TEN',
                DB::raw('COALESCE(gia.GSP_DG, 0) as DON_GIA'),
                DB::raw('COALESCE(sp.SP_SOLUONGTON, 0) * COALESCE(gia.GSP_DG, 0) as GIA_TRI_TON')
            );

        // Lọc theo mốc số lượng tồn kho khi người dùng có chọn max_qty
        if ($request->filled('max_qty')) {
            $query->where('sp.SP_SOLUONGTON', '<=', $maxQty);
        }

        if ($request->filled('keyword')) {
            $kw = trim($request->input('keyword'));
            $query->where(function ($q) use ($kw) {
                $q->where('sp.SP_MA', 'like', "%{$kw}%")
                  ->orWhere('sp.SP_TEN', 'like', "%{$kw}%");
            });
        }

        $status = $request->input('status');
        if ($status === 'out') {
            $query->where('sp.SP_SOLUONGTON', '<=', 0);
        } elseif ($status === 'low') {
            $query->where('sp.SP_SOLUONGTON', '>', 0)
                  ->where('sp.SP_SOLUONGTON', '<=', $maxQty);
        }

        return $query->orderBy('sp.SP_MA');
    }

    /**
     * Tính các chỉ tiêu tổng quan theo mốc $maxQty
     */
    private function calculateSummary($products, int $maxQty): array
    {
        $totalSkus = $products->count();
        $totalStockQty = (int) $products->sum(fn ($p) => (int) ($p->SP_SOLUONGTON ?? 0));
        $lowStockCount = $products->filter(function ($p) use ($maxQty) {
            $qty = (int) ($p->SP_SOLUONGTON ?? 0);
            return $qty > 0 && $qty <= $maxQty;
        })->count();
        $outOfStockCount = $products->filter(fn ($p) => (int) ($p->SP_SOLUONGTON ?? 0) <= 0)->count();
        $totalStockValue = (float) $products->sum(fn ($p) => (float) ($p->GIA_TRI_TON ?? 0));

        return compact(
            'totalSkus',
            'totalStockQty',
            'lowStockCount',
            'outOfStockCount',
            'totalStockValue'
        );
    }

    /**
     * Mô tả bộ lọc hiện tại
     */
    private function buildFilterLabel(Request $request, int $maxQty): string
    {
        $parts = [];

        if ($request->filled('max_qty')) {
            $parts[] = "Tồn kho <= {$maxQty}";
        } else {
            $parts[] = 'Tất cả sản phẩm';
        }

        if ($request->input('status') === 'out') {
            $parts[] = 'Hết hàng (= 0)';
        } elseif ($request->input('status') === 'low') {
            $parts[] = "Sắp hết hàng (0 < SL <= {$maxQty})";
        }

        if ($request->filled('keyword')) {
            $parts[] = 'Từ khóa: "' . trim($request->input('keyword')) . '"';
        }

        return implode(' | ', $parts);
    }
}