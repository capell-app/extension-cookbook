<?php

declare(strict_types=1);

namespace Capell\ExtensionCookbook\Bridges;

use Capell\ContentSections\Contracts\SectionDefinitionProvider;
use Capell\ContentSections\Data\SectionDefinitionData;
use Capell\ExtensionCookbook\Filament\Configurators\ExtensionCookbookSectionConfigurator;
use Override;

/**
 * Recipe: contribute a content section. Sections ship with Layout Builder,
 * which the cookbook requires, so the provider is always tagged.
 */
final class ExtensionCookbookSectionDefinitionProvider implements SectionDefinitionProvider
{
    public const string KEY = 'extension-cookbook-note';

    /** @return list<SectionDefinitionData> */
    #[Override]
    public function definitions(): array
    {
        return [
            new SectionDefinitionData(
                key: self::KEY,
                label: (string) __('capell-extension-cookbook::admin.section.label'),
                description: (string) __('capell-extension-cookbook::admin.section.description'),
                icon: 'heroicon-o-book-open',
                group: 'main',
                configurator: ExtensionCookbookSectionConfigurator::class,
                component: 'capell-extension-cookbook::section.reference-note',
                defaults: [],
            ),
        ];
    }
}
