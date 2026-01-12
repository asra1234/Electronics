<?php

namespace App\Http\Controllers;

use App\Services\InventoryServiceClient;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    private $inventoryService;

    public function __construct(InventoryServiceClient $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    /**
     * Display inventory status for a product.
     * Route: GET /product/{id}/inventory
     */
    public function show($productId)
    {
        // Call the service (protected by Circuit Breaker)
        $data = $this->inventoryService->getInventoryStatus($productId);

        if (request()->wantsJson()) {
            return response()->json($data);
        }

        // Return view (assuming 'inventory.show' exists or just dump data)
        return view('inventory.show', ['inventory' => $data]);
    }
}
