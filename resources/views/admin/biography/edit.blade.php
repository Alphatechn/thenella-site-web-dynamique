@extends('admin.layouts.app')
@section('title', 'Biographie')

@section('content')
<form action="{{ route('admin.biography.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    {{-- Section Hero --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-star" style="color:var(--secondary)"></i> Section Hero (accueil)</span>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Titre héro (EN)</label>
                <input type="text" name="hero_title_en" value="{{ old('hero_title_en', $biography->hero_title_en) }}" required>
                @error('hero_title_en')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Titre héro (FR)</label>
                <input type="text" name="hero_title_fr" value="{{ old('hero_title_fr', $biography->hero_title_fr) }}" required>
                @error('hero_title_fr')<div class="error">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Sous-titre (EN)</label>
                <input type="text" name="hero_subtitle_en" value="{{ old('hero_subtitle_en', $biography->hero_subtitle_en) }}" required>
            </div>
            <div class="form-group">
                <label>Sous-titre (FR)</label>
                <input type="text" name="hero_subtitle_fr" value="{{ old('hero_subtitle_fr', $biography->hero_subtitle_fr) }}" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Slogan (EN)</label>
                <input type="text" name="hero_tagline_en" value="{{ old('hero_tagline_en', $biography->hero_tagline_en) }}">
            </div>
            <div class="form-group">
                <label>Slogan (FR)</label>
                <input type="text" name="hero_tagline_fr" value="{{ old('hero_tagline_fr', $biography->hero_tagline_fr) }}">
            </div>
        </div>
        <div class="form-group">
            <label>Image de fond du héro</label>
            @if($biography->hero_image)
            <img src="{{ Storage::url($biography->hero_image) }}" class="img-preview" alt="">
            <div style="font-size:.8rem;color:var(--text-light);margin-top:4px">Image actuelle — uploader une nouvelle pour remplacer</div>
            @endif
            <input type="file" name="hero_image" accept="image/*" style="margin-top:8px">
        </div>
    </div>

    {{-- Biographie --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-user" style="color:var(--secondary)"></i> Biographie de l'artiste</span>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Nom (EN)</label>
                <input type="text" name="name_en" value="{{ old('name_en', $biography->name_en) }}" required>
                @error('name_en')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Nom (FR)</label>
                <input type="text" name="name_fr" value="{{ old('name_fr', $biography->name_fr) }}" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Biographie (EN) — séparer les paragraphes par une ligne vide</label>
                <textarea name="bio_en" rows="10" required>{{ old('bio_en', $biography->bio_en) }}</textarea>
                @error('bio_en')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Biographie (FR)</label>
                <textarea name="bio_fr" rows="10" required>{{ old('bio_fr', $biography->bio_fr) }}</textarea>
                @error('bio_fr')<div class="error">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="form-group">
            <label>Photo de l'artiste</label>
            @if($biography->photo)
            <img src="{{ Storage::url($biography->photo) }}" class="img-preview" alt="">
            <div style="font-size:.8rem;color:var(--text-light);margin-top:4px">Photo actuelle — uploader une nouvelle pour remplacer</div>
            @endif
            <input type="file" name="photo" accept="image/*" style="margin-top:8px">
        </div>
    </div>

    <div style="display:flex;gap:12px">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer</button>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Annuler</a>
    </div>
</form>
@endsection
