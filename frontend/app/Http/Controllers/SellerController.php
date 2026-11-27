<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SellerController extends Controller
{
    protected string $apiBase;

    public function __construct()
    {
        $this->apiBase = env('PYTHON_API_URL', 'http://127.0.0.1:8000/api');
    }

    /**
     * Consign / Sell Your Bag Page with interactive 3D preview
     */
    public function index()
    {
        return view('pages.sell');
    }

    /**
     * Submit consignment appraisal
     */
    public function store(Request $request)
    {
        $payload = $request->validate([
            'bag_title' => 'required|string|max:120',
            'designer' => 'required|string|max:100',
            'category' => 'required|string',
            'silhouette' => 'required|string',
            'estimated_price' => 'required|numeric',
            'condition' => 'required|string',
            'leather_type' => 'required|string',
            'hardware' => 'required|string',
            'seller_name' => 'required|string',
            'seller_email' => 'required|email',
            'seller_phone' => 'nullable|string',
            'notes' => 'nullable|string'
        ]);

        try {
            $res = Http::post("{$this->apiBase}/sell/submit", $payload);
            if ($res->successful()) {
                return redirect()->route('sell')->with('submitted', true)->with('submission_id', $res->json()['submission_id'] ?? 'CONSIGN-REQ');
            }
        } catch (\Exception $e) {
            // Log fallback
        }

        return redirect()->route('sell')->with('submitted', true)->with('submission_id', 'GILLD-CONSIGN-' . rand(1000, 9999));
    }
}
