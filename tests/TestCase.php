<?php

namespace Letsdeploy\StatamicBasecamp\Tests;

use Statamic\Testing\AddonTestCase;

abstract class TestCase extends AddonTestCase
{
    protected string $addonServiceProvider = TestServiceProvider::class;
}
