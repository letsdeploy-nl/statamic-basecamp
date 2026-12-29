<?php

namespace Letsdeploy\StatamicBasecamp\Tags;

use Statamic\Fields\Value;
use Statamic\Tags\Tags;

class ReadingTime extends Tags
{
    protected static $handle = 'reading_time';

    private const WORDS_PER_MINUTE = 200;

    /**
     * {{ reading_time }}
     *
     * Minutes to read the `content` rich text in the cascade, rounded up. Counts every piece of
     * text in it, the text inside its sets (a FAQ, a tip, a quote) included.
     */
    public function index(): int
    {
        $content = $this->context->get('content');
        $content = $content instanceof Value ? $content->raw() : $content;

        $words = str_word_count(strip_tags($this->text($content)));

        return (int) ceil($words / self::WORDS_PER_MINUTE);
    }

    private function text(mixed $node): string
    {
        if (is_string($node)) {
            return $node.' ';
        }

        if (! is_array($node)) {
            return '';
        }

        $text = '';

        foreach ($node as $key => $value) {
            if (in_array($key, ['type', 'id', 'attrs', 'marks', 'href', 'icon', 'icon_variant', 'variant', 'link_type', 'url', 'entry', 'target', 'image', 'avatar', 'person'], true) && ! is_array($value)) {
                continue;
            }

            $text .= $this->text($value);
        }

        return $text;
    }
}
