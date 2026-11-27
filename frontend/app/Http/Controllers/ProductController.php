<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProductController extends Controller
{
    protected string $apiBase;

    public function __construct()
    {
        $this->apiBase = env('PYTHON_API_URL', 'http://127.0.0.1:8000/api');
    }

    /**
     * Homepage with Hero, 3D Flow Showcase, and Curated Collections
     */
    public function home()
    {
        try {
            $response = Http::timeout(3)->get("{$this->apiBase}/products", ['featured' => true]);
            $featuredProducts = $response->successful() ? $response->json() : $this->fallbackProducts();
        } catch (\Exception $e) {
            $featuredProducts = $this->fallbackProducts();
        }

        return view('pages.home', [
            'featuredProducts' => $featuredProducts
        ]);
    }

    /**
     * Full Catalog with 3D Filter and Material Explorer
     */
    public function index(Request $request)
    {
        $params = $request->only(['category', 'condition', 'silhouette', 'search']);
        try {
            $response = Http::timeout(3)->get("{$this->apiBase}/products", $params);
            $products = $response->successful() ? $response->json() : $this->fallbackProducts();
        } catch (\Exception $e) {
            $products = $this->fallbackProducts();
        }

        return view('pages.catalog', [
            'products' => $products,
            'filters' => $params
        ]);
    }

    /**
     * Detailed 3D Inspector Studio for a Single Piece
     */
    public function show(string $id)
    {
        try {
            $response = Http::timeout(3)->get("{$this->apiBase}/products/{$id}");
            if ($response->successful()) {
                $product = $response->json();
            } else {
                $product = $this->findFallbackProduct($id);
            }
        } catch (\Exception $e) {
            $product = $this->findFallbackProduct($id);
        }

        if (!$product) {
            abort(404, 'The requested piece could not be found in the GILLD archives.');
        }

        return view('pages.product', [
            'product' => $product
        ]);
    }

    /**
     * Luxury Flutterwave Checkout Page
     */
    public function checkout()
    {
        return view('pages.checkout');
    }

    /**
     * Local resilient fallback dataset if Python service is in cold-start
     */
    protected function fallbackProducts(): array
    {
        return [
            [
                'id' => 'gilld-arcadian-crescent',
                'title' => 'The Arcadian Crescent',
                'subtitle' => 'Edition No. 01 — Sculptural Saddle Silhouette',
                'brand' => 'GILLD',
                'price' => 1450.0,
                'category' => 'Shoulder',
                'condition' => 'Pristine Atelier',
                'status' => 'available',
                'description' => 'Constructed from a single continuous swathe of French box calf leather, The Arcadian Crescent drapes with fluid architectural poise.',
                'image_url' => 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=1200&q=85',
                'materials' => [
                    ['name' => 'Obsidian Noir', 'color_hex' => '#141312'],
                    ['name' => 'Cognac Heritage', 'color_hex' => '#7A4325']
                ],
                'threed_config' => [
                    'silhouette' => 'crescent',
                    'base_color' => '#141312',
                    'hardware' => 'Champagne Gold'
                ]
            ],
            [
                'id' => 'gilld-obelisk-trapeze',
                'title' => 'The Obelisk Trapeze Tote',
                'subtitle' => 'Edition No. 02 — Architectural Structured Carrier',
                'brand' => 'GILLD',
                'price' => 2180.0,
                'category' => 'Tote',
                'condition' => 'Pristine Atelier',
                'status' => 'available',
                'description' => 'Defined by sharp, cantilevered side wings and an ultra-rigid base.',
                'image_url' => 'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?auto=format&fit=crop&w=1200&q=85',
                'materials' => [
                    ['name' => 'Cognac Heritage', 'color_hex' => '#7A4325']
                ],
                'threed_config' => [
                    'silhouette' => 'trapeze',
                    'base_color' => '#7A4325',
                    'hardware' => 'Brushed Palladium'
                ]
            ]
        ];
    }

    protected function findFallbackProduct(string $id): ?array
    {
        foreach ($this->fallbackProducts() as $p) {
            if ($p['id'] === $id) return $p;
        }
        return $this->fallbackProducts()[0] ?? null;
    }
}
