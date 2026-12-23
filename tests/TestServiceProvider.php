<?php

namespace Letsdeploy\StatamicBasecamp\Tests;

use App\Tags\Href;
use App\Tags\JsonLd;
use Statamic\Providers\AddonServiceProvider;

/**
 * Test-only stand-in for a site: Statamic auto-registers `app/Tags` there, here the tags are listed.
 */
class TestServiceProvider extends AddonServiceProvider
{
    protected $tags = [Href::class, JsonLd::class];
}
