<?php

namespace App\Http\Controllers\Attribute;

use App\Application\Attribute\DTOs\AttributeStoreDTO;
use App\Application\Attribute\DTOs\AttributeUpdateDTO;
use App\Application\Attribute\Services\AttributeService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Attribute\StoreAttributeRequest;
use App\Http\Requests\Attribute\UpdateAttributeRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class AttributeController extends Controller
{
    public function __construct(
        protected AttributeService $attributeService
    ) {}

    /**
     * Display a listing of attributes.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->attributeService->getDataTableQuery();

            return DataTables::of($query)
                ->addColumn('checkbox', function ($row) {
                    return '<input type="checkbox" class="row-select" value="' . $row->id . '" data-name="' . e($row->name) . '">';
                })
                ->addColumn('values', function ($row) {
                    $badges = '';
                    foreach ($row->values as $val) {
                        $badges .= '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 dark:bg-indigo-950/20 text-indigo-600 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-900/30 mr-1 mb-1">' . e($val->value) . '</span>';
                    }
                    return $badges ?: '<span class="text-slate-400 font-normal">None</span>';
                })
                ->addColumn('status', function ($row) {
                    $activeClass = $row->status === 'active' 
                        ? 'bg-emerald-100 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-400' 
                        : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-400';
                    
                    return '<form action="' . route('attributes.toggle-status', $row->id) . '" method="POST" class="inline-block toggle-status-form">' .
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
                    return view('attributes.action', compact('row'))->render();
                })
                ->rawColumns(['checkbox', 'values', 'status', 'action'])
                ->make(true);
        }

        return view('attributes.index');
    }

    /**
     * Display a listing of soft-deleted attributes.
     */
    public function trash(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->attributeService->getTrashedDataTableQuery();

            return DataTables::of($query)
                ->addColumn('checkbox', function ($row) {
                    return '<input type="checkbox" class="row-select" value="' . $row->id . '" data-name="' . e($row->name) . '">';
                })
                ->addColumn('values', function ($row) {
                    $badges = '';
                    foreach ($row->values as $val) {
                        $badges .= '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 dark:bg-indigo-950/20 text-indigo-600 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-900/30 mr-1 mb-1">' . e($val->value) . '</span>';
                    }
                    return $badges ?: '<span class="text-slate-400 font-normal">None</span>';
                })
                ->addColumn('deleted_at', function ($row) {
                    return $row->deleted_at ? $row->deleted_at->diffForHumans() : '';
                })
                ->addColumn('created_by', function ($row) {
                    return e($row->creator->name ?? 'System');
                })
                ->addColumn('action', function ($row) {
                    return '<div class="flex items-center justify-center gap-2">' .
                        '<form action="' . route('attributes.restore', $row->id) . '" method="POST" class="inline-block restore-attribute-form">' .
                        csrf_field() . method_field('PATCH') .
                        '<button type="submit" class="p-1.5 text-slate-400 hover:text-emerald-650 dark:hover:text-emerald-400 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800/50 transition-colors cursor-pointer" title="Restore">' .
                        '<svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3"/></svg>' .
                        '</button>' .
                        '</form>' .
                        '<button type="button" class="force-delete-attribute-btn p-1.5 text-slate-400 hover:text-red-600 dark:hover:text-red-400 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800/50 transition-colors cursor-pointer" data-id="' . $row->id . '" data-name="' . e($row->name) . '" title="Permanently Delete">' .
                        '<svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>' .
                        '</button>' .
                        '</div>';
                })
                ->rawColumns(['checkbox', 'values', 'action'])
                ->make(true);
        }

        return view('attributes.trash');
    }

    /**
     * Show the form for creating a new attribute.
     */
    public function create(): View
    {
        return view('attributes.create');
    }

    /**
     * Store a newly created attribute.
     */
    public function store(StoreAttributeRequest $request)
    {
        $dto = AttributeStoreDTO::fromArray($request->validated(), auth()->id());
        $this->attributeService->createAttribute($dto);

        return redirect()->route('attributes.index')->with('success', 'Attribute created successfully.');
    }

    /**
     * Show the form for editing the specified attribute.
     */
    public function edit(int $id)
    {
        $attribute = $this->attributeService->findAttributeById($id);
        if (!$attribute) {
            return redirect()->route('attributes.index')->with('error', 'Attribute not found.');
        }

        return view('attributes.edit', compact('attribute'));
    }

    /**
     * Update the specified attribute.
     */
    public function update(UpdateAttributeRequest $request, int $id)
    {
        $dto = AttributeUpdateDTO::fromArray($request->validated(), auth()->id());
        $updated = $this->attributeService->updateAttribute($id, $dto);

        if (!$updated) {
            return redirect()->route('attributes.index')->with('error', 'Attribute could not be updated.');
        }

        return redirect()->route('attributes.index')->with('success', 'Attribute updated successfully.');
    }

    /**
     * Remove the specified attribute.
     */
    public function destroy(int $id)
    {
        $deleted = $this->attributeService->deleteAttribute($id);

        if ($deleted) {
            return response()->json([
                'success' => true,
                'message' => 'Attribute moved to Trash successfully.'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Failed to delete attribute.'
        ], 400);
    }

    /**
     * Restore the specified soft-deleted attribute.
     */
    public function restore(int $id)
    {
        $restored = $this->attributeService->restoreAttribute($id);

        if ($restored) {
            return redirect()->route('attributes.trash')->with('success', 'Attribute restored successfully.');
        }

        return redirect()->route('attributes.trash')->with('error', 'Failed to restore attribute.');
    }

    /**
     * Permanently delete the specified attribute.
     */
    public function forceDelete(int $id)
    {
        $deleted = $this->attributeService->forceDeleteAttribute($id);

        if ($deleted) {
            return response()->json([
                'success' => true,
                'message' => 'Attribute permanently deleted.'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Failed to delete attribute permanently.'
        ], 400);
    }

    /**
     * Toggle the status of the specified attribute.
     */
    public function toggleStatus(int $id)
    {
        $toggled = $this->attributeService->toggleStatus($id);

        if ($toggled) {
            return back()->with('success', 'Attribute status updated successfully.');
        }

        return back()->with('error', 'Failed to update attribute status.');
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
                'message' => 'No attributes selected.'
            ], 400);
        }

        $result = $this->attributeService->bulkAction($action, $ids);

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
