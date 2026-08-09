<?php

namespace App\Http\Controllers\Coupon;

use App\Application\Coupon\DTOs\CouponStoreDTO;
use App\Application\Coupon\DTOs\CouponUpdateDTO;
use App\Application\Coupon\Services\CouponService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Coupon\StoreCouponRequest;
use App\Http\Requests\Coupon\UpdateCouponRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class CouponController extends Controller
{
    public function __construct(
        protected CouponService $couponService
    ) {}

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->couponService->getDataTableQuery();

            return DataTables::of($query)
                ->addColumn('checkbox', function ($row) {
                    return '<input type="checkbox" class="row-select" value="' . $row->id . '" data-name="' . e($row->code) . '">';
                })
                ->addColumn('value', function($row) {
                    return $row->type === 'percentage' ? rtrim(rtrim($row->value, '0'), '.') . '%' : '$' . $row->value;
                })
                ->addColumn('status', function ($row) {
                    $activeClass = $row->is_active 
                        ? 'bg-emerald-100 text-emerald-800' 
                        : 'bg-slate-100 text-slate-700';
                    $activeLabel = $row->is_active ? 'Active' : 'Inactive';
                    
                    return '<form action="' . route('coupons.toggle-status', $row->id) . '" method="POST" class="inline-block toggle-status-form">' .
                        csrf_field() . method_field('PATCH') .
                        '<button type="submit" class="inline-flex items-center px-2.5 py-1.5 rounded-md text-[11px] font-bold cursor-pointer transition-all ' . $activeClass . '">' .
                        e($activeLabel) .
                        '</button></form>';
                })
                ->addColumn('action', function ($row) {
                    return view('coupons.action', compact('row'))->render();
                })
                ->rawColumns(['checkbox', 'status', 'action'])
                ->make(true);
        }

        return view('coupons.index');
    }

    public function trash(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->couponService->getTrashedDataTableQuery();

            return DataTables::of($query)
                ->addColumn('checkbox', function ($row) {
                    return '<input type="checkbox" class="row-select" value="' . $row->id . '" data-name="' . e($row->code) . '">';
                })
                ->addColumn('deleted_at', function ($row) {
                    return $row->deleted_at ? $row->deleted_at->diffForHumans() : '';
                })
                ->addColumn('action', function ($row) {
                    return '<div class="flex items-center justify-center gap-2">' .
                        '<form action="' . route('coupons.restore', $row->id) . '" method="POST" class="inline-block restore-coupon-form">' .
                        csrf_field() . method_field('PATCH') .
                        '<button type="submit" class="p-1.5 text-slate-400 hover:text-emerald-600 rounded-lg hover:bg-slate-100 transition-colors cursor-pointer" title="Restore">' .
                        '<svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3"/></svg>' .
                        '</button></form>' .
                        '<button type="button" class="force-delete-coupon-btn p-1.5 text-slate-400 hover:text-red-650 rounded-lg hover:bg-slate-100 transition-colors cursor-pointer" data-id="' . $row->id . '" data-name="' . e($row->code) . '" title="Permanently Delete">' .
                        '<svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>' .
                        '</button></div>';
                })
                ->rawColumns(['checkbox', 'action'])
                ->make(true);
        }

        return view('coupons.trash');
    }

    public function create(): View
    {
        return view('coupons.create');
    }

    public function store(StoreCouponRequest $request)
    {
        $dto = CouponStoreDTO::fromArray($request->validated());
        $coupon = $this->couponService->createCoupon($dto);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Coupon created successfully!',
                'data' => $coupon
            ]);
        }

        return redirect()->route('coupons.index')->with('success', 'Coupon created successfully!');
    }

    public function edit(int $id): View
    {
        $coupon = $this->couponService->findCouponById($id);
        if (!$coupon) {
            abort(404);
        }

        return view('coupons.edit', compact('coupon'));
    }

    public function update(UpdateCouponRequest $request, int $id)
    {
        $dto = CouponUpdateDTO::fromArray($request->validated());
        $this->couponService->updateCoupon($id, $dto);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Coupon updated successfully!'
            ]);
        }

        return redirect()->route('coupons.index')->with('success', 'Coupon updated successfully!');
    }

    public function destroy(Request $request, int $id)
    {
        $this->couponService->deleteCoupon($id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Coupon soft-deleted successfully!'
            ]);
        }

        return redirect()->route('coupons.index')->with('success', 'Coupon soft-deleted successfully!');
    }

    public function restore(Request $request, int $id)
    {
        $this->couponService->restoreCoupon($id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Coupon restored successfully!'
            ]);
        }

        return redirect()->route('coupons.trash')->with('success', 'Coupon restored successfully!');
    }

    public function forceDelete(Request $request, int $id)
    {
        $this->couponService->forceDeleteCoupon($id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Coupon permanently deleted!'
            ]);
        }

        return redirect()->route('coupons.trash')->with('success', 'Coupon permanently deleted!');
    }

    public function toggleStatus(Request $request, int $id)
    {
        $this->couponService->toggleStatus($id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Coupon status updated successfully!'
            ]);
        }

        return redirect()->route('coupons.index')->with('success', 'Coupon status updated successfully!');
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

        $this->couponService->bulkAction($action, $ids);

        $messages = [
            'delete' => 'Selected coupons soft-deleted!',
            'restore' => 'Selected coupons restored!',
            'force-delete' => 'Selected coupons permanently deleted!',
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
