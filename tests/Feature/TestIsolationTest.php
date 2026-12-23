<?php

use Illuminate\Support\Facades\Http;

it('never runs tests with real mail, Redis or Polar credentials', function () {
    expect(config('mail.default'))->toBe('array')
        ->and(config('mail.mailers.smtp.password'))->toBeEmpty()
        ->and(config('database.redis.default.password'))->toBeEmpty()
        ->and(config('services.polar.token'))->toBeEmpty()
        ->and(Http::preventingStrayRequests())->toBeTrue();
});
