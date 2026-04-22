<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-share-alt" style="color:var(--secondary)"></i> Informations de la plateforme</span>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Plateforme *</label>
            <select name="platform" required>
                @foreach(['youtube','spotify','tiktok','facebook','instagram','soundcloud','apple_music','other'] as $p)
                <option value="{{ $p }}" {{ old('platform', $socialLink->platform ?? '') === $p ? 'selected' : '' }}>
                    {{ ucfirst(str_replace('_',' ',$p)) }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Ordre</label>
            <input type="number" name="order" value="{{ old('order', $socialLink->order ?? 0) }}" min="0">
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Libellé (EN) *</label>
            <input type="text" name="label_en" value="{{ old('label_en', $socialLink->label_en ?? '') }}" required>
            @error('label_en')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label>Libellé (FR) *</label>
            <input type="text" name="label_fr" value="{{ old('label_fr', $socialLink->label_fr ?? '') }}" required>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Description (EN)</label>
            <input type="text" name="description_en" value="{{ old('description_en', $socialLink->description_en ?? '') }}">
        </div>
        <div class="form-group">
            <label>Description (FR)</label>
            <input type="text" name="description_fr" value="{{ old('description_fr', $socialLink->description_fr ?? '') }}">
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>URL principale *</label>
            <input type="url" name="url" value="{{ old('url', $socialLink->url ?? '') }}" required placeholder="https://...">
            @error('url')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label>Classe icône FontAwesome *</label>
            <input type="text" name="icon" id="main-icon" value="{{ old('icon', $socialLink->icon ?? 'fab fa-youtube') }}" required placeholder="ex: fab fa-youtube">
            <div class="icon-hint">Aperçu : <i id="main-icon-preview" class="{{ old('icon', $socialLink->icon ?? 'fab fa-youtube') }}" style="font-size:1.2rem;color:var(--secondary)"></i></div>
        </div>
    </div>
</div>

{{-- SOUS-LIENS (repeater) --}}
<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-list" style="color:var(--secondary)"></i> Sous-liens (chansons, publications…)</span>
        <button type="button" class="btn btn-sm btn-outline-primary" id="add-item"><i class="fas fa-plus"></i> Ajouter un lien</button>
    </div>
    <div id="items-container">
        @php $existingItems = old('items', isset($socialLink) ? $socialLink->items->toArray() : []) @endphp
        @foreach($existingItems as $i => $item)
        <div class="repeater-item">
            <button type="button" class="repeater-remove" onclick="this.closest('.repeater-item').remove()"><i class="fas fa-times-circle"></i></button>
            <div class="form-row three">
                <div class="form-group">
                    <label>Libellé (EN)</label>
                    <input type="text" name="items[{{ $i }}][label_en]" value="{{ $item['label_en'] ?? '' }}" required>
                </div>
                <div class="form-group">
                    <label>Libellé (FR)</label>
                    <input type="text" name="items[{{ $i }}][label_fr]" value="{{ $item['label_fr'] ?? '' }}" required>
                </div>
                <div class="form-group">
                    <label>URL</label>
                    <input type="url" name="items[{{ $i }}][url]" value="{{ $item['url'] ?? '' }}" required>
                </div>
            </div>
            <div class="form-group">
                <label>Icône FontAwesome</label>
                <input type="text" name="items[{{ $i }}][icon]" value="{{ $item['icon'] ?? 'fas fa-play-circle' }}" placeholder="fas fa-play-circle">
            </div>
        </div>
        @endforeach
    </div>
    <p id="no-items-msg" style="color:var(--text-light);font-size:.88rem;padding:8px 0;{{ count($existingItems) > 0 ? 'display:none' : '' }}">
        Aucun sous-lien pour l'instant. Cliquez sur "Ajouter un lien" pour en créer.
    </p>
</div>

@push('scripts')
<script>
// Icon preview
document.getElementById('main-icon').addEventListener('input', function() {
    document.getElementById('main-icon-preview').className = this.value;
});

// Repeater
let itemIndex = {{ count($existingItems ?? []) }};
document.getElementById('add-item').addEventListener('click', function() {
    document.getElementById('no-items-msg').style.display = 'none';
    const container = document.getElementById('items-container');
    const html = `
    <div class="repeater-item">
        <button type="button" class="repeater-remove" onclick="this.closest('.repeater-item').remove()"><i class="fas fa-times-circle"></i></button>
        <div class="form-row three">
            <div class="form-group">
                <label>Libellé (EN)</label>
                <input type="text" name="items[${itemIndex}][label_en]" required>
            </div>
            <div class="form-group">
                <label>Libellé (FR)</label>
                <input type="text" name="items[${itemIndex}][label_fr]" required>
            </div>
            <div class="form-group">
                <label>URL</label>
                <input type="url" name="items[${itemIndex}][url]" required>
            </div>
        </div>
        <div class="form-group">
            <label>Icône FontAwesome</label>
            <input type="text" name="items[${itemIndex}][icon]" value="fas fa-play-circle" placeholder="fas fa-play-circle">
        </div>
    </div>`;
    container.insertAdjacentHTML('beforeend', html);
    itemIndex++;
});
</script>
@endpush
