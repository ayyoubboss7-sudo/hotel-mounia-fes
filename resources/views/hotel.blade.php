@extends('layouts.app')

@section('title', "L'Hôtel | Hôtel Mounia Fès")

@php
    // Numéro trouvé sur des sites tiers (Booking le cache) : à vérifier avec l'hôtel
    $phone = '+212535624838';
    $phoneLabel = '+212 535 624 838';
    $bookingUrl = 'https://www.booking.com/hotel/ma/ha-tel-mounia.fr.html';
@endphp

@push('styles')
<style>
    :root {
        --navy: #14213d; --navy-d: #0a1226;
        --gold: #c2a05a; --gold-l: #e0c88f;
        --ivory: #f8f6f1; --text: #1f2a44;
        --serif: 'Cormorant Garamond', Georgia, serif;
        --sans: 'Montserrat', system-ui, sans-serif;
    }
    body { background: var(--ivory); font-family: var(--sans); color: var(--text); }
    .h-wrap { width: min(1240px, 92%); margin: 0 auto; }

    .reveal { opacity: 0; transform: translateY(40px); transition: opacity 1s ease, transform 1s ease; }
    .reveal.visible { opacity: 1; transform: none; }
    .reveal.d1 { transition-delay: .15s; } .reveal.d2 { transition-delay: .3s; } .reveal.d3 { transition-delay: .45s; }

    .h-eyebrow { display: inline-flex; align-items: center; gap: 18px; font-size: .72rem; letter-spacing: .42em; text-transform: uppercase; color: var(--gold); }
    .h-eyebrow::before { content: ""; width: 46px; height: 1px; background: var(--gold); }
    .h-eyebrow.center::after { content: ""; width: 46px; height: 1px; background: var(--gold); }
    .h-eyebrow.light { color: var(--gold-l); }

    .h-head { text-align: center; max-width: 680px; margin: 0 auto 70px; }
    .h-head h2 { margin: 22px 0 0; font-family: var(--serif); font-weight: 500; font-size: clamp(2.4rem, 5vw, 4rem); line-height: 1.05; color: var(--navy); }
    .h-head h2 em { color: var(--gold); font-weight: 400; }
    .h-head p { margin-top: 22px; line-height: 1.9; color: #6b7590; font-weight: 300; }

    .h-btn { position: relative; overflow: hidden; display: inline-flex; align-items: center; gap: 14px; padding: 19px 40px; font: 600 .72rem var(--sans); letter-spacing: .3em; text-transform: uppercase; border: 1px solid var(--gold); transition: all .4s; color: #fff; }
    .h-btn.fill { background: var(--gold); color: var(--navy-d); }
    .h-btn.fill:hover { background: transparent; color: #fff; }
    .h-btn.line:hover { background: var(--gold); color: var(--navy-d); }
    .h-btn i { width: 16px; height: 16px; }
    .h-btn.fill::after { content: ""; position: absolute; top: 0; left: -120%; width: 55%; height: 100%; background: linear-gradient(100deg, transparent, rgba(255,255,255,.4), transparent); transform: skewX(-20deg); animation: shine 4.5s 3s infinite; pointer-events: none; }
    @keyframes shine { 0% { left: -120%; } 28%, 100% { left: 170%; } }
    .h-cta { margin-top: 42px; display: flex; gap: 16px; flex-wrap: wrap; }

    /* =====================================================
       HERO (ivoire + navy + or, arche marocaine)
       ===================================================== */
    .h-hero { position: relative; min-height: 100vh; display: flex; flex-direction: column; background: var(--ivory); color: var(--navy); overflow: hidden; }

    /* bande navy derrière le header (menu en texte blanc) */
    .h-hero::before { content: ""; position: absolute; top: 0; left: 0; right: 0; height: 92px; background: var(--navy-d); z-index: 1; }

    /* lueur dorée lente */
    .h-hero::after {
        content: ""; position: absolute; inset: -12%; z-index: 0; pointer-events: none;
        background:
            radial-gradient(circle at 15% 35%, rgba(194,160,90,.18), transparent 42%),
            radial-gradient(circle at 85% 70%, rgba(20,33,61,.10), transparent 45%);
        animation: glowMove 16s ease-in-out infinite alternate;
    }
    @keyframes glowMove { from { transform: translate(-3%, -2%) scale(1); } to { transform: translate(4%, 3%) scale(1.08); } }

    .h-hero-main { position: relative; z-index: 2; flex: 1; display: flex; align-items: center; padding: 150px 0 70px; }
    .h-hero-grid { display: grid; grid-template-columns: 1.15fr .85fr; gap: 80px; align-items: center; width: min(1240px, 92%); margin: 0 auto; }
    @media (max-width: 960px) { .h-hero-grid { grid-template-columns: 1fr; gap: 60px; text-align: center; } .h-hero-text .h-cta { justify-content: center; } }

    @keyframes fadeDown { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: none; } }
    @keyframes fadeUp   { from { opacity: 0; transform: translateY(26px); }  to { opacity: 1; transform: none; } }

    .h-hero .h-eyebrow { animation: fadeDown 1s .2s cubic-bezier(.2,.8,.2,1) both; }

    /* titre : lettres animées */
    .h-hero h1 { margin: 30px 0 0; font-family: var(--serif); font-weight: 500; font-size: clamp(3.8rem, 9vw, 8.6rem); line-height: .88; letter-spacing: -.01em; color: var(--navy); }
    .h-hero h1 .line { display: block; overflow: hidden; padding: .04em .1em .14em; }
    .h-hero h1 .gold { color: var(--gold); font-style: italic; font-weight: 400; }
    .h-hero h1 .ch { display: inline-block; animation: chUp 1.1s cubic-bezier(.2,.8,.2,1) both; animation-delay: calc(.4s + var(--i) * .08s); }
    @keyframes chUp { from { transform: translateY(115%) rotate(6deg); opacity: 0; } to { transform: none; opacity: 1; } }

    .h-hero p.lead { max-width: 520px; margin-top: 30px; line-height: 2; font-size: 1rem; color: #4a5470; font-weight: 300; animation: fadeUp 1s 1.4s cubic-bezier(.2,.8,.2,1) both; }
    @media (max-width: 960px) { .h-hero p.lead { margin-left: auto; margin-right: auto; } }

    .h-hero .h-cta { animation: fadeUp 1s 1.65s cubic-bezier(.2,.8,.2,1) both; }
    .h-hero .h-btn { color: var(--navy); border-color: var(--navy); }
    .h-hero .h-btn.fill { background: var(--navy); color: #fff; }
    .h-hero .h-btn.fill:hover { background: var(--gold); border-color: var(--gold); color: var(--navy-d); }
    .h-hero .h-btn.line:hover { background: var(--navy); color: #fff; }

    /* ----- ARCHE MAROCAINE ----- */
    .h-arch-wrap { position: relative; width: min(420px, 100%); margin: 0 auto; animation: fadeUp 1.2s .5s cubic-bezier(.2,.8,.2,1) both; }
    .h-arch-wrap::before { /* arche décalée en contour or */
        content: ""; position: absolute; inset: -18px -18px 18px 18px; border: 1px solid var(--gold); border-radius: 999px 999px 0 0; z-index: 0;
    }
    .h-arch {
        position: relative; z-index: 1; aspect-ratio: 3 / 4.1; border-radius: 999px 999px 0 0; overflow: hidden; color: #fff;
        display: flex; flex-direction: column; align-items: center; justify-content: flex-end; text-align: center; padding: 0 30px 56px;
        background:
            radial-gradient(circle at 50% 30%, rgba(194,160,90,.28), transparent 55%),
            linear-gradient(180deg, #1b2c52 0%, #14213d 55%, #0a1226 100%);
        box-shadow: 0 40px 90px rgba(10,18,38,.35);
        animation: archIn 1.6s .4s cubic-bezier(.2,.8,.2,1) both;
    }
    @keyframes archIn { from { clip-path: inset(100% 0 0 0); } to { clip-path: inset(0 0 0 0); } }
    .h-arch::before { content: ""; position: absolute; inset: 14px 14px 0; border: 1px solid rgba(224,200,143,.55); border-radius: 999px 999px 0 0; pointer-events: none; }

    .h-star { position: absolute; top: 15%; left: 50%; width: 46%; transform: translateX(-50%); animation: spin 40s linear infinite; }
    @keyframes spin { to { transform: translateX(-50%) rotate(360deg); } }
    .h-arch .score { position: relative; z-index: 2; font-family: var(--serif); font-size: clamp(4.4rem, 8vw, 6.4rem); font-weight: 500; line-height: 1; color: var(--gold-l); }
    .h-arch .score-l { position: relative; z-index: 2; margin-top: 10px; font-size: .7rem; letter-spacing: .3em; text-transform: uppercase; }
    .h-arch .score-s { position: relative; z-index: 2; margin-top: 8px; font-size: .8rem; color: rgba(255,255,255,.65); }

    .h-float { position: absolute; z-index: 3; left: -26px; bottom: 44px; background: #fff; padding: 18px 24px; box-shadow: 0 25px 60px rgba(10,18,38,.22); border-left: 3px solid var(--gold); animation: floaty 6s ease-in-out infinite; }
    .h-float small { display: block; font-size: .58rem; letter-spacing: .28em; text-transform: uppercase; color: var(--gold); font-weight: 600; }
    .h-float b { display: block; margin-top: 4px; font-family: var(--serif); font-size: 1.3rem; font-weight: 500; color: var(--navy); }
    @keyframes floaty { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-14px); } }
    @media (max-width: 960px) { .h-float { left: 4px; } }

    /* bande d'infos en bas */
    .h-info-row { position: relative; z-index: 2; background: #fff; border-top: 1px solid rgba(194,160,90,.5); animation: riseIn 1.1s 1.9s cubic-bezier(.2,.8,.2,1) both; }
    @keyframes riseIn { from { opacity: 0; transform: translateY(60px); } to { opacity: 1; transform: none; } }
    .h-info-row-grid { display: grid; grid-template-columns: repeat(4, 1fr); }
    @media (max-width: 900px) { .h-info-row-grid { grid-template-columns: repeat(2, 1fr); } }
    .h-ir { padding: 30px 26px; text-align: center; border-right: 1px solid rgba(20,33,61,.1); }
    .h-ir:last-child { border-right: 0; }
    @media (max-width: 900px) { .h-ir { border-bottom: 1px solid rgba(20,33,61,.1); } .h-ir:nth-child(2) { border-right: 0; } }
    .h-ir small { display: block; font-size: .6rem; letter-spacing: .28em; text-transform: uppercase; color: var(--gold); font-weight: 600; }
    .h-ir b { display: block; margin-top: 8px; font-family: var(--serif); font-size: 1.35rem; font-weight: 500; color: var(--navy); line-height: 1.25; }

    @media (prefers-reduced-motion: reduce) {
        .h-hero *, .h-hero::after, .h-btn.fill::after { animation: none !important; }
        .h-arch { clip-path: none; }
        .reveal { opacity: 1; transform: none; transition: none; }
    }

    /* ===== STORY ===== */
    .h-story { padding: 130px 0; }
    .h-story-grid { display: grid; grid-template-columns: 1.05fr .95fr; gap: 90px; align-items: center; }
    @media (max-width: 960px) { .h-story-grid { grid-template-columns: 1fr; gap: 60px; } }
    .h-story h2 { margin: 22px 0 0; font-family: var(--serif); font-weight: 500; font-size: clamp(2.4rem, 5vw, 4.2rem); line-height: 1.02; color: var(--navy); }
    .h-story h2 em { color: var(--gold); font-weight: 400; }
    .h-story p { margin-top: 26px; line-height: 2; color: #4a5470; font-weight: 300; }
    .h-img-stack { position: relative; padding: 0 0 70px 70px; }
    .h-img-stack .main { width: 100%; aspect-ratio: 4/5; object-fit: cover; display: block; box-shadow: 0 30px 80px rgba(10,18,38,.22); background: var(--navy); }
    .h-img-stack .small { position: absolute; left: 0; bottom: 0; width: 52%; aspect-ratio: 1; object-fit: cover; border: 10px solid var(--ivory); box-shadow: 0 20px 60px rgba(10,18,38,.25); background: var(--navy); }
    @media (max-width: 600px) { .h-img-stack { padding: 0 0 50px 30px; } }

    /* ===== FIGURES ===== */
    .h-figures { background: var(--navy); color: #fff; padding: 90px 0; }
    .h-fig-grid { display: grid; grid-template-columns: repeat(4, 1fr); text-align: center; }
    @media (max-width: 800px) { .h-fig-grid { grid-template-columns: repeat(2, 1fr); row-gap: 50px; } }
    .h-fig { padding: 0 20px; border-right: 1px solid rgba(255,255,255,.14); }
    .h-fig:last-child { border-right: 0; }
    @media (max-width: 800px) { .h-fig:nth-child(2) { border-right: 0; } }
    .h-fig strong { display: block; font-family: var(--serif); font-weight: 500; font-size: clamp(2.8rem, 5vw, 4.4rem); color: var(--gold-l); line-height: 1; }
    .h-fig span { display: block; margin-top: 14px; font-size: .68rem; letter-spacing: .3em; text-transform: uppercase; color: rgba(255,255,255,.75); }

    /* ===== SERVICES ===== */
    .h-serv { padding: 130px 0 110px; }
    .h-serv-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; }
    @media (max-width: 1000px) { .h-serv-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 520px) { .h-serv-grid { grid-template-columns: 1fr; } }
    .h-serv-item { background: #fff; padding: 44px 28px; text-align: center; border-bottom: 3px solid transparent; transition: transform .5s, border-color .5s, box-shadow .5s; }
    .h-serv-item:hover { transform: translateY(-8px); border-color: var(--gold); box-shadow: 0 25px 60px rgba(10,18,38,.13); }
    .h-serv-item i { width: 34px; height: 34px; color: var(--gold); stroke-width: 1.2; transition: transform .6s; }
    .h-serv-item:hover i { transform: scale(1.18) rotate(-6deg); }
    .h-serv-item h3 { margin: 22px 0 0; font-family: var(--serif); font-size: 1.5rem; font-weight: 500; color: var(--navy); }

    /* ===== ROOMS ===== */
    .h-rooms { padding: 0 0 120px; }
    .h-room-list { border-top: 1px solid rgba(20,33,61,.2); }
    .h-room {
        display: grid; grid-template-columns: 60px 1.3fr 1.5fr auto; gap: 30px; align-items: center;
        padding: 38px 10px; border-bottom: 1px solid rgba(20,33,61,.2); color: var(--navy);
        transition: background .5s, padding .5s;
    }
    .h-room:hover { background: #fff; padding-left: 32px; padding-right: 32px; }
    .h-room .n { font-family: var(--serif); font-size: 1.3rem; color: var(--gold); }
    .h-room h3 { margin: 0; font-family: var(--serif); font-size: clamp(1.7rem, 3vw, 2.3rem); font-weight: 500; line-height: 1.1; }
    .h-room p { margin: 0; color: #6b7590; font-size: .92rem; line-height: 1.8; font-weight: 300; }
    .h-room .cap { display: inline-flex; align-items: center; gap: 14px; font-size: .64rem; letter-spacing: .26em; text-transform: uppercase; color: var(--gold); font-weight: 600; white-space: nowrap; }
    .h-room .cap i { width: 18px; height: 18px; transition: transform .4s; }
    .h-room:hover .cap i { transform: translate(5px, -5px); }
    @media (max-width: 800px) {
        .h-room { grid-template-columns: 40px 1fr; gap: 8px 16px; padding: 30px 6px; }
        .h-room p, .h-room .cap { grid-column: 2; }
    }
    .h-rooms-note { margin-top: 34px; text-align: center; color: #6b7590; font-size: .9rem; line-height: 1.9; font-weight: 300; }

    /* ===== AVIS ===== */
    .h-rate { background: #fff; padding: 120px 0; }
    .h-rate-grid { display: grid; grid-template-columns: .8fr 1.2fr; gap: 80px; align-items: center; }
    @media (max-width: 900px) { .h-rate-grid { grid-template-columns: 1fr; gap: 50px; } }
    .h-score { text-align: center; padding: 60px 30px; background: var(--navy); color: #fff; }
    .h-score strong { display: block; font-family: var(--serif); font-size: 7rem; font-weight: 500; line-height: 1; color: var(--gold-l); }
    .h-score span { display: block; margin-top: 14px; font-size: .7rem; letter-spacing: .3em; text-transform: uppercase; }
    .h-score small { display: block; margin-top: 10px; color: rgba(255,255,255,.7); font-size: .8rem; }
    .h-bars > div { margin-bottom: 22px; }
    .h-bars label { display: flex; justify-content: space-between; font-size: .72rem; letter-spacing: .2em; text-transform: uppercase; color: var(--text); margin-bottom: 9px; }
    .h-bars label b { color: var(--gold); font-family: var(--serif); font-size: 1.2rem; letter-spacing: 0; }
    .h-bar-track { height: 4px; background: rgba(20,33,61,.12); }
    .h-bar-fill { height: 100%; width: 0; background: var(--gold); transition: width 1.6s ease; }
    .h-rate-src { margin-top: 10px; font-size: .75rem; color: #8a92a8; }

    /* ===== INFOS PRATIQUES ===== */
    .h-info { padding: 120px 0; }
    .h-info-grid { display: grid; grid-template-columns: repeat(3, 1fr); background: #fff; box-shadow: 0 30px 80px rgba(10,18,38,.1); }
    @media (max-width: 900px) { .h-info-grid { grid-template-columns: 1fr; } }
    .h-info-col { padding: 50px 40px; border-right: 1px solid rgba(20,33,61,.1); }
    .h-info-col:last-child { border-right: 0; }
    .h-info-col h3 { margin: 0 0 26px; font-family: var(--serif); font-size: 1.8rem; font-weight: 500; color: var(--navy); }
    .h-info-col div { padding: 14px 0; border-bottom: 1px solid rgba(20,33,61,.09); font-size: .9rem; line-height: 1.7; }
    .h-info-col div:last-child { border-bottom: 0; }
    .h-info-col b { display: block; font-size: .62rem; letter-spacing: .26em; text-transform: uppercase; color: var(--gold); margin-bottom: 4px; font-weight: 600; }
    .h-info-col span { color: #4a5470; font-weight: 300; }

    /* ===== LOCATION ===== */
    .h-loc { padding: 0 0 120px; }
    .h-loc-grid { display: grid; grid-template-columns: .9fr 1.1fr; gap: 70px; align-items: center; }
    @media (max-width: 960px) { .h-loc-grid { grid-template-columns: 1fr; gap: 50px; } }
    .h-loc h2 { margin: 22px 0 0; font-family: var(--serif); font-weight: 500; font-size: clamp(2.2rem, 4.5vw, 3.6rem); line-height: 1.05; color: var(--navy); }
    .h-loc h2 em { color: var(--gold); font-weight: 400; }
    .h-loc-addr { margin-top: 22px; line-height: 1.9; color: #4a5470; font-weight: 300; }
    .h-dist { margin-top: 30px; }
    .h-dist div { display: flex; justify-content: space-between; align-items: baseline; padding: 14px 0; border-bottom: 1px solid rgba(20,33,61,.12); font-size: .92rem; }
    .h-dist b { font-family: var(--serif); font-size: 1.3rem; font-weight: 500; color: var(--gold); }
    .h-dist-note { margin-top: 14px; font-size: .75rem; color: #8a92a8; }
    .h-map { height: 560px; box-shadow: 0 30px 80px rgba(10,18,38,.18); }
    .h-map iframe { width: 100%; height: 100%; border: 0; filter: grayscale(.6); }

    /* ===== CTA ===== */
    .h-end { position: relative; padding: 140px 0; color: #fff; text-align: center; overflow: hidden;
        background:
            radial-gradient(circle at 50% 0%, rgba(194,160,90,.22), transparent 55%),
            linear-gradient(135deg, #0a1226 0%, #14213d 60%, #0d1830 100%); }
    .h-end h2 { margin: 24px 0 0; font-family: var(--serif); font-weight: 500; font-size: clamp(2.6rem, 6vw, 5rem); line-height: 1.02; }
    .h-end h2 em { color: var(--gold-l); font-weight: 400; }
    .h-end p { max-width: 600px; margin: 26px auto 0; line-height: 2; color: rgba(255,255,255,.8); font-weight: 300; }
    .h-end .h-cta { justify-content: center; }
</style>
@endpush

@section('content')

{{-- ================= HERO ================= --}}
<section class="h-hero">

    <div class="h-hero-main">
        <div class="h-hero-grid">

            <div class="h-hero-text">
                <span class="h-eyebrow">Ville Nouvelle · Fès</span>

                <h1 aria-label="Hôtel Mounia">
                    <span class="line"><span class="split" aria-hidden="true">Hôtel</span></span>
                    <span class="line gold"><span class="split" aria-hidden="true">Mounia</span></span>
                </h1>

                <p class="lead">Une décoration marocaine traditionnelle, avec zellige et gravures anciennes. Restaurant, bar, spa, sauna et réception ouverte 24h/24.</p>

                <div class="h-cta">
                    <a href="{{ route('contact') }}" class="h-btn fill">Réserver <i data-lucide="arrow-up-right"></i></a>
                    <a href="tel:{{ $phone }}" class="h-btn line"><i data-lucide="phone"></i> {{ $phoneLabel }}</a>
                </div>
            </div>

            <div class="h-arch-wrap">
                <div class="h-arch">
                    {{-- étoile de zellige --}}
                    <svg class="h-star" viewBox="0 0 100 100" fill="none" stroke="#e0c88f" stroke-width=".6" aria-hidden="true">
                        <rect x="20" y="20" width="60" height="60"/>
                        <rect x="20" y="20" width="60" height="60" transform="rotate(45 50 50)"/>
                        <circle cx="50" cy="50" r="22"/>
                        <circle cx="50" cy="50" r="12"/>
                        <circle cx="50" cy="50" r="3" fill="#e0c88f"/>
                    </svg>

                    <div class="score"><span data-count="7.6" data-dec="1">7,6</span></div>
                    <div class="score-l">Très apprécié</div>
                    <div class="score-s">154 avis sur Booking.com</div>
                </div>

                <div class="h-float">
                    <small>Réception</small>
                    <b>Ouverte 24h/24</b>
                </div>
            </div>

        </div>
    </div>

    <div class="h-info-row">
        <div class="h-wrap h-info-row-grid">
            <div class="h-ir"><small>Note Booking.com</small><b>7,6 / 10 · 154 avis</b></div>
            <div class="h-ir"><small>Adresse</small><b>60 Boulevard Zerktouny</b></div>
            <div class="h-ir"><small>Arrivée</small><b>15h00 – 23h30</b></div>
            <div class="h-ir"><small>Départ</small><b>12h00 – 13h00</b></div>
        </div>
    </div>

</section>

{{-- ================= STORY ================= --}}
<section class="h-story">
    <div class="h-wrap h-story-grid">
        <div class="reveal">
            <span class="h-eyebrow">L'hôtel</span>
            <h2>Une décoration <em>marocaine</em><br>traditionnelle</h2>
            <p>Situé dans le quartier de la Ville Nouvelle, l'Hôtel Mounia affiche une décoration marocaine traditionnelle, avec du zellige et des gravures anciennes. Il dispose d'un restaurant, d'un spa et d'un hammam.</p>
            <p>Les chambres, décorées simplement, ont une télévision par satellite et une salle de bains privative moderne avec baignoire. Le Wi-Fi est gratuit dans tout l'établissement. Le petit-déjeuner est servi chaque matin, et vous pouvez déguster des plats marocains traditionnels au restaurant « Délice » ou prendre un verre au bar de style anglais.</p>
        </div>

        <div class="h-img-stack reveal d1">
            {{-- Mets tes vraies photos : public/images/hotel/facade.jpg et salon.jpg --}}
            <img class="main" src="{{ asset('images/hotel/facade.jpg') }}" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1100&q=80'" alt="Hôtel Mounia Fès">
            <img class="small" src="{{ asset('images/hotel/salon.jpg') }}" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1631049307264-da0ec9d70304?auto=format&fit=crop&w=700&q=80'" alt="Hall de l'Hôtel Mounia">
        </div>
    </div>
</section>

{{-- ================= FIGURES ================= --}}
<section class="h-figures">
    <div class="h-wrap h-fig-grid">
        <div class="h-fig reveal"><strong data-count="7.6" data-dec="1">7,6</strong><span>Note Booking.com</span></div>
        <div class="h-fig reveal d1"><strong data-count="154">154</strong><span>Avis voyageurs</span></div>
        <div class="h-fig reveal d2"><strong>24/7</strong><span>Réception</span></div>
        <div class="h-fig reveal d3"><strong data-count="6">6</strong><span>Types d'hébergement</span></div>
    </div>
</section>

{{-- ================= SERVICES ================= --}}
<section class="h-serv">
    <div class="h-wrap">
        <div class="h-head reveal">
            <span class="h-eyebrow center">Équipements</span>
            <h2>Tout pour <em>votre confort</em></h2>
            <p>Les services proposés par l'Hôtel Mounia.</p>
        </div>

        <div class="h-serv-grid">
            <div class="h-serv-item reveal"><i data-lucide="concierge-bell"></i><h3>Réception 24h/24</h3></div>
            <div class="h-serv-item reveal d1"><i data-lucide="coffee"></i><h3>Petit-déjeuner</h3></div>
            <div class="h-serv-item reveal d2"><i data-lucide="utensils"></i><h3>Restaurant « Délice »</h3></div>
            <div class="h-serv-item reveal d3"><i data-lucide="wine"></i><h3>Bar</h3></div>

            <div class="h-serv-item reveal"><i data-lucide="flower-2"></i><h3>Spa & bien-être</h3></div>
            <div class="h-serv-item reveal d1"><i data-lucide="flame"></i><h3>Sauna & hammam</h3></div>
            <div class="h-serv-item reveal d2"><i data-lucide="waves"></i><h3>Bain à remous</h3></div>
            <div class="h-serv-item reveal d3"><i data-lucide="scissors"></i><h3>Coiffure & institut de beauté</h3></div>

            <div class="h-serv-item reveal"><i data-lucide="wifi"></i><h3>Wi-Fi gratuit</h3></div>
            <div class="h-serv-item reveal d1"><i data-lucide="snowflake"></i><h3>Climatisation</h3></div>
            <div class="h-serv-item reveal d2"><i data-lucide="sun"></i><h3>Terrasse</h3></div>
            <div class="h-serv-item reveal d3"><i data-lucide="music"></i><h3>Discothèque « Sphinx »</h3></div>
        </div>
    </div>
</section>

{{-- ================= ROOMS ================= --}}
<section class="h-rooms">
    <div class="h-wrap">
        <div class="h-head reveal">
            <span class="h-eyebrow center">Hébergement</span>
            <h2>Chambres & <em>suites</em></h2>
        </div>

        <div class="h-room-list reveal">
            <a href="{{ route('rooms') }}" class="h-room">
                <span class="n">01</span>
                <h3>Chambre Simple</h3>
                <p>1 lit simple ou 1 grand lit double.</p>
                <span class="cap">1 à 2 personnes <i data-lucide="arrow-up-right"></i></span>
            </a>
            <a href="{{ route('rooms') }}" class="h-room">
                <span class="n">02</span>
                <h3>Chambre Double ou Lits Jumeaux</h3>
                <p>2 lits simples ou 1 lit double.</p>
                <span class="cap">2 personnes <i data-lucide="arrow-up-right"></i></span>
            </a>
            <a href="{{ route('rooms') }}" class="h-room">
                <span class="n">03</span>
                <h3>Chambre Triple</h3>
                <p>3 lits simples.</p>
                <span class="cap">3 personnes <i data-lucide="arrow-up-right"></i></span>
            </a>
            <a href="{{ route('rooms') }}" class="h-room">
                <span class="n">04</span>
                <h3>Suite Junior</h3>
                <p>1 grand lit double.</p>
                <span class="cap">2 adultes <i data-lucide="arrow-up-right"></i></span>
            </a>
            <a href="{{ route('rooms') }}" class="h-room">
                <span class="n">05</span>
                <h3>Suite Senior</h3>
                <p>1 grand lit double.</p>
                <span class="cap">2 adultes <i data-lucide="arrow-up-right"></i></span>
            </a>
            <a href="{{ route('rooms') }}" class="h-room">
                <span class="n">06</span>
                <h3>Suite Deluxe</h3>
                <p>Lits doubles et canapé-lit, idéale pour les familles.</p>
                <span class="cap">Jusqu'à 6 personnes <i data-lucide="arrow-up-right"></i></span>
            </a>
        </div>

        <p class="h-rooms-note">Toutes les chambres ont une salle de bains privative avec baignoire et une télévision par satellite.</p>
    </div>
</section>

{{-- ================= AVIS ================= --}}
<section class="h-rate">
    <div class="h-wrap h-rate-grid">
        <div class="h-score reveal">
            <strong data-count="7.6" data-dec="1">7,6</strong>
            <span>Bien</span>
            <small>154 avis sur Booking.com</small>
        </div>

        <div class="h-bars reveal d1">
            <div><label>Personnel <b>8,5</b></label><div class="h-bar-track"><div class="h-bar-fill" data-w="85"></div></div></div>
            <div><label>Situation géographique <b>8,0</b></label><div class="h-bar-track"><div class="h-bar-fill" data-w="80"></div></div></div>
            <div><label>Confort <b>7,9</b></label><div class="h-bar-track"><div class="h-bar-fill" data-w="79"></div></div></div>
            <div><label>Propreté <b>7,8</b></label><div class="h-bar-track"><div class="h-bar-fill" data-w="78"></div></div></div>
            <div><label>Rapport qualité/prix <b>7,7</b></label><div class="h-bar-track"><div class="h-bar-fill" data-w="77"></div></div></div>
            <div><label>Équipements <b>7,6</b></label><div class="h-bar-track"><div class="h-bar-fill" data-w="76"></div></div></div>
            <p class="h-rate-src">Source : Booking.com, notes moyennes sur 10.</p>
        </div>
    </div>
</section>

{{-- ================= INFOS PRATIQUES ================= --}}
<section class="h-info">
    <div class="h-wrap">
        <div class="h-head reveal">
            <span class="h-eyebrow center">Informations pratiques</span>
            <h2>Avant <em>votre arrivée</em></h2>
        </div>

        <div class="h-info-grid reveal">
            <div class="h-info-col">
                <h3>Séjour</h3>
                <div><b>Arrivée</b><span>De 15h00 à 23h30</span></div>
                <div><b>Départ</b><span>De 12h00 à 13h00</span></div>
                <div><b>Réception</b><span>Ouverte 24h/24</span></div>
                <div><b>Langues parlées</b><span>Arabe, anglais, espagnol, français</span></div>
            </div>

            <div class="h-info-col">
                <h3>Conditions</h3>
                <div><b>Enfants</b><span>Tous les enfants sont les bienvenus. Les enfants de plus de 4 ans sont facturés au tarif adulte. Pas de lits bébé ni de lits d'appoint.</span></div>
                <div><b>Animaux</b><span>Non admis.</span></div>
                <div><b>Parking</b><span>L'établissement ne dispose pas de parking.</span></div>
            </div>

            <div class="h-info-col">
                <h3>Paiement</h3>
                <div><b>Moyens acceptés</b><span>Visa, Mastercard, espèces.</span></div>
                <div><b>À savoir</b><span>Un virement bancaire est à effectuer avant l'arrivée. L'hôtel vous contacte après la réservation pour vous donner les informations.</span></div>
            </div>
        </div>
    </div>
</section>

{{-- ================= LOCATION ================= --}}
<section class="h-loc">
    <div class="h-wrap h-loc-grid">
        <div class="reveal">
            <span class="h-eyebrow">Localisation</span>
            <h2>Bien situé pour <em>découvrir Fès</em></h2>
            <p class="h-loc-addr">60 Boulevard Zerktouny, 20000 Fès, Maroc</p>

            <div class="h-dist">
                <div><span>Café La Gironde</span><b>100 m</b></div>
                <div><span>Salon de thé Al Kawthar</span><b>200 m</b></div>
                <div><span>Gare de Fès</span><b>1,8 km</b></div>
                <div><span>Palais royal de Fès</span><b>2,3 km</b></div>
                <div><span>Place Batha</span><b>3,5 km</b></div>
                <div><span>Médersa Bou Inania</span><b>3,8 km</b></div>
                <div><span>Bab Bou Jeloud</span><b>3,8 km</b></div>
                <div><span>Mosquée Al Quaraouiyine</span><b>4,7 km</b></div>
                <div><span>Aéroport Fès-Saïs</span><b>13 km</b></div>
            </div>
            <p class="h-dist-note">Distances indiquées par Booking.com, elles peuvent varier.</p>
        </div>

        <div class="h-map reveal d1">
            <iframe title="Hôtel Mounia Fès" loading="lazy"
                    src="https://www.google.com/maps?q=60+Boulevard+Zerktouni+F%C3%A8s+H%C3%B4tel+Mounia&output=embed"></iframe>
        </div>
    </div>
</section>

{{-- ================= CTA ================= --}}
<section class="h-end">
    <div class="h-wrap reveal">
        <span class="h-eyebrow light center">Votre séjour</span>
        <h2>Réservez votre séjour<br>à <em>Fès</em></h2>
        <p>Contactez-nous pour connaître les disponibilités ou réservez directement sur Booking.com.</p>
        <div class="h-cta">
            <a href="{{ route('contact') }}" class="h-btn fill">Nous contacter</a>
            <a href="{{ $bookingUrl }}" target="_blank" rel="noopener" class="h-btn line">Voir sur Booking.com</a>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        /* ---------- 1) Titre : découpe en lettres ---------- */
        document.querySelectorAll('.h-hero .split').forEach(function (el) {
            const text = el.textContent;
            el.textContent = '';
            Array.from(text).forEach(function (c, i) {
                const s = document.createElement('span');
                s.className = 'ch';
                s.style.setProperty('--i', i);
                s.textContent = c === ' ' ? '\u00A0' : c;
                el.appendChild(s);
            });
        });

        /* ---------- 2) Compteurs animés ---------- */
        function countUp(el) {
            const target = parseFloat(el.dataset.count);
            const dec = parseInt(el.dataset.dec || '0', 10);
            const fmt = v => v.toLocaleString('fr-FR', { minimumFractionDigits: dec, maximumFractionDigits: dec });
            if (reduce) { el.textContent = fmt(target); return; }

            const duration = 1800;
            const start = performance.now();
            (function tick(now) {
                const p = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - p, 3);
                el.textContent = fmt(target * eased);
                if (p < 1) requestAnimationFrame(tick);
            })(start);
        }

        // Compteur du hero (dans l'arche)
        const heroCounters = document.querySelectorAll('.h-hero [data-count]');
        heroCounters.forEach(el => { if (!reduce) el.textContent = el.dataset.dec ? '0,0' : '0'; });
        setTimeout(() => heroCounters.forEach(countUp), reduce ? 0 : 1300);

        /* ---------- 3) Apparition au scroll + barres + compteurs ---------- */
        const items = document.querySelectorAll('.reveal');
        const fillBars = root => root.querySelectorAll('.h-bar-fill').forEach(b => b.style.width = b.dataset.w + '%');
        const runCounters = root => root.querySelectorAll('[data-count]').forEach(countUp);

        if (!('IntersectionObserver' in window)) {
            items.forEach(el => el.classList.add('visible'));
            document.querySelectorAll('.h-bar-fill').forEach(b => b.style.width = b.dataset.w + '%');
            return;
        }

        const io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (!e.isIntersecting) return;
                e.target.classList.add('visible');
                fillBars(e.target);
                runCounters(e.target);
                io.unobserve(e.target);
            });
        }, { threshold: 0.12 });

        items.forEach(el => io.observe(el));
    });
</script>
@endpush
