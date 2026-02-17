<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreKnowledgeRequest;
use App\Http\Requests\Admin\UpdateKnowledgeRequest;
use App\Models\Knowledge;
use App\Services\VectorSyncService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KnowledgeController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:admin.knowledges.index')->only('index');
        $this->middleware('permission:admin.knowledges.create')->only(['create']);
        $this->middleware('permission:admin.knowledges.store')->only(['store']);
        $this->middleware('permission:admin.knowledges.edit')->only(['edit']);
        $this->middleware('permission:admin.knowledges.update')->only(['update']);
        $this->middleware('permission:admin.knowledges.destroy')->only(['destroy']);
        $this->middleware('permission:admin.knowledges.update')->only(['sync', 'syncAll']);
    }

    public function index(Request $request)
    {
        $items = Knowledge::query()
            ->orderBy('id', 'desc')
            ->paginate(15);

        return view('admin.knowledges.index', compact('items'));
    }

    public function create()
    {
        $types = Knowledge::TYPES;
        return view('admin.knowledges.create', compact('types'));
    }

    public function store(StoreKnowledgeRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('knowledges', 'public');
        }

        Knowledge::create($data);

        return redirect()
            ->route('admin.knowledges.index')
            ->with('success', 'Knowledge created.');
    }

    public function edit(Knowledge $knowledge)
    {
        $types = Knowledge::TYPES;
        return view('admin.knowledges.edit', ['item' => $knowledge, 'types' => $types]);
    }

    public function update(UpdateKnowledgeRequest $request, Knowledge $knowledge)
    {
        $data = $request->validated();

        if ($request->hasFile('file')) {
            if (!empty($knowledge->file_path)) {
                Storage::disk('public')->delete($knowledge->file_path);
            }
            $data['file_path'] = $request->file('file')->store('knowledges', 'public');
        }

        $knowledge->update($data);

        return redirect()
            ->route('admin.knowledges.index')
            ->with('success', 'Knowledge updated.');
    }

    public function destroy(Knowledge $knowledge)
    {
        if (!empty($knowledge->file_path)) {
            Storage::disk('public')->delete($knowledge->file_path);
        }

        app(VectorSyncService::class)->delete($knowledge->id);

        $knowledge->delete();

        return redirect()
            ->route('admin.knowledges.index')
            ->with('success', 'Knowledge deleted.');
    }

    /**
     * Sync a single knowledge to vector database.
     */
    public function sync(Knowledge $knowledge)
    {
        $service = app(VectorSyncService::class);
        $result = $service->sync($knowledge);

        return response()->json($result);
    }

    /**
     * Sync all pending knowledge items to vector database.
     */
    public function syncAll()
    {
        $service = app(VectorSyncService::class);
        $results = $service->syncAll();

        return response()->json([
            'success' => $results['failed'] === 0,
            'message' => "Synced {$results['success']} of {$results['total']} items.",
            'details' => $results,
        ]);
    }
}
