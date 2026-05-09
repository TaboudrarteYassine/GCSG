<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use App\Models\Client;
use App\Services\ClientService;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function __construct(private ClientService $clientService) {}

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'sort', 'direction']);
        $clients = $this->clientService->getPaginatedClients($filters);
        return view('clients.index', compact('clients', 'filters'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(StoreClientRequest $request)
    {
        $this->clientService->createClient($request->validated());
        return redirect()->route('clients.index')
                         ->with('success', 'Client created successfully!');
    }

    public function show(Client $client)
    {
        $client = $this->clientService->getClientWithRelations($client->id);
        return view('clients.show', compact('client'));
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(UpdateClientRequest $request, Client $client)
    {
        $this->clientService->updateClient($client, $request->validated());
        return redirect()->route('clients.index')
                         ->with('success', 'Client updated successfully!');
    }

    public function destroy(Client $client)
    {
        $this->clientService->deleteClient($client);
        return redirect()->route('clients.index')
                         ->with('success', 'Client deleted successfully!');
    }
}
