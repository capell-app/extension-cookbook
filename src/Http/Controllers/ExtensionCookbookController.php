<?php

declare(strict_types=1);

namespace Capell\ExtensionCookbook\Http\Controllers;

use Capell\Core\Data\Rendering\RenderHookContext;
use Capell\Core\Models\Site;
use Capell\ExtensionCookbook\Actions\ReadReferenceEntriesAction;
use Capell\ExtensionCookbook\Data\ReferenceEntryData;
use Capell\ExtensionCookbook\Settings\ExtensionCookbookSettings;
use Capell\ExtensionCookbook\Support\Frontend\ExtensionCookbookRenderHook;
use Capell\Frontend\Enums\RenderHookLocation;
use Capell\Frontend\Support\Render\RenderHookRegistry;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

final class ExtensionCookbookController
{
    /** @param RenderHookRegistry<RenderHookContext> $renderHooks */
    public function __invoke(Request $request, ExtensionCookbookSettings $settings, RenderHookRegistry $renderHooks): View
    {
        // Lets an owner hide the example page on a site that is open to visitors.
        abort_unless($settings->enabled, 404);

        // ResolveExtensionCookbookSite put it there.
        $site = $request->attributes->get('site');
        abort_unless($site instanceof Site, 404);

        return view('capell-extension-cookbook::frontend.index', [
            'examples' => ReadReferenceEntriesAction::run($site->id)->map(static fn (ReferenceEntryData $entry): string => $entry->title)->all(),
            // A page asks for a hook by its target. Core's own pages ask without one.
            'bodyEnd' => $renderHooks->renderAll(RenderHookLocation::BodyEnd, target: ExtensionCookbookRenderHook::TARGET),
        ]);
    }
}
