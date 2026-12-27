<?php

namespace App\Http\Controllers\Product;

use App\Models\ProductModel;
use Illuminate\Http\Request;
use App\Exports\ProductsExport;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Repository\Product\ProductRepository;

class ProductExportController extends Controller
{
    protected $productRepository;

    public function __construct(ProductRepository $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    public function exportExcel(Request $request)
    {
        $filters = $request->only(['keyword', 'order_by', 'limit', 'page']);
        $query = $this->productRepository->getForExport($filters);
        $fileName = 'daftar-produk-hal-' . $query->currentPage() . '-' . now()->format('Ymd-His') . '.xlsx';
        return Excel::download(new ProductsExport($query), $fileName);
    }

    public function exportPdf(Request $request)
    {
        $filters = $request->only(['keyword', 'order_by', 'limit', 'page']);
        $products = $this->productRepository->getForExport($filters); // Ambil semua data produk yang sesuai filter
        $fileName = 'daftar-produk-hal-' . $products->currentPage() . '-' . now()->format('Ymd-His') . '.pdf';

        $pdf = Pdf::loadView('exports.product.products_pdf', compact('products'))
            ->setPaper('a4', 'landscape');

        return $pdf->download($fileName);
        // Gunakan ->stream($fileName) jika ingin preview PDF di tab baru
    }
}
