@extends('admin.layouts.app')
@section('title', 'Demandes de réservation')

@section('content')
{{-- Filtres --}}
<div class="card" style="padding:16px 24px;margin-bottom:20px">
    <form method="GET" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap">
        <div class="form-group" style="margin:0;flex:1;min-width:200px">
            <label style="font-size:.8rem">Rechercher</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nom ou email…" style="margin-top:4px">
        </div>
        <div class="form-group" style="margin:0;min-width:160px">
            <label style="font-size:.8rem">Statut</label>
            <select name="status" style="margin-top:4px">
                <option value="">Tous</option>
                <option value="pending"   {{ request('status')==='pending'   ? 'selected':'' }}>En attente</option>
                <option value="confirmed" {{ request('status')==='confirmed' ? 'selected':'' }}>Confirmée</option>
                <option value="cancelled" {{ request('status')==='cancelled' ? 'selected':'' }}>Annulée</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary btn-sm" style="margin-bottom:1px"><i class="fas fa-search"></i> Filtrer</button>
        @if(request()->hasAny(['search','status']))
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary btn-sm" style="margin-bottom:1px"><i class="fas fa-times"></i> Réinitialiser</a>
        @endif
    </form>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-calendar-check" style="color:var(--secondary)"></i> Demandes ({{ $bookings->total() }})</span>
    </div>
    @if($bookings->isEmpty())
    <p style="text-align:center;padding:40px;color:var(--text-light)"><i class="fas fa-inbox" style="font-size:2rem;display:block;margin-bottom:10px"></i>Aucune demande trouvée.</p>
    @else
    <div class="table-responsive">
        <table>
            <thead><tr><th>Demandeur</th><th>Téléphone</th><th>Type d'événement</th><th>Date</th><th>Statut</th><th>Actions</th></tr></thead>
            <tbody>
            @foreach($bookings as $booking)
            <tr>
                <td>
                    <strong>{{ $booking->name }}</strong><br>
                    <a href="mailto:{{ $booking->email }}" style="color:var(--primary);font-size:.82rem">{{ $booking->email }}</a>
                </td>
                <td style="font-size:.88rem">{{ $booking->phone ?: '—' }}</td>
                <td>
                    <span style="font-size:.88rem;background:#f0e8e0;padding:3px 10px;border-radius:20px">
                        {{ ucfirst(str_replace('-',' ', $booking->event_type)) }}
                    </span>
                </td>
                <td style="font-size:.82rem;color:var(--text-light);white-space:nowrap">{{ $booking->created_at->format('d/m/Y H:i') }}</td>
                <td>
                    <form action="{{ route('admin.bookings.status', $booking) }}" method="POST" style="display:inline">
                        @csrf @method('PATCH')
                        <select name="status" onchange="this.form.submit()" style="border:1px solid #ddd;border-radius:6px;padding:4px 8px;font-size:.8rem;cursor:pointer;background:#fff">
                            <option value="pending"   {{ $booking->status==='pending'   ? 'selected':'' }}>⏳ En attente</option>
                            <option value="confirmed" {{ $booking->status==='confirmed' ? 'selected':'' }}>✅ Confirmée</option>
                            <option value="cancelled" {{ $booking->status==='cancelled' ? 'selected':'' }}>❌ Annulée</option>
                        </select>
                    </form>
                </td>
                <td>
                    <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></a>
                    <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST" style="display:inline" onsubmit="return confirm('Supprimer définitivement cette demande ?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div style="padding:16px 0 4px">
        {{ $bookings->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
