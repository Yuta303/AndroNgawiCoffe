@php
    $isEdit = isset($bean);
@endphp

<div class="form-grid">
    <div class="form-group">
        <label for="nama_kopi" class="form-label">Nama Kopi <span class="req">*</span></label>
        <input
            type="text"
            id="nama_kopi"
            name="nama_kopi"
            value="{{ old('nama_kopi', $bean->nama_kopi ?? '') }}"
            class="form-control"
            placeholder="Contoh: Gayo Pantan Musara"
            required
        >
        @error('nama_kopi')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="roastery" class="form-label">Roastery <span class="req">*</span></label>
        <input
            type="text"
            id="roastery"
            name="roastery"
            value="{{ old('roastery', $bean->roastery ?? '') }}"
            class="form-control"
            placeholder="Contoh: Androngawi Roasters"
            required
        >
        @error('roastery')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="origin" class="form-label">Origin / Daerah Asal</label>
        <input
            type="text"
            id="origin"
            name="origin"
            value="{{ old('origin', $bean->origin ?? '') }}"
            class="form-control"
            placeholder="Contoh: Aceh Gayo / Flores Bajawa"
        >
        @error('origin')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="proses" class="form-label">Proses Pasca Panen</label>
        <input
            type="text"
            id="proses"
            name="proses"
            list="process-options"
            value="{{ old('proses', $bean->proses ?? '') }}"
            class="form-control"
            placeholder="Contoh: Washed, Natural, Honey"
        >
        <datalist id="process-options">
            @foreach ($processOptions as $option)
                <option value="{{ $option }}"></option>
            @endforeach
        </datalist>
        @error('proses')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="roast_level" class="form-label">Roast Level <span class="req">*</span></label>
        <select id="roast_level" name="roast_level" class="form-select" required>
            @foreach ($roastLevels as $level)
                <option value="{{ $level }}" {{ old('roast_level', $bean->roast_level ?? 'Medium') === $level ? 'selected' : '' }}>
                    {{ $level }}
                </option>
            @endforeach
        </select>
        @error('roast_level')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="roast_date" class="form-label">Tanggal Sangrai (Roast Date) <span class="req">*</span></label>
        <input
            type="date"
            id="roast_date"
            name="roast_date"
            value="{{ old('roast_date', isset($bean) && $bean->roast_date ? $bean->roast_date->format('Y-m-d') : now()->format('Y-m-d')) }}"
            max="{{ now()->format('Y-m-d') }}"
            class="form-control"
            required
        >
        <span class="form-hint">Digunakan otomatis untuk menghitung umur degassing.</span>
        @error('roast_date')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="berat_awal_gram" class="form-label">Berat Awal (gram) <span class="req">*</span></label>
        <input
            type="number"
            step="0.5"
            min="1"
            id="berat_awal_gram"
            name="berat_awal_gram"
            value="{{ old('berat_awal_gram', $bean->berat_awal_gram ?? 250) }}"
            class="form-control"
            required
        >
        @error('berat_awal_gram')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="sisa_gram" class="form-label">
            Sisa Stok (gram)
            @if ($isEdit)
                <span class="req">*</span>
            @endif
        </label>
        <input
            type="number"
            step="0.5"
            min="0"
            id="sisa_gram"
            name="sisa_gram"
            value="{{ old('sisa_gram', $bean->sisa_gram ?? '') }}"
            class="form-control"
            placeholder="{{ $isEdit ? '' : 'Kosongkan jika sama dengan berat awal' }}"
            {{ $isEdit ? 'required' : '' }}
        >
        <span class="form-hint">
            {{ $isEdit ? 'Akan otomatis berubah jadi status "habis" jika sisa 0 gram.' : 'Jika dikosongkan, sisa stok otomatis mengikuti berat awal.' }}
        </span>
        @error('sisa_gram')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    @if ($isEdit)
        <div class="form-group">
            <label for="status" class="form-label">Status</label>
            <select id="status" name="status" class="form-select">
                <option value="aktif" {{ old('status', $bean->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="habis" {{ old('status', $bean->status) === 'habis' ? 'selected' : '' }}>Habis</option>
            </select>
            @error('status')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>
    @endif
</div>
