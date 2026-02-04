<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }} | Premium Digital Catalogs</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Inter:wght@300;400;600;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --bg-black: #050505;
            --bg-card: #111111;
            --brand-gold: #fbbf24;
            --brand-orange: #f59e0b;
            --text-gray: #9ca3af;
            --border-rgba: rgba(255, 255, 255, 0.1);
        }

        body {
            background-color: var(--bg-black);
            background-image: 
                linear-gradient(rgba(255, 255, 255, 0.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.02) 1px, transparent 1px);
            background-size: 50px 50px;
            color: white;
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }

        /* --- Navigation --- */
        .navbar {
            background-color: rgba(5, 5, 5, 0.8);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid var(--border-rgba);
            padding: 1.2rem 0;
        }

        .navbar-brand {
            font-family: 'Cinzel', serif;
            font-weight: 700;
            letter-spacing: 2px;
            color: white !important;
        }

        .nav-link {
            color: var(--text-gray) !important;
            font-size: 0.9rem;
            transition: color 0.3s;
        }

        .nav-link:hover {
            color: var(--brand-gold) !important;
        }

        /* --- Hero Section --- */
        .hero-section {
            padding: 120px 0 80px;
            min-height: 90vh;
            display: flex;
            align-items: center;
        }

        .hero-title {
            font-size: clamp(2.5rem, 6vw, 4.5rem);
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -0.03em;
            margin-bottom: 1.5rem;
        }

        .text-brand {
            color: var(--brand-orange);
        }

        .hero-subtitle {
            color: var(--text-gray);
            max-width: 550px;
            line-height: 1.6;
        }

        /* --- Buttons --- */
        .btn-gold-pill {
            background-color: var(--brand-gold);
            color: black;
            font-weight: 600;
            border-radius: 50px;
            padding: 12px 32px;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-gold-pill:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(251, 191, 36, 0.3);
            background-color: white;
        }

        .btn-outline-white {
            color: white;
            border: 1px solid var(--border-rgba);
            border-radius: 50px;
            padding: 12px 32px;
            transition: all 0.3s;
        }

        .btn-outline-white:hover {
            background: rgba(255,255,255,0.05);
            border-color: white;
        }

        /* --- Visual Elements --- */
        .card-visual {
            width: 100%;
            max-width: 400px;
            height: 500px;
            background: linear-gradient(145deg, #121212, #080808);
            border-radius: 30px;
            border: 1px solid #222;
            position: relative;
            margin: 0 auto;
            overflow: hidden;
        }

        .glow-effect {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 200px;
            height: 200px;
            background: var(--brand-orange);
            filter: blur(100px);
            opacity: 0.2;
        }

        .premium-badge {
            position: absolute;
            top: 15%;
            right: -5%;
            background: rgba(20, 20, 20, 0.6);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.1);
            padding: 12px 20px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 10;
            animation: float 4s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .feature-card {
            background: var(--bg-card);
            border: 1px solid var(--border-rgba);
            border-radius: 20px;
            padding: 30px;
            transition: 0.3s;
        }

        .feature-card:hover {
            border-color: var(--brand-gold);
            transform: translateY(-5px);
        }

        .category-tag {
            background: rgba(245, 158, 11, 0.1);
            color: var(--brand-orange);
            border: 1px solid rgba(245, 158, 11, 0.2);
            font-size: 0.75rem;
            padding: 5px 15px;
            border-radius: 50px;
            text-transform: uppercase;
            font-weight: 600;
        }
    </style>
</head>
<body>

    @include('partials.navbar')

    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 text-center text-lg-start">
                    <div class="mb-4">
                        <span class="category-tag">✨ Catálogos Digitales</span>
                    </div>
                    <h1 class="hero-title">
                        <span class="text-white">Crea y comparte catálogos digitales</span> <br>
                        <span class="text-brand">Profesionales</span>
                    </h1>
                    <p class="hero-subtitle fs-5 mb-5 mx-auto mx-lg-0">
                        Registrate ahora y comienza a crear catálogos digitales profesionales y comparte el enlace con tus clientes al instante.
                    </p>
                    <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center justify-content-lg-start">
                        <a href="{{ route('register') }}" class="btn btn-gold-pill py-3 px-5">Comenzar Ahora →</a>
                        <a href="#" class="btn btn-outline-white py-3 px-5">
                            <i class="bi bi-play-circle-fill me-2 text-brand"></i> Ver Demo
                        </a>
                    </div>
                </div>

                <div class="col-lg-5 mt-5 mt-lg-0">
                    <div class="position-relative">
                        <div class="premium-badge shadow-lg">
                            <div class="bg-warning p-2 rounded-circle d-flex shadow" style="background: var(--brand-orange) !important;">
                                <i class="bi bi-star-fill text-black fs-5"></i>
                            </div>
                            <div>
                                <div class="fw-bold text-white small">Premium</div>
                                <div class="text-gray" style="font-size: 0.7rem;">Acceso total ilimitado</div>
                            </div>
                        </div>

                        <div class="card-visual shadow-lg">
                            <div class="glow-effect"></div>
                            <div class="h-100 d-flex flex-column justify-content-end p-4">
                                <div class="w-75 mb-3 rounded-pill bg-white opacity-25" style="height: 12px;"></div>
                                <div class="w-50 mb-4 rounded-pill bg-white opacity-10" style="height: 12px;"></div>
                                <div class="d-flex gap-2">
                                    <div class="rounded-pill bg-warning flex-grow-1" style="height: 40px; opacity: 0.4;"></div>
                                    <div class="rounded-circle bg-white opacity-10" style="height: 40px; width: 40px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>