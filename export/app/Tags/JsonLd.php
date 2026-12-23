<?php

namespace App\Tags;

use Spatie\SchemaOrg\Schema;
use Statamic\Modifiers\Modify;
use Statamic\Tags\Tags;

class JsonLd extends Tags
{
    protected static $handle = 'json_ld';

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
}
