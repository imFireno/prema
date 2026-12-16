<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RecommendationController extends Controller
{
    /**
     * Proxy request rekomendasi ke FastAPI PREMA AI engine.
     */
    public function recommend(Request $request)
    {
        $validated = $request->validate([
            'location' => ['nullable', 'string', 'max:100'],
            'budget_min' => ['required', 'numeric', 'min:0'],
            'budget_max' => ['required', 'numeric', 'gte:budget_min'],
            'bedrooms' => ['nullable', 'integer', 'min:0', 'max:20'],
            'bathrooms' => ['nullable', 'integer', 'min:0', 'max:20'],
            'land' => ['nullable', 'numeric', 'min:0'],
            'building' => ['nullable', 'numeric', 'min:0'],
            'top_n' => ['nullable', 'integer', 'min:1', 'max:50'],
            'exclude_ids' => ['nullable', 'array', 'max:100'],
            'exclude_ids.*' => ['string', 'max:50'],
        ]);

        $payload = array_filter($validated, fn ($v) => $v !== null);
        $payload['top_n'] = $payload['top_n'] ?? 10;

        try {
            $response = Http::timeout((int) config('services.prema_ai.timeout', 60))
                ->acceptJson()
                ->post(rtrim(config('services.prema_ai.url'), '/').'/api/recommend', $payload);
        } catch (ConnectionException $e) {
            Log::error('PREMA AI engine tidak dapat dihubungi: '.$e->getMessage());

            return response()->json([
                'message' => 'Layanan rekomendasi AI sedang tidak tersedia.',
            ], 503);
        }

        if ($response->failed()) {
            Log::warning('PREMA AI engine error', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return response()->json([
                'message' => 'Terjadi kesalahan pada mesin rekomendasi AI.',
            ], 502);
        }

        return response()->json($response->json());
    }

    /**
     * Proxy daftar lokasi (kota & provinsi) dari FastAPI engine.
     */
    public function locations()
    {
        try {
            $response = Http::timeout(30)
                ->acceptJson()
                ->get(rtrim(config('services.prema_ai.url'), '/').'/api/locations/all');
        } catch (ConnectionException $e) {
            return response()->json(['provinces' => []]);
        }

        return response()->json($response->json());
    }
}
