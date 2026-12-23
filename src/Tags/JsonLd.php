<?php

namespace Letsdeploy\StatamicBasecamp\Tags;

use Spatie\SchemaOrg\Schema;
use Statamic\Fields\Value;
use Statamic\Modifiers\Modify;
use Statamic\Tags\Tags;

class JsonLd extends Tags
{
    protected static $handle = 'json_ld';

    /**
     * {{ json_ld:article }}
     *
     * Article schema, read from the article entry's cascade (the article
     * fieldset). Optional fields (featured_image, author) are omitted, not null.
     */
    public function article(): string
    {
        $schema = Schema::article()
            ->headline((string) $this->context->value('title'))
            ->description($this->plainText($this->context->get('content'), truncate: 160))
            ->datePublished($this->context->value('date'))
            ->dateModified($this->context->value('last_modified'))
            ->mainEntityOfPage((string) $this->context->value('permalink'));

        if ($image = $this->featuredImageUrl()) {
            $schema->image($image);
        }

        if ($author = $this->context->value('author')) {
            $schema->author(Schema::person()->name($author->name()));
        }

        return $schema->toScript();
    }

    /**
     * {{ json_ld:faq }}
     *
     * FAQPage schema from the faq fieldset's `questions` grid in the cascade.
     * Renders nothing when the grid is empty.
     */
    public function faq(): string
    {
        $questions = collect($this->context->value('questions'))
            ->map(fn ($row) => Schema::question()
                ->name((string) ($row['title'] ?? ''))
                ->acceptedAnswer(Schema::answer()->text($this->plainText($row['content'] ?? null))));

        if ($questions->isEmpty()) {
            return '';
        }

        return Schema::fAQPage()->mainEntity($questions->all())->toScript();
    }

    /**
     * Bard (raw or augmented) → plain text. Entities are decoded so the JSON
     * carries real characters; json_encode handles the escaping.
     */
    private function plainText($bard, ?int $truncate = null): string
    {
        $text = Modify::value($bard)->bardText()->stripTags()->decode();

        if ($truncate) {
            $text = $text->safeTruncate([$truncate, '...']);
        }

        return (string) $text;
    }

    private function featuredImageUrl(): ?string
    {
        // The responsive fieldtype augments to an array of Values; `src` wraps the Asset.
        $asset = $this->context->value('featured_image')['src'] ?? null;

        if ($asset instanceof Value) {
            $asset = $asset->value();
        }

        return $asset?->absoluteUrl();
    }
}
