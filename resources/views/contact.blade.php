@extends('layouts.app')

@section('title', 'Contact | Hôtel Mounia Fès')

@push('styles')
<style>
    :root {
        --m-green: #183f36;
        --m-green-dark: #0d211c;
        --m-gold: #b9975b;
        --m-gold-light: #d9bf86;
        --m-cream: #f7f4ed;
        --m-text: #25332f;
        --m-serif: 'Cormorant Garamond', Georgia, serif;
        --m-sans: 'Montserrat', system-ui, sans-serif;
    }

    body { background: var(--m-cream); font-family: var(--m-sans); }
    .c-wrap { width: min(1240px, 92%); margin: 0 auto; }

    /* ---------- Reveal animation ---------- */
    .reveal { opacity: 0; transform: translateY(40px); transition: opacity 1s ease, transform 1s ease; }
    .reveal.visible { opacity: 1; transform: none; }
    .reveal.d1 { transition-delay: .15s; } .reveal.d2 { transition-delay: .3s; }

    /* ---------- HERO ---------- */
    .c-hero {
        position: relative; min-height: 88vh; display: flex; align-items: center; justify-content: center;
        text-align: center; color: #fff; overflow: hidden;
        background:
            linear-gradient(180deg, rgba(8,20,17,.65) 0%, rgba(8,20,17,.45) 50%, rgba(8,20,17,.85) 100%),
            url('https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=2400&q=85') center/cover fixed no-repeat;
    }
    .c-hero-inner { padding: 160px 0 190px; animation: heroIn 1.4s ease both; }
    @keyframes heroIn { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: none; } }
    .c-eyebrow { display: inline-flex; align-items: center; gap: 18px; font-size: .72rem; letter-spacing: .42em; text-transform: uppercase; color: var(--m-gold-light); }
    .c-eyebrow::before, .c-eyebrow::after { content: ""; width: 46px; height: 1px; background: var(--m-gold); }
    .c-hero h1 { margin: 26px 0 0; font-family: var(--m-serif); font-weight: 500; font-size: clamp(3.4rem, 9vw, 8rem); line-height: .92; letter-spacing: -.01em; }
    .c-hero h1 em { display: block; color: var(--m-gold-light); font-weight: 400; }
    .c-hero p { max-width: 540px; margin: 30px auto 0; line-height: 2; font-size: .95rem; color: rgba(255,255,255,.8); font-weight: 300; }
    .c-scroll { position: absolute; bottom: 120px; left: 50%; width: 1px; height: 60px; background: linear-gradient(var(--m-gold), transparent); animation: scrollLine 2s infinite; }
    @keyframes scrollLine { 0% { transform: scaleY(0); transform-origin: top; } 50% { transform: scaleY(1); transform-origin: top; } 51% { transform-origin: bottom; } 100% { transform: scaleY(0); transform-origin: bottom; } }

    /* ---------- QUICK CARDS ---------- */
    .c-quick { position: relative; z-index: 5; margin-top: -105px; }
    .c-quick-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 0; box-shadow: 0 30px 80px rgba(13,33,28,.25); }
    @media (max-width: 860px) { .c-quick-grid { grid-template-columns: 1fr; } .c-quick { margin-top: -80px; } }
    .q-card { display: block; padding: 46px 36px; text-align: center; background: #fff; transition: background .4s, transform .4s; border-right: 1px solid rgba(24,63,54,.08); }
    .q-card:last-child { border-right: 0; }
    .q-card:hover { background: var(--m-green); }
    .q-card i { width: 34px; height: 34px; color: var(--m-gold); stroke-width: 1.2; transition: color .4s; }
    .q-card small { display: block; margin-top: 22px; font-size: .68rem; letter-spacing: .32em; text-transform: uppercase; color: var(--m-gold); }
    .q-card strong { display: block; margin-top: 10px; font-family: var(--m-serif); font-size: 1.55rem; font-weight: 500; color: var(--m-green); transition: color .4s; }
    .q-card:hover strong { color: #fff; } .q-card:hover i { color: var(--m-gold-light); }

    /* ---------- MAIN SPLIT ---------- */
    .c-main { padding: 120px 0 110px; }
    .c-split { display: grid; grid-template-columns: .9fr 1.1fr; gap: 0; background: #fff; box-shadow: 0 30px 80px rgba(13,33,28,.12); }
    @media (max-width: 960px) { .c-split { grid-template-columns: 1fr; } }

    .c-side {
        position: relative; color: #fff; padding: 70px 54px; display: flex; flex-direction: column; justify-content: space-between; min-height: 640px;
        background: linear-gradient(180deg, rgba(13,33,28,.78), rgba(13,33,28,.94)),
            url('https://images.unsplash.com/photo-1582719508461-905c673771fd?auto=format&fit=crop&w=1200&q=80') center/cover no-repeat;
    }
    @media (max-width: 600px) { .c-side { padding: 48px 28px; } }
    .c-side h2 { font-family: var(--m-serif); font-size: 2.8rem; font-weight: 500; line-height: 1.05; margin: 0; }
    .c-side h2 em { color: var(--m-gold-light); font-weight: 400; }
    .c-side > div > p { margin-top: 22px; color: rgba(255,255,255,.72); line-height: 1.9; font-weight: 300; font-size: .95rem; }
    .c-info { margin-top: 44px; }
    .c-info div { display: flex; gap: 18px; padding: 20px 0; border-top: 1px solid rgba(255,255,255,.14); }
    .c-info i { width: 20px; height: 20px; flex-shrink: 0; color: var(--m-gold-light); margin-top: 3px; stroke-width: 1.4; }
    .c-info b { display: block; font-size: .66rem; font-weight: 600; letter-spacing: .3em; text-transform: uppercase; color: var(--m-gold-light); margin-bottom: 6px; }
    .c-info span { font-size: .92rem; color: rgba(255,255,255,.85); line-height: 1.7; }

    .c-form-wrap { padding: 70px 64px; }
    @media (max-width: 600px) { .c-form-wrap { padding: 48px 26px; } }
    .c-form-wrap .c-eyebrow::after { display: none; }
    .c-form-wrap h2 { margin: 18px 0 8px; font-family: var(--m-serif); font-size: clamp(2.2rem, 4vw, 3.2rem); font-weight: 500; color: var(--m-green); line-height: 1.05; }
    .c-form-wrap > p { color: #71807a; line-height: 1.8; font-size: .92rem; margin-bottom: 40px; font-weight: 300; }

    .f-row { display: grid; grid-template-columns: 1fr 1fr; gap: 34px; }
    @media (max-width: 600px) { .f-row { grid-template-columns: 1fr; gap: 0; } }
    .f { position: relative; margin-bottom: 34px; }
    .f label { display: block; font-size: .64rem; font-weight: 600; letter-spacing: .28em; text-transform: uppercase; color: var(--m-gold); margin-bottom: 4px; }
    .f input, .f select, .f textarea {
        width: 100%; border: 0; border-bottom: 1px solid rgba(24,63,54,.25); background: transparent; border-radius: 0;
        padding: 12px 0; font: inherit; font-size: 1rem; color: var(--m-text); transition: border-color .3s;
    }
    .f textarea { min-height: 120px; resize: vertical; }
    .f input:focus, .f select:focus, .f textarea:focus { outline: none; border-bottom-color: var(--m-gold); }
    .f::after { content: ""; position: absolute; left: 0; bottom: 0; width: 0; height: 2px; background: var(--m-gold); transition: width .5s ease; }
    .f:focus-within::after { width: 100%; }
    .f .err { display: block; margin-top: 8px; font-size: .78rem; color: #b3261e; }
    .hp { position: absolute; left: -9999px; height: 0; width: 0; opacity: 0; }

    .c-btn {
        display: inline-flex; align-items: center; gap: 16px; padding: 20px 48px; border: 1px solid var(--m-green); cursor: pointer;
        background: var(--m-green); color: #fff; font: 600 .72rem var(--m-sans); letter-spacing: .3em; text-transform: uppercase; transition: all .4s;
    }
    .c-btn:hover { background: transparent; color: var(--m-green); }
    .c-btn i { width: 16px; height: 16px; transition: transform .4s; }
    .c-btn:hover i { transform: translate(4px, -4px); }
    .c-ok { margin-bottom: 34px; padding: 20px 24px; border-left: 3px solid var(--m-gold); background: #f1f6f3; color: var(--m-green); line-height: 1.8; font-size: .95rem; }

    /* ---------- MAP ---------- */
    .c-map { position: relative; height: 560px; background: var(--m-green-dark); }
    .c-map iframe { width: 100%; height: 100%; border: 0; filter: grayscale(.85) contrast(1.05) brightness(.95); }
    .c-map-card { position: absolute; left: max(4%, calc((100% - 1240px) / 2)); bottom: 50px; max-width: 360px; padding: 38px 36px; background: var(--m-green); color: #fff; box-shadow: 0 20px 60px rgba(0,0,0,.35); }
    @media (max-width: 600px) { .c-map-card { left: 0; right: 0; bottom: 0; max-width: none; padding: 28px 24px; } }
    .c-map-card h3 { margin: 0; font-family: var(--m-serif); font-size: 1.9rem; font-weight: 500; }
    .c-map-card p { margin: 12px 0 22px; color: rgba(255,255,255,.72); line-height: 1.8; font-size: .9rem; font-weight: 300; }
    .c-map-card a { display: inline-flex; align-items: center; gap: 10px; font-size: .68rem; letter-spacing: .28em; text-transform: uppercase; color: var(--m-gold-light); border-bottom: 1px solid var(--m-gold); padding-bottom: 6px; }

    /* ---------- BAND ---------- */
    .c-band { padding: 100px 0; text-align: center; background: var(--m-green-dark); color: #fff; }
    .c-band h2 { margin: 22px 0 0; font-family: var(--m-serif); font-weight: 500; font-size: clamp(2.2rem, 5vw, 4rem); line-height: 1.05; }
    .c-band h2 em { color: var(--m-gold-light); font-weight: 400; }
    .c-band a.c-btn-gold { display: inline-flex; margin-top: 40px; padding: 20px 48px; border: 1px solid var(--m-gold); color: #fff; font-size: .72rem; font-weight: 600; letter-spacing: .3em; text-transform: uppercase; transition: all .4s; }
    .c-band a.c-btn-gold:hover { background: var(--m-gold); color: var(--m-green-dark); }
</style>
@endpush

@section('content')

{{-- HERO --}}
<section class="c-hero">
    <div class="c-hero-inner c-wrap">
        <span class="c-eyebrow">Hôtel Mounia · Fès</span>
        <h1>Contactez<em>nous</em></h1>
        <p>Notre équipe est à votre écoute pour préparer votre séjour, répondre à vos questions et vous accueillir comme il se doit au cœur de Fès.</p>
    </div>
    <div class="c-scroll"></div>
</section>

{{-- QUICK CONTACT --}}
<section class="c-quick">
    <div class="c-wrap">
        <div class="c-quick-grid">
            <a href="tel:+212000000000" class="q-card reveal">
                <i data-lucide="phone"></i>
                <small>Téléphone</small>
                <strong>+212 0 00 00 00 00</strong>
            </a>
            <a href="https://wa.me/212000000000" target="_blank" rel="noopener" class="q-card reveal d1">
                <i data-lucide="message-circle"></i>
                <small>WhatsApp</small>
                <strong>Écrivez-nous</strong>
            </a>
            <a href="mailto:contact@hotelmounia.ma" class="q-card reveal d2">
                <i data-lucide="mail"></i>
                <small>Email</small>
                <strong>contact@hotelmounia.ma</strong>
            </a>
        </div>
    </div>
</section>

{{-- SPLIT: INFOS + FORM --}}
<section class="c-main">
    <div class="c-wrap">
        <div class="c-split reveal">

            <aside class="c-side">
                <div>
                    <span class="c-eyebrow" style="color:var(--m-gold-light)">Votre séjour</span>
                    <h2 style="margin-top:20px">Une adresse,<br><em>mille attentions</em></h2>
                    <p>Réservation, demande spéciale, groupe ou événement : nous revenons vers vous dans les plus brefs délais.</p>
                </div>

                <div class="c-info">
                    <div>
                        <i data-lucide="map-pin"></i>
                        <p style="margin:0"><b>Adresse</b><span>Hôtel Mounia<br>Fès, Maroc</span></p>
                    </div>
                    <div>
                        <i data-lucide="clock"></i>
                        <p style="margin:0"><b>Réception</b><span>Ouverte 24h/24 · 7j/7</span></p>
                    </div>
                    <div>
                        <i data-lucide="log-in"></i>
                        <p style="margin:0"><b>Arrivée / Départ</b><span>Check-in dès 14h · Check-out avant 12h</span></p>
                    </div>
                </div>
            </aside>

            <div class="c-form-wrap">
                <span class="c-eyebrow">Message</span>
                <h2>Écrivez-nous</h2>
                <p>Remplissez le formulaire ci-dessous, nous vous répondrons très vite.</p>

                @if (session('success'))
                    <div class="c-ok">{{ session('success') }}</div>
                @endif

                <form method="POST" action="{{ route('contact.send') }}" novalidate>
                    @csrf

                    <div class="hp" aria-hidden="true">
                        <input type="text" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="f-row">
                        <div class="f">
                            <label for="name">Nom complet</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                            @error('name')<span class="err">{{ $message }}</span>@enderror
                        </div>
                        <div class="f">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                            @error('email')<span class="err">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="f-row">
                        <div class="f">
                            <label for="phone">Téléphone</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}">
                            @error('phone')<span class="err">{{ $message }}</span>@enderror
                        </div>
                        <div class="f">
                            <label for="subject">Sujet</label>
                            <select id="subject" name="subject" required>
                                <option value="">Choisir…</option>
                                @foreach (['Réservation', 'Informations sur les chambres', 'Services', 'Groupes & événements', 'Autre'] as $opt)
                                    <option value="{{ $opt }}" @selected(old('subject') === $opt)>{{ $opt }}</option>
                                @endforeach
                            </select>
                            @error('subject')<span class="err">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="f">
                        <label for="message">Votre message</label>
                        <textarea id="message" name="message" required>{{ old('message') }}</textarea>
                        @error('message')<span class="err">{{ $message }}</span>@enderror
                    </div>

                    <button type="submit" class="c-btn">
                        Envoyer <i data-lucide="arrow-up-right"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

{{-- MAP --}}
<section class="c-map">
    <iframe title="Hôtel Mounia Fès" loading="lazy"
            src="https://www.google.com/maps?q=H%C3%B4tel+Mounia+F%C3%A8s&output=embed"></iframe>
    <div class="c-map-card reveal">
        <h3>Nous trouver</h3>
        <p>Hôtel Mounia, au cœur de Fès. Facile d'accès pour découvrir la médina et les principaux sites de la ville.</p>
        <a href="https://www.google.com/maps/search/?api=1&query=H%C3%B4tel+Mounia+F%C3%A8s" target="_blank" rel="noopener">
            Itinéraire <i data-lucide="arrow-up-right" style="width:14px;height:14px"></i>
        </a>
    </div>
</section>

{{-- BAND --}}
<section class="c-band">
    <div class="c-wrap reveal">
        <span class="c-eyebrow">Réservation</span>
        <h2>Prêt à séjourner<br>à <em>Fès</em> ?</h2>
        <a class="c-btn-gold" href="https://www.booking.com/hotel/ma/ha-tel-mounia.fr.html" target="_blank" rel="noopener">
            Réserver maintenant
        </a>
    </div>
</section>

@endsection

@push('scripts')
<script>
    // Animation d'apparition au scroll
    document.addEventListener('DOMContentLoaded', function () {
        const items = document.querySelectorAll('.reveal');
        if (!('IntersectionObserver' in window)) {
            items.forEach(el => el.classList.add('visible'));
            return;
        }
        const io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (e.isIntersecting) {
                    e.target.classList.add('visible');
                    io.unobserve(e.target);
                }
            });
        }, { threshold: 0.12 });
        items.forEach(el => io.observe(el));
    });
</script>
@endpush
