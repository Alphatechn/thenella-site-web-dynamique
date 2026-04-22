@extends('admin.layouts.app')
@section('title', 'Ajouter une photo')

@section('content')
<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-image" style="color:var(--secondary)"></i> Nouvelle photo</span>
    </div>
    <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-row">
            <div class="form-group">
                <label>Légende (EN)</label>
                <input type="text" name="caption_en" value="{{ old('caption_en') }}">
            </div>
            <div class="form-group">
                <label>Légende (FR)</label>
                <input type="text" name="caption_fr" value="{{ old('caption_fr') }}">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Type</label>
                <select name="type">
                    <option value="photo">Photo</option>
                    <option value="video">Capture vidéo</option>
                </select>
            </div>
            <div class="form-group">
                <label>Ordre</label>
                <input type="number" name="order" value="{{ old('order', 0) }}">
            </div>
        </div>
        <div class="form-group">
            <label>Image * (max 8 Mo)</label>
            <input type="file" name="image" accept="image/*" required>
            @error('image')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div style="display:flex;gap:12px">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer</button>
            <a href="{{ route('admin.gallery.index') }}" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>
@endsection
