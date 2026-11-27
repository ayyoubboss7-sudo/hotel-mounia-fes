@extends('layouts.app')

@section('title', 'Nos chambres & Suites | Hôtel Mounia Fès')

@section('content')
    @php
        $bookingUrl = 'https://www.booking.com/hotel/ma/ha-tel-mounia.fr.html';

        // Images : public/images/rooms/ si le fichier existe, sinon image Unsplash de secours
        $rooms = [
            [
                'name' => 'Chambre Simple',
                'type' => 'chambre',
                'image' => 'chambre-simple.jpg',
                'fallback' =>
                    'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?auto=format&fit=crop&w=900&q=80',
                'size' => null,
                'guests' => '1 personne',
                'text' => 'Une option confortable conçue pour les voyageurs seuls.',
            ],
            [
                'name' => 'Chambre Double ou Lits Jumeaux',
                'type' => 'chambre',
                'image' => 'chambre-double.jpg',
                'fallback' =>
                    'https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=900&q=80',
                'size' => '20 m²',
                'guests' => '2 personnes',
                'text' => 'Un grand lit double ou deux lits simples, selon votre préférence et la disponibilité.',
            ],
            [
                'name' => 'Chambre Triple',
                'type' => 'chambre',
                'image' => 'chambre-triple.jpg',
                'fallback' =>
                    'https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=900&q=80',
                'size' => '20 m²',
                'guests' => '3 personnes',
                'text' => 'Une chambre adaptée aux séjours à plusieurs, avec trois couchages.',
            ],
            [
                'name' => 'Suite Junior',
                'type' => 'suite',
                'image' => 'suite-junior.jpg',
                'fallback' =>
                    'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=900&q=80',
                'size' => '30 m²',
                'guests' => '2 personnes',
                'text' => 'Une suite privée avec grand lit double et espace de séjour.',
            ],
            [
                'name' => 'Suite Senior',
                'type' => 'suite',
                'image' => 'suite-senior.jpg',
                'fallback' =>
                    'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=900&q=80',
                'size' => '35 m²',
                'guests' => '2 personnes',
                'text' => 'Une suite plus spacieuse pour profiter d’un séjour confortable.',
            ],
            [
                'name' => 'Suite Deluxe',
                'type' => 'suite',
                'image' => 'suite-deluxe.jpg',
                'fallback' =>
                    'https://images.unsplash.com/photo-1595576508898-0ad5c879a061?auto=format&fit=crop&w=900&q=80',
                'size' => '90 m²',
                'guests' => '6 personnes',
                'text' => 'Une grande suite composée de deux chambres et d’un salon.',
                'badge' => 'La plus spacieuse',
            ],
        ];

        // Hero : uniquement les VRAIES photos de l'hôtel (public/images/rooms/).
        // Si le fichier n'existe pas, l'arche affiche un fond élégant sans photo.
        $roomLocal = function ($room) {
            return file_exists(public_path('images/rooms/' . $room['image']))
                ? asset('images/rooms/' . $room['image'])
                : null;
        };

        $heroMain = $roomLocal($rooms[5]); // Suite Deluxe
        $heroSmall = $roomLocal($rooms[1]); // Chambre double

        $maxSize = max(array_map(fn($r) => (int) $r['size'], $rooms));
        $maxGuests = max(array_map(fn($r) => (int) $r['guests'], $rooms));
    @endphp

    <style>
        /* =========================================================
               HOTEL MOUNIA — ROOMS PAGE
               Luxury editorial design · all classes prefixed mrp-
            ========================================================= */

        .mrp-page {
            --mrp-green: #263b30;
            --mrp-green-dark: #14241b;
            --mrp-emerald: #1d4a38;
            --mrp-gold: #b49a68;
            --mrp-gold-light: #d8c397;
            --mrp-gold-deep: #7d6636;
            --mrp-cream: #f5f1e8;
            --mrp-sand: #ebe5d7;
            --mrp-white: #fffefa;
            --mrp-text: #2f362f;
            --mrp-muted: #5f6257;
            --mrp-serif: Georgia, "Times New Roman", serif;

            /* hero palette: warm black + champagne gold */
            --mrp-noir: #0c0c0b;
            --mrp-noir-soft: #171612;
            --mrp-champ: #cdb27a;
            --mrp-champ-light: #e8d6a8;

            background: var(--mrp-cream);
            color: var(--mrp-text);
            font-family: inherit;
            overflow-x: clip;
        }

        .mrp-page *,
        .mrp-page *::before,
        .mrp-page *::after {
            box-sizing: border-box;
        }

        .mrp-page img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .mrp-page a:focus-visible,
        .mrp-page button:focus-visible {
            outline: 2px solid var(--mrp-gold);
            outline-offset: 4px;
        }

        .mrp-container {
            width: min(1240px, calc(100% - 60px));
            margin: 0 auto;
        }

        .mrp-eyebrow {
            display: flex;
            align-items: center;
            gap: 14px;
            color: var(--mrp-gold-deep);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2.6px;
            text-transform: uppercase;
        }

        .mrp-eyebrow::before {
            content: "";
            width: 32px;
            height: 1px;
            background: currentColor;
        }

        .mrp-pattern {
            position: absolute;
            inset: 0;
            pointer-events: none;
            opacity: .05;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='80' viewBox='0 0 80 80'%3E%3Cg fill='none' stroke='%23d8c397' stroke-width='1'%3E%3Cpath d='M40 4l9 21 21-9-9 21 21 9-21 9 9 21-21-9-9 21-9-21-21 9 9-21-21-9 21-9-9-21 21 9z'/%3E%3Ccircle cx='40' cy='40' r='7'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 80px 80px;
        }

        /* =========================================================
               HERO — noir & champagne gold
            ========================================================= */

        .mrp-hero {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            padding: 160px 0 120px;
            color: var(--mrp-white);
            background:
                radial-gradient(ellipse 55% 65% at 82% 30%, rgba(205, 178, 122, .16) 0%, transparent 65%),
                radial-gradient(ellipse 40% 50% at 0% 100%, rgba(205, 178, 122, .06) 0%, transparent 70%),
                var(--mrp-noir);
        }

        .mrp-hero::after {
            /* fine gold line at the bottom */
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--mrp-champ) 50%, transparent);
            opacity: .7;
        }

        /* editorial hairline columns */
        .mrp-hero-lines {
            position: absolute;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            background-image: linear-gradient(90deg, rgba(205, 178, 122, .08) 1px, transparent 1px);
            background-size: 25% 100%;
            -webkit-mask-image: linear-gradient(180deg, #000 0%, transparent 92%);
            mask-image: linear-gradient(180deg, #000 0%, transparent 92%);
        }

        .mrp-hero.mrp-paused .mrp-gold-text,
        .mrp-hero.mrp-paused .mrp-arch-img img {
            animation-play-state: paused;
        }

        .mrp-hero-inner {
            display: grid;
            grid-template-columns: 1.05fr .95fr;
            align-items: center;
            gap: 70px;
        }

        .mrp-hero .mrp-eyebrow {
            color: var(--mrp-champ);
            letter-spacing: 4px;
        }

        .mrp-hero h1 {
            font-family: var(--mrp-serif);
            font-size: clamp(48px, 6.4vw, 96px);
            line-height: 1.02;
            font-weight: 400;
            letter-spacing: -2px;
            margin: 28px 0 0;
            color: var(--mrp-white);
        }

        .mrp-hero-line {
            display: block;
            overflow: hidden;
            padding-bottom: .12em;
        }

        .mrp-hero-line>span {
            display: block;
            transform: translateY(110%);
            animation: mrp-line-up 1.1s cubic-bezier(.2, .75, .2, 1) forwards;
        }

        .mrp-hero-line:nth-child(2)>span {
            animation-delay: .18s;
        }

        /* champagne gold gradient text */
        .mrp-gold-text {
            font-style: italic;
            color: var(--mrp-champ);
            background: linear-gradient(110deg, #b99655 0%, #f1e2b8 30%, #cdb27a 50%, #f1e2b8 70%, #b99655 100%);
            background-size: 220% 100%;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: mrp-shimmer 9s ease-in-out infinite alternate;
        }

        .mrp-hero-text {
            max-width: 460px;
            margin: 32px 0 0;
            padding-left: 22px;
            border-left: 1px solid var(--mrp-champ);
            color: rgba(255, 254, 250, .72);
            font-size: 16px;
            line-height: 1.95;
        }

        .mrp-hero-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 14px 30px;
            margin-top: 40px;
        }

        .mrp-btn {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            padding: 17px 30px;
            background: linear-gradient(120deg, #b99655, #e8d6a8 55%, #c9ab6c);
            border: 1px solid transparent;
            color: #1a160d;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            transition: filter .35s ease, gap .35s ease, transform .35s ease;
        }

        .mrp-btn i,
        .mrp-btn svg {
            width: 17px;
            height: 17px;
        }

        .mrp-btn:hover {
            filter: brightness(1.08);
            gap: 22px;
            transform: translateY(-2px);
        }

        .mrp-text-link {
            color: var(--mrp-champ-light);
            font-size: 13px;
            letter-spacing: .8px;
            text-decoration: none;
            border-bottom: 1px solid var(--mrp-champ);
            padding-bottom: 3px;
            transition: color .3s ease;
        }

        .mrp-text-link:hover {
            color: var(--mrp-white);
        }

        .mrp-facts {
            display: flex;
            gap: 0;
            margin: 58px 0 0;
            padding: 28px 0 0;
            list-style: none;
            border-top: 1px solid rgba(205, 178, 122, .3);
        }

        .mrp-facts li {
            padding: 0 36px;
            border-right: 1px solid rgba(205, 178, 122, .22);
        }

        .mrp-facts li:first-child {
            padding-left: 0;
        }

        .mrp-facts li:last-child {
            border-right: 0;
        }

        .mrp-facts strong {
            display: block;
            font-family: var(--mrp-serif);
            font-size: 36px;
            font-weight: 400;
            line-height: 1;
            color: var(--mrp-champ-light);
        }

        .mrp-facts span {
            display: block;
            margin-top: 9px;
            color: rgba(255, 254, 250, .55);
            font-size: 11.5px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* ---------- Arch composition ---------- */

        .mrp-hero-visual {
            position: relative;
            height: 620px;
        }

        .mrp-arch-main {
            position: absolute;
            top: 0;
            right: 5%;
            width: 66%;
            height: 100%;
        }

        .mrp-arch-main::before {
            /* outer gold outline */
            content: "";
            position: absolute;
            inset: -18px -18px 0 -18px;
            border: 1px solid rgba(205, 178, 122, .5);
            border-bottom: 0;
            border-radius: 999px 999px 0 0;
            pointer-events: none;
        }

        .mrp-arch-img {
            position: absolute;
            inset: 0;
            overflow: hidden;
            border-radius: 999px 999px 0 0;
            background:
                radial-gradient(ellipse at 50% 22%, rgba(205, 178, 122, .3), transparent 62%),
                linear-gradient(180deg, #22201a 0%, var(--mrp-noir-soft) 55%, var(--mrp-noir) 100%);
            box-shadow: 0 50px 80px -40px rgba(0, 0, 0, .8);
        }

        .mrp-arch-img img {
            position: absolute;
            inset: -4%;
            width: 108%;
            height: 108%;
            animation: mrp-kenburns 26s ease-in-out infinite alternate;
            will-change: transform;
        }

        .mrp-arch-img::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(0deg, rgba(12, 12, 11, .55), transparent 50%);
        }

        /* empty state: nested gold arches instead of a photo */
        .mrp-arch-img.mrp-empty::before {
            content: "";
            position: absolute;
            inset: 26px 26px 0 26px;
            border: 1px solid rgba(205, 178, 122, .35);
            border-bottom: 0;
            border-radius: 999px 999px 0 0;
        }

        .mrp-arch-img.mrp-empty .mrp-arch-core {
            position: absolute;
            inset: 52px 52px 0 52px;
            border: 1px solid rgba(205, 178, 122, .22);
            border-bottom: 0;
            border-radius: 999px 999px 0 0;
        }

        .mrp-arch-small {
            position: absolute;
            left: 0;
            bottom: 0;
            width: 34%;
            height: 42%;
            padding: 8px 8px 0;
            background: var(--mrp-noir);
            border-radius: 999px 999px 0 0;
            z-index: 2;
        }

        .mrp-arch-small .mrp-arch-img {
            position: relative;
            inset: auto;
            height: 100%;
            box-shadow: none;
        }

        .mrp-arch-small .mrp-arch-img.mrp-empty::before {
            inset: 14px 14px 0 14px;
        }

        .mrp-hero-tag {
            position: absolute;
            right: 0;
            bottom: 40px;
            z-index: 3;
            padding: 18px 26px;
            background: rgba(12, 12, 11, .78);
            -webkit-backdrop-filter: blur(10px);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(205, 178, 122, .5);
        }

        .mrp-hero-tag small {
            display: block;
            color: var(--mrp-champ);
            font-size: 10px;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .mrp-hero-tag strong {
            display: block;
            margin-top: 6px;
            color: var(--mrp-white);
            font-family: var(--mrp-serif);
            font-size: 19px;
            font-weight: 400;
            font-style: italic;
        }

        .mrp-fade {
            opacity: 0;
            transform: translateY(18px);
            animation: mrp-fade-up 1s ease forwards;
        }

        .mrp-d1 {
            animation-delay: .1s;
        }

        .mrp-d2 {
            animation-delay: .5s;
        }

        .mrp-d3 {
            animation-delay: .75s;
        }

        .mrp-d4 {
            animation-delay: 1s;
        }

        .mrp-rise {
            opacity: 0;
            transform: translateY(40px);
            animation: mrp-fade-up 1.3s cubic-bezier(.2, .7, .2, 1) forwards;
        }

        .mrp-rise.mrp-d2 {
            animation-delay: .35s;
        }

        .mrp-rise.mrp-d3 {
            animation-delay: .7s;
        }

        @keyframes mrp-shimmer {
            from {
                background-position: 0% 50%;
            }

            to {
                background-position: 100% 50%;
            }
        }

        @keyframes mrp-kenburns {
            from {
                transform: scale(1);
            }

            to {
                transform: scale(1.08) translate3d(-1%, -1%, 0);
            }
        }

        @keyframes mrp-line-up {
            to {
                transform: translateY(0);
            }
        }

        @keyframes mrp-fade-up {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* =========================================================
               ROOMS
            ========================================================= */

        .mrp-rooms {
            scroll-margin-top: 40px;
            padding: 90px 0 110px;
        }

        .mrp-rooms-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 30px;
            margin-bottom: 52px;
        }

        .mrp-rooms-title {
            font-family: var(--mrp-serif);
            font-size: clamp(32px, 4vw, 50px);
            line-height: 1.12;
            font-weight: 400;
            color: var(--mrp-green);
            margin: 18px 0 0;
        }

        .mrp-rooms-title em {
            color: var(--mrp-gold-deep);
            font-weight: 400;
        }

        .mrp-filters {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .mrp-filter {
            padding: 11px 22px;
            border: 1px solid rgba(38, 59, 48, .3);
            border-radius: 999px;
            background: transparent;
            color: var(--mrp-green);
            font: inherit;
            font-size: 13px;
            letter-spacing: .6px;
            cursor: pointer;
            transition: background .3s ease, color .3s ease, border-color .3s ease;
        }

        .mrp-filter:hover {
            border-color: var(--mrp-gold);
        }

        .mrp-filter[aria-pressed="true"] {
            background: var(--mrp-green);
            border-color: var(--mrp-green);
            color: var(--mrp-gold-light);
        }

        .mrp-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 34px 28px;
        }

        .mrp-card {
            display: flex;
            flex-direction: column;
            background: var(--mrp-white);
            border: 1px solid rgba(180, 154, 104, .45);
            border-radius: 4px 4px 14px 14px;
            padding: 14px 14px 0;
            transition: transform .5s cubic-bezier(.2, .7, .2, 1), box-shadow .5s ease, border-color .4s ease;
        }

        .mrp-card[hidden] {
            display: none;
        }

        .mrp-card:hover {
            transform: translateY(-8px);
            border-color: var(--mrp-gold);
            box-shadow: 0 30px 50px -30px rgba(20, 36, 27, .5);
        }

        .mrp-card-media {
            position: relative;
            height: 340px;
            overflow: hidden;
            border-radius: 999px 999px 0 0;
            background:
                radial-gradient(circle at 70% 25%, rgba(216, 195, 151, .3), transparent 50%),
                linear-gradient(160deg, var(--mrp-emerald), var(--mrp-green-dark));
        }

        .mrp-card-media img {
            transition: transform 1.3s cubic-bezier(.2, .7, .2, 1);
        }

        .mrp-card:hover .mrp-card-media img {
            transform: scale(1.08);
        }

        .mrp-badge {
            position: absolute;
            left: 50%;
            bottom: 18px;
            transform: translateX(-50%);
            padding: 8px 18px;
            border: 1px solid rgba(216, 195, 151, .6);
            background: rgba(20, 36, 27, .85);
            color: var(--mrp-gold-light);
            font-size: 11px;
            letter-spacing: 1.6px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .mrp-card-body {
            display: flex;
            flex-direction: column;
            flex: 1;
            padding: 28px 12px 26px;
        }

        .mrp-card h2 {
            font-family: var(--mrp-serif);
            font-size: 25px;
            line-height: 1.2;
            font-weight: 400;
            color: var(--mrp-green);
            margin: 0;
        }

        .mrp-rule {
            width: 100%;
            height: 1px;
            margin: 16px 0;
            background: linear-gradient(90deg, var(--mrp-gold), rgba(180, 154, 104, .1));
        }

        .mrp-stats {
            display: flex;
            flex-wrap: wrap;
            gap: 10px 24px;
            margin: 0 0 16px;
            padding: 0;
            list-style: none;
        }

        .mrp-stats li {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--mrp-green);
            font-size: 13px;
            letter-spacing: .4px;
        }

        .mrp-stats i,
        .mrp-stats svg {
            width: 17px;
            height: 17px;
            color: var(--mrp-gold-deep);
        }

        .mrp-card p {
            margin: 0 0 24px;
            color: var(--mrp-muted);
            font-family: var(--mrp-serif);
            font-style: italic;
            font-size: 15px;
            line-height: 1.8;
        }

        .mrp-link {
            align-self: flex-start;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-top: auto;
            padding: 11px 20px;
            border: 1px solid var(--mrp-gold);
            border-radius: 999px;
            color: var(--mrp-green);
            text-decoration: none;
            font-size: 13px;
            letter-spacing: .6px;
            transition: background .3s ease, color .3s ease, gap .3s ease;
        }

        .mrp-link i,
        .mrp-link svg {
            width: 16px;
            height: 16px;
        }

        .mrp-link:hover {
            background: var(--mrp-green);
            border-color: var(--mrp-green);
            color: var(--mrp-gold-light);
            gap: 16px;
        }

        /* =========================================================
               ADVANTAGES + CTA
            ========================================================= */

        .mrp-perks {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            background: var(--mrp-noir);
            color: var(--mrp-white);
            padding: 70px 0;
        }

        .mrp-perks .mrp-pattern {
            z-index: -1;
        }

        .mrp-perks-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 40px;
        }

        .mrp-perks-list {
            display: flex;
            flex-wrap: wrap;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .mrp-perks-list li {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 6px 30px;
            border-right: 1px solid rgba(205, 178, 122, .3);
            color: var(--mrp-champ-light);
            font-family: var(--mrp-serif);
            font-size: 17px;
            white-space: nowrap;
        }

        .mrp-perks-list li:first-child {
            padding-left: 0;
        }

        .mrp-perks-list li:last-child {
            border-right: 0;
        }

        .mrp-perks-list i,
        .mrp-perks-list svg {
            width: 24px;
            height: 24px;
        }

        .mrp-cta {
            display: inline-flex;
            align-items: center;
            gap: 16px;
            padding: 17px 30px;
            border: 1px solid transparent;
            background: linear-gradient(120deg, #b99655, #e8d6a8 55%, #c9ab6c);
            color: #1a160d;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.6px;
            text-transform: uppercase;
            white-space: nowrap;
            transition: filter .35s ease, gap .35s ease;
        }

        .mrp-cta i,
        .mrp-cta svg {
            width: 18px;
            height: 18px;
        }

        .mrp-cta:hover {
            filter: brightness(1.08);
            gap: 24px;
        }

        /* =========================================================
               REVEAL
            ========================================================= */

        .mrp-reveal {
            opacity: 0;
            transform: translateY(32px);
            transition: opacity .9s ease, transform .9s cubic-bezier(.2, .7, .2, 1);
        }

        .mrp-reveal.mrp-visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* =========================================================
               RESPONSIVE
            ========================================================= */

        @media (max-width: 1050px) {
            .mrp-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .mrp-perks-inner {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (max-width: 800px) {
            .mrp-hero {
                padding: 120px 0 80px;
            }

            .mrp-hero-inner {
                grid-template-columns: 1fr;
                gap: 64px;
            }

            .mrp-hero-visual {
                height: 500px;
            }

            .mrp-arch-main {
                right: 8%;
                width: 72%;
            }

            .mrp-rooms {
                padding: 70px 0 80px;
            }

            .mrp-rooms-head {
                flex-direction: column;
                align-items: flex-start;
            }

            .mrp-perks-list {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 14px 0;
            }

            .mrp-perks-list li,
            .mrp-perks-list li:first-child {
                padding: 4px 10px 4px 0;
                border: 0;
                font-size: 15px;
                white-space: normal;
            }
        }

        @media (max-width: 600px) {
            .mrp-container {
                width: calc(100% - 36px);
            }

            .mrp-hero h1 {
                font-size: 46px;
                letter-spacing: -1px;
            }

            .mrp-hero-text {
                font-size: 14.5px;
            }

            .mrp-hero-visual {
                height: 420px;
            }

            .mrp-hero-tag {
                padding: 12px 16px;
                bottom: 24px;
            }

            .mrp-hero-tag strong {
                font-size: 15px;
            }

            .mrp-facts li {
                padding: 0 16px;
            }

            .mrp-facts strong {
                font-size: 26px;
            }

            .mrp-btn {
                width: 100%;
                justify-content: center;
            }

            .mrp-grid {
                grid-template-columns: 1fr;
                gap: 26px;
            }

            .mrp-card-media {
                height: 380px;
            }

            .mrp-cta {
                width: 100%;
                justify-content: center;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .mrp-page *,
            .mrp-page *::before,
            .mrp-page *::after {
                animation: none !important;
                transition-duration: .01ms !important;
            }

            .mrp-reveal,
            .mrp-fade,
            .mrp-rise {
                opacity: 1;
                transform: none;
            }

            .mrp-hero-line>span {
                transform: none;
            }
        }
    </style>

    <div class="mrp-page">

        <!-- HERO -->
        <header class="mrp-hero" id="mrp-hero">

            <div class="mrp-hero-lines" aria-hidden="true"></div>

            <div class="mrp-container mrp-hero-inner">

                <div>
                    <div class="mrp-eyebrow mrp-fade mrp-d1">Hôtel Mounia · Fès</div>

                    <h1>
                        <span class="mrp-hero-line"><span>Nos chambres</span></span>
                        <span class="mrp-hero-line"><span><span class="mrp-gold-text">&amp; Suites</span></span></span>
                    </h1>

                    <p class="mrp-hero-text mrp-fade mrp-d2">
                        Un confort absolu dans un cadre raffiné, pour un séjour inoubliable à Fès.
                    </p>

                    <div class="mrp-hero-actions mrp-fade mrp-d3">
                        <a href="#mrp-rooms" class="mrp-btn" data-mrp-scroll>
                            Découvrir les chambres
                            <i data-lucide="arrow-down"></i>
                        </a>
                        <a href="{{ $bookingUrl }}" class="mrp-text-link" target="_blank" rel="noopener noreferrer">
                            Réserver directement
                        </a>
                    </div>

                    <ul class="mrp-facts mrp-fade mrp-d4">
                        <li><strong>{{ count($rooms) }}</strong><span>hébergements</span></li>
                        <li><strong>{{ $maxSize }} m²</strong><span>plus grande suite</span></li>
                        <li><strong>1–{{ $maxGuests }}</strong><span>personnes</span></li>
                    </ul>
                </div>

                <div class="mrp-hero-visual" aria-hidden="true">

                    <div class="mrp-arch-main mrp-rise mrp-d2">
                        <div class="mrp-arch-img {{ $heroMain ? '' : 'mrp-empty' }}">
                            @if ($heroMain)
                                <img src="{{ $heroMain }}" alt="" loading="eager" decoding="async"
                                    onerror="this.remove()">
                            @else
                                <div class="mrp-arch-core"></div>
                            @endif
                        </div>
                    </div>

                    <div class="mrp-arch-small mrp-rise mrp-d3">
                        <div class="mrp-arch-img {{ $heroSmall ? '' : 'mrp-empty' }}">
                            @if ($heroSmall)
                                <img src="{{ $heroSmall }}" alt="" loading="eager" decoding="async"
                                    onerror="this.remove()">
                            @endif
                        </div>
                    </div>

                    <div class="mrp-hero-tag mrp-fade mrp-d4">
                        <small>Notre suite signature</small>
                        <strong>Suite Deluxe · 90 m²</strong>
                    </div>
                </div>

            </div>
        </header>

        <main>

            <!-- ROOMS -->
            <section class="mrp-rooms" id="mrp-rooms" aria-labelledby="mrp-rooms-title">
                <div class="mrp-container">

                    <div class="mrp-rooms-head mrp-reveal">
                        <div>
                            <div class="mrp-eyebrow">Hébergement</div>
                            <h2 class="mrp-rooms-title" id="mrp-rooms-title">
                                Choisissez votre <em>refuge.</em>
                            </h2>
                        </div>

                        <div class="mrp-filters" role="group" aria-label="Filtrer les hébergements">
                            <button type="button" class="mrp-filter" data-filter="all" aria-pressed="true">Tout
                                voir</button>
                            <button type="button" class="mrp-filter" data-filter="chambre"
                                aria-pressed="false">Chambres</button>
                            <button type="button" class="mrp-filter" data-filter="suite"
                                aria-pressed="false">Suites</button>
                        </div>
                    </div>

                    <div class="mrp-grid" id="mrp-grid">
                        @foreach ($rooms as $room)
                            <article class="mrp-card mrp-reveal" data-type="{{ $room['type'] }}">

                                <div class="mrp-card-media">
                                    @php
                                        $roomImage = file_exists(public_path('images/rooms/' . $room['image']))
                                            ? asset('images/rooms/' . $room['image'])
                                            : $room['fallback'];
                                    @endphp
                                    <img src="{{ $roomImage }}" alt="{{ $room['name'] }} à l’Hôtel Mounia, Fès"
                                        loading="lazy" decoding="async" onerror="this.remove()">

                                    @if (!empty($room['badge']))
                                        <span class="mrp-badge">{{ $room['badge'] }}</span>
                                    @endif
                                </div>

                                <div class="mrp-card-body">
                                    <h2>{{ $room['name'] }}</h2>
                                    <div class="mrp-rule"></div>

                                    <ul class="mrp-stats">
                                        @if ($room['size'])
                                            <li><i data-lucide="ruler"></i>{{ $room['size'] }}</li>
                                        @endif
                                        <li><i data-lucide="users"></i>{{ $room['guests'] }}</li>
                                    </ul>

                                    <p>{{ $room['text'] }}</p>

                                    <a class="mrp-link" href="{{ $bookingUrl }}" target="_blank"
                                        rel="noopener noreferrer" aria-label="En savoir plus sur {{ $room['name'] }}">
                                        En savoir plus
                                        <i data-lucide="arrow-up-right"></i>
                                    </a>
                                </div>

                            </article>
                        @endforeach
                    </div>

                </div>
            </section>

        </main>

        <!-- PERKS + RESERVATION -->
        <section class="mrp-perks" id="reservation" aria-label="Les avantages de votre séjour">
            <div class="mrp-pattern" aria-hidden="true"></div>

            <div class="mrp-container mrp-perks-inner mrp-reveal">
                <ul class="mrp-perks-list">
                    <li><i data-lucide="gem"></i>Confort Premium</li>
                    <li><i data-lucide="wifi"></i>Wi-Fi Gratuit</li>
                    <li><i data-lucide="concierge-bell"></i>Service d’Excellence</li>
                    <li><i data-lucide="flower-2"></i>Cadre Élégant</li>
                </ul>

                <a class="mrp-cta" href="{{ $bookingUrl }}" target="_blank" rel="noopener noreferrer">
                    Réservez votre chambre
                    <i data-lucide="arrow-up-right"></i>
                </a>
            </div>
        </section>

    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            var page = document.querySelector('.mrp-page');
            if (!page) return;

            var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // ---------- Scroll reveal ----------
            var revealElements = page.querySelectorAll('.mrp-reveal');

            if ('IntersectionObserver' in window && !reduceMotion) {

                var revealObserver = new IntersectionObserver(function(entries) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('mrp-visible');
                            revealObserver.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.12,
                    rootMargin: '0px 0px -35px 0px'
                });

                revealElements.forEach(function(element, index) {
                    // light stagger inside the room grid
                    if (element.classList.contains('mrp-card')) {
                        element.style.transitionDelay = (index % 3) * 0.1 + 's';
                    }
                    revealObserver.observe(element);
                });

            } else {
                revealElements.forEach(function(element) {
                    element.classList.add('mrp-visible');
                });
            }

            // ---------- Pause hero animations when out of view ----------
            var hero = page.querySelector('.mrp-hero');

            if (hero && 'IntersectionObserver' in window) {
                new IntersectionObserver(function(entries) {
                    hero.classList.toggle('mrp-paused', !entries[0].isIntersecting);
                }, {
                    threshold: 0
                }).observe(hero);
            }

            // ---------- Smooth in-page anchors ----------
            page.querySelectorAll('[data-mrp-scroll]').forEach(function(link) {
                link.addEventListener('click', function(event) {
                    var target = document.querySelector(link.getAttribute('href'));
                    if (!target) return;
                    event.preventDefault();
                    target.scrollIntoView({
                        behavior: reduceMotion ? 'auto' : 'smooth',
                        block: 'start'
                    });
                });
            });

            // ---------- Room filter ----------
            var filters = page.querySelectorAll('.mrp-filter');
            var cards = page.querySelectorAll('.mrp-card');

            filters.forEach(function(button) {
                button.addEventListener('click', function() {
                    var value = button.getAttribute('data-filter');

                    filters.forEach(function(item) {
                        item.setAttribute('aria-pressed', item === button ? 'true' :
                            'false');
                    });

                    cards.forEach(function(card) {
                        var show = value === 'all' || card.getAttribute('data-type') ===
                            value;
                        card.hidden = !show;

                        if (show) {
                            card.classList.add('mrp-visible');
                        }
                    });
                });
            });

            // ---------- Lucide icons ----------
            if (window.lucide) {
                window.lucide.createIcons();
            }

        });
    </script>
@endpush
