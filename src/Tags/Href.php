<?php

namespace Letsdeploy\StatamicBasecamp\Tags;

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

    private function read(string $key): mixed
    {
        return $this->params->get($key) ?? $this->context->value($key);
    }
}
