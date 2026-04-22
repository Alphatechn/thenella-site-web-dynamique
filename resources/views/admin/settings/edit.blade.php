@extends('admin.layouts.app')
@section('title', 'Paramètres du site')

@section('content')
<form action="{{ route('admin.settings.update') }}" method="POST">
    @csrf @method('PUT')

    {{-- Contact --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-address-book" style="color:var(--secondary)"></i> Informations de contact</span>
        </div>
        <div class="form-row three">
            <div class="form-group">
                <label>Email de contact</label>
                <input type="email" name="contact_email" value="{{ old('contact_email', $settings['contact_email']) }}" placeholder="contact@thenellaministries.com">
                @error('contact_email')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Téléphone</label>
                <input type="text" name="contact_phone" value="{{ old('contact_phone', $settings['contact_phone']) }}" placeholder="+237 XXX XXX XXX">
            </div>
            <div class="form-group">
                <label>Ville / Pays</label>
                <input type="text" name="contact_city" value="{{ old('contact_city', $settings['contact_city']) }}" placeholder="Douala, Cameroun">
            </div>
        </div>
    </div>

    {{-- Réseaux sociaux globaux --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-share-alt" style="color:var(--secondary)"></i> URLs des réseaux sociaux (footer)</span>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label><i class="fab fa-facebook" style="color:#1877F2"></i> Facebook</label>
                <input type="url" name="facebook_url" value="{{ old('facebook_url', $settings['facebook_url']) }}" placeholder="https://facebook.com/...">
                @error('facebook_url')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label><i class="fab fa-instagram" style="color:#E4405F"></i> Instagram</label>
                <input type="url" name="instagram_url" value="{{ old('instagram_url', $settings['instagram_url']) }}" placeholder="https://instagram.com/...">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label><i class="fab fa-youtube" style="color:#FF0000"></i> YouTube</label>
                <input type="url" name="youtube_url" value="{{ old('youtube_url', $settings['youtube_url']) }}" placeholder="https://youtube.com/...">
            </div>
            <div class="form-group">
                <label><i class="fab fa-tiktok"></i> TikTok</label>
                <input type="url" name="tiktok_url" value="{{ old('tiktok_url', $settings['tiktok_url']) }}" placeholder="https://tiktok.com/...">
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-align-left" style="color:var(--secondary)"></i> Texte du pied de page</span>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Texte footer (EN)</label>
                <input type="text" name="footer_text_en" value="{{ old('footer_text_en', $settings['footer_text_en']) }}">
            </div>
            <div class="form-group">
                <label>Texte footer (FR)</label>
                <input type="text" name="footer_text_fr" value="{{ old('footer_text_fr', $settings['footer_text_fr']) }}">
            </div>
        </div>
    </div>

    {{-- SEO --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-search" style="color:var(--secondary)"></i> SEO (référencement)</span>
        </div>
        <div class="form-group">
            <label>Titre de la page (meta title) <small style="color:var(--text-light)">— max 70 caractères</small></label>
            <input type="text" name="meta_title" value="{{ old('meta_title', $settings['meta_title']) }}" maxlength="70" placeholder="THENELLA – Gospel Artist from Cameroon">
            @error('meta_title')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label>Description (meta description) <small style="color:var(--text-light)">— max 160 caractères</small></label>
            <textarea name="meta_description" rows="3" maxlength="160" placeholder="Official website of THENELLA…">{{ old('meta_description', $settings['meta_description']) }}</textarea>
            @error('meta_description')<div class="error">{{ $message }}</div>@enderror
        </div>
    </div>

    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer les paramètres</button>
</form>
@endsection
