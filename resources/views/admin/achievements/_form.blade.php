<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-trophy" style="color:var(--secondary)"></i> Détails de la réalisation</span>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Titre (EN) *</label>
            <input type="text" name="title_en" value="{{ old('title_en', $achievement->title_en ?? '') }}" required>
            @error('title_en')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label>Titre (FR) *</label>
            <input type="text" name="title_fr" value="{{ old('title_fr', $achievement->title_fr ?? '') }}" required>
            @error('title_fr')<div class="error">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Description (EN)</label>
            <textarea name="description_en" rows="3">{{ old('description_en', $achievement->description_en ?? '') }}</textarea>
        </div>
        <div class="form-group">
            <label>Description (FR)</label>
            <textarea name="description_fr" rows="3">{{ old('description_fr', $achievement->description_fr ?? '') }}</textarea>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Classe FontAwesome de l'icône *</label>
            <input type="text" name="icon" value="{{ old('icon', $achievement->icon ?? 'fas fa-trophy') }}" required placeholder="ex: fas fa-music">
            <div class="icon-hint">
                Aperçu : <i id="icon-preview" class="{{ old('icon', $achievement->icon ?? 'fas fa-trophy') }}" style="font-size:1.3rem;color:var(--secondary)"></i>
                &nbsp;|&nbsp; Exemples : <code>fas fa-music</code>, <code>fas fa-globe-africa</code>, <code>fas fa-church</code>, <code>fas fa-hands-praying</code>, <code>fas fa-star</code>
            </div>
        </div>
        <div class="form-group">
            <label>Ordre d'affichage</label>
            <input type="number" name="order" value="{{ old('order', $achievement->order ?? 0) }}" min="0">
        </div>
    </div>
</div>

@push('scripts')
<script>
document.querySelector('[name="icon"]').addEventListener('input', function() {
    document.getElementById('icon-preview').className = this.value;
});
</script>
@endpush
