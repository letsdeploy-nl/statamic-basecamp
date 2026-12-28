<?php

namespace Letsdeploy\StatamicBasecamp\Tests;

use Letsdeploy\StatamicBasecamp\ServiceProvider;
use Statamic\Testing\AddonTestCase;

abstract class TestCase extends AddonTestCase
{
    protected string $addonServiceProvider = ServiceProvider::class;
}
