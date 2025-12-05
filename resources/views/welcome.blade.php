<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>RoomHub — Bienvenido</title>

  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Instrument Sans', 'ui-sans-serif', 'system-ui']
          }
        }
      }
    }
  </script>

  <style>
    .bg-aurora {
      background: radial-gradient(1200px 600px at 10% 10%, rgba(99, 102, 241, .25), transparent 60%),
        radial-gradient(900px 500px at 80% 20%, rgba(16, 185, 129, .25), transparent 55%),
        radial-gradient(1000px 500px at 30% 80%, rgba(236, 72, 153, .25), transparent 60%),
        #0b0b0f;
      animation: float 14s ease-in-out infinite alternate;
    }

    @keyframes float {
      0% {
        filter: hue-rotate(0deg) blur(0)
      }

      100% {
        filter: hue-rotate(25deg) blur(.4px)
      }
    }

    .glass {
      background: linear-gradient(180deg, rgba(255, 255, 255, .08), rgba(255, 255, 255, .03));
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, .12)
    }

    .ring-soft {
      box-shadow: 0 0 0 1px rgba(255, 255, 255, .08), 0 10px 30px rgba(0, 0, 0, .35)
    }
  </style>
</head>

<body class="min-h-screen text-white bg-aurora antialiased selection:bg-indigo-500/30 selection:text-white">

  <header class="container mx-auto px-6 py-5 flex items-center justify-between">
    <a href="/" class="flex items-center gap-3 group">
      <div class="h-9 w-9 rounded-xl bg-white/10 ring-soft grid place-items-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-300 group-hover:text-indigo-200 transition" viewBox="0 0 24 24" fill="currentColor">
          <path d="M12 2l9 6-9 6-9-6 9-6Zm0 8l9 6-9 6-9-6 9-6Z" />
        </svg>
      </div>
      <span class="text-lg font-semibold tracking-wide">RoomHub</span>
    </a>

    <nav class="flex items-center gap-2">
      @auth
      <a href="{{ route('admin.index') }}" class="hidden sm:inline-block px-4 py-2 rounded-lg bg-white/10 hover:bg-white/15 transition ring-soft text-sm">Admin</a>
      <a href="{{ url('/dashboard') }}" class="px-4 py-2 rounded-lg bg-indigo-500 hover:bg-indigo-600 transition text-sm font-medium">Dashboard</a>
      @else
      @if (Route::has('login'))
      <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg bg-white/10 hover:bg-white/15 transition ring-soft text-sm">Iniciar sesión</a>
      @endif
      @if (Route::has('register'))
      <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-indigo-500 hover:bg-indigo-600 transition text-sm font-medium">Crear cuenta</a>
      @endif
      @endauth
    </nav>
  </header>

  <main class="container mx-auto px-6 pt-8 pb-16">
    <section class="grid lg:grid-cols-2 gap-8 items-center">
      <div class="space-y-6">
        <span class="inline-flex items-center gap-2 text-xs uppercase tracking-widest text-indigo-200/80">
          <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
          Bienvenido
        </span>
        <h1 class="text-4xl sm:text-5xl font-semibold leading-tight">
          Tu plataforma para <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 via-fuchsia-400 to-emerald-400">rentar departamentos por mes</span> con estilo.
        </h1>
        <p class="text-white/70 text-lg max-w-xl">
          Administra dueños, clientes y propiedades desde un panel moderno. Carga fotos, controla disponibilidad y publica en minutos.
        </p>

        <div class="flex flex-col sm:flex-row gap-3 pt-2">
          @auth
          <a href="{{ route('admin.apartments.index') }}" class="px-5 py-3 rounded-xl bg-indigo-500 hover:bg-indigo-600 transition font-medium">Ir a Departamentos</a>
          <a href="{{ route('admin.index') }}" class="px-5 py-3 rounded-xl glass hover:bg-white/5 transition font-medium">Abrir Panel Admin</a>
          @else
          @if (Route::has('login'))
          <a href="{{ route('login') }}" class="px-5 py-3 rounded-xl bg-indigo-500 hover:bg-indigo-600 transition font-medium">Empezar ahora</a>
          @endif
          @if (Route::has('register'))
          <a href="{{ route('register') }}" class="px-5 py-3 rounded-xl glass hover:bg-white/5 transition font-medium">Crear cuenta gratis</a>
          @endif
          @endauth
        </div>

        <div class="flex flex-wrap gap-3 pt-4">
          <div class="glass ring-soft rounded-xl px-4 py-3">
            <div class="text-xs uppercase text-white/60">Publicación</div>
            <div class="font-semibold">Fotos múltiples y estado</div>
          </div>
          <div class="glass ring-soft rounded-xl px-4 py-3">
            <div class="text-xs uppercase text-white/60">Gestión</div>
            <div class="font-semibold">Dueños y clientes</div>
          </div>
          <div class="glass ring-soft rounded-xl px-4 py-3">
            <div class="text-xs uppercase text-white/60">Disponibilidad</div>
            <div class="font-semibold">Fechas y filtros</div>
          </div>
        </div>
      </div>

      {{-- Tarjeta preview con proporciones fijas para no deformar --}}
      <div class="relative">
        <div class="absolute -inset-x-6 -inset-y-6 blur-3xl opacity-40 bg-gradient-to-tr from-fuchsia-500 via-indigo-500 to-emerald-500 rounded-3xl"></div>
        <div class="relative glass ring-soft rounded-3xl p-6 sm:p-8">
          <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-white/90">Vista rápida</h3>
            <span class="text-xs px-2 py-1 rounded-md bg-emerald-500/20 text-emerald-200">Activo</span>
          </div>
          @php
          // Trae un departamento (puedes limitar por ID o el más reciente)
          $apartment = \App\Models\Apartment::with('owner')->latest()->first();
          @endphp

          @if ($apartment)
          <div class="grid grid-cols-3 gap-2 mb-4">
            {{-- Imagen principal --}}
            @php
            $photos = is_array($apartment->photos) ? $apartment->photos : (json_decode($apartment->photos, true) ?: []);
            @endphp

            <div class="col-span-3 rounded-xl overflow-hidden">
              @if(!empty($photos))
              <img class="w-full aspect-[16/9] object-cover"
                src="{{ asset('storage/' . $photos[0]) }}"
                alt="{{ $apartment->title }}">
              @else
              <div class="w-full aspect-[16/9] bg-white/10 grid place-items-center text-white/60">
                Sin imagen principal
              </div>
              @endif
            </div>

            {{-- Galería secundaria --}}
            @foreach(array_slice($photos, 1, 3) as $photo)
            <img class="rounded-lg w-full aspect-[4/3] object-cover"
              src="{{ asset('storage/' . $photo) }}"
              alt="{{ $apartment->title }}">
            @endforeach

            {{-- Si no hay más fotos, muestra relleno --}}
            @for ($i = count($photos); $i < 4; $i++)
              <div class="rounded-lg w-full aspect-[4/3] bg-white/10 grid place-items-center text-white/60">
              Sin foto
          </div>
          @endfor
        </div>

        <div class="space-y-2">
          <div class="flex items-center justify-between">
            <div class="font-medium">{{ $apartment->title }}</div>
            <div class="font-semibold text-emerald-300">
              ${{ number_format($apartment->monthly_rent, 2) }}
              <span class="text-xs text-white/60">/mes</span>
            </div>
          </div>
          <div class="text-sm text-white/70">
            Disponible desde:
            <span class="text-white">
              {{ \Carbon\Carbon::parse($apartment->available_from)->format('d/m/Y') }}
            </span>
          </div>
          <div class="text-sm text-white/70">
            Ubicación:
            <span class="text-white">{{ $apartment->address }}</span>
          </div>
          <div class="text-sm text-white/70">
            Propietario:
            <span class="text-white">{{ $apartment->owner->name ?? 'N/A' }}</span>
          </div>
        </div>
        @else
        <div class="text-center text-white/70 py-5">
          No hay departamentos registrados aún.
        </div>
        @endif

    </section>

    <!--<section class="mt-16 grid md:grid-cols-3 gap-6">
      <div class="glass ring-soft rounded-2xl p-6">
        <div class="h-10 w-10 rounded-xl bg-indigo-500/20 grid place-items-center mb-4">
          <svg class="h-5 w-5 text-indigo-300" viewBox="0 0 24 24" fill="currentColor">
            <path d="M4 4h16v16H4z" opacity=".35" />
            <path d="M7 7h10v2H7zm0 4h10v2H7zm0 4h6v2H7z" />
          </svg>
        </div>
        <h4 class="font-semibold mb-1">Publica sin fricción</h4>
        <p class="text-white/70 text-sm">Formulario con validaciones, fotos múltiples y estado del anuncio.</p>
      </div>
      <div class="glass ring-soft rounded-2xl p-6">
        <div class="h-10 w-10 rounded-xl bg-emerald-500/20 grid place-items-center mb-4">
          <svg class="h-5 w-5 text-emerald-300" viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 3l9 5-9 5-9-5 9-5z" opacity=".35" />
            <path d="M21 14l-9 5-9-5" />
          </svg>
        </div>
        <h4 class="font-semibold mb-1">Control total</h4>
        <p class="text-white/70 text-sm">Dueños, clientes, disponibilidad y filtros listos para producción.</p>
      </div>
      <div class="glass ring-soft rounded-2xl p-6">
        <div class="h-10 w-10 rounded-xl bg-fuchsia-500/20 grid place-items-center mb-4">
          <svg class="h-5 w-5 text-fuchsia-300" viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 2a7 7 0 017 7v4a7 7 0 11-14 0V9a7 7 0 017-7z" opacity=".35" />
            <path d="M11 6h2v7h-2zM11 15h2v2h-2z" />
          </svg>
        </div>
        <h4 class="font-semibold mb-1">Seguro y moderno</h4>
        <p class="text-white/70 text-sm">Panel protegido con auth, diseño responsive y rendimiento sólido.</p>
      </div>
    </section>-->
  </main>

  <footer class="container mx-auto px-6 py-8">
    <div class="text-xs text-white/50">
      © {{ date('Y') }} RoomHub · Hecho para administrar rentas mensuales con estilo.
    </div>
  </footer>
</body>

</html>