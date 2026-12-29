<?php

namespace Letsdeploy\StatamicBasecamp\Tags;

use Statamic\Fields\Value;
use Statamic\Tags\Tags;

class Href extends Tags
{
    protected static $handle = 'href';

    /**
     * {{ href }}
     *
     * The href for the link in scope, built from the `link_type`, `url` and `entry` fields of the
     * `core.link` and `core.button` fieldsets. Each can be passed as a param instead.
     */
    public function index(): string
    {
        $url = trim((string) $this->read('url'));

        return match ($this->type()) {
            'tel' => 'tel:'.preg_replace('/[^0-9+]/', '', $url),
            'email' => 'mailto:'.$url,
            'whatsapp' => 'https://wa.me/'.preg_replace('/[^0-9]/', '', $url),
            'url' => $url,
            default => $this->entryUrl() ?? $url,
        };
    }

    /**
     * {{ href:target }}
     *
     * The `target` field when set; otherwise a new tab for external and WhatsApp links.
     */
    public function target(): string
    {
        if ($target = $this->read('target')) {
            return (string) $target;
        }

        return in_array($this->type(), ['url', 'whatsapp']) ? '_blank' : '_self';
    }

    private function type(): ?string
    {
        $type = $this->read('link_type');

        if (is_array($type)) {
            $type = $type['value'] ?? $type['key'] ?? null;
        }

        $type = $type ? (string) $type : null;

        return $type === 'mail' ? 'email' : $type;
    }

    private function entryUrl(): ?string
    {
        $entry = $this->read('entry');

        if ($entry instanceof \Traversable || is_array($entry)) {
            $entry = collect($entry)->first();
        }

        return is_object($entry) && method_exists($entry, 'url') ? $entry->url() : null;
    }

    /**
     * A param wins over the field in scope. A field that allows Antlers (`antlers: true`, as `url` does)
     * is parsed first, so `{{ business_profile:contact:phone }}` in a link's URL gives the number, not the tag.
     */
    private function read(string $key): mixed
    {
        if ($this->params->has($key)) {
            return $this->params->get($key);
        }

        $value = $this->context->get($key);

        if ($value instanceof Value) {
            return $this->parser
                ? $value->antlersValue($this->parser, $this->context->all())
                : $value->value();
        }

        return $value;
    }
}
