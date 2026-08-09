<?php

namespace App\Http\Controllers\Category;

use App\Application\Category\DTOs\CategoryStoreDTO;
use App\Application\Category\DTOs\CategoryUpdateDTO;
use App\Application\Category\Services\CategoryService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Category\StoreCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class CategoryController extends Controller
{
    public function __construct(
        protected CategoryService $categoryService
    ) {}

    /**
     * Display a listing of categories (standard view or server-side JSON for DataTable).
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->categoryService->getDataTableQuery();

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
                ->addColumn('status', function ($row) {
                    $activeClass = $row->status === 'active' 
                        ? 'bg-emerald-100 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-455' 
                        : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-400';
                    
                    return '<form action="' . route('categories.toggle-status', $row->id) . '" method="POST" class="inline-block toggle-status-form">' .
                        csrf_field() . method_field('PATCH') .
                        '<button type="submit" class="inline-flex items-center px-2.5 py-1.5 rounded-md text-[11px] font-bold cursor-pointer transition-all hover:scale-105 active:scale-95 ' . $activeClass . '">' .
                        e(ucfirst($row->status)) .
                        '</button>' .
                        '</form>';
                })
                ->addColumn('is_featured', function ($row) {
                    $featuredClass = $row->is_featured 
                        ? 'bg-indigo-100 dark:bg-indigo-950/40 text-indigo-800 dark:text-indigo-400' 
                        : 'bg-rose-100 dark:bg-rose-950/40 text-rose-800 dark:text-rose-455';
                    $featuredLabel = $row->is_featured ? 'Featured' : 'Unfeatured';
                    
                    return '<form action="' . route('categories.toggle-featured', $row->id) . '" method="POST" class="inline-block toggle-featured-form">' .
                        csrf_field() . method_field('PATCH') .
                        '<button type="submit" class="inline-flex items-center px-2.5 py-1.5 rounded-md text-[11px] font-bold cursor-pointer transition-all hover:scale-105 active:scale-95 ' . $featuredClass . '">' .
                        e($featuredLabel) .
                        '</button>' .
                        '</form>';
                })
                ->addColumn('created_by', function ($row) {
                    return e($row->creator->name ?? 'System');
                })
                ->addColumn('action', function ($row) {
                    return view('categories.action', compact('row'))->render();
                })
                ->rawColumns(['checkbox', 'image', 'status', 'is_featured', 'action'])
                ->make(true);
        }

        return view('categories.index');
    }

    /**
     * Display a listing of soft-deleted categories (standard view or server-side JSON for DataTable).
     */
    public function trash(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->categoryService->getTrashedDataTableQuery();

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
                ->addColumn('deleted_at', function ($row) {
                    return $row->deleted_at ? $row->deleted_at->diffForHumans() : '';
                })
                ->addColumn('created_by', function ($row) {
                    return e($row->creator->name ?? 'System');
                })
                ->addColumn('action', function ($row) {
                    return '<div class="flex items-center justify-center gap-2">' .
                        '<form action="' . route('categories.restore', $row->id) . '" method="POST" class="inline-block restore-category-form">' .
                        csrf_field() . method_field('PATCH') .
                        '<button type="submit" class="p-1.5 text-slate-400 hover:text-emerald-600 dark:hover:text-emerald-450 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800/50 transition-colors cursor-pointer" title="Restore">' .
                        '<svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3"/></svg>' .
                        '</button>' .
                        '</form>' .
                        '<button type="button" class="force-delete-category-btn p-1.5 text-slate-400 hover:text-red-650 dark:hover:text-red-400 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800/50 transition-colors cursor-pointer" data-id="' . $row->id . '" data-name="' . e($row->name) . '" title="Permanently Delete">' .
                        '<svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>' .
                        '</button>' .
                        '</div>';
                })
                ->rawColumns(['checkbox', 'image', 'action'])
                ->make(true);
        }

        return view('categories.trash');
    }

    /**
     * Show the form for creating a new category.
     */
    public function create(): View
    {
        return view('categories.create');
    }

    /**
     * Store a newly created category.
     */
    public function store(StoreCategoryRequest $request)
    {
        $dto = CategoryStoreDTO::fromArray($request->validated(), auth()->id());
        $category = $this->categoryService->createCategory($dto);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Category created successfully!',
                'data' => $category
            ]);
        }

        return redirect()->route('categories.index')->with('success', 'Category created successfully!');
    }

    /**
     * Show the form for editing the specified category.
     */
    public function edit(int $id): View
    {
        $category = $this->categoryService->findCategoryById($id);
        if (!$category) {
            abort(404);
        }

        return view('categories.edit', compact('category'));
    }

    /**
     * Update the specified category.
     */
    public function update(UpdateCategoryRequest $request, int $id)
    {
        $dto = CategoryUpdateDTO::fromArray($request->validated());
        $this->categoryService->updateCategory($id, $dto);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Category updated successfully!'
            ]);
        }

        return redirect()->route('categories.index')->with('success', 'Category updated successfully!');
    }

    /**
     * Remove the specified category.
     */
    public function destroy(Request $request, int $id)
    {
        $this->categoryService->deleteCategory($id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Category soft-deleted successfully!'
            ]);
        }

        return redirect()->route('categories.index')->with('success', 'Category soft-deleted successfully!');
    }

    /**
     * Restore the specified soft-deleted category.
     */
    public function restore(Request $request, int $id)
    {
        $this->categoryService->restoreCategory($id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Category restored successfully!'
            ]);
        }

        return redirect()->route('categories.trash')->with('success', 'Category restored successfully!');
    }

    /**
     * Permanently delete the specified category.
     */
    public function forceDelete(Request $request, int $id)
    {
        $this->categoryService->forceDeleteCategory($id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Category permanently deleted!'
            ]);
        }

        return redirect()->route('categories.trash')->with('success', 'Category permanently deleted!');
    }

    /**
     * Execute a bulk action.
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:delete,restore,force-delete',
            'ids' => 'required|array',
            'ids.*' => 'required|integer',
        ]);

        $action = $request->input('action');
        $ids = $request->input('ids');

        $this->categoryService->bulkAction($action, $ids);

        $messages = [
            'delete' => 'Selected categories soft-deleted!',
            'restore' => 'Selected categories restored!',
            'force-delete' => 'Selected categories permanently deleted!',
        ];

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $messages[$action]
            ]);
        }

        return redirect()->back()->with('success', $messages[$action]);
    }

    /**
     * Toggle status.
     */
    public function toggleStatus(Request $request, int $id)
    {
        $this->categoryService->toggleStatus($id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Category status updated successfully!'
            ]);
        }

        return redirect()->route('categories.index')->with('success', 'Category status updated successfully!');
    }

    /**
     * Toggle featured flag.
     */
    public function toggleFeatured(Request $request, int $id)
    {
        $this->categoryService->toggleFeatured($id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Category featured status updated successfully!'
            ]);
        }

        return redirect()->route('categories.index')->with('success', 'Category featured flag toggled successfully!');
    }
}
