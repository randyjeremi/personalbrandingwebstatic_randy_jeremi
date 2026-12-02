<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Storage;

abstract class TestCase extends BaseTestCase
{
    /**
     * Storage publik dipalsukan sejak aplikasi dibuat (sebelum migrate + seed),
     * agar seeder/test tidak menyentuh file upload asli.
     */
    public function createApplication()
    {
        $app = parent::createApplication();

        Storage::fake('public');

        return $app;
    }
}
