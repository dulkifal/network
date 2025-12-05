<?php

use Illuminate\Pagination\LengthAwarePaginator;

test('the clients index page is displayed', function () {
    $response = $this->get('/clients');

    $response->assertStatus(200);
    $response->assertViewIs('clients.index');
    $response->assertViewHas('clients');

    $clients = $response->viewData('clients');
    expect($clients)->toBeInstanceOf(LengthAwarePaginator::class);
});
