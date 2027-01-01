<?php

declare(strict_types=1);

namespace Capell\ExtensionCookbook\Http\Middleware;

use Capell\Core\Data\SiteAccessContextData;
use Capell\Core\Support\SiteAccess\SiteAccessPolicyRegistry;
use Capell\Frontend\Support\Loader\SiteLoader;
use Capell\Frontend\Support\Loader\SiteResolver;
use Capell\Frontend\Support\Locale\FrontendLocaleScope;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Finds the site that answers at the address of the request, and speaks its language. No page of the CMS stands at an
 * address a package owns, so nothing else does this for the package.
 */
final readonly class ResolveExtensionCookbookSite
{
    public function __construct(private FrontendLocaleScope $localeScope, private SiteAccessPolicyRegistry $accessPolicies) {}

    /** @param  Closure(Request): Response  $next */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            [$site, $language, $domain] = SiteResolver::resolve($request->url(), SiteLoader::getSites());
        } catch (Throwable) {
            abort(404);
        }

        abort_unless($site->status === true, 404);

        // A site that is closed to visitors stays closed at this address too.
        $policy = $this->accessPolicies->resolve(new SiteAccessContextData(request: $request, site: $site, siteDomain: $domain, user: $request->user()));
        abort_if($policy?->active === true || $policy?->configurationAvailable === false, 404);

        $request->attributes->set('site', $site);
        $this->localeScope->apply(filled($language->locale) ? (string) $language->locale : (string) $language->code);

        try {
            return $next($request);
        } finally {
            $this->localeScope->restore();
        }
    }
}
