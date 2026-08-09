<?php

namespace App\Http\Controllers\ProductReview;

use App\Application\ProductReview\DTOs\ProductReviewStoreDTO;
use App\Application\ProductReview\DTOs\ProductReviewUpdateDTO;
use App\Application\ProductReview\Services\ProductReviewService;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductReview\StoreProductReviewRequest;
use App\Http\Requests\ProductReview\UpdateProductReviewRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class ProductReviewController extends Controller
{
    public function __construct(
        protected ProductReviewService $productReviewService
    ) {}

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->productReviewService->getDataTableQuery();

            return DataTables::of($query)
                ->addColumn('checkbox', function ($row) {
                    return '<input type="checkbox" class="row-select" value="' . $row->id . '">';
                })
                ->addColumn('product', function($row) {
                    return $row->product ? e($row->product->name) : 'N/A';
                })
                ->addColumn('user', function($row) {
                    return $row->user ? e($row->user->name) : 'N/A';
                })
                ->addColumn('rating', function($row) {
                    $stars = '';
                    for ($i = 1; $i <= 5; $i++) {
                        if ($i <= $row->rating) {
                            $stars .= '<svg class="w-4 h-4 text-yellow-400 inline" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>';
                        } else {
                            $stars .= '<svg class="w-4 h-4 text-slate-300 dark:text-slate-600 inline" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>';
                        }
                    }
                    return $stars;
                })
                ->addColumn('status', function ($row) {
                    $activeClass = $row->is_approved 
                        ? 'bg-emerald-100 text-emerald-800' 
                        : 'bg-amber-100 text-amber-800';
                    $activeLabel = $row->is_approved ? 'Approved' : 'Pending';
                    
                    return '<form action="' . route('product-reviews.toggle-status', $row->id) . '" method="POST" class="inline-block toggle-status-form">' .
                        csrf_field() . method_field('PATCH') .
                        '<button type="submit" class="inline-flex items-center px-2.5 py-1.5 rounded-md text-[11px] font-bold cursor-pointer transition-all ' . $activeClass . '">' .
                        e($activeLabel) .
                        '</button></form>';
                })
                ->addColumn('action', function ($row) {
                    return view('product_reviews.action', compact('row'))->render();
                })
                ->rawColumns(['checkbox', 'rating', 'status', 'action'])
                ->make(true);
        }

        return view('product_reviews.index');
    }

    public function trash(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->productReviewService->getTrashedDataTableQuery();

            return DataTables::of($query)
                ->addColumn('checkbox', function ($row) {
                    return '<input type="checkbox" class="row-select" value="' . $row->id . '">';
                })
                ->addColumn('product', function($row) {
                    return $row->product ? e($row->product->name) : 'N/A';
                })
                ->addColumn('user', function($row) {
                    return $row->user ? e($row->user->name) : 'N/A';
                })
                ->addColumn('deleted_at', function ($row) {
                    return $row->deleted_at ? $row->deleted_at->diffForHumans() : '';
                })
                ->addColumn('action', function ($row) {
                    return '<div class="flex items-center justify-center gap-2">' .
                        '<form action="' . route('product-reviews.restore', $row->id) . '" method="POST" class="inline-block restore-form">' .
                        csrf_field() . method_field('PATCH') .
                        '<button type="submit" class="p-1.5 text-slate-400 hover:text-emerald-600 rounded-lg hover:bg-slate-100 transition-colors cursor-pointer" title="Restore">' .
                        '<svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3"/></svg>' .
                        '</button></form>' .
                        '<button type="button" class="force-delete-btn p-1.5 text-slate-400 hover:text-red-650 rounded-lg hover:bg-slate-100 transition-colors cursor-pointer" data-id="' . $row->id . '" title="Permanently Delete">' .
                        '<svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>' .
                        '</button></div>';
                })
                ->rawColumns(['checkbox', 'action'])
                ->make(true);
        }

        return view('product_reviews.trash');
    }

    public function create(): View
    {
        // Ideally fetch products and users for the select dropdowns, but for admin review creation it's often not needed.
        $products = \App\Models\Product::select('id', 'name')->get();
        $users = \App\Models\User::select('id', 'name', 'email')->get();
        
        return view('product_reviews.create', compact('products', 'users'));
    }

    public function store(StoreProductReviewRequest $request)
    {
        $dto = ProductReviewStoreDTO::fromArray($request->validated());
        $review = $this->productReviewService->createReview($dto);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Review created successfully!',
                'data' => $review
            ]);
        }

        return redirect()->route('product-reviews.index')->with('success', 'Review created successfully!');
    }

    public function edit(int $id): View
    {
        $review = $this->productReviewService->findReviewById($id);
        if (!$review) {
            abort(404);
        }
        
        $products = \App\Models\Product::select('id', 'name')->get();
        $users = \App\Models\User::select('id', 'name', 'email')->get();

        return view('product_reviews.edit', compact('review', 'products', 'users'));
    }

    public function update(UpdateProductReviewRequest $request, int $id)
    {
        $dto = ProductReviewUpdateDTO::fromArray($request->validated());
        $this->productReviewService->updateReview($id, $dto);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Review updated successfully!'
            ]);
        }

        return redirect()->route('product-reviews.index')->with('success', 'Review updated successfully!');
    }

    public function destroy(Request $request, int $id)
    {
        $this->productReviewService->deleteReview($id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Review soft-deleted successfully!'
            ]);
        }

        return redirect()->route('product-reviews.index')->with('success', 'Review soft-deleted successfully!');
    }

    public function restore(Request $request, int $id)
    {
        $this->productReviewService->restoreReview($id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Review restored successfully!'
            ]);
        }

        return redirect()->route('product-reviews.trash')->with('success', 'Review restored successfully!');
    }

    public function forceDelete(Request $request, int $id)
    {
        $this->productReviewService->forceDeleteReview($id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Review permanently deleted!'
            ]);
        }

        return redirect()->route('product-reviews.trash')->with('success', 'Review permanently deleted!');
    }

    public function toggleStatus(Request $request, int $id)
    {
        $this->productReviewService->toggleStatus($id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Review status updated successfully!'
            ]);
        }

        return redirect()->route('product-reviews.index')->with('success', 'Review status updated successfully!');
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:delete,restore,force-delete',
            'ids' => 'required|array',
            'ids.*' => 'required|integer',
        ]);

        $action = $request->input('action');
        $ids = $request->input('ids');

        $this->productReviewService->bulkAction($action, $ids);

        $messages = [
            'delete' => 'Selected reviews soft-deleted!',
            'restore' => 'Selected reviews restored!',
            'force-delete' => 'Selected reviews permanently deleted!',
        ];

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $messages[$action]
            ]);
        }

        return redirect()->back()->with('success', $messages[$action]);
    }
}
