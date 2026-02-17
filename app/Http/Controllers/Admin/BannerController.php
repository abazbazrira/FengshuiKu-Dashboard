<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBannerRequest;
use App\Http\Requests\Admin\UpdateBannerRequest;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BannerController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:admin.banners.index')->only('index');
        $this->middleware('permission:admin.banners.create')->only(['create']);
        $this->middleware('permission:admin.banners.store')->only(['store']);
        $this->middleware('permission:admin.banners.edit')->only(['edit']);
        $this->middleware('permission:admin.banners.update')->only(['update']);
        $this->middleware('permission:admin.banners.destroy')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $items = Banner::query()
            ->orderBy('id', 'desc')
            ->paginate(15);

        return view('admin.banners.index', compact('items'));
    }

    public function create()
    {
        $types = Banner::TYPES;
        return view('admin.banners.create', ['types' => $types]);
    }

    public function store(StoreBannerRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('banners', 'public');
        }

        Banner::create($data);

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'Banner created.');
    }

    public function edit(Banner $banner)
    {
        $types = Banner::TYPES;
        return view('admin.banners.edit', ['item' => $banner, 'types' => $types]);
    }

    public function update(UpdateBannerRequest $request, Banner $banner)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if (!empty($banner->image) && !Str::startsWith($banner->image, ['http://', 'https://'])) {
                Storage::disk('public')->delete($banner->image);
            }

            $data['image'] = $request->file('image')->store('banners', 'public');
        } else {
            unset($data['image']);
        }

        $banner->update($data);

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'Banner updated.');
    }

    public function destroy(Banner $banner)
    {
        if (!empty($banner->image) && !Str::startsWith($banner->image, ['http://', 'https://'])) {
            Storage::disk('public')->delete($banner->image);
        }

        $banner->delete();

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'Banner deleted.');
    }
}
