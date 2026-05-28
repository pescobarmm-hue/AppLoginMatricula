@extends('layouts.app')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">

        {{-- Brand --}}
        <div class="auth-brand">
            <div class="auth-brand-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="white" width="20" height="20">
                    <path d="M13 2L3 14h9l-1 8 10-12h-9z"/>
                </svg>
            </div>
            <span class="auth-brand-name">{{ config('app.name', 'Laravel') }}</span>
        </div>

        <h2 class="auth-title">Bienvenido de nuevo</h2>
        <p class="auth-subtitle">Ingresa tus credenciales para continuar</p>

        {{-- Botón Google --}}
        <a href="{{ route('auth.google') }}" class="btn-google">
            <svg class="google-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z" fill="#FBBC05"/>
                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
            </svg>
            Continuar con Google
        </a>

        <div class="auth-divider">
            <span>o inicia sesión con email</span>
        </div>

        {{-- Formulario --}}
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="auth-field">
                <label for="email" class="auth-label">{{ __('Correo electrónico') }}</label>
                <input
                    id="email"
                    type="email"
                    class="auth-input @error('email') is-invalid @enderror"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="tu@email.com"
                    required
                    autocomplete="email"
                    autofocus
                >
                @error('email')
                    <span class="auth-error" role="alert">{{ $message }}</span>
                @enderror
            </div>

            <div class="auth-field">
                <label for="password" class="auth-label">{{ __('Contraseña') }}</label>
                <input
                    id="password"
                    type="password"
                    class="auth-input @error('password') is-invalid @enderror"
                    name="password"
                    placeholder="••••••••"
                    required
                    autocomplete="current-password"
                >
                @error('password')
                    <span class="auth-error" role="alert">{{ $message }}</span>
                @enderror
            </div>

            <div class="auth-row-bottom">
                <label class="auth-remember">
                    <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    {{ __('Recordarme') }}
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="auth-forgot">
                        {{ __('¿Olvidaste tu contraseña?') }}
                    </a>
                @endif
            </div>

            <button type="submit" class="btn-submit">
                {{ __('Iniciar sesión') }}
            </button>
        </form>

        @if (Route::has('register'))
            <div class="auth-footer">
                ¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate gratis</a>
            </div>
        @endif

    </div>
</div>
@endsection