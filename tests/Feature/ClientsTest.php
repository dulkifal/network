<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;

uses(RefreshDatabase::class);

test('the clients index page is displayed', function () {
    $response = $this->get('/clients');

    $response->assertStatus(200);
    $response->assertViewIs('clients.index');
    $response->assertViewHas('clients');

    $clients = $response->viewData('clients');
    expect($clients)->toBeInstanceOf(LengthAwarePaginator::class);
});
