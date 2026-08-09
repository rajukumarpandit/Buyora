<?php

namespace App\Http\Controllers\User;

use App\Application\Role\Services\RoleService;
use App\Application\User\DTOs\UserStoreDTO;
use App\Application\User\DTOs\UserUpdateDTO;
use App\Application\User\Services\UserService;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function __construct(
        protected UserService $userService,
        protected RoleService $roleService
    ) {}

    /**
     * Display listing of active users.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->userService->getUserDataTableQuery();

            return DataTables::of($query)
                ->addColumn('checkbox', function ($row) {
                    if ($row->id === auth()->id()) {
                        return ''; // Users cannot select themselves
                    }
                    return '<input type="checkbox" class="row-select" value="' . $row->id . '" data-name="' . e($row->name) . '">';
                })
                ->addColumn('avatar', function ($row) {
                    $avatarUrl = $row->avatar 
                        ? asset('storage/' . $row->avatar) 
                        : 'https://www.gravatar.com/avatar/' . md5(strtolower(trim($row->email))) . '?d=mp&s=100';
                    return '<img src="' . $avatarUrl . '" alt="' . e($row->name) . '" class="w-9 h-9 rounded-full object-cover shadow-sm mx-auto">';
                })
                ->addColumn('role', function ($row) {
                    return $row->getRoleNames()->map(function ($r) {
                        return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-50 dark:bg-indigo-950/20 text-indigo-700 dark:text-indigo-400">' . e(ucfirst($r)) . '</span>';
                    })->implode(' ');
                })
                ->addColumn('status', function ($row) {
                    if ($row->id === auth()->id()) {
                        return '<span class="inline-flex items-center px-2.5 py-1 text-xs font-bold rounded-md bg-emerald-100 text-emerald-800 dark:bg-emerald-950/20 dark:text-emerald-400">' . e(ucfirst($row->status)) . '</span>';
                    }
                    $statusClass = match ($row->status) {
                        'active' => 'bg-emerald-100 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-450',
                        'inactive' => 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-400',
                        'blocked' => 'bg-rose-100 dark:bg-rose-950/40 text-rose-800 dark:text-rose-455',
                        default => 'bg-slate-100 text-slate-700'
                    };
                    return '<form action="' . route('users.toggle-status', $row->id) . '" method="POST" class="inline-block toggle-status-form">' .
                        csrf_field() . method_field('PATCH') .
                        '<button type="submit" class="inline-flex items-center px-2.5 py-1.5 rounded-md text-[11px] font-bold cursor-pointer transition-all hover:scale-105 active:scale-95 ' . $statusClass . '">' .
                        e(ucfirst($row->status)) .
                        '</button>' .
                        '</form>';
                })
                ->addColumn('action', function ($row) {
                    $actions = '<div class="flex items-center justify-center gap-2">';
                    $actions .= '<a href="' . route('users.edit', $row->id) . '" class="p-1.5 text-slate-400 hover:text-indigo-650 dark:hover:text-indigo-400 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800/50 transition-colors cursor-pointer" title="Edit"><svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg></a>';
                    if ($row->id !== auth()->id()) {
                        $actions .= '<button type="button" class="delete-user-btn p-1.5 text-slate-400 hover:text-red-650 dark:hover:text-red-400 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800/50 transition-colors cursor-pointer" data-id="' . $row->id . '" data-name="' . e($row->name) . '" title="Trash"><svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>';
                    }
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['checkbox', 'avatar', 'role', 'status', 'action'])
                ->make(true);
        }

        return view('users.index');
    }

    /**
     * Display listing of soft-deleted users.
     */
    public function trash(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->userService->getTrashedUserDataTableQuery();

            return DataTables::of($query)
                ->addColumn('checkbox', function ($row) {
                    return '<input type="checkbox" class="row-select" value="' . $row->id . '" data-name="' . e($row->name) . '">';
                })
                ->addColumn('avatar', function ($row) {
                    $avatarUrl = $row->avatar 
                        ? asset('storage/' . $row->avatar) 
                        : 'https://www.gravatar.com/avatar/' . md5(strtolower(trim($row->email))) . '?d=mp&s=100';
                    return '<img src="' . $avatarUrl . '" alt="' . e($row->name) . '" class="w-9 h-9 rounded-full object-cover shadow-sm mx-auto">';
                })
                ->addColumn('deleted_at', function ($row) {
                    return $row->deleted_at ? $row->deleted_at->diffForHumans() : '';
                })
                ->addColumn('action', function ($row) {
                    return '<div class="flex items-center justify-center gap-2">' .
                        '<form action="' . route('users.restore', $row->id) . '" method="POST" class="inline-block restore-user-form">' .
                        csrf_field() . method_field('PATCH') .
                        '<button type="submit" class="p-1.5 text-slate-400 hover:text-emerald-600 dark:hover:text-emerald-450 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800/50 transition-colors cursor-pointer" title="Restore"><svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3"/></svg></button>' .
                        '</form>' .
                        '<button type="button" class="force-delete-user-btn p-1.5 text-slate-400 hover:text-red-650 dark:hover:text-red-400 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800/50 transition-colors cursor-pointer" data-id="' . $row->id . '" data-name="' . e($row->name) . '" title="Permanently Delete"><svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>' .
                        '</div>';
                })
                ->rawColumns(['checkbox', 'avatar', 'action'])
                ->make(true);
        }

        return view('users.trash');
    }

    /**
     * Show form to create user.
     */
    public function create(): View
    {
        $roles = $this->roleService->getAllRoles();
        return view('users.create', compact('roles'));
    }

    /**
     * Store new user.
     */
    public function store(StoreUserRequest $request)
    {
        $dto = UserStoreDTO::fromArray($request->validated());
        $user = $this->userService->createUser($dto);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'User created successfully!',
                'data' => $user
            ]);
        }

        return redirect()->route('users.index')->with('success', 'User created successfully!');
    }

    /**
     * Show edit form.
     */
    public function edit(int $id): View
    {
        $user = $this->userService->findUserById($id);
        if (!$user) {
            abort(404);
        }
        $roles = $this->roleService->getAllRoles();
        $userRole = $user->getRoleNames()->first();

        return view('users.edit', compact('user', 'roles', 'userRole'));
    }

    /**
     * Update user.
     */
    public function update(UpdateUserRequest $request, int $id)
    {
        $dto = UserUpdateDTO::fromArray($request->validated());
        $this->userService->updateUser($id, $dto);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'User updated successfully!'
            ]);
        }

        return redirect()->route('users.index')->with('success', 'User updated successfully!');
    }

    /**
     * Soft-delete user.
     */
    public function destroy(Request $request, int $id)
    {
        if ($id === auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Self-deletion is blocked!'], 400);
        }

        $this->userService->deleteUser($id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'User moved to trash successfully!'
            ]);
        }

        return redirect()->route('users.index')->with('success', 'User moved to trash!');
    }

    /**
     * Restore user.
     */
    public function restore(Request $request, int $id)
    {
        $this->userService->restoreUser($id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'User restored successfully!'
            ]);
        }

        return redirect()->route('users.trash')->with('success', 'User restored successfully!');
    }

    /**
     * Permanently delete user.
     */
    public function forceDelete(Request $request, int $id)
    {
        if ($id === auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Self-deletion is blocked!'], 400);
        }

        $this->userService->forceDeleteUser($id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'User permanently purged!'
            ]);
        }

        return redirect()->route('users.trash')->with('success', 'User permanently purged!');
    }

    /**
     * Toggle status.
     */
    public function toggleStatus(Request $request, int $id)
    {
        if ($id === auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Cannot modify own status!'], 400);
        }

        $this->userService->toggleStatus($id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'User status updated successfully!'
            ]);
        }

        return redirect()->route('users.index')->with('success', 'User status updated!');
    }

    /**
     * Bulk action.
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

        $this->userService->bulkAction($action, $ids);

        $messages = [
            'delete' => 'Selected users moved to trash!',
            'restore' => 'Selected users restored!',
            'force-delete' => 'Selected users permanently purged!',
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
