<?php

declare(strict_types=1);

use Capell\ContentSections\Support\SectionRegistry;
use Capell\ExtensionCookbook\Bridges\ExtensionCookbookSectionDefinitionProvider;
use Capell\Tests\Support\InstalledRuntimeInventory;
use Capell\Tests\Support\InstalledRuntimeParity;

// The installed boot activates Content Sections before the cookbook, and can do so while Filament
// builds the panel, before Layout Builder's provider has booted.
it('offers the cookbook section with readable section labels on an installed boot', function (): void {
    $registries = InstalledRuntimeInventory::surface(InstalledRuntimeParity::inventory('extension-cookbook'), 'registries');
    $registry = $registries[SectionRegistry::class] ?? null;
    $sections = is_array($registry) && is_array($registry['widgets'] ?? null) ? $registry['widgets'] : [];

    $label = static function (string $key) use ($sections): mixed {
        $section = $sections[$key] ?? null;

        return is_array($section) && is_array($section[1] ?? null) ? $section[1]['label'] ?? null : null;
    };

    expect($sections)->toHaveKey(ExtensionCookbookSectionDefinitionProvider::KEY)
        ->and($label(ExtensionCookbookSectionDefinitionProvider::KEY))->toBeString()->not->toBeEmpty()->not->toStartWith('capell-extension-cookbook::')
        ->and($label('accordion'))->toBeString()->not->toBeEmpty()->not->toStartWith('capell-layout-builder::');
});
