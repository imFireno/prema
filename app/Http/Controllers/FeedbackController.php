<?php

namespace App\Http\Controllers;

use App\Models\UnitFeedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    /**
     * Daftar unit yang di-dislike user (untuk restore state di frontend).
     */
    public function index(Request $request)
    {
        $items = $request->user()
            ->unitFeedbacks()
            ->latest()
            ->get()
            ->map(fn ($f) => [
                'unit_id' => $f->unit_id,
                'source' => $f->source,
            ]);

        return response()->json(['disliked' => $items]);
    }

    /**
     * Tandai unit sebagai tidak suka.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'unit_id' => ['required', 'string', 'max:100'],
            'source' => ['required', 'string', 'in:ai,static'],
            'payload' => ['nullable', 'array'],
        ]);

        $feedback = $request->user()->unitFeedbacks()->updateOrCreate(
            ['unit_id' => $validated['unit_id']],
            [
                'source' => $validated['source'],
                'payload' => $validated['payload'] ?? null,
            ]
        );

        return response()->json(['unit_id' => $feedback->unit_id], 201);
    }

    /**
     * Batalkan tanda tidak suka pada unit.
     */
    public function destroy(Request $request)
    {
        $validated = $request->validate([
            'unit_id' => ['required', 'string', 'max:100'],
        ]);

        $request->user()
            ->unitFeedbacks()
            ->where('unit_id', $validated['unit_id'])
            ->delete();

        return response()->json(['message' => 'Feedback dihapus.']);
    }
}
