@extends('admin.layouts.app')
@section('title', 'Modifier la photo')

@section('content')
<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-edit" style="color:var(--secondary)"></i> Modifier la photo</span>
    </div>
    <form action="{{ route('admin.gallery.update', $gallery) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <img src="{{ Storage::url($gallery->image) }}" class="img-preview" style="max-width:200px;max-height:160px;margin-bottom:16px" alt="">
        <div class="form-row">
            <div class="form-group">
                <label>Légende (EN)</label>
                <input type="text" name="caption_en" value="{{ old('caption_en', $gallery->caption_en) }}">
            </div>
            <div class="form-group">
                <label>Légende (FR)</label>
                <input type="text" name="caption_fr" value="{{ old('caption_fr', $gallery->caption_fr) }}">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Type</label>
                <select name="type">
                    <option value="photo" {{ $gallery->type === 'photo' ? 'selected' : '' }}>Photo</option>
                    <option value="video" {{ $gallery->type === 'video' ? 'selected' : '' }}>Capture vidéo</option>
                </select>
            </div>
            <div class="form-group">
                <label>Ordre</label>
                <input type="number" name="order" value="{{ old('order', $gallery->order) }}">
            </div>
        </div>
        <div class="form-group">
            <label>Remplacer l'image (optionnel)</label>
            <input type="file" name="image" accept="image/*">
        </div>
        <div style="display:flex;gap:12px">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Mettre à jour</button>
            <a href="{{ route('admin.gallery.index') }}" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>
@endsection
