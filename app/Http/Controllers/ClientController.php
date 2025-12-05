<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Project;
use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use App\Services\ClientService;

class ClientController extends Controller
{
    protected ClientService $clientService;

    public function __construct(ClientService $clientService)
    {
        $this->clientService = $clientService;
    }

    public function index()
    {
        $clients = Client::with('project')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('clients.index', ['clients' => $clients]);
    }

    public function create()
    {
        $projects = Project::all();
        return view('clients.create', ['projects' => $projects]);
    }

    public function store(StoreClientRequest $request)
    {
        $client = $this->clientService->createClient($request->validated());

        return redirect()
            ->route('clients.show', $client)
            ->with('success', 'Client created successfully.');
    }

    public function show(Client $client)
    {
        $client->load('project');
        return view('clients.show', ['client' => $client]);
    }

    public function edit(Client $client)
    {
        $projects = Project::all();
        return view('clients.edit', [
            'client' => $client,
            'projects' => $projects,
        ]);
    }

    public function update(UpdateClientRequest $request, Client $client)
    {
        $updatedClient = $this->clientService->updateClient($client, $request->validated());

        return redirect()
            ->route('clients.show', $updatedClient)
            ->with('success', 'Client updated successfully.');
    }

    public function destroy(Client $client)
    {
        $this->clientService->deleteClient($client);

        return redirect()
            ->route('clients.index')
            ->with('success', 'Client deleted successfully.');
    }
}