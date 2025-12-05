<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    
    
        @include('layouts.navigation') {{-- barra superior --}}

        <!-- Page Heading -->
        @isset($header)
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

<x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Panel de Control — Departamentos') }}
        </h2>
    </x-slot>

    {{-- Estilos del dashboard (aurora + glass) --}}
    <style>
        .bg-aurora {
            background: radial-gradient(1200px 600px at 10% 10%, rgba(99,102,241,.25), transparent 60%),
                        radial-gradient(900px 500px at 80% 20%, rgba(16,185,129,.25), transparent 55%),
                        radial-gradient(1000px 500px at 30% 80%, rgba(236,72,153,.25), transparent 60%),
                        #0b0b0f;
            animation: float 14s ease-in-out infinite alternate;
        }
        @keyframes float { 0% { filter: hue-rotate(0deg) } 100% { filter: hue-rotate(25deg) } }
        .glass {
            background: linear-gradient(180deg, rgba(255,255,255,.06), rgba(255,255,255,.02));
            border: 1px solid rgba(255,255,255,.12);
            backdrop-filter: blur(12px);
        }
        .btn-primary {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: #fff; padding: .6rem 1.2rem; border-radius: .75rem; font-weight: 500; transition: .2s;
        }
        .btn-primary:hover { background: linear-gradient(135deg, #7c3aed, #4f46e5); }
    </style>

    <div class="min-h-screen bg-aurora py-10">
        <!-- HERO NEÓN -->
<section class="min-h-[70vh] flex items-center justify-center text-center text-white">
  <div>
    <h1 class="neon-title">BIENVENIDO</h1>
    
  </div>
</section>

<style>
  /* Título neón grande y centrado */
  .neon-title{
    font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", "Apple Color Emoji","Segoe UI Emoji","Segoe UI Symbol";
    font-weight: 900;
    letter-spacing: .06em;
    font-size: clamp(3rem, 8vw, 8rem);
    line-height: 1;
    /* color base tenue para que el brillo haga el trabajo */
    color: #e0e7ff; /* indigo-100 */
    text-transform: uppercase;
    text-shadow:
      0 0 6px rgba(255,255,255,.35),
      0 0 12px rgba(129,140,248,.55),   /* indigo glow */
      0 0 26px rgba(99,102,241,.6),
      0 0 48px rgba(99,102,241,.35);
    animation: neonPulse 2.8s ease-in-out infinite, neonFlicker 12s linear infinite;
  }

  /* Pulso suave del brillo */
  @keyframes neonPulse{
    0%{
      text-shadow:
        0 0 4px rgba(255,255,255,.25),
        0 0 10px rgba(129,140,248,.45),
        0 0 20px rgba(99,102,241,.45),
        0 0 36px rgba(99,102,241,.25);
      filter: saturate(1);
    }
    50%{
      text-shadow:
        0 0 8px rgba(255,255,255,.5),
        0 0 20px rgba(129,140,248,.8),
        0 0 44px rgba(99,102,241,.85),
        0 0 80px rgba(99,102,241,.55);
      filter: saturate(1.15);
    }
    100%{
      text-shadow:
        0 0 4px rgba(255,255,255,.25),
        0 0 10px rgba(129,140,248,.45),
        0 0 20px rgba(99,102,241,.45),
        0 0 36px rgba(99,102,241,.25);
      filter: saturate(1);
    }
  }

  /* Flicker ligero y esporádico (sin molestar) */
  @keyframes neonFlicker{
    0%, 9%, 11%, 100% { opacity: 1 }
    10%   { opacity: .92 }
    22%   { opacity: .98 }
    23%   { opacity: .85 }
    24%   { opacity: 1 }
    57%   { opacity: 1 }
    58%   { opacity: .88 }
    59%   { opacity: 1 }
    83%   { opacity: .96 }
  }
</style>

    </div>
        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>
    
    
</body>
</html>
