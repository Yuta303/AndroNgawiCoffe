@php
    $currentBeanId = old('bean_id', $brewLog->bean_id ?? $selectedBeanId ?? '');
@endphp

<div class="brew-preview" aria-live="polite">
    <div class="brew-preview-item">
        <span class="brew-preview-label">Estimasi Rasio Seduh</span>
        <span class="brew-preview-val" id="preview-ratio">1:16.7</span>
    </div>
    <div class="brew-preview-item">
        <span class="brew-preview-label">Format Durasi</span>
        <span class="brew-preview-val" id="preview-time">02:30</span>
    </div>
    <div class="brew-preview-item">
        <span class="brew-preview-label">Sinkronisasi Stok</span>
        <span style="font-size: 0.84rem; color: var(--cream-200);">
            Dosis otomatis memotong sisa stok biji terpilih
        </span>
    </div>
</div>

<div class="form-grid">
    <div class="form-group full">
        <label for="bean_id" class="form-label">Pilih Biji Kopi <span class="req">*</span></label>
        <select id="bean_id" name="bean_id" class="form-select" required>
            <option value="">-- Pilih biji kopi dari stok Anda --</option>
            @foreach ($beans as $bean)
                <option value="{{ $bean->id }}" {{ (string) $currentBeanId === (string) $bean->id ? 'selected' : '' }}>
                    {{ $bean->nama_kopi }} — {{ $bean->roastery }} (Sisa: {{ rtrim(rtrim(number_format($bean->sisa_gram, 1, '.', ''), '0'), '.') }}g &middot; {{ ucfirst($bean->status) }})
                </option>
            @endforeach
        </select>
        @error('bean_id')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="alat_seduh" class="form-label">Alat Seduh <span class="req">*</span></label>
        <input
            type="text"
            id="alat_seduh"
            name="alat_seduh"
            list="brew-methods"
            value="{{ old('alat_seduh', $brewLog->alat_seduh ?? 'V60') }}"
            class="form-control"
            placeholder="Contoh: V60, Espresso, AeroPress"
            required
        >
        <datalist id="brew-methods">
            @foreach ($brewMethods as $method)
                <option value="{{ $method }}"></option>
            @endforeach
        </datalist>
        @error('alat_seduh')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="grind_size" class="form-label">Grind Size <span class="req">*</span></label>
        <input
            type="text"
            id="grind_size"
            name="grind_size"
            value="{{ old('grind_size', $brewLog->grind_size ?? '') }}"
            class="form-control"
            placeholder="Contoh: 22 klik Comandante / Medium-Fine"
            required
        >
        @error('grind_size')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="dose_gram" class="form-label">Dosis Kopi (gram) <span class="req">*</span></label>
        <input
            type="number"
            step="0.1"
            min="0.5"
            id="dose_gram"
            name="dose_gram"
            value="{{ old('dose_gram', $brewLog->dose_gram ?? 15) }}"
            class="form-control"
            required
        >
        @error('dose_gram')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="yield_gram" class="form-label">Yield / Total Air (gram) <span class="req">*</span></label>
        <input
            type="number"
            step="0.5"
            min="1"
            id="yield_gram"
            name="yield_gram"
            value="{{ old('yield_gram', $brewLog->yield_gram ?? 250) }}"
            class="form-control"
            required
        >
        @error('yield_gram')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="waktu_detik" class="form-label">Waktu Seduh (detik) <span class="req">*</span></label>
        <input
            type="number"
            min="5"
            max="3600"
            id="waktu_detik"
            name="waktu_detik"
            value="{{ old('waktu_detik', $brewLog->waktu_detik ?? 150) }}"
            class="form-control"
            required
        >
        <span class="form-hint">Contoh: 150 detik = 02:30.</span>
        @error('waktu_detik')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="suhu_air" class="form-label">Suhu Air (&deg;C)</label>
        <input
            type="number"
            step="0.5"
            min="0"
            max="100"
            id="suhu_air"
            name="suhu_air"
            value="{{ old('suhu_air', $brewLog->suhu_air ?? 92) }}"
            class="form-control"
            placeholder="Contoh: 92.5"
        >
        @error('suhu_air')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="rating" class="form-label">Rating Rasa (1–5) <span class="req">*</span></label>
        <select id="rating" name="rating" class="form-select" required>
            @for ($r = 5; $r >= 1; $r--)
                <option value="{{ $r }}" {{ (int) old('rating', $brewLog->rating ?? 4) === $r ? 'selected' : '' }}>
                    {{ $r }} Bintang {{ str_repeat('★', $r) }}
                </option>
            @endfor
        </select>
        @error('rating')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group" style="justify-content: center;">
        <label class="checkbox-row" style="margin-top: 18px;">
            <input
                type="checkbox"
                name="is_favorite"
                value="1"
                {{ old('is_favorite', $brewLog->is_favorite ?? false) ? 'checked' : '' }}
            >
            <span><strong>Tandai sebagai resep favorit</strong></span>
        </label>
    </div>

    <div class="form-group full">
        <label for="tasting_notes" class="form-label">Tasting Notes &amp; Catatan Evaluasi</label>
        <textarea
            id="tasting_notes"
            name="tasting_notes"
            class="form-textarea"
            placeholder="Contoh: Aroma jasmine, acidity seperti peach, body medium-clean, aftertaste manis karamel..."
        >{{ old('tasting_notes', $brewLog->tasting_notes ?? '') }}</textarea>
        @error('tasting_notes')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group full">
        <label for="image" class="form-label">Foto Resep <span class="form-hint">(opsional)</span></label>
        @if (! empty($brewLog?->image_path))
            <div style="margin-bottom: 10px;">
                <img
                    src="{{ asset('storage/'.$brewLog->image_path) }}"
                    alt="Foto resep seduh"
                    style="max-width: 220px; max-height: 220px; border-radius: 12px; object-fit: cover;"
                >
            </div>
        @endif
        <input
            type="file"
            id="image"
            name="image"
            class="form-control"
            accept="image/jpeg,image/png,image/webp"
        >
        <span class="form-hint">JPG, PNG, atau WebP. Maksimal 2 MB dan 2000 x 2000 piksel.</span>
        @error('image')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>
</div>

@push('scripts')
<script>
    (function () {
        const doseInput = document.getElementById('dose_gram');
        const yieldInput = document.getElementById('yield_gram');
        const timeInput = document.getElementById('waktu_detik');
        const ratioEl = document.getElementById('preview-ratio');
        const timeEl = document.getElementById('preview-time');

        function updatePreview() {
            const dose = parseFloat(doseInput.value);
            const yieldVal = parseFloat(yieldInput.value);
            const secs = parseInt(timeInput.value, 10);

            if (dose > 0 && yieldVal > 0) {
                const raw = Math.round((yieldVal / dose) * 10) / 10;
                ratioEl.textContent = '1:' + (Number.isInteger(raw) ? raw : raw.toFixed(1));
            } else {
                ratioEl.textContent = '-';
            }

            if (!isNaN(secs) && secs >= 0) {
                const m = String(Math.floor(secs / 60)).padStart(2, '0');
                const s = String(secs % 60).padStart(2, '0');
                timeEl.textContent = m + ':' + s;
            } else {
                timeEl.textContent = '00:00';
            }
        }

        [doseInput, yieldInput, timeInput].forEach((el) => {
            if (el) el.addEventListener('input', updatePreview);
        });
        updatePreview();
    })();
</script>
@endpush
