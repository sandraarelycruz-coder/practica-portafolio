@extends('layouts.main')
@section('content')
<div class="content-card">

    <h2 class="section-title" style="margin-bottom:32px">Proyectos</h2>

    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:20px">
        @forelse($projects as $project)
        <div class="project-card">
            @if($project->image)
            <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="project-card-img">
            @else
            <div class="project-card-placeholder">🖼️</div>
            @endif
            <div class="project-card-body">
                <h3 style="color:var(--text-primary);font-weight:600;font-size:1rem;margin:0 0 8px">{{ $project->title }}</h3>
                @if($project->description)
                <p style="color:var(--text-secondary);font-size:0.83rem;line-height:1.65;margin:0 0 10px">{{ Str::limit($project->description, 120) }}</p>
                @endif
                @if($project->technologies)
                <div style="margin-bottom:12px">
                    @foreach(explode(',', $project->technologies) as $tech)
                    <span class="tech-badge">{{ trim($tech) }}</span>
                    @endforeach
                </div>
                @endif
                <div style="display:flex;gap:14px">
                    @if($project->github_url)
                    <a href="{{ $project->github_url }}" target="_blank" class="project-link">
                        <i class="fa-brands fa-github"></i> GitHub
                    </a>
                    @endif
                    @if($project->demo_url)
                    <a href="{{ $project->demo_url }}" target="_blank" class="project-link">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i> Demo
                    </a>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div style="grid-column:1/-1;text-align:center;padding:60px 0">
            <p style="font-size:3rem;margin-bottom:12px">📂</p>
            <p style="color:var(--text-muted)">No hay proyectos registrados aún.</p>
        </div>
        @endforelse
    </div>

</div>
@endsection
