<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSubscriptionPlanRequest;
use App\Http\Requests\Admin\UpdateSubscriptionPlanRequest;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;

class SubscriptionPlanController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:admin.subscription-plans.index')->only('index');
        $this->middleware('permission:admin.subscription-plans.create')->only(['create']);
        $this->middleware('permission:admin.subscription-plans.store')->only(['store']);
        $this->middleware('permission:admin.subscription-plans.edit')->only(['edit']);
        $this->middleware('permission:admin.subscription-plans.update')->only(['update']);
        $this->middleware('permission:admin.subscription-plans.destroy')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $items = SubscriptionPlan::query()
            ->orderBy('id', 'desc')
            ->paginate(15);

        return view('admin.subscription-plans.index', compact('items'));
    }

    public function create()
    {
        $billingPeriods = SubscriptionPlan::BILLING_PERIODS;
        return view('admin.subscription-plans.create', ['billingPeriods' => $billingPeriods]);
    }

    public function store(StoreSubscriptionPlanRequest $request)
    {
        $data = $request->validated();

        SubscriptionPlan::create($data);

        return redirect()
            ->route('admin.subscription-plans.index')
            ->with('success', 'SubscriptionPlan created.');
    }

    public function edit(SubscriptionPlan $subscription_plan)
    {
        $billingPeriods = SubscriptionPlan::BILLING_PERIODS;
        return view('admin.subscription-plans.edit', ['item' => $subscription_plan, 'billingPeriods' => $billingPeriods]);
    }

    public function update(UpdateSubscriptionPlanRequest $request, SubscriptionPlan $subscription_plan)
    {
        $data = $request->validated();

        $subscription_plan->update($data);

        return redirect()
            ->route('admin.subscription-plans.index')
            ->with('success', 'SubscriptionPlan updated.');
    }

    public function destroy(SubscriptionPlan $subscription_plan)
    {
        $subscription_plan->delete();

        return redirect()
            ->route('admin.subscription-plans.index')
            ->with('success', 'SubscriptionPlan deleted.');
    }
}
