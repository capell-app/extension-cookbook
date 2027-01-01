<?php

declare(strict_types=1);

use Capell\Core\Enums\ExtensionContributionType;

function extensionCookbookFile(string $path): string
{
    $contents = file_get_contents(dirname(__DIR__, 2) . '/' . $path);

    throw_unless(is_string($contents), RuntimeException::class, $path . ' cannot be read.');

    return $contents;
}

/** @return array<string, string> recipe code by "source path #position" */
function extensionCookbookRecipes(string $label): array
{
    preg_match_all('/^' . $label . ': \[`([^`]+)`\]\([^)]*\)\.\n\n```\w+\n(.*?)^```$/ms', extensionCookbookFile('docs/extension-points.md'), $matches, PREG_SET_ORDER);
    $recipes = [];

    foreach ($matches as $position => [, $path, $code]) {
        $recipes[$path . ' #' . $position] = $code;
    }

    return $recipes;
}

it('shows each whole recipe exactly as the package ships it', function (): void {
    $recipes = extensionCookbookRecipes('Source');

    expect($recipes)->not->toBeEmpty();

    foreach ($recipes as $source => $code) {
        expect(rtrim($code))->toBe(rtrim(extensionCookbookFile(explode(' #', $source)[0])), $source . ' in docs/extension-points.md differs from the source.');
    }
});

it('takes each excerpt from the file it names', function (): void {
    $excerpts = extensionCookbookRecipes('Excerpt');
    $withoutSpace = static fn (string $code): string => (string) preg_replace('/\s+/', '', $code);

    expect($excerpts)->not->toBeEmpty();

    foreach ($excerpts as $source => $code) {
        expect(str_contains($withoutSpace(extensionCookbookFile(explode(' #', $source)[0])), $withoutSpace($code)))->toBeTrue($source . ' in docs/extension-points.md is not in the source.');
    }
});

it('names every way to extend Capell in the contribution map', function (): void {
    $map = extensionCookbookFile('docs/contribution-map.md');

    foreach (ExtensionContributionType::cases() as $type) {
        expect($map)->toContain('| `' . $type->value . '`');
    }
});

it('sends a reader to the menu group the screens are in', function (): void {
    expect(extensionCookbookFile('docs/first-use.json'))->toContain('Under **Developer**');
});
