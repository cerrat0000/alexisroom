<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>RoomHub — Registro</title>

  <!-- Tailwind por CDN -->
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Instrument Sans','ui-sans-serif','system-ui']
          }
        }
      }
    }
  </script>

  <style>
    .bg-aurora {
      background: radial-gradient(1200px 600px at 10% 10%, rgba(99,102,241,.25), transparent 60%),
                  radial-gradient(900px 500px at 80% 20%, rgba(16,185,129,.25), transparent 55%),
                  radial-gradient(1000px 500px at 30% 80%, rgba(236,72,153,.25), transparent 60%),
                  #0b0b0f;
      animation: float 14s ease-in-out infinite alternate;
    }
    @keyframes float {
      0% { filter:hue-rotate(0) blur(0) }
      100% { filter:hue-rotate(25deg) blur(.4px) }
    }
    .glass {
      background: linear-gradient(180deg,rgba(255,255,255,.08),rgba(255,255,255,.03));
      backdrop-filter: blur(12px);
      border: 1px solid rgba(255,255,255,.12);
    }
    .ring-soft {
      box-shadow: 0 0 0 1px rgba(255,255,255,.08), 0 10px 30px rgba(0,0,0,.35);
    }
  </style>
</head>
<body class="min-h-screen bg-aurora text-white antialiased">

  <div class="min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-md glass ring-soft rounded-3xl p-6 sm:p-8">
      <h1 class="text-2xl font-semibold mb-1">Crea tu cuenta</h1>
      <p class="text-white/70 text-sm mb-6">
        Regístrate para administrar departamentos, dueños y clientes en RoomHub.
      </p>

      <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Nombre -->
        <div>
          <label for="name" class="text-sm text-white/80">Nombre completo</label>
          <input
            id="name"
            type="text"
            name="name"
            value="{{ old('name') }}"
            required
            autofocus
            autocomplete="name"
            placeholder="Ej. Ana Pérez"
            class="w-full rounded-xl bg-white/10 border border-white/10 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400/30 text-white placeholder-white/60 px-4 py-2 outline-none mt-1"
          />
          @error('name')
            <p class="mt-2 text-sm text-rose-300">{{ $message }}</p>
          @enderror
        </div>

        <!-- Email -->
        <div>
          <label for="email" class="text-sm text-white/80">Email</label>
          <input
            id="email"
            type="email"
            name="email"
            value="{{ old('email') }}"
            required
            autocomplete="username"
            placeholder="tu@correo.com"
            class="w-full rounded-xl bg-white/10 border border-white/10 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400/30 text-white placeholder-white/60 px-4 py-2 outline-none mt-1"
          />
          @error('email')
            <p class="mt-2 text-sm text-rose-300">{{ $message }}</p>
          @enderror
        </div>

        <!-- Contraseña -->
        <div>
          <label for="password" class="text-sm text-white/80">Contraseña</label>
          <input
            id="password"
            type="password"
            name="password"
            required
            autocomplete="new-password"
            placeholder="••••••••"
            class="w-full rounded-xl bg-white/10 border border-white/10 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400/30 text-white placeholder-white/60 px-4 py-2 outline-none mt-1"
          />
          @error('password')
            <p class="mt-2 text-sm text-rose-300">{{ $message }}</p>
          @enderror
        </div>

        <!-- Confirmar contraseña -->
        <div>
          <label for="password_confirmation" class="text-sm text-white/80">Confirmar contraseña</label>
          <input
            id="password_confirmation"
            type="password"
            name="password_confirmation"
            required
            autocomplete="new-password"
            placeholder="••••••••"
            class="w-full rounded-xl bg-white/10 border border-white/10 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400/30 text-white placeholder-white/60 px-4 py-2 outline-none mt-1"
          />
          @error('password_confirmation')
            <p class="mt-2 text-sm text-rose-300">{{ $message }}</p>
          @enderror
        </div>

        <!-- Botón -->
        <button
          type="submit"
          class="w-full inline-flex justify-center items-center px-5 py-2.5 rounded-xl bg-indigo-500 hover:bg-indigo-600 font-medium transition">
          Registrarse
        </button>
      </form>

      <!-- Divider -->
      <div class="flex items-center gap-3 my-6">
        <div class="h-px flex-1 bg-white/10"></div>
        <span class="text-xs text-white/50">o</span>
        <div class="h-px flex-1 bg-white/10"></div>
      </div>

      <!-- Link login -->
      <p class="text-sm text-white/70 text-center">
        ¿Ya tienes cuenta?
        <a href="{{ route('login') }}" class="text-indigo-300 hover:text-indigo-200 transition">Iniciar sesión</a>
      </p>
    </div>
  </div>

</body>
</html>
