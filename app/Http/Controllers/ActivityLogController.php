<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Activitylog\Models\Activity;
use Yajra\DataTables\Facades\DataTables;

class ActivityLogController extends Controller
{
    /**
     * Display a listing of the activity logs.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Activity::with(['causer', 'subject'])->select('activity_log.*');

            return DataTables::of($query)
                ->addColumn('causer', function ($row) {
                    return $row->causer ? e($row->causer->name) : 'System';
                })
                ->addColumn('subject', function ($row) {
                    if (!$row->subject_type) return '-';
                    $type = class_basename($row->subject_type);
                    $id = $row->subject_id;
                    return e($type) . ' (#' . e($id) . ')';
                })
                ->addColumn('description', function ($row) {
                    return e(ucfirst(str_replace('_', ' ', $row->description)));
                })
                ->addColumn('properties', function ($row) {
                    if (empty($row->properties) || count($row->properties) === 0) {
                        return '-';
                    }
                    return '<button type="button" class="text-indigo-600 hover:text-indigo-900 view-properties" data-properties=\'' . e(json_encode($row->properties)) . '\'>View</button>';
                })
                ->addColumn('created_at', function ($row) {
                    return $row->created_at->format('M d, Y H:i A');
                })
                ->rawColumns(['properties'])
                ->make(true);
        }

        return view('activity-logs.index');
    }
}
