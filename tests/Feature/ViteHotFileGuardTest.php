<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Vite;
use Tests\TestCase;

class ViteHotFileGuardTest extends TestCase
{
    public function test_non_local_environment_ignores_public_hot_file_when_build_manifest_exists(): void
    {
        $hotPath = public_path('hot');
        $manifestPath = public_path('build/manifest.json');

        $this->assertFileExists($manifestPath);

        $hadHotFile = is_file($hotPath);
        $originalHotContents = $hadHotFile ? file_get_contents($hotPath) : null;

        if (! $hadHotFile) {
            file_put_contents($hotPath, 'http://[::1]:5173');
        }

        try {
            $this->assertFalse(Vite::isRunningHot());

            $response = $this->get('/');

            $response->assertStatus(200);
            $response->assertDontSee('http://[::1]:5173', false);
            $response->assertSee('/build/assets/', false);
        } finally {
            if ($hadHotFile && $originalHotContents !== null) {
                file_put_contents($hotPath, $originalHotContents);
            } elseif (! $hadHotFile && is_file($hotPath)) {
                unlink($hotPath);
            }
        }
    }
}
