<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAiConfigRequest;
use App\Http\Requests\Admin\UpdateAiConfigRequest;
use App\Models\AiConfig;
use Illuminate\Http\Request;

class AiConfigController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:admin.ai-configs.index')->only('index');
        $this->middleware('permission:admin.ai-configs.create')->only(['create']);
        $this->middleware('permission:admin.ai-configs.store')->only(['store']);
        $this->middleware('permission:admin.ai-configs.edit')->only(['edit']);
        $this->middleware('permission:admin.ai-configs.update')->only(['update']);
        $this->middleware('permission:admin.ai-configs.destroy')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $items = AiConfig::query()
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'desc')
            ->paginate(15);

        return view('admin.ai-configs.index', compact('items'));
    }

    public function create()
    {
        $configTypes = AiConfig::CONFIG_TYPES;
        return view('admin.ai-configs.create', compact('configTypes'));
    }

    public function store(StoreAiConfigRequest $request)
    {
        $data = $request->validated();

        if (!empty($data['json_value'])) {
            $data['json_value'] = json_decode($data['json_value'], true);
        }

        AiConfig::create($data);

        return redirect()
            ->route('admin.ai-configs.index')
            ->with('success', 'AI Config created.');
    }

    public function edit(AiConfig $aiConfig)
    {
        $configTypes = AiConfig::CONFIG_TYPES;
        return view('admin.ai-configs.edit', ['item' => $aiConfig, 'configTypes' => $configTypes]);
    }

    public function update(UpdateAiConfigRequest $request, AiConfig $aiConfig)
    {
        $data = $request->validated();

        if (!empty($data['json_value'])) {
            $data['json_value'] = json_decode($data['json_value'], true);
        }

        $aiConfig->update($data);

        return redirect()
            ->route('admin.ai-configs.index')
            ->with('success', 'AI Config updated.');
    }

    public function destroy(AiConfig $aiConfig)
    {
        $aiConfig->delete();

        return redirect()
            ->route('admin.ai-configs.index')
            ->with('success', 'AI Config deleted.');
    }
}
