<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBrewLogRequest;
use App\Http\Requests\UpdateBrewLogRequest;
use App\Models\Bean;
use App\Models\BrewLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BrewLogController extends Controller
{
    public const BREW_METHODS = [
        'V60',
        'Kalita Wave',
        'Origami Dripper',
        'AeroPress',
        'Espresso',
        'French Press',
        'Chemex',
        'Mokapot',
        'Tubruk',
        'Cold Brew',
    ];

    public function index(Request $request): View
    {
        $user = $request->user();
        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $query = $user->brewLogs()->with('bean');

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('tasting_notes', 'like', "%{$search}%")
                    ->orWhere('alat_seduh', 'like', "%{$search}%")
                    ->orWhere('grind_size', 'like', "%{$search}%")
                    ->orWhereHas('bean', fn ($b) => $b->where('nama_kopi', 'like', "%{$search}%"));
            });
        }

        if ($beanId = $request->query('bean_id')) {
            $query->where('bean_id', $beanId);
        }

        if ($alat = $request->query('alat_seduh')) {
            $query->where('alat_seduh', $alat);
        }

        if ($request->boolean('favorite')) {
            $query->where('is_favorite', true);
        }

        $brewLogs = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $beans = $user->beans()
            ->orderBy('nama_kopi')
            ->get(['id', 'nama_kopi', 'roastery', 'status']);

        return view('brew_logs.index', [
            'brewLogs' => $brewLogs,
            'beans' => $beans,
            'brewMethods' => self::BREW_METHODS,
        ]);
    }

    public function create(Request $request): View
    {
        $beans = $request->user()
            ->beans()
            ->orderByRaw("CASE WHEN status = 'aktif' THEN 0 ELSE 1 END")
            ->orderByDesc('roast_date')
            ->get();

        return view('brew_logs.create', [
            'beans' => $beans,
            'brewMethods' => self::BREW_METHODS,
            'selectedBeanId' => $request->query('bean_id'),
        ]);
    }

    public function store(StoreBrewLogRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $user = $request->user();
        $image = $request->file('image');

        $brewLog = DB::transaction(function () use ($user, $data, $request, $image) {
            /** @var Bean $bean */
            $bean = $user->beans()->lockForUpdate()->findOrFail($data['bean_id']);

            $brewLog = $user->brewLogs()->create([
                'bean_id' => $bean->id,
                'alat_seduh' => $data['alat_seduh'],
                'grind_size' => $data['grind_size'],
                'dose_gram' => $data['dose_gram'],
                'yield_gram' => $data['yield_gram'],
                'waktu_detik' => $data['waktu_detik'],
                'suhu_air' => $data['suhu_air'] ?? null,
                'tasting_notes' => $data['tasting_notes'] ?? null,
                'rating' => $data['rating'],
                'is_favorite' => $request->boolean('is_favorite'),
                'image_path' => $image
                    ? $image->store('forum-recipes', 'public')
                    : null,
            ]);

            $bean->kurangiStok((float) $brewLog->dose_gram);

            return $brewLog;
        });

        return redirect()
            ->route('brew-logs.show', $brewLog)
            ->with('success', 'Jurnal seduh berhasil dicatat dan sisa stok biji kopi telah diperbarui otomatis.');
    }

    public function show(Request $request, BrewLog $brewLog): View
    {
        $this->authorizeOwnership($request, $brewLog);
        $brewLog->load('bean');

        return view('brew_logs.show', [
            'brewLog' => $brewLog,
        ]);
    }

    public function edit(Request $request, BrewLog $brewLog): View
    {
        $this->authorizeOwnership($request, $brewLog);

        $beans = $request->user()
            ->beans()
            ->orderByRaw("CASE WHEN status = 'aktif' THEN 0 ELSE 1 END")
            ->orderByDesc('roast_date')
            ->get();

        return view('brew_logs.edit', [
            'brewLog' => $brewLog,
            'beans' => $beans,
            'brewMethods' => self::BREW_METHODS,
        ]);
    }

    public function update(UpdateBrewLogRequest $request, BrewLog $brewLog): RedirectResponse
    {
        $this->authorizeOwnership($request, $brewLog);

        $data = $request->validated();
        $user = $request->user();
        $image = $request->file('image');

        DB::transaction(function () use ($brewLog, $user, $data, $request, $image) {
            $oldBeanId = $brewLog->bean_id;
            $oldDose = (float) $brewLog->dose_gram;

            $oldBean = $user->beans()->lockForUpdate()->find($oldBeanId);
            if ($oldBean) {
                $oldBean->kembalikanStok($oldDose);
            }

            /** @var Bean $newBean */
            $newBean = $oldBeanId === (int) $data['bean_id'] && $oldBean
                ? $oldBean->fresh()
                : $user->beans()->lockForUpdate()->findOrFail($data['bean_id']);

            $brewLog->update([
                'bean_id' => $newBean->id,
                'alat_seduh' => $data['alat_seduh'],
                'grind_size' => $data['grind_size'],
                'dose_gram' => $data['dose_gram'],
                'yield_gram' => $data['yield_gram'],
                'waktu_detik' => $data['waktu_detik'],
                'suhu_air' => $data['suhu_air'] ?? null,
                'tasting_notes' => $data['tasting_notes'] ?? null,
                'rating' => $data['rating'],
                'is_favorite' => $request->boolean('is_favorite'),
            ]);

            if ($image) {
                $oldImage = $brewLog->image_path;
                $brewLog->update([
                    'image_path' => $image->store('forum-recipes', 'public'),
                ]);
                if ($oldImage) {
                    Storage::disk('public')->delete($oldImage);
                }
            }

            $newBean->kurangiStok((float) $brewLog->dose_gram);
        });

        return redirect()
            ->route('brew-logs.show', $brewLog)
            ->with('success', 'Jurnal seduh berhasil diperbarui dan stok biji kopi telah disesuaikan.');
    }

    public function destroy(Request $request, BrewLog $brewLog): RedirectResponse
    {
        $this->authorizeOwnership($request, $brewLog);

        DB::transaction(function () use ($brewLog, $request) {
            $bean = $request->user()->beans()->lockForUpdate()->find($brewLog->bean_id);
            if ($bean) {
                $bean->kembalikanStok((float) $brewLog->dose_gram);
            }

            $brewLog->delete();
        });

        if ($brewLog->image_path) {
            Storage::disk('public')->delete($brewLog->image_path);
        }

        return redirect()
            ->route('brew-logs.index')
            ->with('success', 'Jurnal seduh berhasil dihapus dan dosis kopi dikembalikan ke stok.');
    }

    public function toggleFavorite(Request $request, BrewLog $brewLog): RedirectResponse
    {
        $this->authorizeOwnership($request, $brewLog);

        $brewLog->update([
            'is_favorite' => ! $brewLog->is_favorite,
        ]);

        return back()->with(
            'success',
            $brewLog->is_favorite
                ? 'Resep seduhan ditandai sebagai favorit.'
                : 'Resep seduhan dihapus dari daftar favorit.'
        );
    }

    public function toggleSharing(Request $request, BrewLog $brewLog): RedirectResponse
    {
        $this->authorizeOwnership($request, $brewLog);

        $brewLog->update([
            'is_public' => ! $brewLog->is_public,
        ]);

        return back()->with(
            'success',
            $brewLog->is_public
                ? 'Resep seduh berhasil dibagikan ke forum.'
                : 'Resep seduh berhasil ditarik dari forum.'
        );
    }

    private function authorizeOwnership(Request $request, BrewLog $brewLog): void
    {
        if ($brewLog->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses ke jurnal seduh ini.');
        }
    }
}
