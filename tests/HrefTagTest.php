<?php

namespace Letsdeploy\StatamicBasecamp\Tests;

use Statamic\Facades\Antlers;
use Statamic\Fields\Field;
use Statamic\Fields\Value;
use Statamic\Fieldtypes\Text;

class HrefTagTest extends TestCase
{
    private function render(string $template, array $context = []): string
    {
        return (string) Antlers::parse($template, $context, trusted: true);
    }

    public function test_it_builds_the_href_for_each_link_type(): void
    {
        $this->assertSame('tel:+31201234567', $this->render('{{ href }}', ['link_type' => 'tel', 'url' => '+31 20 123 45 67']));
        $this->assertSame('mailto:info@example.com', $this->render('{{ href }}', ['link_type' => 'email', 'url' => 'info@example.com']));
        $this->assertSame('mailto:info@example.com', $this->render('{{ href }}', ['link_type' => 'mail', 'url' => 'info@example.com']));
        $this->assertSame('https://wa.me/31612345678', $this->render('{{ href }}', ['link_type' => 'whatsapp', 'url' => '+31 6 1234 5678']));
        $this->assertSame('https://example.com', $this->render('{{ href }}', ['link_type' => 'url', 'url' => 'https://example.com']));
    }

    public function test_antlers_in_a_field_that_allows_it_is_parsed(): void
    {
        $fieldtype = (new Text)->setField(new Field('url', ['type' => 'text', 'antlers' => true]));

        $context = [
            'phone' => '+31 20 123 45 67',
            'url' => new Value('{{ phone }}', 'url', $fieldtype),
        ];

        $this->assertSame('tel:+31201234567', $this->render('{{ href }}', $context + ['link_type' => 'tel']));
        $this->assertSame('https://wa.me/31201234567', $this->render('{{ href }}', $context + ['link_type' => 'whatsapp']));
        $this->assertSame('mailto:+31 20 123 45 67', $this->render('{{ href }}', $context + ['link_type' => 'email']));
    }

    public function test_params_win_over_the_context(): void
    {
        $this->assertSame('tel:0612', $this->render('{{ href link_type="tel" url="06 12" }}', ['link_type' => 'url', 'url' => 'https://example.com']));
    }

    public function test_it_falls_back_to_the_url_without_a_type_or_entry(): void
    {
        $this->assertSame('/contact', $this->render('{{ href }}', ['url' => '/contact']));
        $this->assertSame('/contact', $this->render('{{ href }}', ['link_type' => 'entry', 'url' => '/contact']));
    }

    public function test_target_opens_external_links_in_a_new_tab_unless_set(): void
    {
        $this->assertSame('_blank', $this->render('{{ href:target }}', ['link_type' => 'url']));
        $this->assertSame('_blank', $this->render('{{ href:target }}', ['link_type' => 'whatsapp']));
        $this->assertSame('_self', $this->render('{{ href:target }}', ['link_type' => 'tel']));
        $this->assertSame('_self', $this->render('{{ href:target }}', ['link_type' => 'url', 'target' => '_self']));
    }
}
