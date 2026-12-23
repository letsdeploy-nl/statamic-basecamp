<?php

namespace Letsdeploy\StatamicBasecamp\Tests;

use Statamic\Facades\Antlers;

class JsonLdTagTest extends TestCase
{
    /** Parse through the Antlers runtime so registration and dispatch are exercised too. */
    private function schema(string $tag, array $context): ?array
    {
        // Untrusted parses treat the string as user data and skip tags.
        $html = (string) Antlers::parse('{{ '.$tag.' }}', $context, trusted: true);

        if ($html === '') {
            return null;
        }

        preg_match('/<script type="application\/ld\+json">(.*)<\/script>/s', $html, $match);

        $schema = json_decode($match[1] ?? '', true);
        $this->assertNotNull($schema, 'JSON-LD did not parse: '.$html);

        return $schema;
    }

    public function test_faq_builds_a_faqpage_with_plain_text_answers(): void
    {
        $schema = $this->schema('json_ld:faq', [
            'questions' => [
                ['title' => 'Wat is Basecamp?', 'content' => '<p>Een <strong>addon</strong> &amp; meer.</p>'],
                ['title' => 'Tweede vraag?', 'content' => '<p>Antwoord.</p>'],
            ],
        ]);

        $this->assertEquals('FAQPage', $schema['@type']);
        $this->assertCount(2, $schema['mainEntity']);
        $this->assertEquals('Question', $schema['mainEntity'][0]['@type']);
        $this->assertEquals('Wat is Basecamp?', $schema['mainEntity'][0]['name']);

        // Tags stripped, entities decoded — the JSON carries real characters.
        $this->assertEquals('Een addon & meer.', $schema['mainEntity'][0]['acceptedAnswer']['text']);
    }

    public function test_faq_renders_nothing_without_questions(): void
    {
        $this->assertNull($this->schema('json_ld:faq', ['questions' => []]));
    }
}
