@extends('admin.layouts.app')
@section('title', 'Musique')

@section('content')
<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-music" style="color:var(--secondary)"></i> Titres musicaux</span>
        <a href="{{ route('admin.music.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Ajouter</a>
    </div>
    @if($music->isEmpty())
    <p style="text-align:center;padding:30px;color:var(--text-light)">Aucun titre musical. <a href="{{ route('admin.music.create') }}">Ajouter le premier</a></p>
    @else
    <div class="table-responsive">
        <table>
            <thead><tr><th>Couverture</th><th>Titre EN / FR</th><th>Année</th><th>Liens</th><th>Vedette</th><th>Actions</th></tr></thead>
            <tbody>
            @foreach($music as $track)
            <tr>
                <td>
                    @if($track->cover_image)
                    <img src="{{ Storage::url($track->cover_image) }}" style="width:50px;height:50px;object-fit:cover;border-radius:6px">
                    @else
                    <div style="width:50px;height:50px;background:#e0d0c0;border-radius:6px;display:flex;align-items:center;justify-content:center;color:var(--primary)"><i class="fas fa-music"></i></div>
                    @endif
                </td>
                <td>
                    <strong>{{ $track->title_en }}</strong><br>
                    <small style="color:var(--text-light)">{{ $track->title_fr }}</small>
                </td>
                <td>{{ $track->year ?? '—' }}</td>
                <td>
                    @if($track->youtube_url)<a href="{{ $track->youtube_url }}" target="_blank" style="color:#FF0000"><i class="fab fa-youtube"></i></a>&nbsp;@endif
                    @if($track->spotify_url)<a href="{{ $track->spotify_url }}" target="_blank" style="color:#1DB954"><i class="fab fa-spotify"></i></a>&nbsp;@endif
                    @if($track->apple_music_url)<a href="{{ $track->apple_music_url }}" target="_blank" style="color:#FC3C44"><i class="fab fa-apple"></i></a>@endif
                </td>
                <td>
                    @if($track->is_featured)<span class="badge" style="background:#fff3cd;color:#856404"><i class="fas fa-star"></i> Oui</span>
                    @else<span style="color:var(--text-light);font-size:.8rem">Non</span>@endif
                </td>
                <td>
                    <a href="{{ route('admin.music.edit', $track) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                    <form action="{{ route('admin.music.destroy', $track) }}" method="POST" style="display:inline" onsubmit="return confirm('Supprimer ce titre ?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection
