<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_halaman_utama_menampilkan_landing_page(): void
    {
        $this->withoutVite();

        $this->get('/')->assertOk()->assertSee('SIRA');
    }
}