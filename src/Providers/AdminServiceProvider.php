<?php

declare(strict_types=1);

namespace Capell\ExtensionCookbook\Providers;

use Capell\Admin\Facades\CapellAdmin;
use Capell\Admin\Support\CapellAdminManager;
use Capell\Core\Support\Extensions\ExtensionContributionReceiptContext;
use Capell\Core\Support\Extensions\ExtensionContributionReceiptRegistry;
use Capell\Core\Support\Packages\RegistersInstalledRuntime;
use Capell\ExtensionCookbook\Bridges\ExtensionCookbookAdminBridge;
use Capell\ExtensionCookbook\Models\ReferenceEntry;
use Capell\ExtensionCookbook\Policies\ReferenceEntryPolicy;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Override;

final class AdminServiceProvider extends ServiceProvider
{
    use RegistersInstalledRuntime;

    public static string $packageName = 'capell-app/extension-cookbook';

    #[Override]
    public function register(): void
    {
        $this->registerInstalledRuntime(self::$packageName, 'admin');
        $this->loadTranslationsFrom(__DIR__ . '/../../resources/lang', 'capell-extension-cookbook');

        // This provider can register before the admin does. Asking for the CapellAdmin facade here would make a second
        // list of admin screens, and `route:cache` would lose the admin's own. So the bridge waits until the admin's
        // manager is first used, which is still before the Filament panel is built.
        if (class_exists(CapellAdminManager::class) && class_exists(Page::class)) {
            $this->callAfterResolving(CapellAdminManager::class, $this->registerAdminBridge(...));
        }
    }

    public function boot(): void
    {
        $this->loadViewsFrom(dirname(__DIR__, 2) . '/resources/views', 'capell-extension-cookbook');

        // The bridge and policy are deliberately available before installation.
        if (! class_exists(CapellAdmin::class) || ! class_exists(Page::class)) {
            return;
        }

        CapellAdmin::bootAdminBridges(self::$packageName);

        if (class_exists(ReferenceEntry::class) && class_exists(ReferenceEntryPolicy::class)) {
            Gate::policy(ReferenceEntry::class, ReferenceEntryPolicy::class);
        }
    }

    protected function bootInstalledRuntime(): void {}

    private function registerAdminBridge(CapellAdminManager $admin): void
    {
        // The admin plugin can register this provider from inside another package's
        // receipt context, so the bridge is recorded under this package's admin
        // bucket explicitly, as the manifest declares it.
        $this->app->make(ExtensionContributionReceiptRegistry::class)->withContext(
            ExtensionContributionReceiptContext::forPackage(self::$packageName, 'admin', self::class),
            static fn () => $admin->registerAdminBridge(self::$packageName, ExtensionCookbookAdminBridge::class),
        );
    }
}
