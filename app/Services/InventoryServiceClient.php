<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class InventoryServiceClient
{
    private $baseUrl;
    private $threshold = 5; // Failure threshold
    private $timeout = 60; // Timeout in seconds (Open state duration)
    private $cacheKey = 'inventory_service_circuit_status';

    public function __construct()
    {
        // In a real app, this URL would come from config/env
        $this->baseUrl = env('INVENTORY_SERVICE_URL', 'https://api.example.com/dev');
    }

    /**
     * Get inventory status with Circuit Breaker protection.
     */
    public function getInventoryStatus($productId)
    {
        if ($this->isCircuitOpen()) {
            return $this->fallbackResponse($productId, "Circuit Open - Service Unavailable");
        }

        try {
            $response = Http::timeout(2)->get("{$this->baseUrl}/inventory/{$productId}");

            if ($response->successful()) {
                $this->resetFailureCount();
                return $response->json();
            } else {
                $this->recordFailure();
                return $this->fallbackResponse($productId, "Service Error: " . $response->status());
            }
        } catch (\Exception $e) {
            $this->recordFailure();
            Log::error("Inventory Service Failed: " . $e->getMessage());
            return $this->fallbackResponse($productId, "Connection Failed");
        }
    }

    /**
     * Check if Circuit is Open.
     */
    private function isCircuitOpen()
    {
        $status = Cache::get($this->cacheKey);
        return $status === 'OPEN';
    }

    /**
     * Record a failure. If threshold reached, Open the circuit.
     */
    private function recordFailure()
    {
        $failures = Cache::increment($this->cacheKey . '_failures');
        
        if ($failures >= $this->threshold) {
             $this->openCircuit();
        }
    }

    /**
     * Open the circuit for a specific duration.
     */
    private function openCircuit()
    {
        Cache::put($this->cacheKey, 'OPEN', $this->timeout);
        // Reset failures so we can try again after timeout expires
        Cache::forget($this->cacheKey . '_failures');
        Log::critical("Inventory Service Circuit Breaker OPENED.");
    }

    /**
     * Reset failure count on success.
     */
    private function resetFailureCount()
    {
        Cache::forget($this->cacheKey . '_failures');
    }

    /**
     * Fallback response when service is down.
     */
    private function fallbackResponse($productId, $message)
    {
        return [
            'productId' => $productId,
            'stock' => 0,
            'status' => 'Unknown (Fallback)',
            'message' => $message,
            'timestamp' => now()->toIso8601String()
        ];
    }
}
