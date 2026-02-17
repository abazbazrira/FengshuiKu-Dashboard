<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMemberRequest;
use App\Http\Requests\Admin\UpdateMemberRequest;
use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:admin.members.index')->only('index');
        $this->middleware('permission:admin.members.create')->only(['create']);
        $this->middleware('permission:admin.members.store')->only(['store']);
        $this->middleware('permission:admin.members.edit')->only(['edit']);
        $this->middleware('permission:admin.members.update')->only(['update']);
        $this->middleware('permission:admin.members.destroy')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $query = Member::query()
            ->with(['latestSubscription.plan'])
            ->orderBy('id', 'desc');

        // Filter by subscription status
        if ($request->filled('status')) {
            $query->subscriptionStatus($request->status);
        }

        // Filter by email
        if ($request->filled('email')) {
            $query->where('email', 'like', '%' . $request->email . '%');
        }

        // Filter by full name
        if ($request->filled('name')) {
            $query->where('full_name', 'like', '%' . $request->name . '%');
        }

        $items = $query->paginate(15)->withQueryString();

        $statuses = Member::STATUSES;

        // Statistics
        $totalUsers = Member::count();
        $activeSubscribers = Member::subscriptionStatus(Member::STATUS_ACTIVE)->count();
        $expiredSubscribers = Member::subscriptionStatus(Member::STATUS_EXPIRED)->count();
        $trialUsers = Member::subscriptionStatus(Member::STATUS_TRIAL)->count();

        return view('admin.members.index', compact(
            'items',
            'statuses',
            'totalUsers',
            'activeSubscribers',
            'expiredSubscribers',
            'trialUsers'
        ));
    }

    public function create()
    {
        return view('admin.members.create');
    }

    public function store(StoreMemberRequest $request)
    {
        $data = $request->validated();

        Member::create($data);

        return redirect()
            ->route('admin.members.index')
            ->with('success', 'Member created.');
    }

    public function edit(Member $member)
    {
        return view('admin.members.edit', ['item' => $member]);
    }

    public function update(UpdateMemberRequest $request, Member $member)
    {
        $data = $request->validated();

        $member->update($data);

        return redirect()
            ->route('admin.members.index')
            ->with('success', 'Member updated.');
    }

    public function destroy(Member $member)
    {
        $member->delete();

        return redirect()
            ->route('admin.members.index')
            ->with('success', 'Member deleted.');
    }
}
