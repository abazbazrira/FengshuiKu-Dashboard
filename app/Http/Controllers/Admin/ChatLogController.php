<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\ChatSession;
use Illuminate\Http\Request;

class ChatLogController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:admin.chat-logs.index')->only('index');
        $this->middleware('permission:admin.chat-logs.show')->only('show');
    }

    public function index(Request $request)
    {
        $query = ChatSession::query()
            ->with(['user:id,email,full_name'])
            ->withCount('messages')
            ->orderBy('created_at', 'desc');

        // Filter by user email
        if ($request->filled('email')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('email', 'like', '%' . $request->email . '%');
            });
        }

        // Filter by context type
        if ($request->filled('context_type')) {
            $query->where('context_type', $request->context_type);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $items = $query->paginate(20)->withQueryString();

        // Get distinct context types for filter dropdown
        $contextTypes = ChatSession::distinct()->pluck('context_type')->filter()->values();

        // Token usage summary
        $totalInputTokens = ChatMessage::sum('tokens_input') ?? 0;
        $totalOutputTokens = ChatMessage::sum('tokens_output') ?? 0;
        $tokensThisMonth = ChatMessage::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->selectRaw('COALESCE(SUM(tokens_input), 0) as input, COALESCE(SUM(tokens_output), 0) as output')
            ->first();

        return view('admin.chat-logs.index', compact(
            'items', 
            'contextTypes', 
            'totalInputTokens', 
            'totalOutputTokens', 
            'tokensThisMonth'
        ));
    }

    public function show(ChatSession $chatLog)
    {
        $chatLog->load(['user:id,email,full_name,avatar_url', 'messages' => function ($q) {
            $q->orderBy('created_at', 'asc');
        }]);

        // Calculate session token totals
        $sessionTokens = $chatLog->messages->reduce(function ($carry, $message) {
            $carry['input'] += $message->tokens_input ?? 0;
            $carry['output'] += $message->tokens_output ?? 0;
            return $carry;
        }, ['input' => 0, 'output' => 0]);

        return view('admin.chat-logs.show', ['session' => $chatLog, 'sessionTokens' => $sessionTokens]);
    }
}
