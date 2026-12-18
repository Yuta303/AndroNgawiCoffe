<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBeanRequest;
use App\Http\Requests\UpdateBeanRequest;
use App\Models\Bean;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BeanController extends Controller
{
    public const ROAST_LEVELS = [
        'Light',
        'Light-Medium',
        'Medium',
        'Medium-Dark',
        'Dark',
    ];

    public const PROCESS_OPTIONS = [
        'Washed',
        'Natural',
        'Honey',
        'Anaerobic Natural',
        'Anaerobic Washed',
        'Wet Hulled (Giling Basah)',
        'Carbonic Maceration',
    ];

    public function index(Request $request): View
    {
        $query = $request->user()
            ->beans()
            ->withCount('brewLogs');

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_kopi', 'like', "%{$search}%")
                    ->orWhere('roastery', 'like', "%{$search}%")
                    ->orWhere('origin', 'like', "%{$search}%")
                    ->orWhere('proses', 'like', "%{$search}%");
            });
        }

        if ($status = $request->query('status')) {
            if (in_array($status, ['aktif', 'habis'], true)) {
                $query->where('status', $status);
            }
        }

        if ($roastLevel = $request->query('roast_level')) {
            $query->where('roast_level', $roastLevel);
        }

        $beans = $query
            ->orderByRaw("CASE WHEN status = 'aktif' THEN 0 ELSE 1 END")
            ->orderByDesc('roast_date')
            ->paginate(9)
            ->withQueryString();

        return view('beans.index', [
            'beans' => $beans,
            'roastLevels' => self::ROAST_LEVELS,
        ]);
    }

    public function create(): View
    {
        return view('beans.create', [
            'roastLevels' => self::ROAST_LEVELS,
            'processOptions' => self::PROCESS_OPTIONS,
        ]);
    }

    public function store(StoreBeanRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $sisaGram = array_key_exists('sisa_gram', $data) && $data['sisa_gram'] !== null
            ? (float) $data['sisa_gram']
            : (float) $data['berat_awal_gram'];

        $bean = $request->user()->beans()->create([
            'nama_kopi' => $data['nama_kopi'],
            'roastery' => $data['roastery'],
            'origin' => $data['origin'] ?? null,
            'proses' => $data['proses'] ?? null,
            'roast_level' => $data['roast_level'],
            'roast_date' => $data['roast_date'],
            'berat_awal_gram' => $data['berat_awal_gram'],
            'sisa_gram' => $sisaGram,
            'status' => $sisaGram <= 0 ? 'habis' : 'aktif',
        ]);

        return redirect()
            ->route('beans.show', $bean)
            ->with('success', "Biji kopi \"{$bean->nama_kopi}\" berhasil ditambahkan ke stok.");
    }

    public function show(Request $request, Bean $bean): View
    {
        $this->authorizeOwnership($request, $bean);

        $brewLogs = $bean->brewLogs()
            ->latest()
            ->paginate(10);

        return view('beans.show', [
            'bean' => $bean,
            'brewLogs' => $brewLogs,
        ]);
    }

    public function edit(Request $request, Bean $bean): View
    {
        $this->authorizeOwnership($request, $bean);

        return view('beans.edit', [
            'bean' => $bean,
            'roastLevels' => self::ROAST_LEVELS,
            'processOptions' => self::PROCESS_OPTIONS,
        ]);
    }

    public function update(UpdateBeanRequest $request, Bean $bean): RedirectResponse
    {
        $this->authorizeOwnership($request, $bean);

        $data = $request->validated();
        $sisaGram = (float) $data['sisa_gram'];
        $status = $sisaGram <= 0 ? 'habis' : ($data['status'] ?? 'aktif');

        $bean->update([
            'nama_kopi' => $data['nama_kopi'],
            'roastery' => $data['roastery'],
            'origin' => $data['origin'] ?? null,
            'proses' => $data['proses'] ?? null,
            'roast_level' => $data['roast_level'],
            'roast_date' => $data['roast_date'],
            'berat_awal_gram' => $data['berat_awal_gram'],
            'sisa_gram' => $sisaGram,
            'status' => $status,
        ]);

        return redirect()
            ->route('beans.show', $bean)
            ->with('success', "Data biji kopi \"{$bean->nama_kopi}\" berhasil diperbarui.");
    }

    public function destroy(Request $request, Bean $bean): RedirectResponse
    {
        $this->authorizeOwnership($request, $bean);

        $nama = $bean->nama_kopi;
        $bean->delete();

        return redirect()
            ->route('beans.index')
            ->with('success', "Biji kopi \"{$nama}\" beserta riwayat seduhannya berhasil dihapus.");
    }

    private function authorizeOwnership(Request $request, Bean $bean): void
    {
        if ($bean->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses ke data biji kopi ini.');
        }
    }
}
