@extends('admin.layouts.app')
@section('title', 'Réseaux Sociaux')

@section('content')
<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-share-alt" style="color:var(--secondary)"></i> Réseaux sociaux & liens musicaux</span>
        <a href="{{ route('admin.social-links.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Ajouter</a>
    </div>
    @if($links->isEmpty())
    <p style="text-align:center;padding:30px;color:var(--text-light)">Aucun réseau configuré. <a href="{{ route('admin.social-links.create') }}">Ajouter le premier</a></p>
    @else
    <div class="table-responsive">
        <table>
            <thead><tr><th>Plateforme</th><th>Libellé</th><th>URL principale</th><th>Sous-liens</th><th>Ordre</th><th>Actions</th></tr></thead>
            <tbody>
            @foreach($links as $link)
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:10px">
                        <div style="width:36px;height:36px;border-radius:8px;background:#f0e8e0;display:flex;align-items:center;justify-content:center;font-size:1.1rem">
                            <i class="{{ $link->icon }}" style="color:
                                @if($link->platform==='youtube') #FF0000
                                @elseif($link->platform==='spotify') #1DB954
                                @elseif($link->platform==='facebook') #1877F2
                                @elseif($link->platform==='instagram') #E4405F
                                @elseif($link->platform==='tiktok') #000
                                @else var(--primary)
                                @endif
                            "></i>
                        </div>
                        <span style="font-weight:600;text-transform:capitalize">{{ $link->platform }}</span>
                    </div>
                </td>
                <td>
                    {{ $link->label_en }}<br>
                    <small style="color:var(--text-light)">{{ $link->label_fr }}</small>
                </td>
                <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                    <a href="{{ $link->url }}" target="_blank" style="color:var(--primary);font-size:.82rem">{{ $link->url }}</a>
                </td>
                <td>
                    <span class="badge" style="background:#e8f0fe;color:#1a56db">{{ $link->items->count() }} lien(s)</span>
                </td>
                <td>{{ $link->order }}</td>
                <td>
                    <a href="{{ route('admin.social-links.edit', $link) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                    <form action="{{ route('admin.social-links.destroy', $link) }}" method="POST" style="display:inline" onsubmit="return confirm('Supprimer ce réseau et tous ses liens ?')">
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
