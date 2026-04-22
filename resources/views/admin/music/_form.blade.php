<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-music" style="color:var(--secondary)"></i> Informations du titre</span>
    </div>
    <div class="form-row">
        <div class="form-group">
            <label>Titre (EN) *</label>
            <input type="text" name="title_en" value="{{ old('title_en', $music->title_en ?? '') }}" required>
            @error('title_en')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label>Titre (FR) *</label>
            <input type="text" name="title_fr" value="{{ old('title_fr', $music->title_fr ?? '') }}" required>
            @error('title_fr')<div class="error">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="form-row">
        <div class="form-group">
            <label>Description courte (EN)</label>
            <input type="text" name="description_en" value="{{ old('description_en', $music->description_en ?? '') }}">
        </div>
        <div class="form-group">
            <label>Description courte (FR)</label>
            <input type="text" name="description_fr" value="{{ old('description_fr', $music->description_fr ?? '') }}">
        </div>
    </div>
    <div class="form-row three">
        <div class="form-group">
            <label>Lien YouTube</label>
            <input type="url" name="youtube_url" value="{{ old('youtube_url', $music->youtube_url ?? '') }}" placeholder="https://youtube.com/...">
            @error('youtube_url')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label>Lien Spotify</label>
            <input type="url" name="spotify_url" value="{{ old('spotify_url', $music->spotify_url ?? '') }}" placeholder="https://spotify.com/...">
        </div>
        <div class="form-group">
            <label>Lien Apple Music</label>
            <input type="url" name="apple_music_url" value="{{ old('apple_music_url', $music->apple_music_url ?? '') }}" placeholder="https://music.apple.com/...">
        </div>
    </div>
    <div class="form-row">
        <div class="form-group">
            <label>Année de sortie</label>
            <input type="number" name="year" value="{{ old('year', $music->year ?? date('Y')) }}" min="1900" max="2100">
        </div>
        <div class="form-group">
            <label>Ordre d'affichage</label>
            <input type="number" name="order" value="{{ old('order', $music->order ?? 0) }}" min="0">
        </div>
    </div>
    <div class="form-group">
        <label>
            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $music->is_featured ?? false) ? 'checked' : '' }}>
            Mettre en avant sur le site
        </label>
    </div>
    <div class="form-group">
        <label>Pochette / Image de couverture</label>
        @if(!empty($music->cover_image))
        <img src="{{ Storage::url($music->cover_image) }}" class="img-preview" alt="Couverture actuelle">
        <div style="font-size:.8rem;color:var(--text-light);margin-top:4px">Image actuelle — uploader une nouvelle pour remplacer</div>
        @endif
        <input type="file" name="cover_image" accept="image/*" style="margin-top:8px">
    </div>
</div>
