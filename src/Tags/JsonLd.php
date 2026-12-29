<?php

namespace Letsdeploy\StatamicBasecamp\Tags;

use Carbon\CarbonInterface;
use Statamic\Contracts\Assets\Asset;
use Statamic\Contracts\Entries\Entry;
use Statamic\Facades\Site;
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
     * {{ json_ld:article }}
     *
     * Article schema from the entry in the cascade: title, date, author (a team member) and
     * featured image. Renders nothing without a title.
     */
    public function article(): string
    {
        $title = (string) $this->context->value('title');

        if ($title === '') {
            return '';
        }

        $date = $this->context->value('date');
        $updated = $this->context->value('updated_at');
        $author = $this->context->value('author');
        $image = $this->context->value('featured_image');

        return $this->script(array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $title,
            'mainEntityOfPage' => (string) $this->context->value('permalink') ?: null,
            'datePublished' => $date instanceof CarbonInterface ? $date->toIso8601String() : null,
            'dateModified' => $updated instanceof CarbonInterface ? $updated->toIso8601String() : null,
            'author' => $author instanceof Entry ? array_filter([
                '@type' => 'Person',
                'name' => (string) $author->value('title'),
                'jobTitle' => (string) $author->value('role') ?: null,
            ]) : null,
            'image' => $image instanceof Asset ? $image->absoluteUrl() : null,
            'publisher' => ['@type' => 'Organization', 'name' => $this->businessName()],
        ]));
    }

    /**
     * The name of the business: the main business profile's, else the site's.
     */
    private function businessName(): string
    {
        $profile = $this->context->value('business_profile');

        return $profile instanceof Entry && (string) $profile->value('title') !== ''
            ? (string) $profile->value('title')
            : (string) Site::current()->name();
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
