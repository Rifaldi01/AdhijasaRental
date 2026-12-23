<?php

test('guest users are redirected to login', function () {
    $this->get('/')->assertRedirect(route('login'));
});

test('integration api rejects requests without a bearer token', function () {
    config(['services.adhijasa_integration.token' => 'test-integration-secret']);

    $this->getJson('/api/integration/v1/catalog')->assertUnauthorized();
});
