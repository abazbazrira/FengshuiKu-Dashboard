<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:admin.payments.index')->only('index');
        $this->middleware('permission:admin.payments.show')->only('show');
    }

    public function index(Request $request)
    {
        $query = Payment::query()
            ->with(['user:id,email,full_name'])
            ->orderBy('created_at', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('provider')) {
            $query->where('provider', $request->provider);
        }

        if ($request->filled('email')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('email', 'like', '%' . $request->email . '%');
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $items = $query->paginate(20)->withQueryString();

        $statuses = Payment::STATUSES;
        $providers = Payment::distinct()->pluck('provider')->filter()->values();

        $totalRevenue = Payment::where('status', 'PAID')->sum('grand_total');
        $pendingAmount = Payment::where('status', 'PENDING')->sum('grand_total');

        return view('admin.payments.index', compact('items', 'statuses', 'providers', 'totalRevenue', 'pendingAmount'));
    }

    public function show(Payment $payment)
    {
        $payment->load(['user:id,email,full_name,avatar_url']);

        return view('admin.payments.show', compact('payment'));
    }
}
