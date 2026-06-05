@extends('layouts.main')
@section('content')
<div class="content-card">

    <h2 class="section-title" style="margin-bottom:32px">Resumen</h2>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:40px">

        <!-- Habilidades -->
        <div>
            <h3 style="font-family:'Syne',sans-serif;font-size:1.1rem;font-weight:700;color:var(--text-primary);margin-bottom:20px;display:flex;align-items:center;gap:8px">
                <span style="width:28px;height:28px;background:rgba(56,189,248,0.1);border:1px solid rgba(56,189,248,0.2);border-radius:6px;display:inline-flex;align-items:center;justify-content:center;font-size:0.75rem;color:var(--accent)"><i class="fa-solid fa-code"></i></span>
                Habilidades
            </h3>
            @forelse($skills as $skill)
            <div style="margin-bottom:16px">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px">
                    <span style="color:var(--text-primary);font-weight:500;font-size:0.88rem">{{ $skill->name }}</span>
                    <span style="color:var(--accent);font-size:0.78rem;font-weight:600">{{ $skill->percentage }}%</span>
                </div>
                <div class="progress-track">
                    <div class="progress-fill" style="width:{{ $skill->percentage }}%"></div>
                </div>
            </div>
            @empty
            <p style="color:var(--text-muted);font-size:0.88rem">No hay habilidades registradas aún.</p>
            @endforelse
        </div>

        <!-- Experiencia -->
        <div>
            <h3 style="font-family:'Syne',sans-serif;font-size:1.1rem;font-weight:700;color:var(--text-primary);margin-bottom:20px;display:flex;align-items:center;gap:8px">
                <span style="width:28px;height:28px;background:rgba(129,140,248,0.1);border:1px solid rgba(129,140,248,0.2);border-radius:6px;display:inline-flex;align-items:center;justify-content:center;font-size:0.75rem;color:var(--accent2)"><i class="fa-solid fa-briefcase"></i></span>
                Experiencia
            </h3>
            @forelse($experiences as $exp)
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <h4 style="color:var(--text-primary);font-weight:600;font-size:0.92rem;margin:0 0 3px">{{ $exp->position }}</h4>
                <p style="color:var(--accent);font-size:0.82rem;font-weight:600;margin:0 0 3px">{{ $exp->company }}</p>
                <p style="color:var(--text-muted);font-size:0.75rem;margin:0 0 6px">
                    {{ $exp->start_date ? \Carbon\Carbon::parse($exp->start_date)->format('M Y') : '' }}
                    —
                    {{ $exp->end_date ? \Carbon\Carbon::parse($exp->end_date)->format('M Y') : 'Actualidad' }}
                </p>
                @if($exp->description)
                <p style="color:var(--text-secondary);font-size:0.83rem;line-height:1.65;margin:0">{{ $exp->description }}</p>
                @endif
            </div>
            @empty
            <p style="color:var(--text-muted);font-size:0.88rem">No hay experiencias registradas aún.</p>
            @endforelse
        </div>

    </div>

</div>
@endsection
