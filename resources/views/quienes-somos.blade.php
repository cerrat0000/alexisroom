<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Quiénes Somos | RoomHub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* Fondo aurora */
    body{
      background:
        radial-gradient(1200px 600px at 10% 10%, rgba(99,102,241,.22), transparent 60%),
        radial-gradient(900px 500px at 85% 15%, rgba(16,185,129,.22), transparent 55%),
        radial-gradient(1000px 500px at 30% 85%, rgba(236,72,153,.22), transparent 60%),
        #0b0b0f;
      color:#fff;
      min-height:100vh;
    }
    .glass{
      background: linear-gradient(180deg, rgba(255,255,255,.08), rgba(255,255,255,.03));
      border: 1px solid rgba(255,255,255,.16);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-radius: 1rem;
      box-shadow: 0 10px 25px rgba(0,0,0,.35);
    }
    .title{
      font-weight: 800;
      color:#e0e7ff;
      text-shadow:0 0 10px rgba(99,102,241,.6);
    }
    .card-dev{
      background: rgba(255,255,255,.06);
      border:1px solid rgba(255,255,255,.15);
      border-radius:1rem;
      backdrop-filter:blur(8px);
      transition:transform .3s ease, box-shadow .3s ease;
    }
    .card-dev:hover{
      transform:translateY(-6px);
      box-shadow:0 10px 25px rgba(99,102,241,.4);
    }
    .dev-img{
      width:100px; height:100px; object-fit:cover;
      border-radius:50%; border:3px solid rgba(99,102,241,.5);
    }
    a.back{
      display:inline-block;
      background: linear-gradient(135deg,#6366f1,#8b5cf6);
      color:#fff; padding:.6rem 1.2rem;
      border-radius:.75rem; font-weight:500;
      text-decoration:none; transition:.3s;
    }
    a.back:hover{ background:linear-gradient(135deg,#7c3aed,#4f46e5); }
  </style>
</head>
<body class="d-flex flex-column justify-content-center align-items-center text-center py-5">

  <div class="container">
    <div class="glass p-5">
      <h1 class="title mb-3">Quiénes Somos</h1>
      <p class="text-white-50 mb-5">
        Somos el equipo detrás de <strong>RoomHub</strong>, una plataforma creada para simplificar
        la gestión de departamentos, dueños y clientes mediante tecnología moderna y diseño elegante.
      </p>

      <div class="row g-4 justify-content-center">
        {{-- Ejemplo de programadores --}}
        <div class="col-12 col-md-4">
          <div class="card-dev p-4 h-100">
            <img src="https://scontent.ftgz3-1.fna.fbcdn.net/v/t39.30808-6/485352658_1056616539838682_3111478714917387969_n.jpg?_nc_cat=108&ccb=1-7&_nc_sid=a5f93a&_nc_ohc=UGduxr1XVtAQ7kNvwF7mmrC&_nc_oc=Adk7OCUUo0L8Hpl-S1sLH9wtIh2o65-V1p_OlU3K-ZU9JVt_ZMAUzuokrLoeSgG8dwFoOHQzfEDFPV8Epnk7QE-5&_nc_zt=23&_nc_ht=scontent.ftgz3-1.fna&_nc_gid=yjL5xgDyCzHQQYNA38MoWg&oh=00_Afd3Fy94dFqHq6EEvYgMYvS_-0L8SbCTmU46aut_p3NgBQ&oe=68F7B828" alt="Desarrollador" class="dev-img mb-3">
            <h5 class="mb-1">Juan Pérez</h5>
            <p class="text-white-50 mb-1">Desarrollador Backend</p>
            <small class="text-white-50">Encargado de la lógica en Laravel y base de datos.</small>
          </div>
        </div>
        <div class="col-12 col-md-4">
          <div class="card-dev p-4 h-100">
            <img src="https://scontent.ftgz3-1.fna.fbcdn.net/v/t39.30808-6/484684957_1054077386759264_136548571626359471_n.jpg?_nc_cat=108&ccb=1-7&_nc_sid=a5f93a&_nc_ohc=sJdF8iEMf1sQ7kNvwHxJSY_&_nc_oc=AdnxdXa_AcmZWlsJK1zmittPT0CrCS29wZ5YOktzNTryW9mxV8_C-uknAh9HaBDsfVe-UjXGduI-dlKYVlK3rurz&_nc_zt=23&_nc_ht=scontent.ftgz3-1.fna&_nc_gid=78V5s7vpexoxaknq6NTZqg&oh=00_Afc0NRilklg8X1SbmF8vzSlZs_I9xi5qrYuijfmGtRyPzg&oe=68F7BF0D" alt="Desarrollador" class="dev-img mb-3">
            <h5 class="mb-1">María López</h5>
            <p class="text-white-50 mb-1">Diseñadora UI/UX</p>
            <small class="text-white-50">Responsable del diseño aurora + glass de RoomHub.</small>
          </div>
        </div>
        <div class="col-12 col-md-4">
          <div class="card-dev p-4 h-100">
            <img src="https://i.pravatar.cc/150?img=36" alt="Desarrollador" class="dev-img mb-3">
            <h5 class="mb-1">Carlos Gómez</h5>
            <p class="text-white-50 mb-1">Frontend Developer</p>
            <small class="text-white-50">Implementa las vistas responsivas y efectos visuales.</small>
          </div>
        </div>
      </div>

      <div class="mt-5">
        <a href="{{ route('dashboard') }}" class="back">← Volver al Dashboard</a>
      </div>
    </div>
  </div>

</body>
</html>
