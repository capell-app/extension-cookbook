<?php

declare(strict_types=1);

namespace Capell\ExtensionCookbook\Listeners;

use Capell\Core\Actions\PublishOutboundEventAction;
use Capell\Core\Support\Subscriber\Contracts\Subscriber;
use Capell\ExtensionCookbook\Data\ReferenceEntryPublishedPayloadData;
use Capell\ExtensionCookbook\Events\ReferenceEntryPublished;

final class ReferenceEntrySubscriber implements Subscriber
{
    public const string OUTBOUND_EVENT = 'extension-cookbook.entry-published';

    public function handle(string $event, object $context): void
    {
        if ($event !== ReferenceEntryPublished::class || ! $context instanceof ReferenceEntryPublished) {
            return;
        }

        // Tells other systems, such as a webhook an owner has set up.
        PublishOutboundEventAction::run(self::OUTBOUND_EVENT, new ReferenceEntryPublishedPayloadData(
            slug: $context->entry->slug,
            title: $context->entry->title,
        ));
    }
}
