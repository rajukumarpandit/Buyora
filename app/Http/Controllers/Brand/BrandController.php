<?php

namespace App\Http\Controllers\Brand;

use App\Application\Brand\DTOs\BrandStoreDTO;
use App\Application\Brand\DTOs\BrandUpdateDTO;
use App\Application\Brand\Services\BrandService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Brand\StoreBrandRequest;
use App\Http\Requests\Brand\UpdateBrandRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class BrandController extends Controller
{
    public function __construct(
        protected BrandService $brandService
    ) {}

    /**
     * Display a listing of brands (standard view or server-side JSON for DataTable).
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->brandService->getDataTableQuery();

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
                    
                    return '<form action="' . route('brands.toggle-status', $row->id) . '" method="POST" class="inline-block toggle-status-form">' .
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
                    
                    return '<form action="' . route('brands.toggle-featured', $row->id) . '" method="POST" class="inline-block toggle-featured-form">' .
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
                    return view('brands.action', compact('row'))->render();
                })
                ->rawColumns(['checkbox', 'image', 'status', 'is_featured', 'action'])
                ->make(true);
        }

        return view('brands.index');
    }

    /**
     * Display a listing of soft-deleted brands (standard view or server-side JSON for DataTable).
     */
    public function trash(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->brandService->getTrashedDataTableQuery();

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
                        '<form action="' . route('brands.restore', $row->id) . '" method="POST" class="inline-block restore-brand-form">' .
                        csrf_field() . method_field('PATCH') .
                        '<button type="submit" class="p-1.5 text-slate-400 hover:text-emerald-600 dark:hover:text-emerald-455 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800/50 transition-colors cursor-pointer" title="Restore">' .
                        '<svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3"/></svg>' .
                        '</button>' .
                        '</form>' .
                        '<button type="button" class="force-delete-brand-btn p-1.5 text-slate-400 hover:text-red-650 dark:hover:text-red-400 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800/50 transition-colors cursor-pointer" data-id="' . $row->id . '" data-name="' . e($row->name) . '" title="Permanently Delete">' .
                        '<svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>' .
                        '</button>' .
                        '</div>';
                })
                ->rawColumns(['checkbox', 'image', 'action'])
                ->make(true);
        }

        return view('brands.trash');
    }

    /**
     * Show the form for creating a new brand.
     */
    public function create(): View
    {
        return view('brands.create');
    }

    /**
     * Store a newly created brand.
     */
    public function store(StoreBrandRequest $request)
    {
        $dto = BrandStoreDTO::fromArray($request->validated(), auth()->id());
        $brand = $this->brandService->createBrand($dto);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Brand created successfully!',
                'data' => $brand
            ]);
        }

        return redirect()->route('brands.index')->with('success', 'Brand created successfully!');
    }

    /**
     * Show the form for editing the specified brand.
     */
    public function edit(int $id): View
    {
        $brand = $this->brandService->findBrandById($id);
        if (!$brand) {
            abort(404);
        }

        return view('brands.edit', compact('brand'));
    }

    /**
     * Update the specified brand.
     */
    public function update(UpdateBrandRequest $request, int $id)
    {
        $dto = BrandUpdateDTO::fromArray($request->validated());
        $this->brandService->updateBrand($id, $dto);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Brand updated successfully!'
            ]);
        }

        return redirect()->route('brands.index')->with('success', 'Brand updated successfully!');
    }

    /**
     * Remove the specified brand.
     */
    public function destroy(Request $request, int $id)
    {
        $this->brandService->deleteBrand($id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Brand soft-deleted successfully!'
            ]);
        }

        return redirect()->route('brands.index')->with('success', 'Brand soft-deleted successfully!');
    }

    /**
     * Restore the specified soft-deleted brand.
     */
    public function restore(Request $request, int $id)
    {
        $this->brandService->restoreBrand($id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Brand restored successfully!'
            ]);
        }

        return redirect()->route('brands.trash')->with('success', 'Brand restored successfully!');
    }

    /**
     * Permanently delete the specified brand.
     */
    public function forceDelete(Request $request, int $id)
    {
        $this->brandService->forceDeleteBrand($id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Brand permanently deleted!'
            ]);
        }

        return redirect()->route('brands.trash')->with('success', 'Brand permanently deleted!');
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

        $this->brandService->bulkAction($action, $ids);

        $messages = [
            'delete' => 'Selected brands soft-deleted!',
            'restore' => 'Selected brands restored!',
            'force-delete' => 'Selected brands permanently deleted!',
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
        $this->brandService->toggleStatus($id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Brand status updated successfully!'
            ]);
        }

        return redirect()->route('brands.index')->with('success', 'Brand status updated successfully!');
    }

    /**
     * Toggle featured flag.
     */
    public function toggleFeatured(Request $request, int $id)
    {
        $this->brandService->toggleFeatured($id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Brand featured status updated successfully!'
            ]);
        }

        return redirect()->route('brands.index')->with('success', 'Brand featured flag toggled successfully!');
    }
}
