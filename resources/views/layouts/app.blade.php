<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Hôtel Mounia Fès — Découvrez un séjour confortable au cœur de Fès, Maroc.">

    <meta name="keywords" content="Hôtel Mounia Fès, hôtel à Fès, hôtel Maroc, séjour Fès, réservation hôtel Fès">

    <meta name="author" content="Hôtel Mounia Fès">

    <title>
        @yield('title', 'Hôtel Mounia Fès — Votre séjour au cœur de Fès')
    </title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    {{-- Icons --}}
    <script src="https://unpkg.com/lucide@latest"></script>

    {{-- Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="bg-[#f7f4ee] text-[#1c1c1c] antialiased">

    {{-- =========================
        HEADER
    ========================== --}}
    <header id="main-header" class="fixed top-0 left-0 w-full z-50 transition-all duration-500">

        <div class="max-w-[1500px] mx-auto px-6 lg:px-10">

            <nav class="h-[92px] flex items-center justify-between">

                {{-- Logo --}}
                <a href="{{ url('/') }}" class="group flex items-center gap-3">

                    <div class="text-center leading-none">

                        <span
                            class="block
                                     font-serif
                                     text-2xl
                                     md:text-3xl
                                     tracking-[0.12em]
                                     text-white
                                     transition duration-300
                                     group-hover:text-[#c7a76a]">
                            MOUNIA
                        </span>

                        <span
                            class="block
                                     mt-1
                                     text-[9px]
                                     tracking-[0.45em]
                                     text-white/80
                                     uppercase">
                            Hôtel • Fès
                        </span>

                    </div>

                </a>


                {{-- Desktop Navigation --}}
                <div class="hidden lg:flex items-center gap-10">

                    <a href="{{ url('/') }}" class="nav-link text-white text-[12px] tracking-[0.18em] uppercase">
                        Accueil
                    </a>

                    <a href="{{ route('hotel') }}" class="nav-link text-white text-[12px] tracking-[0.18em] uppercase">
                        L'hôtel
                    </a>

                    <a href="/rooms" class="nav-link text-white text-[12px] tracking-[0.18em] uppercase">
                        Chambres
                    </a>

                    <a href="/services" class="nav-link text-white text-[12px] tracking-[0.18em] uppercase">
                        Services
                    </a>

                    <a href="{{ route('contact') }}"
                        class="nav-link text-white text-[12px] tracking-[0.18em] uppercase">
                        Contact
                    </a>

                </div>


                {{-- Reservation --}}
                <a href="#reservation"
                    class="hidden md:inline-flex
                          items-center gap-3
                          border border-[#c7a76a]
                          px-6 py-3
                          text-[11px]
                          tracking-[0.2em]
                          uppercase
                          text-white
                          hover:bg-[#c7a76a]
                          hover:text-[#171717]
                          transition-all duration-300">

                    Réserver

                    <i data-lucide="arrow-up-right" class="w-4 h-4"></i>

                </a>


                {{-- Mobile button --}}
                <button id="mobile-menu-button" type="button" class="lg:hidden text-white">

                    <i data-lucide="menu" class="w-7 h-7"></i>

                </button>

            </nav>

        </div>


        {{-- Mobile menu --}}
        <div id="mobile-menu" class="hidden lg:hidden bg-[#171717]/95 backdrop-blur-xl border-t border-white/10">

            <div class="px-6 py-8 space-y-6">

                <a href="{{ url('/') }}" class="block text-white text-sm tracking-[0.2em] uppercase">
                    Accueil
                </a>

                <a href="#hotel" class="block text-white text-sm tracking-[0.2em] uppercase">
                    L'hôtel
                </a>

                <a href="/rooms" class="block text-white text-sm tracking-[0.2em] uppercase">
                    Chambres
                </a>

                <a href="/services" class="block text-white text-sm tracking-[0.2em] uppercase">
                    Services
                </a>

                <a href="#contact" class="block text-white text-sm tracking-[0.2em] uppercase">
                    Contact
                </a>

                <a href="#reservation"
                    class="inline-flex items-center gap-3
                          border border-[#c7a76a]
                          px-5 py-3
                          text-xs
                          tracking-[0.2em]
                          uppercase
                          text-white">

                    Réserver

                    <i data-lucide="arrow-up-right" class="w-4 h-4"></i>

                </a>

            </div>

        </div>

    </header>


    {{-- =========================
        MAIN
    ========================== --}}
    <main>
        @yield('content')
    </main>


    {{-- =========================
        FOOTER
    ========================== --}}
    <footer class="bg-[#151515] text-white">

        <div class="max-w-[1500px] mx-auto px-6 lg:px-10 py-16">

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-12">

                {{-- Brand --}}
                <div>

                    <div class="text-2xl tracking-[0.12em]">
                        MOUNIA
                    </div>

                    <div class="mt-2 text-[9px] tracking-[0.4em] text-white/50 uppercase">
                        Hôtel • Fès
                    </div>

                    <p class="mt-6 text-sm leading-7 text-white/50 max-w-sm">
                        Une adresse au cœur de Fès pour découvrir la ville
                        et profiter d'un séjour confortable dans une atmosphère
                        chaleureuse.
                    </p>

                </div>


                {{-- Navigation --}}
                <div>

                    <h3 class="text-xs tracking-[0.25em] uppercase text-[#c7a76a]">
                        Navigation
                    </h3>

                    <div class="mt-6 space-y-4">

                        <a href="#hotel" class="block text-sm text-white/60 hover:text-white transition">
                            L'hôtel
                        </a>

                        <a href="/rooms" class="block text-sm text-white/60 hover:text-white transition">
                            Chambres
                        </a>

                        <a href="/services" class="block text-sm text-white/60 hover:text-white transition">
                            Services
                        </a>

                    </div>

                </div>


                {{-- Contact --}}
                <div id="contact">

                    <h3 class="text-xs tracking-[0.25em] uppercase text-[#c7a76a]">
                        Contact
                    </h3>

                    <div class="mt-6 space-y-4 text-sm text-white/60">

                        <p>
                            Fès, Maroc
                        </p>

                        <p>
                            Téléphone : à compléter
                        </p>

                        <p>
                            Email : à compléter
                        </p>

                    </div>

                </div>


                {{-- CTA --}}
                <div>

                    <h3 class="text-xs tracking-[0.25em] uppercase text-[#c7a76a]">
                        Votre séjour
                    </h3>

                    <p class="mt-6 text-sm leading-7 text-white/50">
                        Préparez votre séjour à Fès et découvrez l'expérience
                        Hôtel Mounia.
                    </p>

                    <a href="#reservation"
                        class="inline-flex items-center gap-3 mt-6
                              border border-[#c7a76a]
                              px-6 py-3
                              text-[10px]
                              tracking-[0.2em]
                              uppercase
                              hover:bg-[#c7a76a]
                              hover:text-[#171717]
                              transition">

                        Réserver

                        <i data-lucide="arrow-up-right" class="w-4 h-4"></i>

                    </a>

                </div>

            </div>


            <div
                class="mt-14 pt-6 border-t border-white/10
                        flex flex-col md:flex-row
                        justify-between gap-4">

                <p class="text-[10px] tracking-[0.15em] text-white/30 uppercase">
                    © {{ date('Y') }} Hôtel Mounia Fès
                </p>

                <p class="text-[10px] tracking-[0.15em] text-white/30 uppercase">
                    Une expérience au cœur de Fès
                </p>

            </div>

        </div>

    </footer>


    {{-- =========================
        SCRIPTS
    ========================== --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            lucide.createIcons();

            const header = document.getElementById('main-header');
            const mobileButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');


            /*
            --------------------------------
            Header on scroll
            --------------------------------
            */
            function updateHeader() {

                if (window.scrollY > 40) {

                    header.classList.add(
                        'bg-[#151515]/95',
                        'backdrop-blur-xl',
                        'shadow-xl'
                    );

                } else {

                    header.classList.remove(
                        'bg-[#151515]/95',
                        'backdrop-blur-xl',
                        'shadow-xl'
                    );

                }
            }

            updateHeader();

            window.addEventListener('scroll', updateHeader);


            /*
            --------------------------------
            Mobile menu
            --------------------------------
            */
            if (mobileButton && mobileMenu) {

                mobileButton.addEventListener('click', function() {

                    mobileMenu.classList.toggle('hidden');

                });

            }


            /*
            --------------------------------
            Close mobile menu
            --------------------------------
            */
            document.querySelectorAll('#mobile-menu a').forEach(function(link) {

                link.addEventListener('click', function() {

                    mobileMenu.classList.add('hidden');

                });

            });

        });
    </script>

    @stack('scripts')

</body>

</html>
