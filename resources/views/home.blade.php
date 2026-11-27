@extends('layouts.app')

@section('title', 'Hôtel Mounia Fès | Chambres, Restaurant, Spa & Hammam')

@section('content')

    @php
        /*
         * Images : si un fichier existe dans public/images/home/ (ou public/images/rooms/),
         * il est utilisé. Sinon, la photo Unsplash de secours s'affiche
         * (ou un visuel décoratif zellige si aucune photo de secours n'est définie).
         */
        $home = function (string $file, string $fallback) {
            return file_exists(public_path('images/home/' . $file))
                ? asset('images/home/' . $file)
                : $fallback;
        };
        $room = function (string $file, string $fallback) {
            return file_exists(public_path('images/rooms/' . $file))
                ? asset('images/rooms/' . $file)
                : $fallback;
        };
        $u = fn (string $id, int $w = 1600) => "https://images.unsplash.com/{$id}?auto=format&fit=crop&w={$w}&q=85";

        $heroImages = [
            $home('hero-1.jpg', $u('photo-1758193783649-13371d7fb8dd', 2400)),
            $home('hero-2.jpg', $u('photo-1560662105-57f8ad6ae2d1', 2400)),
            $home('hero-3.jpg', $u('photo-1763560705345-5aed55f99c8f', 2400)),
        ];

        $storyMain  = $home('histoire.jpg',   $u('photo-1776361984994-089a9df800f6', 1800));
        $storySmall = $home('histoire-2.jpg', $u('photo-1600210492486-724fe5c67fb0', 900));
        $experience = $home('experience.jpg', $u('photo-1600210492486-724fe5c67fb0', 2400));

        // Photo de la façade : mettre la vraie photo dans public/images/home/entree.jpg
        // Sinon, l'illustration public/images/home/entree.svg est affichée.
        // Pour utiliser une photo Unsplash : coller ici son ID (ex. 'photo-1560662105-57f8ad6ae2d1').
        // Laisser null pour afficher l'illustration entree.svg.
        // Photo : « Elegant hotel entrance at night with blurred traffic » — Albert Stoynov (Unsplash License)
        $entranceUnsplashId = 'photo-1761778364718-a19ee94c1209';

        $entrance   = $home('entree.jpg', $entranceUnsplashId
            ? $u($entranceUnsplashId, 1600)
            : asset('images/home/entree.svg'));

        $rooms = [
            [
                'name'  => 'Chambre Double ou Lits Jumeaux',
                'meta'  => ['20 m²', '2 personnes'],
                'badge' => null,
                'img'   => $room('chambre-double.jpg', $u('photo-1631049307264-da0ec9d70304', 1200)),
            ],
            [
                'name'  => 'Suite Junior',
                'meta'  => ['30 m²', '2 personnes'],
                'badge' => null,
                'img'   => $room('suite-junior.jpg', $u('photo-1582719478250-c89cae4dc85b', 1200)),
            ],
            [
                'name'  => 'Suite Deluxe',
                'meta'  => ['90 m²', '6 personnes'],
                'badge' => 'La plus spacieuse',
                // Photo réelle de l'hôtel : public/images/rooms/suite-deluxe.jpg
                // Sinon : visuel décoratif zellige (aucune photo hors-sujet).
                'img'   => $room('suite-deluxe.jpg', $u('photo-1595576508898-0ad5c879a061', 1200)),
            ],
        ];

        $services = [
            ['key' => 'spa',        'title' => 'Spa & Hammam',            'text' => 'Hammam traditionnel, sauna, bain à remous et soins du corps.',     'img' => $home('spa.jpg',        $u('photo-1540555700478-4be289fbecef', 1400)), 'tall' => true],
            ['key' => 'restaurant', 'title' => 'Restaurant Délice',       'text' => 'Cuisine internationale et spécialités marocaines traditionnelles.', 'img' => $home('restaurant.jpg',  $u('photo-1414235077428-338989a2e8c0', 1400)), 'tall' => false],
            ['key' => 'bar',        'title' => 'Bar de style anglais',    'text' => 'Un cadre feutré pour prolonger la soirée.',                        'img' => $home('bar.jpg',         $u('photo-1514933651103-005eec06c04b', 1400)), 'tall' => false],
        ];

        $bookingUrl = 'https://www.booking.com/hotel/ma/ha-tel-mounia.fr.html';
    @endphp

    <style>
        /* =========================================================
           MOUNIA — HOMEPAGE
        ========================================================= */

        .mounia-home {
            --m-green: #263b30;
            --m-green-dark: #1c2b23;
            --m-gold: #b49a68;
            --m-gold-deep: #7d6636;
            --m-gold-light: #d8c397;
            --m-cream: #f8f4eb;
            --m-white: #ffffff;
            --m-muted: #5f5a50;
            --m-serif: Georgia, 'Times New Roman', serif;
            --m-zellige: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='60' height='60' viewBox='0 0 60 60'%3E%3Cg fill='none' stroke='%23d8c397' stroke-opacity='.22' stroke-width='1'%3E%3Crect x='15' y='15' width='30' height='30'/%3E%3Crect x='15' y='15' width='30' height='30' transform='rotate(45 30 30)'/%3E%3Ccircle cx='30' cy='30' r='4'/%3E%3C/g%3E%3C/svg%3E");

            overflow: hidden;
            background: #fff;
            color: var(--m-green);
        }

        .mounia-home *,
        .mounia-home *::before,
        .mounia-home *::after {
            box-sizing: border-box;
        }

        .mounia-home img {
            display: block;
            max-width: 100%;
        }

        .mounia-container {
            width: min(1220px, calc(100% - 48px));
            margin: 0 auto;
        }

        /* ---------- Shared bits ---------- */

        .mounia-label {
            display: flex;
            align-items: center;
            gap: 13px;
            color: var(--m-gold);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .mounia-label::before {
            content: "";
            width: 36px;
            height: 1px;
            background: var(--m-gold);
        }

        .mounia-title {
            margin: 18px 0 0;
            color: var(--m-green);
            font-family: var(--m-serif);
            font-weight: 400;
            line-height: 1.04;
            letter-spacing: -1px;
            font-size: clamp(38px, 5vw, 64px);
        }

        .mounia-title em {
            color: var(--m-gold);
            font-style: italic;
        }

        .mounia-lead {
            margin: 22px 0 0;
            color: var(--m-muted);
            font-size: 15.5px;
            line-height: 1.95;
        }

        .mounia-btn {
            min-height: 54px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 0 30px;
            text-decoration: none;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.7px;
            text-transform: uppercase;
            transition: transform .3s ease, background .3s ease, border-color .3s ease, color .3s ease;
        }

        .mounia-btn svg,
        .mounia-btn i {
            width: 16px;
            height: 16px;
        }

        .mounia-btn-primary {
            background: var(--m-gold);
            color: #fff;
        }

        .mounia-btn-primary:hover {
            background: #9a8052;
            color: #fff;
            transform: translateY(-3px);
        }

        .mounia-btn-outline {
            color: #fff;
            border: 1px solid rgba(255, 255, 255, .35);
            background: rgba(255, 255, 255, .04);
            backdrop-filter: blur(10px);
        }

        .mounia-btn-outline:hover {
            color: var(--m-gold-light);
            border-color: var(--m-gold-light);
            transform: translateY(-3px);
        }

        .mounia-btn-dark {
            border: 1px solid var(--m-green);
            color: var(--m-green);
        }

        .mounia-btn-dark:hover {
            background: var(--m-green);
            color: #fff;
        }

        /* scroll reveal (only when JS is on) */
        .mounia-home.is-js .m-reveal {
            opacity: 0;
            transform: translateY(34px);
            transition: opacity .9s ease, transform .9s cubic-bezier(.2, .7, .2, 1);
            transition-delay: var(--d, 0s);
        }

        .mounia-home.is-js .m-reveal.is-in {
            opacity: 1;
            transform: none;
        }

        /* =========================================================
           HERO
        ========================================================= */

        .mounia-hero {
            position: relative;
            width: 100%;
            height: min(92vh, 900px);
            min-height: 680px;
            overflow: hidden;
            background: var(--m-green-dark);
        }

        .mounia-hero-media {
            position: absolute;
            inset: 0;
            isolation: isolate;
        }

        .mounia-hero-image {
            position: absolute;
            inset: -4%;
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
            background-color: var(--m-green);
            opacity: 0;
            transform: scale(1.08);
            will-change: opacity, transform;
            animation: mounia-slide 24s infinite ease-in-out;
        }

        .mounia-hero-image:nth-child(1) { animation-delay: 0s; }
        .mounia-hero-image:nth-child(2) { animation-delay: 8s; }
        .mounia-hero-image:nth-child(3) { animation-delay: 16s; }

        @keyframes mounia-slide {
            0%        { opacity: 0; transform: scale(1.12); }
            6%, 30%   { opacity: 1; transform: scale(1.04); }
            38%, 100% { opacity: 0; transform: scale(1.12); }
        }

        .mounia-hero-overlay {
            position: absolute;
            inset: 0;
            z-index: 3;
            background:
                linear-gradient(90deg, rgba(17, 27, 22, .88) 0%, rgba(17, 27, 22, .66) 34%, rgba(17, 27, 22, .24) 70%, rgba(17, 27, 22, .48) 100%),
                linear-gradient(180deg, rgba(0, 0, 0, .25) 0%, transparent 45%, rgba(0, 0, 0, .55) 100%);
        }

        .mounia-smoke {
            position: absolute;
            z-index: 4;
            width: 650px;
            height: 650px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 255, 255, .13) 0%, rgba(255, 255, 255, .055) 25%, rgba(255, 255, 255, 0) 70%);
            filter: blur(35px);
            opacity: .32;
            pointer-events: none;
        }

        .mounia-smoke-1 { left: -220px; bottom: -250px; animation: mounia-smoke-a 11s infinite ease-in-out; }
        .mounia-smoke-2 { right: -260px; top: -240px; width: 520px; height: 520px; opacity: .18; animation: mounia-smoke-b 15s infinite ease-in-out; }

        @keyframes mounia-smoke-a {
            0%, 100% { transform: translate3d(0, 0, 0) scale(1); }
            50%      { transform: translate3d(120px, -50px, 0) scale(1.15); }
        }

        @keyframes mounia-smoke-b {
            0%, 100% { transform: translate3d(0, 0, 0) scale(1); }
            50%      { transform: translate3d(-100px, 80px, 0) scale(1.2); }
        }

        .mounia-particles {
            position: absolute;
            inset: 0;
            z-index: 5;
            pointer-events: none;
            opacity: .5;
        }

        .mounia-particle {
            position: absolute;
            width: 2px;
            height: 2px;
            border-radius: 50%;
            background: rgba(216, 195, 151, .9);
            box-shadow: 0 0 10px rgba(216, 195, 151, .6);
            animation: mounia-particle 8s infinite ease-in-out;
        }

        .mounia-particle:nth-child(1) { left: 16%; top: 25%; animation-delay: 1s; }
        .mounia-particle:nth-child(2) { left: 28%; top: 62%; animation-delay: 3s; }
        .mounia-particle:nth-child(3) { left: 46%; top: 20%; animation-delay: 2s; }
        .mounia-particle:nth-child(4) { left: 65%; top: 36%; animation-delay: 5s; }
        .mounia-particle:nth-child(5) { left: 78%; top: 64%; animation-delay: 1.5s; }
        .mounia-particle:nth-child(6) { left: 87%; top: 30%; animation-delay: 4s; }

        @keyframes mounia-particle {
            0%, 100% { opacity: .15; transform: translateY(0); }
            50%      { opacity: .85; transform: translateY(-28px); }
        }

        .mounia-hero-content {
            position: relative;
            z-index: 10;
            height: 100%;
            width: min(1220px, calc(100% - 48px));
            margin: 0 auto;
            display: flex;
            align-items: center;
        }

        .mounia-hero-copy {
            max-width: 760px;
            padding-top: 55px;
        }

        .mounia-hero .mounia-label {
            color: var(--m-gold-light);
            letter-spacing: 4px;
            margin-bottom: 25px;
        }

        .mounia-hero .mounia-label::before {
            width: 48px;
        }

        .mounia-hero-title {
            margin: 0;
            color: #fff;
            font-family: var(--m-serif);
            font-size: clamp(58px, 8vw, 108px);
            font-weight: 400;
            line-height: .94;
            letter-spacing: -4px;
        }

        .mounia-hero-title span {
            display: block;
            color: var(--m-gold-light);
            font-style: italic;
            margin-left: 50px;
        }

        .mounia-hero-description {
            max-width: 560px;
            margin: 32px 0 0;
            color: rgba(255, 255, 255, .74);
            font-size: 16px;
            line-height: 1.9;
        }

        .mounia-hero-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-top: 38px;
        }

        .mounia-hero-side {
            position: absolute;
            right: 0;
            bottom: 70px;
            z-index: 10;
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .mounia-hero-location {
            color: rgba(255, 255, 255, .62);
            font-size: 10px;
            letter-spacing: 2px;
            text-transform: uppercase;
            writing-mode: vertical-rl;
            transform: rotate(180deg);
        }

        .mounia-scroll {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            color: rgba(255, 255, 255, .55);
            font-size: 9px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .mounia-scroll-line {
            width: 1px;
            height: 65px;
            background: linear-gradient(to bottom, var(--m-gold), transparent);
            animation: mounia-scroll 2s infinite ease-in-out;
        }

        @keyframes mounia-scroll {
            0%   { transform: scaleY(.35); transform-origin: top; }
            50%  { transform: scaleY(1); transform-origin: top; }
            100% { transform: scaleY(.35); transform-origin: bottom; }
        }

        /* =========================================================
           QUICK INFO BAR
        ========================================================= */

        .mounia-quick-info {
            position: relative;
            z-index: 12;
            width: min(1120px, calc(100% - 48px));
            margin: -46px auto 0;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            background: #fff;
            box-shadow: 0 22px 60px rgba(28, 43, 35, .14);
            border: 1px solid rgba(180, 154, 104, .2);
        }

        .mounia-quick-item {
            padding: 26px 24px;
            display: flex;
            gap: 15px;
            align-items: center;
            border-right: 1px solid rgba(38, 59, 48, .1);
        }

        .mounia-quick-item:last-child {
            border-right: 0;
        }

        .mounia-quick-icon {
            width: 44px;
            height: 44px;
            flex: 0 0 44px;
            display: grid;
            place-items: center;
            color: var(--m-gold);
            border: 1px solid rgba(180, 154, 104, .45);
            border-radius: 50%;
        }

        .mounia-quick-icon svg,
        .mounia-quick-icon i {
            width: 19px;
            height: 19px;
        }

        .mounia-quick-item strong {
            display: block;
            font-size: 13.5px;
            letter-spacing: .3px;
        }

        .mounia-quick-item span {
            display: block;
            margin-top: 4px;
            color: var(--m-muted);
            font-size: 11.5px;
            line-height: 1.5;
        }

        /* =========================================================
           INTRO
        ========================================================= */

        .mounia-intro {
            padding: 150px 0 120px;
            background: #fff;
        }

        .mounia-intro-grid {
            display: grid;
            grid-template-columns: .8fr 1.4fr;
            gap: 90px;
            align-items: start;
        }

        .mounia-intro h2 {
            max-width: 800px;
            margin: 0;
            font-family: var(--m-serif);
            font-weight: 400;
            line-height: 1;
            letter-spacing: -2px;
            font-size: clamp(42px, 5.6vw, 74px);
        }

        .mounia-intro h2 em {
            color: var(--m-gold);
        }

        .mounia-intro-text {
            max-width: 680px;
            margin-top: 34px;
            color: var(--m-muted);
            font-size: 16px;
            line-height: 2;
        }

        /* =========================================================
           ROOMS PREVIEW
        ========================================================= */

        .mounia-rooms {
            padding: 120px 0;
            background: var(--m-cream);
        }

        .mounia-section-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 40px;
            margin-bottom: 56px;
        }

        .mounia-section-head .mounia-title {
            max-width: 620px;
        }

        .mounia-room-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 26px;
        }

        .mounia-room-card {
            position: relative;
            display: block;
            height: 520px;
            overflow: hidden;
            color: #fff;
            text-decoration: none;
            background: var(--m-green);
        }

        .mounia-room-card img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 1.2s cubic-bezier(.2, .7, .2, 1);
        }

        .mounia-room-card:hover img {
            transform: scale(1.07);
        }

        .mounia-room-card::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(0deg, rgba(24, 37, 30, .92) 0%, rgba(24, 37, 30, .35) 45%, transparent 75%);
        }

        /* ---------- Visuel décoratif (sans photo) ---------- */

        .mounia-art {
            position: absolute;
            inset: 0;
            display: grid;
            place-items: start center;
            padding-top: 70px;
            background:
                radial-gradient(circle at 50% 30%, rgba(216, 195, 151, .30), transparent 60%),
                var(--m-zellige),
                linear-gradient(160deg, #2a4337, #1c2b23);
            transition: transform 1.2s cubic-bezier(.2, .7, .2, 1);
        }

        .mounia-room-card:hover .mounia-art {
            transform: scale(1.05);
        }

        .mounia-art-arch {
            width: 46%;
            aspect-ratio: 3 / 4.2;
            border: 1px solid rgba(216, 195, 151, .8);
            border-radius: 999px 999px 0 0;
            background: linear-gradient(180deg, rgba(216, 195, 151, .18), rgba(216, 195, 151, .02));
            box-shadow:
                0 0 0 10px rgba(216, 195, 151, .07),
                inset 0 0 60px rgba(216, 195, 151, .2);
        }

        .mounia-room-badge {
            position: absolute;
            top: 22px;
            left: 22px;
            z-index: 2;
            padding: 8px 14px;
            background: var(--m-gold);
            color: #fff;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.6px;
            text-transform: uppercase;
        }

        .mounia-room-body {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 2;
            padding: 30px 28px;
        }

        .mounia-room-body h3 {
            margin: 0;
            font: 400 27px/1.15 var(--m-serif);
        }

        .mounia-room-meta {
            display: flex;
            gap: 18px;
            margin-top: 14px;
            color: rgba(255, 255, 255, .78);
            font-size: 12.5px;
        }

        .mounia-room-meta span {
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .mounia-room-meta svg,
        .mounia-room-meta i {
            width: 15px;
            height: 15px;
            color: var(--m-gold-light);
        }

        .mounia-room-more {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-top: 20px;
            color: var(--m-gold-light);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.6px;
            text-transform: uppercase;
            transition: gap .3s ease;
        }

        .mounia-room-card:hover .mounia-room-more {
            gap: 16px;
        }

        .mounia-room-more svg,
        .mounia-room-more i {
            width: 15px;
            height: 15px;
        }

        /* =========================================================
           STORY
        ========================================================= */

        .mounia-story {
            padding: 130px 0;
            background: #fff;
        }

        .mounia-story-grid {
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            gap: 90px;
            align-items: center;
        }

        .mounia-story-visual {
            position: relative;
            padding: 0 40px 40px 0;
        }

        .mounia-story-main {
            position: relative;
            height: 660px;
            overflow: hidden;
            border-radius: 999px 999px 0 0;
            background: linear-gradient(160deg, var(--m-gold-light), var(--m-gold));
            box-shadow: 0 40px 70px -40px rgba(38, 59, 48, .55);
        }

        .mounia-story-main img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .mounia-story-frame {
            position: absolute;
            top: -16px;
            left: 18px;
            right: 58px;
            bottom: 40px;
            border: 1px solid rgba(180, 154, 104, .65);
            border-bottom: 0;
            border-radius: 999px 999px 0 0;
            pointer-events: none;
        }

        .mounia-story-small {
            position: absolute;
            right: 0;
            bottom: 0;
            width: 210px;
            height: 270px;
            overflow: hidden;
            border: 9px solid #fff;
            background: linear-gradient(160deg, var(--m-gold-light), var(--m-gold));
            box-shadow: 0 25px 60px rgba(0, 0, 0, .18);
        }

        .mounia-story-small img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .mounia-story-content p {
            margin: 0 0 20px;
            color: var(--m-muted);
            font-size: 15.5px;
            line-height: 2;
        }

        .mounia-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            margin-top: 42px;
            border-top: 1px solid rgba(38, 59, 48, .15);
            border-bottom: 1px solid rgba(38, 59, 48, .15);
        }

        .mounia-stat {
            padding: 24px 16px;
            border-right: 1px solid rgba(38, 59, 48, .15);
        }

        .mounia-stat:last-child {
            border-right: 0;
        }

        .mounia-stat strong {
            display: block;
            font: 400 30px var(--m-serif);
        }

        .mounia-stat span {
            display: block;
            margin-top: 6px;
            color: var(--m-muted);
            font-size: 10px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        /* =========================================================
           SERVICES (image cards)
        ========================================================= */

        .mounia-services {
            padding: 120px 0;
            background: var(--m-green);
        }

        .mounia-services .mounia-title {
            color: #fff;
        }

        .mounia-services .mounia-title em,
        .mounia-services .mounia-label {
            color: var(--m-gold-light);
        }

        .mounia-services .mounia-label::before {
            background: var(--m-gold-light);
        }

        .mounia-services .mounia-lead {
            color: rgba(255, 255, 255, .62);
            max-width: 480px;
            margin-top: 0;
        }

        .mounia-bento {
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            grid-template-rows: 300px 300px;
            gap: 24px;
        }

        .mounia-service-card {
            position: relative;
            overflow: hidden;
            color: #fff;
            background: var(--m-green-dark);
        }

        .mounia-service-card.is-tall {
            grid-row: span 2;
        }

        .mounia-service-card img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 1.2s cubic-bezier(.2, .7, .2, 1);
        }

        .mounia-service-card:hover img {
            transform: scale(1.06);
        }

        .mounia-service-card::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(0deg, rgba(24, 37, 30, .9) 0%, rgba(24, 37, 30, .25) 55%, transparent 80%);
        }

        .mounia-service-body {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 2;
            padding: 30px 30px 28px;
        }

        .mounia-service-body h3 {
            margin: 0;
            font: 400 clamp(24px, 2.6vw, 32px)/1.1 var(--m-serif);
        }

        .mounia-service-body p {
            max-width: 400px;
            margin: 10px 0 0;
            color: rgba(255, 255, 255, .74);
            font-size: 13.5px;
            line-height: 1.8;
        }

        .mounia-amenities {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            margin-top: 24px;
            border: 1px solid rgba(216, 195, 151, .22);
        }

        .mounia-amenity {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 24px 24px;
            border-right: 1px solid rgba(216, 195, 151, .22);
            color: #fff;
        }

        .mounia-amenity:last-child {
            border-right: 0;
        }

        .mounia-amenity svg,
        .mounia-amenity i {
            width: 22px;
            height: 22px;
            flex: 0 0 22px;
            color: var(--m-gold-light);
        }

        .mounia-amenity strong {
            display: block;
            font-size: 13.5px;
            font-weight: 600;
        }

        .mounia-amenity span {
            display: block;
            margin-top: 3px;
            color: rgba(255, 255, 255, .55);
            font-size: 11.5px;
        }

        .mounia-services-cta {
            margin-top: 44px;
            text-align: center;
        }

        /* =========================================================
           EXPERIENCE (parallax)
        ========================================================= */

        .mounia-experience {
            min-height: 520px;
            display: flex;
            align-items: center;
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-color: var(--m-green-dark);
        }

        .mounia-experience-content {
            max-width: 800px;
            margin: auto;
            text-align: center;
            padding: 100px 20px;
        }

        .mounia-experience-content .mounia-label {
            justify-content: center;
            color: var(--m-gold-light);
        }

        .mounia-experience-content h2 {
            margin: 22px 0;
            color: #fff;
            font: 400 clamp(46px, 7vw, 82px)/1 var(--m-serif);
        }

        .mounia-experience-content h2 em {
            color: var(--m-gold-light);
        }

        .mounia-experience-content p {
            max-width: 610px;
            margin: auto;
            color: rgba(255, 255, 255, .72);
            font-size: 15.5px;
            line-height: 1.9;
        }

        /* =========================================================
           LOCATION
        ========================================================= */

        .mounia-location {
            padding: 120px 0;
            background: var(--m-cream);
        }

        .mounia-location-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
        }

        .mounia-contact-list {
            list-style: none;
            padding: 0;
            margin: 30px 0;
        }

        .mounia-contact-list li {
            display: flex;
            gap: 18px;
            padding: 16px 0;
            border-bottom: 1px solid rgba(38, 59, 48, .12);
            font-size: 14.5px;
            line-height: 1.6;
        }

        .mounia-contact-list b {
            min-width: 100px;
            color: var(--m-gold-deep);
        }

        .mounia-location-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        /* Visuel façade : arc marocain + cadre doré */
        .mounia-location-visual {
            position: relative;
            min-height: 560px;
            overflow: hidden;
            border-radius: 999px 999px 0 0;
            background:
                radial-gradient(circle at 25% 20%, rgba(216, 195, 151, .28), transparent 55%),
                var(--m-zellige),
                linear-gradient(150deg, #2a4337, var(--m-green-dark));
            box-shadow: 0 40px 70px -40px rgba(38, 59, 48, .55);
        }

        .mounia-location-visual img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 40%;
        }

        .mounia-location-visual::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(0deg, rgba(28, 43, 35, .7), transparent 55%);
        }

        .mounia-location-visual::before {
            content: "";
            position: absolute;
            inset: 14px 14px 0 14px;
            z-index: 3;
            border: 1px solid rgba(216, 195, 151, .75);
            border-bottom: 0;
            border-radius: 999px 999px 0 0;
            pointer-events: none;
        }

        .mounia-location-note {
            position: absolute;
            left: 36px;
            right: 36px;
            bottom: 0;
            z-index: 2;
            padding: 26px 24px;
            text-align: center;
            background: rgba(28, 43, 35, .88);
            color: #fff;
            backdrop-filter: blur(12px);
        }

        .mounia-location-note strong {
            display: block;
            margin-bottom: 6px;
            color: var(--m-gold-light);
            font: 400 24px var(--m-serif);
        }

        .mounia-location-note span {
            color: rgba(255, 255, 255, .75);
            font-size: 12.5px;
        }

        /* =========================================================
           FINAL CTA
        ========================================================= */

        .mounia-final-cta {
            padding: 120px 0;
            background: var(--m-green-dark);
        }

        .mounia-final-cta-inner {
            max-width: 900px;
            margin: auto;
            text-align: center;
        }

        .mounia-final-cta .mounia-label {
            justify-content: center;
            color: var(--m-gold-light);
        }

        .mounia-final-cta h2 {
            margin: 20px 0;
            color: #fff;
            font: 400 clamp(46px, 7vw, 78px)/1 var(--m-serif);
        }

        .mounia-final-cta h2 em {
            color: var(--m-gold-light);
        }

        .mounia-final-cta p {
            max-width: 600px;
            margin: auto;
            color: rgba(255, 255, 255, .62);
            line-height: 1.9;
        }

        .mounia-final-cta .mounia-btn {
            margin-top: 36px;
        }

        /* =========================================================
           RESPONSIVE
        ========================================================= */

        @media (max-width: 1000px) {
            .mounia-room-grid {
                grid-template-columns: 1fr 1fr;
            }

            .mounia-room-card:last-child {
                grid-column: span 2;
                height: 440px;
            }

            .mounia-story-grid,
            .mounia-location-grid,
            .mounia-intro-grid {
                grid-template-columns: 1fr;
                gap: 56px;
            }

            .mounia-story-main {
                height: 560px;
            }

            .mounia-bento {
                grid-template-columns: 1fr 1fr;
                grid-template-rows: 280px 280px;
            }

            .mounia-amenities {
                grid-template-columns: repeat(2, 1fr);
            }

            .mounia-amenity:nth-child(2) {
                border-right: 0;
            }

            .mounia-amenity:nth-child(-n+2) {
                border-bottom: 1px solid rgba(216, 195, 151, .22);
            }

            .mounia-section-head {
                flex-direction: column;
                align-items: flex-start;
                gap: 22px;
            }
        }

        @media (max-width: 800px) {
            .mounia-quick-info {
                grid-template-columns: repeat(2, 1fr);
            }

            .mounia-quick-item:nth-child(2) {
                border-right: 0;
            }

            .mounia-quick-item:nth-child(-n+2) {
                border-bottom: 1px solid rgba(38, 59, 48, .1);
            }
        }

        @media (max-width: 700px) {
            .mounia-container,
            .mounia-hero-content {
                width: calc(100% - 32px);
            }

            .mounia-hero {
                min-height: 680px;
                height: 90vh;
            }

            .mounia-hero-title {
                font-size: 58px;
                letter-spacing: -2px;
            }

            .mounia-hero-title span {
                margin-left: 20px;
            }

            .mounia-hero-description {
                font-size: 14.5px;
            }

            .mounia-hero-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .mounia-btn {
                width: 100%;
            }

            .mounia-hero-side {
                display: none;
            }

            .mounia-quick-info {
                width: calc(100% - 28px);
                margin-top: -28px;
            }

            .mounia-quick-item {
                padding: 17px 12px;
                gap: 10px;
            }

            .mounia-quick-icon {
                width: 34px;
                height: 34px;
                flex-basis: 34px;
            }

            .mounia-quick-icon svg,
            .mounia-quick-icon i {
                width: 15px;
                height: 15px;
            }

            .mounia-quick-item strong {
                font-size: 11.5px;
            }

            .mounia-quick-item span {
                font-size: 10px;
            }

            .mounia-intro,
            .mounia-rooms,
            .mounia-story,
            .mounia-services,
            .mounia-location,
            .mounia-final-cta {
                padding: 80px 0;
            }

            .mounia-room-grid {
                grid-template-columns: 1fr;
            }

            .mounia-room-card,
            .mounia-room-card:last-child {
                grid-column: auto;
                height: 440px;
            }

            .mounia-story-main {
                height: 460px;
            }

            .mounia-story-small {
                width: 140px;
                height: 185px;
                border-width: 6px;
            }

            .mounia-story-visual {
                padding: 0 20px 28px 0;
            }

            .mounia-stats {
                grid-template-columns: 1fr;
            }

            .mounia-stat {
                border-right: 0;
                border-bottom: 1px solid rgba(38, 59, 48, .15);
            }

            .mounia-stat:last-child {
                border-bottom: 0;
            }

            .mounia-bento {
                grid-template-columns: 1fr;
                grid-template-rows: none;
                grid-auto-rows: 320px;
            }

            .mounia-service-card.is-tall {
                grid-row: auto;
            }

            .mounia-amenities {
                grid-template-columns: 1fr;
            }

            .mounia-amenity {
                border-right: 0;
                border-bottom: 1px solid rgba(216, 195, 151, .22);
            }

            .mounia-amenity:last-child {
                border-bottom: 0;
            }

            .mounia-experience {
                min-height: 560px;
                background-attachment: scroll;
            }

            .mounia-location-visual {
                min-height: 440px;
            }

            .mounia-location-actions {
                flex-direction: column;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .mounia-hero-image,
            .mounia-smoke,
            .mounia-particle,
            .mounia-scroll-line {
                animation: none !important;
            }

            .mounia-hero-image:first-child {
                opacity: 1 !important;
                transform: none !important;
            }

            .mounia-home.is-js .m-reveal {
                opacity: 1;
                transform: none;
                transition: none;
            }
        }
    </style>

    <div class="mounia-home" id="mounia-home">

        {{-- =====================================================
             HERO
        ====================================================== --}}
        <section class="mounia-hero">

            <div class="mounia-hero-media">
                @foreach ($heroImages as $heroImage)
                    <div class="mounia-hero-image" style="background-image: url('{{ $heroImage }}');"></div>
                @endforeach
            </div>

            <div class="mounia-hero-overlay"></div>
            <div class="mounia-smoke mounia-smoke-1"></div>
            <div class="mounia-smoke mounia-smoke-2"></div>

            <div class="mounia-particles" aria-hidden="true">
                <span class="mounia-particle"></span><span class="mounia-particle"></span>
                <span class="mounia-particle"></span><span class="mounia-particle"></span>
                <span class="mounia-particle"></span><span class="mounia-particle"></span>
            </div>

            <div class="mounia-hero-content">
                <div class="mounia-hero-copy">

                    <div class="mounia-label">Hôtel Mounia · Fès</div>

                    <h1 class="mounia-hero-title">
                        Bienvenue à
                        <span>l'Hôtel Mounia.</span>
                    </h1>

                    <p class="mounia-hero-description">
                        À la Ville Nouvelle de Fès, profitez d'un séjour confortable,
                        d'une cuisine marocaine et internationale,
                        et d'espaces dédiés à la détente.
                    </p>

                    <div class="mounia-hero-actions">
                        <a href="{{ url('/rooms#reservation') }}" class="mounia-btn mounia-btn-primary">
                            Voir les disponibilités
                        </a>
                        <a href="#hotel" class="mounia-btn mounia-btn-outline">
                            Découvrir l'hôtel
                        </a>
                    </div>
                </div>

                <div class="mounia-hero-side">
                    <div class="mounia-hero-location">Fès · Maroc</div>
                    <div class="mounia-scroll">
                        <span>Explorer</span>
                        <div class="mounia-scroll-line"></div>
                    </div>
                </div>
            </div>
        </section>

        {{-- QUICK INFO --}}
        <section class="mounia-quick-info m-reveal" aria-label="Informations principales">
            <div class="mounia-quick-item">
                <div class="mounia-quick-icon"><i data-lucide="map-pin"></i></div>
                <div><strong>Ville Nouvelle</strong><span>60 Boulevard Zerktouny, Fès</span></div>
            </div>
            <div class="mounia-quick-item">
                <div class="mounia-quick-icon"><i data-lucide="star"></i></div>
                <div><strong>Hôtel 3 étoiles</strong><span>Établissement référencé à Fès</span></div>
            </div>
            <div class="mounia-quick-item">
                <div class="mounia-quick-icon"><i data-lucide="clock"></i></div>
                <div><strong>Réception 24h/24</strong><span>Accueil à toute heure</span></div>
            </div>
            <div class="mounia-quick-item">
                <div class="mounia-quick-icon"><i data-lucide="flower-2"></i></div>
                <div><strong>Spa & Hammam</strong><span>Un espace dédié à la détente</span></div>
            </div>
        </section>

        {{-- =====================================================
             INTRO
        ====================================================== --}}
        <section id="hotel" class="mounia-intro">
            <div class="mounia-container">
                <div class="mounia-intro-grid">

                    <div class="m-reveal">
                        <div class="mounia-label">L'esprit Mounia</div>
                    </div>

                    <div class="m-reveal" style="--d:.1s">
                        <h2>
                            Un séjour au cœur de la
                            Ville Nouvelle de
                            <em>Fès.</em>
                        </h2>

                        <p class="mounia-intro-text">
                            Situé au 60 Boulevard Zerktouny, dans le quartier de la Ville Nouvelle,
                            l'Hôtel Mounia vous accueille dans un décor d'inspiration marocaine,
                            avec zellige et détails traditionnels.
                            <br><br>
                            L'établissement propose des chambres climatisées,
                            un restaurant, un bar ainsi qu'un espace bien-être
                            avec spa et hammam pour profiter pleinement de votre séjour.
                        </p>
                    </div>

                </div>
            </div>
        </section>

        {{-- =====================================================
             ROOMS PREVIEW
        ====================================================== --}}
        <section class="mounia-rooms" id="chambres">
            <div class="mounia-container">

                <div class="mounia-section-head m-reveal">
                    <div>
                        <div class="mounia-label">Chambres & Suites</div>
                        <h2 class="mounia-title">Choisissez votre <em>espace.</em></h2>
                    </div>
                    <a href="{{ url('/rooms') }}" class="mounia-btn mounia-btn-dark">
                        Toutes les chambres
                        <i data-lucide="arrow-up-right"></i>
                    </a>
                </div>

                <div class="mounia-room-grid">
                    @foreach ($rooms as $i => $r)
                        <a href="{{ url('/rooms') }}" class="mounia-room-card m-reveal" style="--d: {{ $i * 0.12 }}s">
                            @if ($r['img'])
                                <img src="{{ $r['img'] }}" alt="{{ $r['name'] }}" loading="lazy" decoding="async"
                                    onerror="this.remove()">
                            @else
                                <div class="mounia-art" aria-hidden="true">
                                    <div class="mounia-art-arch"></div>
                                </div>
                            @endif

                            @if ($r['badge'])
                                <span class="mounia-room-badge">{{ $r['badge'] }}</span>
                            @endif

                            <div class="mounia-room-body">
                                <h3>{{ $r['name'] }}</h3>
                                <div class="mounia-room-meta">
                                    <span><i data-lucide="ruler"></i>{{ $r['meta'][0] }}</span>
                                    <span><i data-lucide="users"></i>{{ $r['meta'][1] }}</span>
                                </div>
                                <span class="mounia-room-more">
                                    Découvrir <i data-lucide="arrow-right"></i>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>

            </div>
        </section>

        {{-- =====================================================
             STORY
        ====================================================== --}}
        <section class="mounia-story">
            <div class="mounia-container">
                <div class="mounia-story-grid">

                    <div class="mounia-story-visual m-reveal">
                        <div class="mounia-story-frame"></div>
                        <div class="mounia-story-main">
                            <img src="{{ $storyMain }}" alt="Ambiance de l'Hôtel Mounia" loading="lazy"
                                decoding="async" onerror="this.remove()">
                        </div>
                        <div class="mounia-story-small">
                            <img src="{{ $storySmall }}" alt="" loading="lazy" decoding="async"
                                onerror="this.remove()">
                        </div>
                    </div>

                    <div class="mounia-story-content m-reveal" style="--d:.12s">
                        <div class="mounia-label">Confort & hospitalité</div>

                        <h2 class="mounia-title">
                            Tout pour profiter<br>
                            <em>de votre séjour.</em>
                        </h2>

                        <p class="mounia-lead">
                            Commencez la journée avec le petit-déjeuner,
                            puis partez découvrir Fès. À votre retour,
                            retrouvez le confort de votre chambre
                            et les espaces de détente de l'hôtel.
                        </p>

                        <p>
                            Pour vos moments gourmands, le restaurant Délice propose
                            des spécialités marocaines et internationales.
                            L'hôtel dispose également d'un bar,
                            d'un spa et d'un hammam.
                        </p>

                        <div class="mounia-stats">
                            <div class="mounia-stat"><strong>Fès</strong><span>Maroc</span></div>
                            <div class="mounia-stat"><strong>60</strong><span>Boulevard Zerktouny</span></div>
                            <div class="mounia-stat"><strong>24h/24</strong><span>Réception</span></div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        {{-- =====================================================
             SERVICES
        ====================================================== --}}
        <section class="mounia-services" id="services">
            <div class="mounia-container">

                <div class="mounia-section-head m-reveal">
                    <div>
                        <div class="mounia-label">Services & équipements</div>
                        <h2 class="mounia-title">Le confort au fil de <em>votre séjour.</em></h2>
                    </div>
                    <p class="mounia-lead">
                        Restauration, détente et équipements essentiels :
                        tout ce qu'il faut pour un séjour agréable à Fès.
                    </p>
                </div>

                <div class="mounia-bento">
                    @foreach ($services as $i => $s)
                        <article class="mounia-service-card {{ $s['tall'] ? 'is-tall' : '' }} m-reveal"
                            style="--d: {{ $i * 0.12 }}s">
                            <img src="{{ $s['img'] }}" alt="{{ $s['title'] }}" loading="lazy" decoding="async"
                                onerror="this.remove()">
                            <div class="mounia-service-body">
                                <h3>{{ $s['title'] }}</h3>
                                <p>{{ $s['text'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mounia-amenities m-reveal">
                    <div class="mounia-amenity">
                        <i data-lucide="coffee"></i>
                        <div><strong>Petit-déjeuner</strong><span>Pour bien commencer la journée</span></div>
                    </div>
                    <div class="mounia-amenity">
                        <i data-lucide="wifi"></i>
                        <div><strong>Wi-Fi gratuit</strong><span>Dans tout l'établissement</span></div>
                    </div>
                    <div class="mounia-amenity">
                        <i data-lucide="snowflake"></i>
                        <div><strong>Climatisation</strong><span>Chambres climatisées</span></div>
                    </div>
                    <div class="mounia-amenity">
                        <i data-lucide="concierge-bell"></i>
                        <div><strong>Réception 24h/24</strong><span>Accueil à toute heure</span></div>
                    </div>
                </div>

                <div class="mounia-services-cta m-reveal">
                    <a href="{{ url('/services') }}" class="mounia-btn mounia-btn-primary">
                        Tous nos services
                        <i data-lucide="arrow-up-right"></i>
                    </a>
                </div>

            </div>
        </section>

        {{-- =====================================================
             EXPERIENCE
        ====================================================== --}}
        <section class="mounia-experience"
            style="background-image: linear-gradient(rgba(28,43,35,.72), rgba(28,43,35,.78)), url('{{ $experience }}');">
            <div class="mounia-experience-content m-reveal">
                <div class="mounia-label">L'expérience</div>
                <h2>Fès commence <em>ici.</em></h2>
                <p>
                    Explorez les monuments, les ruelles et l'artisanat de Fès.
                    L'hôtel se trouve dans la Ville Nouvelle, à environ 2 km
                    du Palais Royal et de la synagogue Ibn Danan.
                </p>
            </div>
        </section>

        {{-- =====================================================
             LOCATION & CONTACT
        ====================================================== --}}
        <section class="mounia-location" id="contact">
            <div class="mounia-container">
                <div class="mounia-location-grid">

                    <div class="m-reveal">
                        <div class="mounia-label">Nous trouver</div>
                        <h2 class="mounia-title">Votre adresse à <em>Fès.</em></h2>
                        <p class="mounia-lead">
                            L'Hôtel Mounia est situé dans le quartier de la Ville Nouvelle.
                            Son emplacement permet de rejoindre plusieurs lieux connus de la ville
                            et de profiter des commerces et transports du quartier.
                        </p>

                        <ul class="mounia-contact-list">
                            <li><b>Adresse</b><span>60 Boulevard Zerktouny, Fès 30050, Maroc</span></li>
                            <li><b>Téléphone</b><span>+212 5 35 62 48 38</span></li>
                            <li><b>À proximité</b><span>Palais Royal et synagogue Ibn Danan à environ 2 km</span></li>
                        </ul>

                        <div class="mounia-location-actions">
                            <a class="mounia-btn mounia-btn-dark"
                                href="https://www.google.com/maps/search/?api=1&query=Hotel+Mounia+60+Boulevard+Zerktouny+Fes"
                                target="_blank" rel="noopener">
                                <i data-lucide="map-pin"></i> Voir sur Google Maps
                            </a>
                            <a class="mounia-btn mounia-btn-dark" href="tel:+212535624838">
                                <i data-lucide="phone"></i> Appeler l'hôtel
                            </a>
                        </div>
                    </div>

                    <div class="mounia-location-visual m-reveal" style="--d:.12s" role="img"
                        aria-label="Hôtel Mounia à Fès">
                        @if ($entrance)
                            <img src="{{ $entrance }}" alt="" loading="lazy" decoding="async"
                                onerror="this.remove()">
                        @endif
                        <div class="mounia-location-note">
                            <strong>Hôtel Mounia · Fès</strong>
                            <span>60 Boulevard Zerktouny · Ville Nouvelle · Maroc</span>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        {{-- =====================================================
             FINAL CTA
        ====================================================== --}}
        <section id="reservation" class="mounia-final-cta">
            <div class="mounia-container">
                <div class="mounia-final-cta-inner m-reveal">
                    <div class="mounia-label">Votre séjour commence ici</div>
                    <h2>Prêt à découvrir <em>Fès ?</em></h2>
                    <p>
                        Consultez les disponibilités et les conditions de réservation
                        de l'Hôtel Mounia à Fès.
                    </p>
                    <a href="{{ $bookingUrl }}" target="_blank" rel="noopener noreferrer"
                        class="mounia-btn mounia-btn-primary">
                        Réserver sur Booking.com
                        <i data-lucide="arrow-up-right"></i>
                    </a>
                </div>
            </div>
        </section>

    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var page = document.getElementById('mounia-home');
                if (!page) return;

                // Lucide icons
                if (typeof lucide !== 'undefined') {
                    lucide.createIcons();
                }

                // Scroll reveal
                var items = page.querySelectorAll('.m-reveal');
                var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

                if (!('IntersectionObserver' in window) || reduce) {
                    return;
                }

                page.classList.add('is-js');

                var io = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-in');
                            io.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });

                items.forEach(function (el) { io.observe(el); });
            });
        </script>
    @endpush

@endsection
