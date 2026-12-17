<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Storage;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    /**
     * Article generation draws a cover on the public disk: no test should
     * leave real files behind.
     */
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }
}
