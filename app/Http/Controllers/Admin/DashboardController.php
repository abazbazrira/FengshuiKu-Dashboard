<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AiConfig;
use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Models\Knowledge;
use App\Models\Member;
use App\Models\Payment;
use App\Models\PromoCode;
use App\Models\SubscriptionPlan;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // User & Subscription Stats
        // User & Subscription Stats
        $totalUsers = Member::count();
        $premiumUsers = Member::subscriptionStatus(Member::STATUS_ACTIVE)->count();
        $trialUsers = Member::subscriptionStatus(Member::STATUS_TRIAL)->count();
        
        // New users this month
        $newUsersThisMonth = Member::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Chat Stats
        $totalChatSessions = ChatSession::count();
        $totalMessages = ChatMessage::count();
        $messagesThisMonth = ChatMessage::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        
        // Token usage this month
        $tokenUsage = ChatMessage::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->selectRaw('COALESCE(SUM(tokens_input), 0) as input_tokens, COALESCE(SUM(tokens_output), 0) as output_tokens')
            ->first();

        // Knowledge Base Stats
        $totalKnowledge = Knowledge::count();
        $syncedKnowledge = Knowledge::where('sync_status', 'synced')->count();
        $pendingKnowledge = Knowledge::where('sync_status', 'pending')->count();

        // AI Config Stats
        $activePrompts = AiConfig::where('config_type', 'system_prompt')->where('is_active', true)->count();
        $activeModels = AiConfig::where('config_type', 'model_setting')->where('is_active', true)->count();

        // Subscription Plans
        $activePlans = SubscriptionPlan::where('is_active', true)->count();
        $activePromoCodes = PromoCode::where('is_active', true)->count();

        // Recent Chat Activity (last 7 days)
        $chatActivityData = ChatSession::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date')
            ->toArray();

        // Fill in missing dates
        $chatActivity = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $chatActivity[$date] = $chatActivityData[$date] ?? 0;
        }

        // Payment Stats
        $totalRevenue = Payment::where('status', 'PAID')->sum('grand_total');
        $revenueThisMonth = Payment::where('status', 'PAID')
            ->whereMonth('paid_at', now()->month)
            ->whereYear('paid_at', now()->year)
            ->sum('grand_total');
        $pendingPayments = Payment::where('status', 'PENDING')->count();
        $pendingAmount = Payment::where('status', 'PENDING')->sum('grand_total');


        return view('admin.dashboard', compact(
            'totalUsers',
            'premiumUsers',
            'trialUsers',
            'newUsersThisMonth',
            'totalChatSessions',
            'totalMessages',
            'messagesThisMonth',
            'tokenUsage',
            'totalKnowledge',
            'syncedKnowledge',
            'pendingKnowledge',
            'activePrompts',
            'activeModels',
            'activePlans',
            'activePromoCodes',
            'chatActivity',
            'totalRevenue',
            'revenueThisMonth',
            'pendingPayments',
            'pendingAmount'
        ));
    }
}
