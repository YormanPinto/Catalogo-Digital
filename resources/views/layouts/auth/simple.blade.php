<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
        <style>
            body {
                background-color: var(--bg-black);
                background-image: 
                    linear-gradient(rgba(255, 255, 255, 0.02) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(255, 255, 255, 0.02) 1px, transparent 1px);
                background-size: 50px 50px;
                color: white;
                font-family: 'Inter', sans-serif;
            }
            
            /* Navbar Styles */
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
            .text-brand { color: var(--brand-orange); }

            /* Auth Card & Effects */
            .auth-card {
                background: linear-gradient(145deg, #121212, #080808);
                border: 1px solid var(--border-rgba);
                box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
                position: relative;
                overflow: hidden;
            }
            .auth-card::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 1px;
                background: linear-gradient(90deg, transparent, var(--brand-gold), transparent);
                opacity: 0.5;
            }
            .brand-glow {
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                width: 600px;
                height: 600px;
                background: var(--brand-orange);
                filter: blur(150px);
                opacity: 0.1;
                pointer-events: none;
                z-index: 0;
            }
            
            /* Buttons */
            .btn-gold-pill {
                background-color: var(--brand-gold);
                color: black;
                font-weight: 600;
                border-radius: 50px;
                padding: 8px 24px;
                border: none;
                transition: all 0.3s ease;
                text-decoration: none;
            }
            .btn-gold-pill:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 20px rgba(251, 191, 36, 0.3);
                background-color: white;
            }
            .btn-outline-white {
                color: white;
                border: 1px solid var(--border-rgba);
                border-radius: 50px;
                padding: 8px 24px;
                text-decoration: none;
                transition: all 0.3s;
            }
            .btn-outline-white:hover {
                background: rgba(255,255,255,0.05);
                border-color: white;
            }
        </style>
    </head>
    <body class="min-h-screen antialiased flex flex-col">
        
        <!-- Navbar -->
        @include('partials.navbar')

        <main class="flex-grow flex items-center justify-center p-6 pt-24 relative">
            <div class="brand-glow"></div>

            <div class="w-full max-w-[400px] auth-card rounded-3xl p-8 z-10">
                <div class="flex flex-col gap-6">
                    <!-- Header/Logo (Internal) -->
                    <div class="flex flex-col items-center gap-2 mb-2">
                        <div class="flex items-center gap-2">
                            <x-app-logo-icon class="size-10 fill-current text-white" />
                        </div>
                        <h1 class="font-serif font-bold text-2xl tracking-wide mt-2" style="font-family: 'Cinzel', serif;">
                            {{ config('app.name', 'Laravel') }}
                        </h1>
                    </div>
    
                    <!-- Content -->
                    <div class="flex flex-col gap-6 w-full">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </main>

        @include('partials.footer')

        @fluxScripts
    </body>
</html>
