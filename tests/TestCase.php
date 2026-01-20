<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $manifestPath = public_path('build/manifest.json');
        if (!file_exists($manifestPath)) {
            $buildDir = dirname($manifestPath);
            $assetsDir = $buildDir . DIRECTORY_SEPARATOR . 'assets';

            if (!is_dir($assetsDir)) {
                mkdir($assetsDir, 0775, true);
            }

            file_put_contents($assetsDir . DIRECTORY_SEPARATOR . 'app.css', '');
            file_put_contents($assetsDir . DIRECTORY_SEPARATOR . 'app.js', '');

            $manifest = [
                'resources/css/app.css' => [
                    'file' => 'assets/app.css',
                    'src' => 'resources/css/app.css',
                ],
                'resources/js/app.js' => [
                    'file' => 'assets/app.js',
                    'src' => 'resources/js/app.js',
                    'isEntry' => true,
                    'css' => ['assets/app.css'],
                ],
            ];

            file_put_contents($manifestPath, json_encode($manifest));
        }
    }
}
