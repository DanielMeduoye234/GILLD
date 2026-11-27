<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AdminController extends Controller
{
    protected string $apiBase;

    public function __construct()
    {
        $this->apiBase = env('PYTHON_API_URL', 'http://127.0.0.1:8000/api');
    }

    /**
     * Admin Overview & Listing Inventory Control
     */
    public function index()
    {
        try {
            $metricsRes = Http::timeout(3)->get("{$this->apiBase}/admin/metrics");
            $productsRes = Http::timeout(3)->get("{$this->apiBase}/products");
            $submissionsRes = Http::timeout(3)->get("{$this->apiBase}/admin/submissions");

            $metrics = $metricsRes->successful() ? $metricsRes->json() : [
                'total_products' => 5,
                'active_listings' => 5,
                'total_inventory_value' => 7550.0,
                'threed_showcases_active' => 5,
                'seller_submissions' => 0
            ];

            $products = $productsRes->successful() ? $productsRes->json() : [];
            $submissions = $submissionsRes->successful() ? $submissionsRes->json() : [];
        } catch (\Exception $e) {
            $metrics = ['total_products' => 5, 'active_listings' => 5, 'total_inventory_value' => 7550.0, 'threed_showcases_active' => 5, 'seller_submissions' => 0];
            $products = [];
            $submissions = [];
        }

        return view('pages.admin.index', [
            'metrics' => $metrics,
            'products' => $products,
            'submissions' => $submissions
        ]);
    }

    /**
     * Add new Bag listing with 3D Config & Image 3D Extrusion
     */
    public function create()
    {
        return view('pages.admin.create');
    }

    /**
     * Store new Bag listing
     */
    public function store(Request $request)
    {
        $payload = $request->validate([
            'title' => 'required|string|max:120',
            'subtitle' => 'nullable|string|max:150',
            'price' => 'required|numeric|min:1',
            'category' => 'required|string',
            'condition' => 'required|string',
            'description' => 'required|string',
            'craftsmanship_notes' => 'nullable|string',
            'silhouette' => 'required|string',
            'base_color' => 'required|string',
            'hardware' => 'required|string',
            'image_url' => 'nullable|string'
        ]);

        try {
            $res = Http::post("{$this->apiBase}/products", $payload);
            if ($res->successful()) {
                return redirect()->route('admin.index')->with('success', 'Piece successfully added to GILLD archive.');
            }
        } catch (\Exception $e) {
            // fallback handling
        }

        return redirect()->route('admin.index')->with('error', 'Unable to reach backend service.');
    }

    /**
     * Delete a bag listing
     */
    public function destroy(string $id)
    {
        try {
            Http::delete("{$this->apiBase}/products/{$id}");
            return redirect()->route('admin.index')->with('success', 'Product removed.');
        } catch (\Exception $e) {
            return redirect()->route('admin.index')->with('error', 'Operation failed.');
        }
    }
}
