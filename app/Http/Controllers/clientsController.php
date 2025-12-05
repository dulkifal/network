<?php

namespace App\Http\Controllers;

use App\Models\clients;
use App\Models\projects;
use Illuminate\Http\Request;

class clientsController extends Controller
{
    public function index()
    {
        // route --> /clients/
        $clients = clients::with('project')->orderBy("created_at", "desc")->paginate(10);
        return view('clients.index', ['clients' => $clients]);
    }
    public function show(clients $client        )
    {
        // route --> /clients/{id}
        $client->load('project');
    
        return view('clients.show', ['client' => $client]);
    }
    public function create()
    {
        // route --> /clients/create
        $projects = projects::all();
        return view('clients.create', ['projects' => $projects]);
    }
    public function store(Request $request)
    {
        // route --> POST /clients/
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'rating' => 'required|integer|min:1|max:10',
            'project_id' => 'required|exists:projects,id',
        ]);

        clients::create($validated);

        return redirect()->route('clients.index')->with('success', 'Client created successfully.');
    }
    // delete
    public function destroy( clients $client){
        // route --> DELETE /clients/{id}
       
        $client->delete();

        return redirect()->route('clients.index')->with('success', 'Client deleted successfully.');
    }
}
