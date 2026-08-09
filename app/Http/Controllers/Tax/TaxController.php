<?php

namespace App\Http\Controllers\Tax;

use App\Application\Tax\DTOs\TaxStoreDTO;
use App\Application\Tax\DTOs\TaxUpdateDTO;
use App\Application\Tax\Services\TaxService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Tax\StoreTaxRequest;
use App\Http\Requests\Tax\UpdateTaxRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class TaxController extends Controller
{
    public function __construct(
        protected TaxService $taxService
    ) {}

    /**
     * Display a listing of taxes (standard view or server-side JSON for DataTable).
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->taxService->getDataTableQuery();

            return DataTables::of($query)
                ->addColumn('checkbox', function ($row) {
                    return '<input type="checkbox" class="row-select" value="' . $row->id . '" data-name="' . e($row->name) . '">';
                })
                ->addColumn('rate', function ($row) {
                    return e($row->rate) . '%';
                })
                ->addColumn('status', function ($row) {
                    $activeClass = $row->status === 'active' 
                        ? 'bg-emerald-100 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-455' 
                        : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-400';
                    
                    return '<form action="' . route('taxes.toggle-status', $row->id) . '" method="POST" class="inline-block toggle-status-form">' .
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
                    return view('taxes.action', compact('row'))->render();
                })
                ->rawColumns(['checkbox', 'status', 'action'])
                ->make(true);
        }

        return view('taxes.index');
    }

    /**
     * Display a listing of soft-deleted taxes (standard view or server-side JSON for DataTable).
     */
    public function trash(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->taxService->getTrashedDataTableQuery();

            return DataTables::of($query)
                ->addColumn('checkbox', function ($row) {
                    return '<input type="checkbox" class="row-select" value="' . $row->id . '" data-name="' . e($row->name) . '">';
                })
                ->addColumn('rate', function ($row) {
                    return e($row->rate) . '%';
                })
                ->addColumn('deleted_at', function ($row) {
                    return $row->deleted_at ? $row->deleted_at->diffForHumans() : '';
                })
                ->addColumn('created_by', function ($row) {
                    return e($row->creator->name ?? 'System');
                })
                ->addColumn('action', function ($row) {
                    return '<div class="flex items-center justify-center gap-2">' .
                        '<form action="' . route('taxes.restore', $row->id) . '" method="POST" class="inline-block restore-tax-form">' .
                        csrf_field() . method_field('PATCH') .
                        '<button type="submit" class="p-1.5 text-slate-400 hover:text-emerald-600 dark:hover:text-emerald-455 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800/50 transition-colors cursor-pointer" title="Restore">' .
                        '<svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3"/></svg>' .
                        '</button>' .
                        '</form>' .
                        '<button type="button" class="force-delete-tax-btn p-1.5 text-slate-400 hover:text-red-650 dark:hover:text-red-400 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800/50 transition-colors cursor-pointer" data-id="' . $row->id . '" data-name="' . e($row->name) . '" title="Permanently Delete">' .
                        '<svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>' .
                        '</button>' .
                        '</div>';
                })
                ->rawColumns(['checkbox', 'action'])
                ->make(true);
        }

        return view('taxes.trash');
    }

    /**
     * Show the form for creating a new tax.
     */
    public function create(): View
    {
        return view('taxes.create');
    }

    /**
     * Store a newly created tax.
     */
    public function store(StoreTaxRequest $request)
    {
        $dto = TaxStoreDTO::fromArray($request->validated(), auth()->id());
        $tax = $this->taxService->createTax($dto);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Tax rate created successfully!',
                'data' => $tax
            ]);
        }

        return redirect()->route('taxes.index')->with('success', 'Tax rate created successfully!');
    }

    /**
     * Show the form for editing the specified tax.
     */
    public function edit(int $id): View
    {
        $tax = $this->taxService->findTaxById($id);
        if (!$tax) {
            abort(404);
        }

        return view('taxes.edit', compact('tax'));
    }

    /**
     * Update the specified tax.
     */
    public function update(UpdateTaxRequest $request, int $id)
    {
        $dto = TaxUpdateDTO::fromArray($request->validated());
        $this->taxService->updateTax($id, $dto);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Tax rate updated successfully!'
            ]);
        }

        return redirect()->route('taxes.index')->with('success', 'Tax rate updated successfully!');
    }

    /**
     * Remove the specified tax.
     */
    public function destroy(Request $request, int $id)
    {
        $this->taxService->deleteTax($id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Tax rate soft-deleted successfully!'
            ]);
        }

        return redirect()->route('taxes.index')->with('success', 'Tax rate soft-deleted successfully!');
    }

    /**
     * Restore the specified soft-deleted tax.
     */
    public function restore(Request $request, int $id)
    {
        $this->taxService->restoreTax($id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Tax rate restored successfully!'
            ]);
        }

        return redirect()->route('taxes.trash')->with('success', 'Tax rate restored successfully!');
    }

    /**
     * Permanently delete the specified tax.
     */
    public function forceDelete(Request $request, int $id)
    {
        $this->taxService->forceDeleteTax($id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Tax rate permanently deleted!'
            ]);
        }

        return redirect()->route('taxes.trash')->with('success', 'Tax rate permanently deleted!');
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

        $this->taxService->bulkAction($action, $ids);

        $messages = [
            'delete' => 'Selected tax rates soft-deleted!',
            'restore' => 'Selected tax rates restored!',
            'force-delete' => 'Selected tax rates permanently deleted!',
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
        $this->taxService->toggleStatus($id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Tax status updated successfully!'
            ]);
        }

        return redirect()->route('taxes.index')->with('success', 'Tax status updated successfully!');
    }
}
