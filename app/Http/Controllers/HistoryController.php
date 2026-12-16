<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HistoryController extends Controller
{
    /**
     * Daftar riwayat pencarian milik user yang sedang login.
     */
    public function index(Request $request)
    {
        $histories = $request->user()
            ->searchHistories()
            ->latest()
            ->limit(50)
            ->get()
            ->map(fn ($h) => [
                'id' => $h->id,
                'timestamp' => $h->created_at->toIso8601String(),
                'preferences' => $h->payload,
            ]);

        return response()->json(['history' => $histories]);
    }

    /**
     * Simpan satu entri riwayat konfigurasi pencarian.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'preferences' => ['required', 'array'],
            'preferences.location' => ['nullable', 'string', 'max:100'],
            'preferences.budgetMin' => ['nullable', 'numeric', 'min:0'],
            'preferences.budgetMax' => ['nullable', 'numeric', 'min:0'],
            'preferences.rooms' => ['nullable', 'string', 'max:50'],
            'preferences.facilities' => ['nullable', 'array', 'max:30'],
            'preferences.facilities.*' => ['string', 'max:100'],
            'preferences.notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $preferences = $validated['preferences'];

        $history = $request->user()->searchHistories()->create([
            'location' => $preferences['location'] ?? null,
            'payload' => $preferences,
        ]);

        return response()->json([
            'id' => $history->id,
            'timestamp' => $history->created_at->toIso8601String(),
            'preferences' => $history->payload,
        ], 201);
    }

    /**
     * Hapus seluruh riwayat pencarian milik user.
     */
    public function destroy(Request $request)
    {
        $request->user()->searchHistories()->delete();

        return response()->json(['message' => 'Riwayat berhasil dihapus.']);
    }
}
