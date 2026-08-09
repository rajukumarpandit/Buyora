<?php

namespace App\Http\Controllers\Role;

use App\Application\Role\DTOs\RoleStoreDTO;
use App\Application\Role\DTOs\RoleUpdateDTO;
use App\Application\Role\Services\RoleService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Role\StoreRoleRequest;
use App\Http\Requests\Role\UpdateRoleRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class RoleController extends Controller
{
    public function __construct(
        protected RoleService $roleService
    ) {}

    /**
     * Display a listing of Spatie roles.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->roleService->getRoleDataTableQuery();

            return DataTables::of($query)
                ->addColumn('permissions', function ($row) {
                    return $row->permissions->map(function ($p) {
                        return '<span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-50 dark:bg-indigo-950/20 text-indigo-750 dark:text-indigo-400 m-0.5">' . e($p->name) . '</span>';
                    })->implode('');
                })
                ->addColumn('action', function ($row) {
                    $actions = '<div class="flex items-center justify-center gap-2">';
                    $actions .= '<a href="' . route('roles.edit', $row->id) . '" class="p-1.5 text-slate-400 hover:text-indigo-650 dark:hover:text-indigo-400 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800/50 transition-colors cursor-pointer" title="Edit"><svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg></a>';
                    
                    $protectedRoles = ['super-admin', 'admin', 'vendor', 'customer'];
                    if (!in_array($row->name, $protectedRoles)) {
                        $actions .= '<button type="button" class="delete-role-btn p-1.5 text-slate-400 hover:text-red-650 dark:hover:text-red-400 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800/50 transition-colors cursor-pointer" data-id="' . $row->id . '" data-name="' . e($row->name) . '" title="Delete"><svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>';
                    }
                    
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['permissions', 'action'])
                ->make(true);
        }

        return view('roles.index');
    }

    /**
     * Show form to create role.
     */
    public function create(): View
    {
        $groupedPermissions = $this->roleService->getGroupedPermissions();
        return view('roles.create', compact('groupedPermissions'));
    }

    /**
     * Store new Spatie role.
     */
    public function store(StoreRoleRequest $request)
    {
        $dto = RoleStoreDTO::fromArray($request->validated());
        $role = $this->roleService->createRole($dto);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Role created successfully!',
                'data' => $role
            ]);
        }

        return redirect()->route('roles.index')->with('success', 'Role created successfully!');
    }

    /**
     * Show edit form.
     */
    public function edit(int $id): View
    {
        $role = $this->roleService->findRoleById($id);
        if (!$role) {
            abort(404);
        }

        $groupedPermissions = $this->roleService->getGroupedPermissions();
        $rolePermissions = $role->permissions->pluck('name')->toArray();

        return view('roles.edit', compact('role', 'groupedPermissions', 'rolePermissions'));
    }

    /**
     * Update Spatie role.
     */
    public function update(UpdateRoleRequest $request, int $id)
    {
        $dto = RoleUpdateDTO::fromArray($request->validated());
        $this->roleService->updateRole($id, $dto);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Role updated successfully!'
            ]);
        }

        return redirect()->route('roles.index')->with('success', 'Role updated successfully!');
    }

    /**
     * Delete role.
     */
    public function destroy(Request $request, int $id)
    {
        $success = $this->roleService->deleteRole($id);

        if (!$success) {
            return response()->json(['success' => false, 'message' => 'Protected roles cannot be deleted!'], 400);
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Role deleted successfully!'
            ]);
        }

        return redirect()->route('roles.index')->with('success', 'Role deleted successfully!');
    }
}
