<?php

namespace Tests\Feature;

use Tests\TestCase;

class DebugTest extends TestCase
{
    public function test_debug(): void
    {
        $routes = collect(\Route::getRoutes())->map(fn($r) => $r->uri())->toArray();
        dump($routes);
        dump(config('app.url'));
        dump(request()->getBaseUrl());
        
        $response = $this->get('/');
        dump($response->status());
        dump($response->getContent());
        
        $this->assertTrue(true);
    }
}
