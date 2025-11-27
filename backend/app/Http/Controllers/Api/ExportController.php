<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    public function exportProducts(Request $request)
    {
        $query = Product::with(['category', 'supplier']);

        // Apply same filters as index
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->has('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        $products = $query->get();

        $csv = "Name,SKU,Category,Supplier,Price,Quantity,Min Stock Level\n";

        foreach ($products as $product) {
            $csv .= sprintf(
                "%s,%s,%s,%s,%.2f,%d,%d\n",
                $this->escapeCsv($product->name),
                $this->escapeCsv($product->sku),
                $this->escapeCsv($product->category->name ?? ''),
                $this->escapeCsv($product->supplier->name ?? ''),
                $product->price,
                $product->quantity,
                $product->min_stock_level
            );
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="products.csv"',
        ]);
    }

    public function exportCategories()
    {
        $categories = Category::all();

        $csv = "Name,Slug,Description\n";

        foreach ($categories as $category) {
            $csv .= sprintf(
                "%s,%s,%s\n",
                $this->escapeCsv($category->name),
                $this->escapeCsv($category->slug),
                $this->escapeCsv($category->description ?? '')
            );
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="categories.csv"',
        ]);
    }

    private function escapeCsv($value)
    {
        if (strpos($value, ',') !== false || strpos($value, '"') !== false || strpos($value, '\n') !== false) {
            return '"' . str_replace('"', '""', $value) . '"';
        }
        return $value;
    }
}
