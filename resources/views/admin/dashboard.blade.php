@extends('admin.layouts.app')
@section('title', 'Tableau de bord')

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background:#fff3e0"><i class="fas fa-music" style="color:#ff6f00"></i></div>
        <div class="stat-num">{{ $stats['music'] }}</div>
        <div class="stat-label">Titres musicaux</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#e8f5e9"><i class="fas fa-images" style="color:#2e7d32"></i></div>
        <div class="stat-num">{{ $stats['gallery'] }}</div>
        <div class="stat-label">Photos galerie</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fce4ec"><i class="fas fa-trophy" style="color:#c62828"></i></div>
        <div class="stat-num">{{ $stats['achievements'] }}</div>
        <div class="stat-label">Réalisations</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#e3f2fd"><i class="fas fa-calendar-check" style="color:#1565c0"></i></div>
        <div class="stat-num">{{ $stats['bookings'] }}</div>
        <div class="stat-label">Demandes totales</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fff8e1"><i class="fas fa-clock" style="color:#f57f17"></i></div>
        <div class="stat-num">{{ $stats['pending'] }}</div>
        <div class="stat-label">En attente</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#e8f5e9"><i class="fas fa-check-circle" style="color:#2e7d32"></i></div>
        <div class="stat-num">{{ $stats['confirmed'] }}</div>
        <div class="stat-label">Confirmées</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:24px">
    {{-- Dernières réservations --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-calendar-alt" style="color:var(--secondary)"></i> Dernières demandes de réservation</span>
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-outline-primary">Tout voir</a>
        </div>
        @if($recentBookings->isEmpty())
        <p style="color:var(--text-light);text-align:center;padding:20px">Aucune demande pour le moment.</p>
        @else
        <div class="table-responsive">
            <table>
                <thead><tr>
                    <th>Nom</th><th>Événement</th><th>Date</th><th>Statut</th><th></th>
                </tr></thead>
                <tbody>
                @foreach($recentBookings as $b)
                <tr>
                    <td><strong>{{ $b->name }}</strong><br><small style="color:var(--text-light)">{{ $b->email }}</small></td>
                    <td>{{ ucfirst(str_replace('-',' ',$b->event_type)) }}</td>
                    <td style="font-size:.82rem;color:var(--text-light)">{{ $b->created_at->format('d/m/Y') }}</td>
                    <td><span class="badge badge-{{ $b->status }}">{{ ucfirst($b->status) }}</span></td>
                    <td><a href="{{ route('admin.bookings.show',$b) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></a></td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>

    {{-- Raccourcis --}}
    <div>
        <div class="card">
            <div class="card-header"><span class="card-title"><i class="fas fa-bolt" style="color:var(--secondary)"></i> Actions rapides</span></div>
            <div style="display:flex;flex-direction:column;gap:10px">
                <a href="{{ route('admin.music.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Ajouter un titre</a>
                <a href="{{ route('admin.gallery.create') }}" class="btn btn-secondary"><i class="fas fa-image"></i> Ajouter une photo</a>
                <a href="{{ route('admin.biography.edit') }}" class="btn btn-warning"><i class="fas fa-edit"></i> Modifier la biographie</a>
                <a href="{{ route('admin.settings.edit') }}" class="btn" style="background:#6f42c1;color:#fff"><i class="fas fa-cog"></i> Paramètres</a>
            </div>
        </div>
    </div>
</div>
@endsection
