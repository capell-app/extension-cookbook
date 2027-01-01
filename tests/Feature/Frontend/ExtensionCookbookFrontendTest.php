<?php

declare(strict_types=1);

use Capell\Core\Data\Rendering\RenderHookContext;
use Capell\ExtensionCookbook\Support\Frontend\ExtensionCookbookFrontendComponentContributor;
use Capell\ExtensionCookbook\Support\Frontend\ExtensionCookbookRenderHook;
use Capell\Frontend\Enums\FrontendComponentTarget;
use Capell\Frontend\Enums\RenderHookLocation;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;

it('renders the public view from hydrated values without querying or exposing internals', function (): void {
    View::addNamespace('capell-extension-cookbook', dirname(__DIR__, 3) . '/resources/views');
    $queries = 0;
    DB::listen(static function (QueryExecuted $event) use (&$queries): void {
        $queries++;
    });

    $html = view('capell-extension-cookbook::frontend.index', [
        'examples' => ['A public route', 'A typed widget'],
        'bodyEnd' => '<p>From a hook</p>',
    ])->render();

    expect($queries)->toBe(0)
        ->and(ltrim($html))->toStartWith('<!DOCTYPE html>')->toContain('A public route', 'A typed widget', '<p>From a hook</p>')
        ->not->toContain('data-showcase')->not->toContain('wire:')->not->toContain('__capell')->not->toContain('field_path')->not->toContain('signed');
});

it('renders the hook without package selectors or authoring state', function (): void {
    $html = (new ExtensionCookbookRenderHook)->render(new RenderHookContext(RenderHookLocation::BodyEnd->value, null));

    expect($html)->not->toContain('data-showcase')->not->toContain('wire:')->not->toContain('__capell')->not->toContain('field_path')->not->toContain('signed');
});

it('declares a named public route owned by the package', function (): void {
    require dirname(__DIR__, 3) . '/routes/web.php';
    Route::getRoutes()->refreshNameLookups();

    expect(Route::getRoutes()->getByName('capell-extension-cookbook.index'))->not->toBeNull();
});

it('contributes the public Blade component through the typed frontend contract', function (): void {
    $contributions = (new ExtensionCookbookFrontendComponentContributor)->components();

    expect($contributions)->toHaveCount(1)
        ->and($contributions[0]->name)->toBe('extension-cookbook.widget')
        ->and($contributions[0]->component)->toBe('capell-extension-cookbook::widget.extension-cookbook')
        ->and($contributions[0]->target)->toBe(FrontendComponentTarget::Blade);
});
