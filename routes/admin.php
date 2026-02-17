<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'readonly'])
    ->prefix('admin')
    ->as('admin.')
    ->group(function () {
        Route::resource('subscription-plans', \App\Http\Controllers\Admin\SubscriptionPlanController::class)->except(['show']);
        Route::resource('promo-codes', \App\Http\Controllers\Admin\PromoCodeController::class)->except(['show']);
        Route::resource('members', \App\Http\Controllers\Admin\MemberController::class)->except(['show']);
        Route::resource('banners', \App\Http\Controllers\Admin\BannerController::class)->except(['show']);
        Route::resource('knowledges', \App\Http\Controllers\Admin\KnowledgeController::class)->except(['show']);
        Route::post('knowledges/{knowledge}/sync', [\App\Http\Controllers\Admin\KnowledgeController::class, 'sync'])->name('knowledges.sync');
        Route::post('knowledges/sync-all', [\App\Http\Controllers\Admin\KnowledgeController::class, 'syncAll'])->name('knowledges.sync-all');
        Route::resource('ai-configs', \App\Http\Controllers\Admin\AiConfigController::class)->except(['show']);
        Route::resource('chat-logs', \App\Http\Controllers\Admin\ChatLogController::class)->only(['index', 'show']);
        Route::resource('payments', \App\Http\Controllers\Admin\PaymentController::class)->only(['index', 'show']);
    });
