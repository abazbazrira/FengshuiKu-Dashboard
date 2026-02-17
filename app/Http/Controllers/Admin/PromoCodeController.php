<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePromoCodeRequest;
use App\Http\Requests\Admin\UpdatePromoCodeRequest;
use App\Models\PromoCode;
use Illuminate\Http\Request;

class PromoCodeController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:admin.promo-codes.index')->only('index');
        $this->middleware('permission:admin.promo-codes.create')->only(['create']);
        $this->middleware('permission:admin.promo-codes.store')->only(['store']);
        $this->middleware('permission:admin.promo-codes.edit')->only(['edit']);
        $this->middleware('permission:admin.promo-codes.update')->only(['update']);
        $this->middleware('permission:admin.promo-codes.destroy')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $items = PromoCode::query()
            ->orderBy('id', 'desc')
            ->paginate(15);

        return view('admin.promo-codes.index', compact('items'));
    }

    public function create()
    {
        $discountTypes = PromoCode::DISCOUNT_TYPE;
        return view('admin.promo-codes.create', ['discountTypes' => $discountTypes]);
    }

    public function store(StorePromoCodeRequest $request)
    {
        $data = $request->validated();

        PromoCode::create($data);

        return redirect()
            ->route('admin.promo-codes.index')
            ->with('success', 'PromoCode created.');
    }

    public function edit(PromoCode $promo_code)
    {
        $discountTypes = PromoCode::DISCOUNT_TYPE;
        return view('admin.promo-codes.edit', ['item' => $promo_code, 'discountTypes' => $discountTypes]);
    }

    public function update(UpdatePromoCodeRequest $request, PromoCode $promo_code)
    {
        $data = $request->validated();

        $promo_code->update($data);

        return redirect()
            ->route('admin.promo-codes.index')
            ->with('success', 'PromoCode updated.');
    }

    public function destroy(PromoCode $promo_code)
    {
        $promo_code->delete();

        return redirect()
            ->route('admin.promo-codes.index')
            ->with('success', 'PromoCode deleted.');
    }
}
