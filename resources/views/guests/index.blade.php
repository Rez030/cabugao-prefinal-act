@extends('layouts.app')

@section('content')

<div class="page-header">
    <div>
        <p class="eyebrow">Guests</p>
        <h1>Guests</h1>
    </div>
    <a class="button button-primary" href="{{ route('guests.create') }}">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Add Guest
    </a>
</div>

{{-- ── Summary ─────────────────────────────────────────────────── --}}
<div class="gt-summary">
    <div class="gt-chip">
        <span class="gt-chip-dot" style="background:var(--gold)"></span>
        <span class="gt-chip-num">{{ $guests->count() }}</span>
        <span class="gt-chip-lbl">Total Guests</span>
    </div>
</div>

{{-- ── Guest Cards Grid ────────────────────────────────────────── --}}
@if($guests->isEmpty())
    <div class="gt-empty">
        <div class="gt-empty-icon">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="opacity:.35"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <h3>No guests yet</h3>
        <p>Add your first guest to get started.</p>
        <a class="button button-primary" href="{{ route('guests.create') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Add Guest
        </a>
    </div>
@else
    <div class="gt-grid">
        @foreach($guests as $guest)
        <div class="gt-card">
            <div class="gt-card-top">
                <div class="gt-card-avatar">
                    {{ strtoupper(substr($guest->full_name ?? '?', 0, 1)) }}
                </div>
                <div class="gt-card-info">
                    <a href="{{ route('guests.show', $guest) }}" class="gt-card-name">{{ $guest->full_name }}</a>
                    <span class="gt-card-email">{{ $guest->email }}</span>
                </div>
            </div>

            <div class="gt-card-details">
                <div class="gt-card-detail">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    <span class="mono">{{ $guest->phone ?? '—' }}</span>
                </div>
            </div>

            <div class="gt-card-actions">
                <a href="{{ route('guests.show', $guest) }}" class="gt-action-btn">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    View
                </a>
                <a href="{{ route('guests.edit', $guest) }}" class="gt-action-btn">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    Edit
                </a>
                <form action="{{ route('guests.destroy', $guest) }}" method="POST" onsubmit="return confirm('Delete {{ $guest->full_name }}?')" style="display:inline-flex;margin-left:auto">
                    @csrf @method('DELETE')
                    <button type="submit" class="gt-action-btn gt-action-btn--danger">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
@endif

<style>
/* ── Summary Chips ── */
.gt-summary{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:24px}
.gt-chip{
    display:flex;align-items:center;gap:8px;padding:8px 16px;
    background:var(--surface);border:1px solid var(--border-soft);border-radius:100px;
}
.gt-chip-dot{width:8px;height:8px;border-radius:50%;flex-shrink:0}
.gt-chip-num{font-family:'Playfair Display',serif;font-size:1.0rem;color:var(--text-primary);font-weight:600}
.gt-chip-lbl{font-size:.72rem;text-transform:uppercase;letter-spacing:.12em;color:var(--text-muted);font-weight:500}

/* ── Empty State ── */
.gt-empty{
    text-align:center;padding:80px 24px;
    border:1px dashed var(--border-soft);border-radius:var(--radius-md);
    display:flex;flex-direction:column;align-items:center;gap:14px;
}
.gt-empty-icon{margin-bottom:8px}
.gt-empty h3{font-family:'Playfair Display',serif;font-size:1.4rem;color:var(--text-primary)}
.gt-empty p{color:var(--text-muted);font-size:.92rem}

/* ── Cards Grid ── */
.gt-grid{
    display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:18px;
}

/* ── Guest Card ── */
.gt-card{
    background:var(--surface);border:1px solid var(--border-soft);
    border-radius:var(--radius-md);overflow:hidden;
    display:flex;flex-direction:column;
    transition:all .25s ease;
}
.gt-card:hover{
    transform:translateY(-2px);box-shadow:0 12px 40px rgba(0,0,0,.35);border-color:var(--border);
}

/* Card top */
.gt-card-top{
    display:flex;align-items:center;gap:14px;padding:22px 22px 18px;
}

/* Avatar */
.gt-card-avatar{
    width:48px;height:48px;border-radius:50%;
    background:linear-gradient(135deg,var(--gold-dim),rgba(201,168,76,.18));
    border:1px solid var(--border);
    display:flex;align-items:center;justify-content:center;
    font-family:'Playfair Display',serif;font-size:1.1rem;font-weight:700;color:var(--gold);
    flex-shrink:0;
}

.gt-card-info{display:flex;flex-direction:column;gap:2px;min-width:0}
.gt-card-name{
    font-size:.95rem;font-weight:600;color:var(--text-primary);text-decoration:none;
    transition:color .2s;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;
}
.gt-card-name:hover{color:var(--gold)}
.gt-card-email{font-size:.78rem;color:var(--text-muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}

/* Details */
.gt-card-details{
    padding:0 22px 18px;display:flex;flex-direction:column;gap:10px;
    border-top:1px solid var(--border-soft);padding-top:16px;margin:0 22px;
    padding-left:0;padding-right:0;
}
.gt-card-detail{display:flex;align-items:center;gap:8px;font-size:.82rem;color:var(--text-muted)}
.gt-card-detail svg{opacity:.5;flex-shrink:0}

/* Actions */
.gt-card-actions{
    display:flex;align-items:center;gap:6px;padding:12px 16px;
    border-top:1px solid var(--border-soft);flex-wrap:wrap;
}
.gt-action-btn{
    display:inline-flex;align-items:center;gap:5px;font-size:.72rem;font-weight:500;
    padding:5px 10px;border-radius:var(--radius-sm);border:1px solid transparent;
    cursor:pointer;font-family:'Inter',sans-serif;text-decoration:none;
    color:var(--text-muted);background:transparent;transition:all .18s ease;
}
.gt-action-btn:hover{color:var(--gold-light);border-color:rgba(201,168,76,.25);background:var(--gold-dim)}
.gt-action-btn--danger{color:rgba(240,112,112,.7)}
.gt-action-btn--danger:hover{color:#F07070;background:rgba(192,57,43,.10);border-color:rgba(240,112,112,.3)}

@media(max-width:600px){
    .gt-grid{grid-template-columns:1fr}
}
</style>
@endsection