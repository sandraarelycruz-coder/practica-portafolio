@extends('layouts.main')
@section('content')
<div class="content-card">

    <h2 class="section-title" style="margin-bottom:32px">Contacto</h2>

    @if(session('success'))
    <div class="alert-success">
        ✅ {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="alert-error">
        <ul style="list-style:disc;padding-left:18px;margin:0">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('contact.store') }}" method="POST">
        @csrf
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
            <div>
                <label class="form-label">Nombre</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="form-input" placeholder="Tu nombre">
            </div>
            <div>
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="form-input" placeholder="tu@email.com">
            </div>
        </div>
        <div style="margin-bottom:16px">
            <label class="form-label">Asunto</label>
            <input type="text" name="subject" value="{{ old('subject') }}" required class="form-input" placeholder="Asunto del mensaje">
        </div>
        <div style="margin-bottom:24px">
            <label class="form-label">Mensaje</label>
            <textarea name="message" rows="6" required class="form-input" placeholder="Escribe tu mensaje aquí..." style="resize:none">{{ old('message') }}</textarea>
        </div>
        <button type="submit" class="submit-btn">
            <i class="fa-solid fa-paper-plane"></i> Enviar mensaje
        </button>
    </form>

</div>
@endsection
