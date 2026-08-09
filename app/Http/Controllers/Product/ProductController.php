<?php

namespace App\Http\Controllers\Product;

use App\Application\Product\DTOs\ProductStoreDTO;
use App\Application\Product\DTOs\ProductUpdateDTO;
use App\Application\Product\Services\ProductService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Models\Attribute;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Commission;
use App\Models\Tax;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class ProductController extends Controller
{
    public function __construct(
        protected ProductService $productService
    ) {}

    /**
     * Display a listing of products.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            Log::channel('product')->info('Product DataTable request', [
                'user_id' => $request->user()?->id,
                'params'  => $request->all(),
            ]);

            $query = $this->productService->getDataTableQuery();

            return DataTables::of($query)
                ->addColumn('checkbox', function ($row) {
                    return '<input type="checkbox" class="row-select" value="' . $row->id . '" data-name="' . e($row->name) . '">';
                })
                ->addColumn('image', function ($row) {
                    if ($row->image) {
                        return '<img src="' . asset('storage/' . $row->image) . '" alt="' . e($row->name) . '" class="w-9 h-9 rounded-lg object-cover shadow-sm mx-auto">';
                    }
                    return '<span class="flex items-center justify-center w-9 h-9 rounded-lg bg-indigo-600 text-white font-bold shadow-sm text-xs mx-auto">' . e(strtoupper(substr($row->name, 0, 2))) . '</span>';
                })
                ->addColumn('type', function ($row) {
                    $typeClass = $row->type === 'variable' 
                        ? 'bg-purple-100 dark:bg-purple-950/40 text-purple-800 dark:text-purple-400 border border-purple-200 dark:border-purple-900/30' 
                        : 'bg-indigo-100 dark:bg-indigo-950/40 text-indigo-800 dark:text-indigo-400 border border-indigo-200 dark:border-indigo-900/30';
                    return '<span class="px-2 py-0.5 rounded text-[11px] font-bold ' . $typeClass . '">' . e(ucfirst($row->type)) . '</span>';
                })
                ->addColumn('price', function ($row) {
                    if ($row->type === 'variable') {
                        $minPrice = $row->variants->min('price');
                        $maxPrice = $row->variants->max('price');
                        if ($minPrice === $maxPrice) {
                            return $minPrice ? '$' . number_format($minPrice, 2) : '$0.00';
                        }
                        return '$' . number_format($minPrice, 2) . ' - $' . number_format($maxPrice, 2);
                    }
                    return '$' . number_format($row->price, 2);
                })
                ->addColumn('quantity', function ($row) {
                    $qty = $row->quantity;
                    $lowThreshold = $row->low_stock_threshold;
                    if ($qty === 0) {
                        return '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-rose-100 dark:bg-rose-950/40 text-rose-800 dark:text-rose-455">Out of Stock (0)</span>';
                    } elseif ($qty <= $lowThreshold) {
                        return '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 dark:bg-amber-950/40 text-amber-800 dark:text-amber-400 border border-amber-200 dark:border-amber-900/30">Low Stock (' . $qty . ')</span>';
                    }
                    return '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-900/30">' . $qty . '</span>';
                })
                ->addColumn('status', function ($row) {
                    $activeClass = $row->status === 'active' 
                        ? 'bg-emerald-100 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-400' 
                        : ($row->status === 'draft' 
                            ? 'bg-amber-100 dark:bg-amber-950/40 text-amber-800 dark:text-amber-400' 
                            : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-400');
                    
                    return '<form action="' . route('products.toggle-status', $row->id) . '" method="POST" class="inline-block toggle-status-form">' .
                        csrf_field() . method_field('PATCH') .
                        '<button type="submit" class="inline-flex items-center px-2.5 py-1.5 rounded-md text-[11px] font-bold cursor-pointer transition-all hover:scale-105 active:scale-95 ' . $activeClass . '">' .
                        e(ucfirst($row->status)) .
                        '</button>' .
                        '</form>';
                })
                ->addColumn('is_featured', function ($row) {
                    $featuredClass = $row->is_featured 
                        ? 'bg-indigo-100 dark:bg-indigo-950/40 text-indigo-800 dark:text-indigo-400 border border-indigo-200 dark:border-indigo-900/30' 
                        : 'bg-rose-105/10 dark:bg-rose-955/10 text-rose-600 dark:text-rose-455 border border-rose-100 dark:border-rose-950/20';
                    $featuredLabel = $row->is_featured ? 'Featured' : 'Unfeatured';
                    
                    return '<form action="' . route('products.toggle-featured', $row->id) . '" method="POST" class="inline-block toggle-featured-form">' .
                        csrf_field() . method_field('PATCH') .
                        '<button type="submit" class="inline-flex items-center px-2.5 py-1.5 rounded-md text-[11px] font-bold cursor-pointer transition-all hover:scale-105 active:scale-95 ' . $featuredClass . '">' .
                        e($featuredLabel) .
                        '</button>' .
                        '</form>';
                })
                ->addColumn('category', function ($row) {
                    return e($row->category->name ?? 'Uncategorized');
                })
                ->addColumn('brand', function ($row) {
                    return e($row->brand->name ?? 'No Brand');
                })
                ->addColumn('action', function ($row) {
                    return view('products.action', compact('row'))->render();
                })
                ->rawColumns(['checkbox', 'image', 'type', 'quantity', 'status', 'is_featured', 'action'])
                ->make(true);
        }

        return view('products.index');
    }

    /**
     * Display a listing of soft-deleted products.
     */
    public function trash(Request $request)
    {
        if ($request->ajax()) {
            Log::channel('product')->info('Product Trashed DataTable request', [
                'user_id' => $request->user()?->id,
                'params'  => $request->all(),
            ]);

            $query = $this->productService->getTrashedDataTableQuery();

            return DataTables::of($query)
                ->addColumn('checkbox', function ($row) {
                    return '<input type="checkbox" class="row-select" value="' . $row->id . '" data-name="' . e($row->name) . '">';
                })
                ->addColumn('image', function ($row) {
                    if ($row->image) {
                        return '<img src="' . asset('storage/' . $row->image) . '" alt="' . e($row->name) . '" class="w-9 h-9 rounded-lg object-cover shadow-sm mx-auto">';
                    }
                    return '<span class="flex items-center justify-center w-9 h-9 rounded-lg bg-indigo-650 text-white font-bold shadow-sm text-xs mx-auto">' . e(strtoupper(substr($row->name, 0, 2))) . '</span>';
                })
                ->addColumn('type', function ($row) {
                    return '<span class="px-2 py-0.5 rounded text-[11px] font-bold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-400">' . e(ucfirst($row->type)) . '</span>';
                })
                ->addColumn('deleted_at', function ($row) {
                    return $row->deleted_at ? $row->deleted_at->diffForHumans() : '';
                })
                ->addColumn('category', function ($row) {
                    return e($row->category->name ?? 'Uncategorized');
                })
                ->addColumn('action', function ($row) {
                    return '<div class="flex items-center justify-center gap-2">' .
                        '<form action="' . route('products.restore', $row->id) . '" method="POST" class="inline-block restore-product-form">' .
                        csrf_field() . method_field('PATCH') .
                        '<button type="submit" class="p-1.5 text-slate-400 hover:text-emerald-600 dark:hover:text-emerald-405 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800/50 transition-colors cursor-pointer" title="Restore">' .
                        '<svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3"/></svg>' .
                        '</button>' .
                        '</form>' .
                        '<button type="button" class="force-delete-product-btn p-1.5 text-slate-400 hover:text-red-600 dark:hover:text-red-400 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800/50 transition-colors cursor-pointer" data-id="' . $row->id . '" data-name="' . e($row->name) . '" title="Permanently Delete">' .
                        '<svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>' .
                        '</button>' .
                        '</div>';
                })
                ->rawColumns(['checkbox', 'image', 'type', 'action'])
                ->make(true);
        }

        return view('products.trash');
    }

    /**
     * Show the form for creating a new product.
     */
    public function create(): View
    {
        $categories = Category::where('status', 'active')->get();
        $brands = Brand::where('status', 'active')->get();
        $taxes = Tax::where('status', 'active')->get();
        $commissions = Commission::where('status', 'active')->get();
        $attributes = Attribute::where('status', 'active')->with('values')->get();
        $tags = \App\Models\Tag::where('status', 'active')->get();
        $allProducts = \App\Models\Product::where('status', 'active')->select('id', 'name')->get();

        return view('products.create', compact('categories', 'brands', 'taxes', 'commissions', 'attributes', 'tags', 'allProducts'));
    }

    /**
     * Store a newly created product.
     */
    public function store(StoreProductRequest $request)
    {
        $dto = ProductStoreDTO::fromArray($request->validated(), auth()->id());
        $this->productService->createProduct($dto);

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(int $id)
    {
        $product = $this->productService->findProductById($id);
        if (!$product) {
            return redirect()->route('products.index')->with('error', 'Product not found.');
        }

        $categories = Category::where('status', 'active')->get();
        $brands = Brand::where('status', 'active')->get();
        $taxes = Tax::where('status', 'active')->get();
        $commissions = Commission::where('status', 'active')->get();
        $attributes = Attribute::where('status', 'active')->with('values')->get();
        $tags = \App\Models\Tag::where('status', 'active')->get();
        $allProducts = \App\Models\Product::where('status', 'active')->where('id', '!=', $id)->select('id', 'name')->get();

        return view('products.edit', compact('product', 'categories', 'brands', 'taxes', 'commissions', 'attributes', 'tags', 'allProducts'));
    }

    /**
     * Update the specified product in storage.
     */
    public function update(UpdateProductRequest $request, int $id)
    {
        $dto = ProductUpdateDTO::fromArray($request->validated(), auth()->id());
        $updated = $this->productService->updateProduct($id, $dto);

        if (!$updated) {
            return redirect()->route('products.index')->with('error', 'Failed to update product.');
        }

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified product from storage (Soft Delete).
     */
    public function destroy(int $id)
    {
        $deleted = $this->productService->deleteProduct($id);

        if ($deleted) {
            return response()->json([
                'success' => true,
                'message' => 'Product moved to Trash.'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Failed to delete product.'
        ], 400);
    }

    /**
     * Restore the specified soft-deleted product.
     */
    public function restore(int $id)
    {
        $restored = $this->productService->restoreProduct($id);

        if ($restored) {
            return redirect()->route('products.trash')->with('success', 'Product restored successfully.');
        }

        return redirect()->route('products.trash')->with('error', 'Failed to restore product.');
    }

    /**
     * Permanently delete the specified product.
     */
    public function forceDelete(int $id)
    {
        $deleted = $this->productService->forceDeleteProduct($id);

        if ($deleted) {
            return response()->json([
                'success' => true,
                'message' => 'Product permanently deleted.'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Failed to delete product permanently.'
        ], 400);
    }

    /**
     * Toggle status.
     */
    public function toggleStatus(int $id)
    {
        $toggled = $this->productService->toggleStatus($id);

        if ($toggled) {
            return back()->with('success', 'Status updated successfully.');
        }

        return back()->with('error', 'Failed to toggle status.');
    }

    /**
     * Toggle featured.
     */
    public function toggleFeatured(int $id)
    {
        $toggled = $this->productService->toggleFeatured($id);

        if ($toggled) {
            return back()->with('success', 'Featured status updated successfully.');
        }

        return back()->with('error', 'Failed to toggle featured status.');
    }

    /**
     * Perform bulk action.
     */
    public function bulkAction(Request $request)
    {
        $action = $request->input('action');
        $ids = $request->input('ids', []);

        if (empty($ids)) {
            return response()->json([
                'success' => false,
                'message' => 'No products selected.'
            ], 400);
        }

        $result = $this->productService->bulkAction($action, $ids);

        if ($result) {
            return response()->json([
                'success' => true,
                'message' => 'Bulk action performed successfully.'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Failed to perform bulk action.'
        ], 400);
    }
}
