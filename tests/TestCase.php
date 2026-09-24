<?php

declare(strict_types=1);

namespace SharpAPI\TthTaProductCategories\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use SharpAPI\TthTaProductCategories\TthTaProductCategoriesProvider;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [TthTaProductCategoriesProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('sharpapi-tth-ta-product-categories.api_key', 'test-key');
    }
}
