<?php

namespace App\Http\Controllers\Tag;

use App\Application\Tag\DTOs\TagStoreDTO;
use App\Application\Tag\DTOs\TagUpdateDTO;
use App\Application\Tag\Services\TagService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Tag\StoreTagRequest;
use App\Http\Requests\Tag\UpdateTagRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class TagController extends Controller
{
    public function __construct(
        protected TagService $tagService
    ) {}

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->tagService->getDataTableQuery();

            return DataTables::of($query)
                ->addColumn('checkbox', function ($row) {
                    return '<input type="checkbox" class="row-select" value="' . $row->id . '" data-name="' . e($row->name) . '">';
                })
                ->addColumn('action', function ($row) {
                    return view('tags.action', compact('row'))->render();
                })
                ->rawColumns(['checkbox', 'action'])
                ->make(true);
        }

        return view('tags.index');
    }

    public function trash(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->tagService->getTrashedDataTableQuery();

            return DataTables::of($query)
                ->addColumn('checkbox', function ($row) {
                    return '<input type="checkbox" class="row-select" value="' . $row->id . '" data-name="' . e($row->name) . '">';
                })
                ->addColumn('deleted_at', function ($row) {
                    return $row->deleted_at ? $row->deleted_at->diffForHumans() : '';
                })
                ->addColumn('action', function ($row) {
                    return '<div class="flex items-center justify-center gap-2">' .
                        '<form action="' . route('tags.restore', $row->id) . '" method="POST" class="inline-block restore-tag-form">' .
                        csrf_field() . method_field('PATCH') .
                        '<button type="submit" class="p-1.5 text-slate-400 hover:text-emerald-600 rounded-lg hover:bg-slate-100 transition-colors cursor-pointer" title="Restore">' .
                        '<svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3"/></svg>' .
                        '</button></form>' .
                        '<button type="button" class="force-delete-tag-btn p-1.5 text-slate-400 hover:text-red-650 rounded-lg hover:bg-slate-100 transition-colors cursor-pointer" data-id="' . $row->id . '" data-name="' . e($row->name) . '" title="Permanently Delete">' .
                        '<svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>' .
                        '</button></div>';
                })
                ->rawColumns(['checkbox', 'action'])
                ->make(true);
        }

        return view('tags.trash');
    }

    public function create(): View
    {
        return view('tags.create');
    }

    public function store(StoreTagRequest $request)
    {
        $dto = TagStoreDTO::fromArray($request->validated());
        $tag = $this->tagService->createTag($dto);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Tag created successfully!',
                'data' => $tag
            ]);
        }

        return redirect()->route('tags.index')->with('success', 'Tag created successfully!');
    }

    public function edit(int $id): View
    {
        $tag = $this->tagService->findTagById($id);
        if (!$tag) {
            abort(404);
        }

        return view('tags.edit', compact('tag'));
    }

    public function update(UpdateTagRequest $request, int $id)
    {
        $dto = TagUpdateDTO::fromArray($request->validated());
        $this->tagService->updateTag($id, $dto);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Tag updated successfully!'
            ]);
        }

        return redirect()->route('tags.index')->with('success', 'Tag updated successfully!');
    }

    public function destroy(Request $request, int $id)
    {
        $this->tagService->deleteTag($id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Tag soft-deleted successfully!'
            ]);
        }

        return redirect()->route('tags.index')->with('success', 'Tag soft-deleted successfully!');
    }

    public function restore(Request $request, int $id)
    {
        $this->tagService->restoreTag($id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Tag restored successfully!'
            ]);
        }

        return redirect()->route('tags.trash')->with('success', 'Tag restored successfully!');
    }

    public function forceDelete(Request $request, int $id)
    {
        $this->tagService->forceDeleteTag($id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Tag permanently deleted!'
            ]);
        }

        return redirect()->route('tags.trash')->with('success', 'Tag permanently deleted!');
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

        $this->tagService->bulkAction($action, $ids);

        $messages = [
            'delete' => 'Selected tags soft-deleted!',
            'restore' => 'Selected tags restored!',
            'force-delete' => 'Selected tags permanently deleted!',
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
