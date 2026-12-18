<?php

namespace App\Http\Controllers;

use App\Models\BrewLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ForumController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $query = BrewLog::query()
            ->where('is_public', true)
            ->with(['user', 'bean'])
            ->withCount([
                'reactions as likes_count' => fn ($query) => $query->where('value', 1),
                'reactions as dislikes_count' => fn ($query) => $query->where('value', -1),
            ]);

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($query) use ($search) {
                $query->where('alat_seduh', 'like', "%{$search}%")
                    ->orWhere('grind_size', 'like', "%{$search}%")
                    ->orWhere('tasting_notes', 'like', "%{$search}%")
                    ->orWhereHas('bean', fn ($bean) => $bean
                        ->where('nama_kopi', 'like', "%{$search}%")
                        ->orWhere('roastery', 'like', "%{$search}%"))
                    ->orWhereHas('user', fn ($user) => $user->where('name', 'like', "%{$search}%"));
            });
        }

        return view('forum.index', [
            'brewLogs' => $query->latest()->paginate(9)->withQueryString(),
        ]);
    }

    public function show(BrewLog $brewLog): View
    {
        abort_unless($brewLog->is_public, 404);

        $brewLog->load(['user', 'bean', 'reactions']);
        $brewLog->loadCount([
            'reactions as likes_count' => fn ($query) => $query->where('value', 1),
            'reactions as dislikes_count' => fn ($query) => $query->where('value', -1),
        ]);

        return view('forum.show', [
            'brewLog' => $brewLog,
        ]);
    }

    public function react(Request $request, BrewLog $brewLog): RedirectResponse
    {
        abort_unless($brewLog->is_public, 404);

        $validated = $request->validate([
            'value' => ['required', 'integer', Rule::in([1, -1])],
        ]);

        $reaction = $brewLog->reactions()
            ->where('user_id', $request->user()->id)
            ->first();

        if ($reaction && $reaction->value === (int) $validated['value']) {
            $reaction->delete();
        } else {
            $brewLog->reactions()->updateOrCreate(
                ['user_id' => $request->user()->id],
                ['value' => (int) $validated['value']],
            );
        }

        return back();
    }
}
