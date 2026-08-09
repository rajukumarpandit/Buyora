<?php

namespace App\Http\Controllers\Commission;

use App\Application\Commission\DTOs\CommissionStoreDTO;
use App\Application\Commission\DTOs\CommissionUpdateDTO;
use App\Application\Commission\Services\CommissionService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Commission\StoreCommissionRequest;
use App\Http\Requests\Commission\UpdateCommissionRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class CommissionController extends Controller
{
    public function __construct(
        protected CommissionService $commissionService
    ) {}

    /**
     * Display a listing of commissions (standard view or server-side JSON for DataTable).
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->commissionService->getDataTableQuery();

            return DataTables::of($query)
                ->addColumn('checkbox', function ($row) {
                    return '<input type="checkbox" class="row-select" value="' . $row->id . '" data-name="' . e($row->name) . '">';
                })
                ->addColumn('rate', function ($row) {
                    if ($row->type === 'percent') {
                        return e($row->rate) . '%';
                    }
                    return e($row->rate) . ' (Flat)';
                })
                ->addColumn('type', function ($row) {
                    $typeClass = $row->type === 'percent' 
                        ? 'bg-indigo-100 dark:bg-indigo-950/40 text-indigo-800 dark:text-indigo-400' 
                        : 'bg-amber-100 dark:bg-amber-950/40 text-amber-800 dark:text-amber-455';
                    
                    return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ' . $typeClass . '">' .
                        e(ucfirst($row->type)) .
                        '</span>';
                })
                ->addColumn('status', function ($row) {
                    $activeClass = $row->status === 'active' 
                        ? 'bg-emerald-100 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-455' 
                        : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-400';
                    
                    return '<form action="' . route('commissions.toggle-status', $row->id) . '" method="POST" class="inline-block toggle-status-form">' .
                        csrf_field() . method_field('PATCH') .
                        '<button type="submit" class="inline-flex items-center px-2.5 py-1.5 rounded-md text-[11px] font-bold cursor-pointer transition-all hover:scale-105 active:scale-95 ' . $activeClass . '">' .
                        e(ucfirst($row->status)) .
                        '</button>' .
                        '</form>';
                })
                ->addColumn('created_by', function ($row) {
                    return e($row->creator->name ?? 'System');
                })
                ->addColumn('action', function ($row) {
                    return view('commissions.action', compact('row'))->render();
                })
                ->rawColumns(['checkbox', 'type', 'status', 'action'])
                ->make(true);
        }

        return view('commissions.index');
    }

    /**
     * Display a listing of soft-deleted commissions (standard view or server-side JSON for DataTable).
     */
    public function trash(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->commissionService->getTrashedDataTableQuery();

            return DataTables::of($query)
                ->addColumn('checkbox', function ($row) {
                    return '<input type="checkbox" class="row-select" value="' . $row->id . '" data-name="' . e($row->name) . '">';
                })
                ->addColumn('rate', function ($row) {
                    if ($row->type === 'percent') {
                        return e($row->rate) . '%';
                    }
                    return e($row->rate) . ' (Flat)';
                })
                ->addColumn('type', function ($row) {
                    return e(ucfirst($row->type));
                })
                ->addColumn('deleted_at', function ($row) {
                    return $row->deleted_at ? $row->deleted_at->diffForHumans() : '';
                })
                ->addColumn('created_by', function ($row) {
                    return e($row->creator->name ?? 'System');
                })
                ->addColumn('action', function ($row) {
                    return '<div class="flex items-center justify-center gap-2">' .
                        '<form action="' . route('commissions.restore', $row->id) . '" method="POST" class="inline-block restore-commission-form">' .
                        csrf_field() . method_field('PATCH') .
                        '<button type="submit" class="p-1.5 text-slate-400 hover:text-emerald-600 dark:hover:text-emerald-455 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800/50 transition-colors cursor-pointer" title="Restore">' .
                        '<svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3"/></svg>' .
                        '</button>' .
                        '</form>' .
                        '<button type="button" class="force-delete-commission-btn p-1.5 text-slate-400 hover:text-red-650 dark:hover:text-red-400 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800/50 transition-colors cursor-pointer" data-id="' . $row->id . '" data-name="' . e($row->name) . '" title="Permanently Delete">' .
                        '<svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>' .
                        '</button>' .
                        '</div>';
                })
                ->rawColumns(['checkbox', 'action'])
                ->make(true);
        }

        return view('commissions.trash');
    }

    /**
     * Show the form for creating a new commission.
     */
    public function create(): View
    {
        return view('commissions.create');
    }

    /**
     * Store a newly created commission.
     */
    public function store(StoreCommissionRequest $request)
    {
        $dto = CommissionStoreDTO::fromArray($request->validated(), auth()->id());
        $commission = $this->commissionService->createCommission($dto);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Commission profile created successfully!',
                'data' => $commission
            ]);
        }

        return redirect()->route('commissions.index')->with('success', 'Commission profile created successfully!');
    }

    /**
     * Show the form for editing the specified commission.
     */
    public function edit(int $id): View
    {
        $commission = $this->commissionService->findCommissionById($id);
        if (!$commission) {
            abort(404);
        }

        return view('commissions.edit', compact('commission'));
    }

    /**
     * Update the specified commission.
     */
    public function update(UpdateCommissionRequest $request, int $id)
    {
        $dto = CommissionUpdateDTO::fromArray($request->validated());
        $this->commissionService->updateCommission($id, $dto);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Commission profile updated successfully!'
            ]);
        }

        return redirect()->route('commissions.index')->with('success', 'Commission profile updated successfully!');
    }

    /**
     * Remove the specified commission.
     */
    public function destroy(Request $request, int $id)
    {
        $this->commissionService->deleteCommission($id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Commission profile soft-deleted successfully!'
            ]);
        }

        return redirect()->route('commissions.index')->with('success', 'Commission profile soft-deleted successfully!');
    }

    /**
     * Restore the specified soft-deleted commission.
     */
    public function restore(Request $request, int $id)
    {
        $this->commissionService->restoreCommission($id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Commission profile restored successfully!'
            ]);
        }

        return redirect()->route('commissions.trash')->with('success', 'Commission profile restored successfully!');
    }

    /**
     * Permanently delete the specified commission.
     */
    public function forceDelete(Request $request, int $id)
    {
        $this->commissionService->forceDeleteCommission($id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Commission profile permanently deleted!'
            ]);
        }

        return redirect()->route('commissions.trash')->with('success', 'Commission profile permanently deleted!');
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

        $this->commissionService->bulkAction($action, $ids);

        $messages = [
            'delete' => 'Selected commission profiles soft-deleted!',
            'restore' => 'Selected commission profiles restored!',
            'force-delete' => 'Selected commission profiles permanently deleted!',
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
        $this->commissionService->toggleStatus($id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Commission status updated successfully!'
            ]);
        }

        return redirect()->route('commissions.index')->with('success', 'Commission status updated successfully!');
    }
}
