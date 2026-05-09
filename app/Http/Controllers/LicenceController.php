<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLicenceRequest;
use App\Http\Requests\UpdateLicenceRequest;
use App\Models\Client;
use App\Models\Licence;
use App\Models\Product;
use App\Services\LicenceService;
use Illuminate\Http\Request;

class LicenceController extends Controller
{
    public function __construct(private LicenceService $licenceService) {}

    public function index(Request $request)
    {
        $filters  = $request->only(['search', 'status', 'client_id', 'product_id']);
        $licences = $this->licenceService->getPaginatedLicences($filters);
        $statuses = Licence::STATUSES;
        $clients  = Client::orderBy('name')->get(['id', 'name']);
        $products = Product::active()->orderBy('name')->get(['id', 'name']);

        return view('licences.index', compact('licences', 'statuses', 'clients', 'products', 'filters'));
    }

    public function create()
    {
        $clients        = Client::orderBy('name')->get();
        $products       = Product::active()->orderBy('name')->get();
        $generatedKey   = $this->licenceService->generateLicenceKey();

        return view('licences.create', compact('clients', 'products', 'generatedKey'));
    }

    public function store(StoreLicenceRequest $request)
    {
        $this->licenceService->createLicence($request->validated());
        return redirect()->route('licences.index')
                         ->with('success', 'Licence created successfully!');
    }

    public function show(Licence $licence)
    {
        $licence->load(['client', 'product', 'tickets']);
        return view('licences.show', compact('licence'));
    }

    public function edit(Licence $licence)
    {
        $clients  = Client::orderBy('name')->get();
        $products = Product::active()->orderBy('name')->get();
        $statuses = Licence::STATUSES;

        return view('licences.edit', compact('licence', 'clients', 'products', 'statuses'));
    }

    public function update(UpdateLicenceRequest $request, Licence $licence)
    {
        $this->licenceService->updateLicence($licence, $request->validated());
        return redirect()->route('licences.index')
                         ->with('success', 'Licence updated successfully!');
    }

    public function destroy(Licence $licence)
    {
        $this->licenceService->deleteLicence($licence);
        return redirect()->route('licences.index')
                         ->with('success', 'Licence deleted successfully!');
    }

    public function generateKey()
    {
        return response()->json(['key' => $this->licenceService->generateLicenceKey()]);
    }
}
