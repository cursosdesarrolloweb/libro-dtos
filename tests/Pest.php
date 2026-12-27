<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

function dtoFrom(string $formRequest, array $fields): object
{
    $data = null;

    Route::post('/dto', function () use ($formRequest, &$data) {
        $data = app($formRequest)->toDto();
    });

    test()->withoutExceptionHandling()->post('/dto', $fields);

    return $data;
}
