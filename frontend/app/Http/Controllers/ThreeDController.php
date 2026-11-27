<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ThreeDController extends Controller
{
    protected string $apiBase;

    public function __construct()
    {
        $this->apiBase = env('PYTHON_API_URL', 'http://127.0.0.1:8000/api');
    }

    /**
     * Proxies image upload to Python 3D engine for depth map & palette extraction
     */
    public function processImage(Request $request)
    {
        $silhouetteHint = $request->input('silhouette', 'crescent');

        try {
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $response = Http::attach(
                    'file', file_get_contents($file->getRealPath()), $file->getClientOriginalName()
                )->post("{$this->apiBase}/threed/process-image", [
                    'silhouette_hint' => $silhouetteHint
                ]);
            } else {
                $response = Http::post("{$this->apiBase}/threed/process-image", [
                    'image_url' => $request->input('image_url'),
                    'silhouette_hint' => $silhouetteHint
                ]);
            }

            return response()->json($response->json());
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'fallback',
                'threed_pipeline' => [
                    'mode' => 'procedural',
                    'detected_palette' => [
                        'primary_leather' => '#181615',
                        'accent_hardware' => '#D4AF37'
                    ],
                    'recommended_silhouette' => $silhouetteHint
                ]
            ]);
        }
    }
}
