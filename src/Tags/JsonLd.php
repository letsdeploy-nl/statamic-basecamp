<?php

namespace Letsdeploy\StatamicBasecamp\Tags;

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
            ->map(fn ($row) => [
                '@type' => 'Question',
                'name' => (string) ($row['title'] ?? ''),
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $this->plainText($row['content'] ?? null),
                ],
            ]);

        if ($questions->isEmpty()) {
            return '';
        }

        return $this->script([
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $questions->values()->all(),
        ]);
    }

    /**
     * JSON_HEX_TAG keeps a `</script>` inside a value from closing the element.
     */
    private function script(array $schema): string
    {
        $json = json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_THROW_ON_ERROR);

        return '<script type="application/ld+json">'.$json.'</script>';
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
