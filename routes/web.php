<?php

declare(strict_types=1);

use Capell\ExtensionCookbook\Http\Controllers\ExtensionCookbookController;
use Capell\ExtensionCookbook\Http\Middleware\ResolveExtensionCookbookSite;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', ResolveExtensionCookbookSite::class])
    ->get('/extension-cookbook', ExtensionCookbookController::class)
    ->name('capell-extension-cookbook.index');
