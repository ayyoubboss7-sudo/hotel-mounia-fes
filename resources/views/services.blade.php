@extends('layouts.app')

@section('content')
    <style>
        /* =========================================================
           HOTEL MOUNIA — SERVICES PAGE
           Luxury Moroccan editorial design · all classes prefixed msp-

           Design system
           - Cream #F8F4EB / Warm cream #F1EBDD  → light areas
           - Black #171713 / Dark green #263B30  → dark areas
           - Gold #B49A68 / Light gold #D8C397 / Deep gold #7D6636 → accents
           - Headings: Georgia serif, light weight, italic on key words
           - Easing: cubic-bezier(.2, .7, .2, 1), durations .4s – 1.2s
        ========================================================= */

        .msp-page {
            /* design-system variables */
            --cream: #f8f4eb;
            --cream-dark: #f1ebdd;
            --black: #171713;
            --green: #263b30;
            --gold: #b49a68;
            --gold-light: #d8c397;
            --gold-deep: #7d6636;
            --text: #5f5a50;
            --white: #fffefa;

            /* page aliases (kept for the existing markup) */
            --msp-green: var(--green);
            --msp-green-dark: #14241b;
            --msp-black: var(--black);
            --msp-gold: var(--gold);
            --msp-gold-light: var(--gold-light);
            --msp-gold-deep: var(--gold-deep);
            /* gold for text on light backgrounds (AA contrast) */
            --msp-cream: var(--cream);
            --msp-sand: var(--cream-dark);
            --msp-white: var(--white);
            --msp-text: var(--black);
            --msp-muted: var(--text);
            --msp-serif: Georgia, "Times New Roman", serif;
            --msp-ease: cubic-bezier(.2, .7, .2, 1);
            --msp-sticky-top: 0px;
            /* raise this value if your global navbar is sticky */

            background: var(--msp-cream);
            color: var(--msp-text);
            font-family: inherit;
            overflow-x: clip;
        }

        .msp-page *,
        .msp-page *::before,
        .msp-page *::after {
            box-sizing: border-box;
        }

        .msp-page img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .msp-page a:focus-visible {
            outline: 2px solid var(--msp-gold);
            outline-offset: 4px;
        }

        .msp-container {
            width: min(1200px, calc(100% - 60px));
            margin: 0 auto;
        }

        /* ---------- Shared typography ---------- */

        .msp-eyebrow {
            display: flex;
            align-items: center;
            gap: 14px;
            color: var(--msp-gold-deep);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2.6px;
            text-transform: uppercase;
        }

        .msp-eyebrow::before {
            content: "";
            width: 32px;
            height: 1px;
            background: currentColor;
        }

        .msp-section-title {
            font-family: var(--msp-serif);
            font-size: clamp(35px, 4.5vw, 58px);
            line-height: 1.12;
            font-weight: 400;
            color: var(--msp-black);
            margin: 20px 0;
        }

        .msp-section-title em {
            color: var(--msp-gold-deep);
            font-weight: 400;
        }

        .msp-description {
            color: var(--msp-muted);
            font-size: 15px;
            line-height: 1.95;
            max-width: 520px;
            margin: 0;
        }

        /* Subtle zellige / star pattern, used very sparingly */
        .msp-pattern {
            position: absolute;
            inset: 0;
            pointer-events: none;
            opacity: .05;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='80' viewBox='0 0 80 80'%3E%3Cg fill='none' stroke='%23d8c397' stroke-width='1'%3E%3Cpath d='M40 4l9 21 21-9-9 21 21 9-21 9 9 21-21-9-9 21-9-21-21 9 9-21-21-9 21-9-9-21 21 9z'/%3E%3Ccircle cx='40' cy='40' r='7'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 80px 80px;
        }

        /* same pattern, drawn in gold for light backgrounds */
        .msp-pattern-light {
            opacity: .06;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='80' viewBox='0 0 80 80'%3E%3Cg fill='none' stroke='%23b49a68' stroke-width='1'%3E%3Cpath d='M40 4l9 21 21-9-9 21 21 9-21 9 9 21-21-9-9 21-9-21-21 9 9-21-21-9 21-9-9-21 21 9z'/%3E%3Ccircle cx='40' cy='40' r='7'/%3E%3C/g%3E%3C/svg%3E");
            -webkit-mask-image: radial-gradient(ellipse 70% 70% at 50% 50%, #000 0%, transparent 100%);
            mask-image: radial-gradient(ellipse 70% 70% at 50% 50%, #000 0%, transparent 100%);
        }

        /* =========================================================
           HERO — cream, centered, Moroccan arch & zellige star
        ========================================================= */

        .msp-hero {
            position: relative;
            min-height: min(94vh, 860px);
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 150px 0 120px;
            color: var(--msp-white);
            background:
                radial-gradient(ellipse 60% 55% at 50% 46%, rgba(216, 195, 151, .12) 0%, rgba(216, 195, 151, 0) 70%),
                #1c2b23;
            border-bottom: 1px solid rgba(180, 154, 104, .5);
            isolation: isolate;
            overflow: hidden;
        }

        .msp-hero .msp-pattern {
            z-index: -5;
        }

        /* soft golden light behind the title */
        .msp-hero-glow {
            position: absolute;
            left: 50%;
            top: 52%;
            width: 760px;
            height: 760px;
            transform: translate(-50%, -50%);
            border-radius: 50%;
            background: radial-gradient(circle, rgba(216, 195, 151, .2) 0%, rgba(216, 195, 151, .06) 40%, transparent 68%);
            z-index: -4;
            pointer-events: none;
            animation: msp-glow 9s ease-in-out infinite;
        }

        /* slowly rotating zellige star */
        .msp-hero-star {
            position: absolute;
            left: 50%;
            top: 50%;
            width: min(1000px, 140vw);
            height: auto;
            transform: translate(-50%, -50%);
            z-index: -3;
            pointer-events: none;
            opacity: .15;
            animation: msp-spin 140s linear infinite;
            will-change: transform;
        }

        /* double Moroccan arch frame */
        .msp-hero-arch {
            position: absolute;
            left: 50%;
            bottom: 0;
            width: min(640px, 88vw);
            height: 88%;
            transform: translateX(-50%);
            border: 1px solid rgba(216, 195, 151, .55);
            border-bottom: 0;
            border-radius: 999px 999px 0 0;
            background: linear-gradient(180deg, rgba(216, 195, 151, .08), rgba(216, 195, 151, 0) 70%);
            z-index: -2;
            pointer-events: none;
        }

        .msp-hero-arch::before {
            content: "";
            position: absolute;
            inset: 18px 18px 0 18px;
            border: 1px solid rgba(216, 195, 151, .25);
            border-bottom: 0;
            border-radius: 999px 999px 0 0;
        }

        .msp-hero-arch::after {
            /* keystone diamond on top of the arch */
            content: "";
            position: absolute;
            top: -7px;
            left: 50%;
            width: 13px;
            height: 13px;
            background: var(--msp-gold);
            transform: translateX(-50%) rotate(45deg);
            box-shadow: 0 0 22px rgba(180, 154, 104, .6);
        }

        /* floating gold dust */
        .msp-hero-particles {
            position: absolute;
            inset: 0;
            z-index: -1;
            pointer-events: none;
        }

        .msp-hero-particles span {
            position: absolute;
            bottom: -10px;
            width: 3px;
            height: 3px;
            border-radius: 50%;
            background: var(--msp-gold);
            box-shadow: 0 0 10px rgba(180, 154, 104, .6);
            opacity: 0;
            animation: msp-dust 14s linear infinite;
        }

        .msp-hero-particles span:nth-child(1) {
            left: 12%;
            animation-delay: 0s;
            animation-duration: 15s;
        }

        .msp-hero-particles span:nth-child(2) {
            left: 24%;
            animation-delay: 4s;
            animation-duration: 18s;
        }

        .msp-hero-particles span:nth-child(3) {
            left: 36%;
            animation-delay: 8s;
            animation-duration: 14s;
        }

        .msp-hero-particles span:nth-child(4) {
            left: 48%;
            animation-delay: 2s;
            animation-duration: 20s;
        }

        .msp-hero-particles span:nth-child(5) {
            left: 61%;
            animation-delay: 6s;
            animation-duration: 16s;
        }

        .msp-hero-particles span:nth-child(6) {
            left: 73%;
            animation-delay: 10s;
            animation-duration: 19s;
        }

        .msp-hero-particles span:nth-child(7) {
            left: 84%;
            animation-delay: 3s;
            animation-duration: 15s;
        }

        .msp-hero-particles span:nth-child(8) {
            left: 92%;
            animation-delay: 7s;
            animation-duration: 17s;
        }

        /* Pause everything when hero is out of view (performance) */
        .msp-hero.msp-paused .msp-hero-glow,
        .msp-hero.msp-paused .msp-hero-star,
        .msp-hero.msp-paused .msp-hero-particles span,
        .msp-hero.msp-paused .msp-hero-scroll-line {
            animation-play-state: paused;
        }

        .msp-hero-inner {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .msp-hero .msp-eyebrow {
            justify-content: center;
            color: var(--msp-gold-light);
            letter-spacing: 4px;
        }

        .msp-hero .msp-eyebrow::after {
            content: "";
            width: 32px;
            height: 1px;
            background: currentColor;
        }

        .msp-hero h1 {
            font-family: var(--msp-serif);
            font-size: clamp(48px, 7vw, 98px);
            line-height: 1.02;
            font-weight: 400;
            letter-spacing: -2px;
            margin: 30px 0 0;
            max-width: 900px;
            color: var(--msp-white);
        }

        .msp-hero h1 em {
            color: var(--msp-gold-light);
            font-style: italic;
        }

        .msp-hero-line {
            display: block;
            overflow: hidden;
            padding-bottom: .1em;
        }

        .msp-hero-line>span {
            display: block;
            transform: translateY(110%);
            animation: msp-line-up 1.1s var(--msp-ease) forwards;
        }

        .msp-hero-line:nth-child(2)>span {
            animation-delay: .18s;
        }

        .msp-hero-ornament {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
            width: min(300px, 70%);
            margin: 34px auto 30px;
        }

        .msp-hero-ornament::before,
        .msp-hero-ornament::after {
            content: "";
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--msp-gold));
        }

        .msp-hero-ornament::after {
            transform: scaleX(-1);
        }

        .msp-hero-ornament i {
            width: 9px;
            height: 9px;
            flex: none;
            background: var(--msp-gold);
            transform: rotate(45deg);
        }

        .msp-hero-text {
            color: rgba(255, 254, 250, .78);
            font-size: 16px;
            line-height: 2;
            margin: 0;
            max-width: 500px;
        }

        .msp-hero-fade {
            opacity: 0;
            transform: translateY(18px);
            animation: msp-fade-up 1s ease forwards;
        }

        .msp-hero-fade.msp-d1 {
            animation-delay: .1s;
        }

        .msp-hero-fade.msp-d2 {
            animation-delay: .55s;
        }

        .msp-hero-fade.msp-d3 {
            animation-delay: .85s;
        }

        .msp-hero-scroll {
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            gap: 14px;
            margin-top: 42px;
            color: var(--msp-gold-light);
            font-size: 11px;
            letter-spacing: 3px;
            text-transform: uppercase;
            text-decoration: none;
            transition: color .4s var(--msp-ease);
        }

        .msp-hero-scroll:hover {
            color: var(--msp-white);
        }

        .msp-hero-scroll-line {
            width: 1px;
            height: 58px;
            background: linear-gradient(to bottom, var(--msp-gold), transparent);
            transform-origin: top;
            animation: msp-scroll-line 2.2s ease-in-out infinite;
        }

        @keyframes msp-spin {
            to {
                transform: translate(-50%, -50%) rotate(360deg);
            }
        }

        @keyframes msp-glow {

            0%,
            100% {
                opacity: .75;
                transform: translate(-50%, -50%) scale(1);
            }

            50% {
                opacity: 1;
                transform: translate(-50%, -50%) scale(1.12);
            }
        }

        @keyframes msp-dust {
            0% {
                opacity: 0;
                transform: translate3d(0, 0, 0);
            }

            15% {
                opacity: .9;
            }

            85% {
                opacity: .5;
            }

            100% {
                opacity: 0;
                transform: translate3d(24px, -78vh, 0);
            }
        }

        @keyframes msp-scroll-line {

            0%,
            100% {
                transform: scaleY(.3);
            }

            50% {
                transform: scaleY(1);
            }
        }

        @keyframes msp-line-up {
            to {
                transform: translateY(0);
            }
        }

        @keyframes msp-fade-up {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* =========================================================
           SERVICE NAVIGATION (sticky, active state)
        ========================================================= */

        .msp-service-nav {
            position: sticky;
            top: var(--msp-sticky-top);
            z-index: 20;
            background: rgba(255, 254, 250, .94);
            -webkit-backdrop-filter: blur(10px);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(180, 154, 104, .35);
        }

        .msp-service-nav-inner {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 46px;
        }

        .msp-service-nav a {
            position: relative;
            padding: 22px 0;
            color: #4c4a42;
            font-size: 12px;
            letter-spacing: 1.2px;
            text-decoration: none;
            white-space: nowrap;
            transition: color .4s var(--msp-ease);
        }

        .msp-service-nav a::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            width: 100%;
            height: 1px;
            background: var(--msp-gold);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform .5s var(--msp-ease);
        }

        .msp-service-nav a:hover,
        .msp-service-nav a.msp-active {
            color: var(--msp-black);
        }

        .msp-service-nav a:hover::after,
        .msp-service-nav a.msp-active::after {
            transform: scaleX(1);
        }

        .msp-anchor {
            scroll-margin-top: calc(var(--msp-sticky-top) + 62px);
        }

        /* =========================================================
           SERVICE LISTS (shared)
        ========================================================= */

        .msp-service-list {
            list-style: none;
            margin: 0;
            padding: 0;
            border-top: 1px solid rgba(180, 154, 104, .45);
        }

        .msp-service-list li {
            position: relative;
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 17px 0;
            border-bottom: 1px solid rgba(180, 154, 104, .45);
            color: var(--msp-black);
            font-family: var(--msp-serif);
            font-size: 18px;
            transition: padding-left .5s var(--msp-ease), color .4s ease;
        }

        .msp-service-list li::before {
            content: "";
            width: 7px;
            height: 7px;
            flex: none;
            background: var(--msp-gold);
            transform: rotate(45deg);
            transition: transform .5s ease, background .4s ease;
        }

        .msp-service-list li:hover {
            padding-left: 12px;
        }

        .msp-service-list li:hover::before {
            transform: rotate(135deg) scale(1.3);
        }

        /* =========================================================
           WELLNESS
        ========================================================= */

        .msp-wellness {
            padding: 120px 0;
        }

        .msp-wellness-grid {
            display: grid;
            grid-template-columns: .92fr 1.08fr;
            gap: 85px;
            align-items: center;
        }

        .msp-wellness-visual {
            position: relative;
            min-height: 640px;
        }

        .msp-arch {
            overflow: hidden;
            border-radius: 999px 999px 0 0;
            position: relative;
        }

        .msp-arch img {
            transition: transform 1.2s var(--msp-ease);
        }

        .msp-arch:hover img {
            transform: scale(1.07);
        }

        .msp-wellness-main {
            position: absolute;
            top: 0;
            left: 0;
            width: 78%;
            height: 560px;
            box-shadow: 0 30px 60px -30px rgba(23, 23, 19, .45);
        }

        .msp-wellness-frame {
            position: absolute;
            top: -16px;
            left: -16px;
            width: calc(78% + 32px);
            height: 592px;
            border: 1px solid rgba(180, 154, 104, .65);
            border-radius: 999px 999px 0 0;
            pointer-events: none;
        }

        .msp-wellness-small {
            position: absolute;
            width: 44%;
            height: 260px;
            right: 0;
            bottom: 0;
            border: 9px solid var(--msp-cream);
            border-radius: 4px;
            outline: 1px solid rgba(180, 154, 104, .6);
            overflow: hidden;
        }

        .msp-wellness-small img {
            transition: transform 1.2s var(--msp-ease);
        }

        .msp-wellness-small:hover img {
            transform: scale(1.08);
        }

        .msp-wellness-content .msp-description {
            margin: 24px 0 32px;
        }

        /* =========================================================
           RESTAURANT & BAR (dark green)
        ========================================================= */

        .msp-restaurant {
            position: relative;
            background: var(--msp-green);
            color: var(--msp-white);
            padding: 115px 0;
            overflow: hidden;
        }

        .msp-restaurant .msp-container {
            position: relative;
            z-index: 1;
        }

        .msp-restaurant-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 90px;
            align-items: center;
        }

        .msp-restaurant-visual {
            position: relative;
            height: 580px;
            overflow: hidden;
            border-radius: 4px;
        }

        .msp-restaurant-visual img {
            transition: transform 1.2s var(--msp-ease);
        }

        .msp-restaurant-visual:hover img {
            transform: scale(1.06);
        }

        .msp-restaurant-caption {
            position: absolute;
            left: 0;
            bottom: 28px;
            padding: 14px 22px 14px 25px;
            background: rgba(23, 23, 19, .88);
            border-left: 2px solid var(--msp-gold);
            color: var(--msp-white);
            font-family: var(--msp-serif);
            font-size: 16px;
            font-style: italic;
        }

        .msp-restaurant .msp-eyebrow {
            color: var(--msp-gold-light);
        }

        .msp-restaurant .msp-section-title {
            color: var(--msp-white);
        }

        .msp-restaurant .msp-section-title em {
            color: var(--msp-gold-light);
        }

        .msp-restaurant .msp-description {
            color: rgba(255, 254, 250, .78);
            margin: 24px 0 32px;
        }

        .msp-restaurant .msp-service-list,
        .msp-restaurant .msp-service-list li {
            border-color: rgba(216, 195, 151, .3);
            color: var(--msp-white);
        }

        /* =========================================================
           DÉTENTE & SOIRÉES
        ========================================================= */

        .msp-evening {
            padding: 120px 0;
        }

        .msp-evening-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 40px;
            margin-bottom: 55px;
        }

        .msp-evening-heading .msp-description {
            max-width: 390px;
            margin-bottom: 24px;
        }

        .msp-evening-grid {
            display: grid;
            grid-template-columns: 1.25fr .75fr;
            gap: 25px;
        }

        .msp-evening-card {
            position: relative;
            min-height: 500px;
            overflow: hidden;
            background: var(--msp-black);
            border-radius: 4px;
            isolation: isolate;
        }

        .msp-evening-card img {
            position: absolute;
            inset: 0;
            z-index: -2;
            transition: transform 1.2s var(--msp-ease);
        }

        .msp-evening-card:hover img {
            transform: scale(1.07);
        }

        .msp-evening-card::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            background: linear-gradient(0deg, rgba(23, 23, 19, .92) 0%, rgba(23, 23, 19, .35) 55%, transparent 80%);
        }

        .msp-evening-card::after {
            content: "";
            position: absolute;
            inset: 14px;
            border: 1px solid rgba(216, 195, 151, .0);
            transition: border-color .6s ease, inset .6s var(--msp-ease);
            pointer-events: none;
        }

        .msp-evening-card:hover::after {
            inset: 18px;
            border-color: rgba(216, 195, 151, .6);
        }

        .msp-evening-card-content {
            position: absolute;
            left: 36px;
            right: 36px;
            bottom: 36px;
            color: var(--msp-white);
        }

        .msp-evening-card-content small {
            color: var(--msp-gold-light);
            font-size: 11px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .msp-evening-card-content h3 {
            font-family: var(--msp-serif);
            font-size: 38px;
            font-weight: 400;
            margin: 12px 0;
        }

        .msp-evening-card-content p {
            color: rgba(255, 254, 250, .85);
            font-size: 14px;
            line-height: 1.8;
            max-width: 400px;
            margin: 0;
        }

        /* =========================================================
           SERVICES PRATIQUES
        ========================================================= */

        .msp-practical {
            position: relative;
            background: var(--msp-sand);
            padding: 105px 0;
            border-top: 1px solid rgba(180, 154, 104, .3);
        }

        .msp-practical-heading {
            text-align: center;
            margin-bottom: 58px;
        }

        .msp-practical-heading .msp-eyebrow {
            justify-content: center;
        }

        .msp-practical-heading .msp-eyebrow::after {
            content: "";
            width: 32px;
            height: 1px;
            background: currentColor;
        }

        .msp-practical-heading .msp-description {
            margin: 0 auto;
        }

        .msp-practical-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }

        .msp-practical-item {
            position: relative;
            min-height: 200px;
            padding: 32px 26px;
            background: rgba(255, 254, 250, .6);
            border: 1px solid rgba(180, 154, 104, .35);
            border-radius: 4px;
            overflow: hidden;
            transition: transform .6s var(--msp-ease),
                background .5s ease,
                box-shadow .6s ease,
                border-color .5s ease;
        }

        .msp-practical-item::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            height: 2px;
            background: var(--msp-gold);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform .7s var(--msp-ease);
        }

        .msp-practical-item:hover {
            transform: translateY(-6px);
            background: var(--msp-white);
            border-color: rgba(180, 154, 104, .75);
            box-shadow: 0 24px 40px -28px rgba(23, 23, 19, .35);
        }

        .msp-practical-item:hover::before {
            transform: scaleX(1);
        }

        .msp-practical-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            margin-bottom: 22px;
            border: 1px solid rgba(180, 154, 104, .65);
            border-radius: 50%;
            color: var(--msp-gold-deep);
            transition: background .5s ease, color .5s ease, transform .6s var(--msp-ease);
        }

        .msp-practical-icon i,
        .msp-practical-icon svg {
            width: 21px;
            height: 21px;
        }

        .msp-practical-item:hover .msp-practical-icon {
            background: var(--msp-black);
            color: var(--msp-gold-light);
            transform: rotate(-8deg);
        }

        .msp-practical-item h3 {
            color: var(--msp-black);
            font-family: var(--msp-serif);
            font-weight: 400;
            font-size: 19px;
            margin: 0 0 10px;
        }

        .msp-practical-item p {
            color: var(--msp-muted);
            font-size: 13px;
            line-height: 1.8;
            margin: 0;
        }

        /* =========================================================
           FINAL CTA (deep black)
        ========================================================= */

        .msp-cta {
            position: relative;
            padding: 110px 25px;
            text-align: center;
            background:
                radial-gradient(circle at 50% 120%, rgba(180, 154, 104, .22), transparent 55%),
                var(--msp-black);
            color: var(--msp-white);
            overflow: hidden;
            isolation: isolate;
        }

        .msp-cta::before,
        .msp-cta::after {
            content: "";
            position: absolute;
            width: 320px;
            height: 320px;
            border: 1px solid rgba(180, 154, 104, .25);
            border-radius: 50%;
            pointer-events: none;
            z-index: -1;
        }

        .msp-cta::before {
            left: -150px;
            top: -150px;
        }

        .msp-cta::after {
            right: -150px;
            bottom: -150px;
        }

        .msp-cta .msp-eyebrow {
            justify-content: center;
            color: var(--msp-gold-light);
        }

        .msp-cta .msp-eyebrow::after {
            content: "";
            width: 32px;
            height: 1px;
            background: currentColor;
        }

        .msp-cta h2 {
            font-family: var(--msp-serif);
            font-size: clamp(38px, 5vw, 64px);
            font-weight: 400;
            line-height: 1.15;
            margin: 24px 0;
        }

        .msp-cta h2 em {
            color: var(--msp-gold-light);
        }

        .msp-cta p {
            color: rgba(255, 254, 250, .78);
            font-size: 15px;
            line-height: 1.9;
            max-width: 460px;
            margin: 0 auto 34px;
        }

        .msp-cta-link {
            display: inline-flex;
            align-items: center;
            gap: 18px;
            padding: 17px 30px;
            border: 1px solid var(--msp-gold);
            color: var(--msp-gold-light);
            text-decoration: none;
            font-size: 12px;
            letter-spacing: 1.6px;
            text-transform: uppercase;
            transition: background .5s var(--msp-ease), color .5s var(--msp-ease), gap .5s var(--msp-ease);
        }

        .msp-cta-link i,
        .msp-cta-link svg {
            width: 18px;
            height: 18px;
        }

        .msp-cta-link:hover {
            background: var(--msp-gold);
            color: var(--msp-black);
            gap: 26px;
        }

        /* =========================================================
           SCROLL REVEAL
        ========================================================= */

        .msp-reveal {
            opacity: 0;
            transform: translateY(32px);
            transition: opacity 1s ease, transform 1s var(--msp-ease);
        }

        .msp-reveal.msp-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .msp-delay-1 {
            transition-delay: .12s;
        }

        .msp-delay-2 {
            transition-delay: .24s;
        }

        .msp-delay-3 {
            transition-delay: .36s;
        }

        /* =========================================================
           RESPONSIVE
        ========================================================= */

        @media (max-width: 1000px) {
            .msp-practical-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 900px) {

            .msp-wellness-grid,
            .msp-restaurant-grid {
                grid-template-columns: 1fr;
                gap: 48px;
            }

            .msp-hero {
                min-height: 82vh;
                padding: 120px 0 90px;
            }

            .msp-hero-arch {
                height: 92%;
            }

            .msp-service-nav-inner {
                justify-content: flex-start;
                gap: 34px;
                overflow-x: auto;
                scrollbar-width: none;
            }

            .msp-service-nav-inner::-webkit-scrollbar {
                display: none;
            }

            .msp-wellness,
            .msp-restaurant,
            .msp-evening {
                padding: 80px 0;
            }

            .msp-practical {
                padding: 80px 0;
            }

            .msp-restaurant-visual {
                height: 460px;
            }

            .msp-evening-heading {
                display: block;
            }

            .msp-evening-grid {
                grid-template-columns: 1fr;
            }

            .msp-evening-card {
                min-height: 420px;
            }
        }

        @media (max-width: 600px) {
            .msp-container {
                width: calc(100% - 36px);
            }

            .msp-hero h1 {
                font-size: 46px;
                letter-spacing: -1px;
            }

            .msp-hero-text {
                font-size: 14.5px;
            }

            .msp-hero-glow {
                width: 480px;
                height: 480px;
            }

            .msp-section-title {
                font-size: 38px;
            }

            .msp-wellness-visual {
                min-height: 470px;
            }

            .msp-wellness-main {
                width: 84%;
                height: 400px;
            }

            .msp-wellness-frame {
                width: calc(84% + 24px);
                height: 424px;
                top: -12px;
                left: -12px;
            }

            .msp-wellness-small {
                height: 175px;
                width: 48%;
                border-width: 6px;
            }

            .msp-restaurant-visual {
                height: 380px;
            }

            .msp-evening-card {
                min-height: 380px;
            }

            .msp-evening-card-content {
                left: 24px;
                right: 24px;
                bottom: 26px;
            }

            .msp-practical-grid {
                grid-template-columns: 1fr 1fr;
                gap: 12px;
            }

            .msp-practical-item {
                min-height: 190px;
                padding: 24px 16px;
            }

            .msp-practical-item h3 {
                font-size: 17px;
            }

            .msp-cta {
                padding: 85px 20px;
            }

            .msp-cta-link {
                width: 100%;
                justify-content: center;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .msp-page *,
            .msp-page *::before,
            .msp-page *::after {
                animation: none !important;
                transition-duration: .01ms !important;
                scroll-behavior: auto !important;
            }

            .msp-reveal,
            .msp-hero-fade {
                opacity: 1;
                transform: none;
            }

            .msp-hero-line>span {
                transform: none;
            }

            .msp-hero-particles {
                display: none;
            }
        }
    </style>

    <div class="msp-page">

        <!-- HERO -->
        <header class="msp-hero" id="msp-hero">

            <div class="msp-pattern msp-pattern-light" aria-hidden="true"></div>
            <div class="msp-hero-glow" aria-hidden="true"></div>

            <!-- rotating zellige star -->
            <svg class="msp-hero-star" viewBox="-200 -200 400 400" fill="none" stroke="#d8c397" stroke-width="0.6"
                aria-hidden="true">
                <circle r="190" />
                <circle r="150" />
                <circle r="104" />
                <circle r="48" />
                <rect x="-106" y="-106" width="212" height="212" />
                <rect x="-106" y="-106" width="212" height="212" transform="rotate(45)" />
                <rect x="-75" y="-75" width="150" height="150" />
                <rect x="-75" y="-75" width="150" height="150" transform="rotate(45)" />
                <rect x="-150" y="-150" width="300" height="300" transform="rotate(22.5)" />
                <rect x="-150" y="-150" width="300" height="300" transform="rotate(67.5)" />
                <path d="M0 -190V190M-190 0H190M-134 -134L134 134M134 -134L-134 134" />
            </svg>

            <div class="msp-hero-arch" aria-hidden="true"></div>

            <div class="msp-hero-particles" aria-hidden="true">
                <span></span><span></span><span></span><span></span>
                <span></span><span></span><span></span><span></span>
            </div>

            <div class="msp-container msp-hero-inner">

                <div class="msp-eyebrow msp-hero-fade msp-d1">Hôtel Mounia · Fès</div>

                <h1>
                    <span class="msp-hero-line"><span>L'expérience</span></span>
                    <span class="msp-hero-line"><span>au-delà du <em>séjour.</em></span></span>
                </h1>

                <div class="msp-hero-ornament msp-hero-fade msp-d2" aria-hidden="true"><i></i></div>

                <p class="msp-hero-text msp-hero-fade msp-d2">
                    Du bien-être aux plaisirs de la table, découvrez les espaces
                    et les services qui accompagnent votre séjour au cœur de Fès.
                </p>

                <a href="#msp-wellness" class="msp-hero-scroll msp-hero-fade msp-d3" data-msp-scroll>
                    Découvrir nos services
                    <span class="msp-hero-scroll-line" aria-hidden="true"></span>
                </a>

            </div>
        </header>

        <!-- QUICK NAVIGATION -->
        <nav class="msp-service-nav" aria-label="Navigation des services">
            <div class="msp-container msp-service-nav-inner">
                <a href="#msp-wellness" data-msp-scroll>Bien-être</a>
                <a href="#msp-restaurant" data-msp-scroll>Restaurant &amp; Bar</a>
                <a href="#msp-evening" data-msp-scroll>Détente &amp; soirées</a>
                <a href="#msp-practical" data-msp-scroll>Services pratiques</a>
            </div>
        </nav>

        <main>

            <!-- WELLNESS -->
            <section class="msp-wellness msp-anchor" id="msp-wellness" aria-labelledby="msp-wellness-title">
                <div class="msp-container msp-wellness-grid">

                    <div class="msp-wellness-visual msp-reveal">
                        <div class="msp-wellness-frame" aria-hidden="true"></div>

                        <div class="msp-wellness-main msp-arch">
                            <img src="https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=1100&q=85"
                                alt="Espace de détente et bien-être" loading="lazy">
                        </div>

                        <div class="msp-wellness-small">
                            <img src="https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?auto=format&fit=crop&w=700&q=85"
                                alt="Soin et relaxation" loading="lazy">
                        </div>
                    </div>

                    <div class="msp-wellness-content msp-reveal msp-delay-1">

                        <div class="msp-eyebrow">Pause &amp; relaxation</div>

                        <h2 class="msp-section-title" id="msp-wellness-title">
                            Le temps de<br>
                            prendre soin <em>de soi.</em>
                        </h2>

                        <p class="msp-description">
                            Accordez-vous un moment de détente dans l'espace bien-être
                            de l'Hôtel Mounia. Une invitation à ralentir et à profiter
                            d'une parenthèse de relaxation.
                        </p>

                        <ul class="msp-service-list">
                            <li>Spa &amp; centre de bien-être</li>
                            <li>Hammam traditionnel</li>
                            <li>Sauna</li>
                            <li>Bain à remous</li>
                            <li>Soins du corps et des cheveux</li>
                            <li>Salon de beauté</li>
                        </ul>

                    </div>

                </div>
            </section>

            <!-- RESTAURANT & BAR -->
            <section class="msp-restaurant msp-anchor" id="msp-restaurant" aria-labelledby="msp-restaurant-title">

                <div class="msp-pattern" aria-hidden="true"></div>

                <div class="msp-container msp-restaurant-grid">

                    <div class="msp-restaurant-visual msp-reveal">
                        <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1100&q=85"
                            alt="Restaurant et expérience culinaire" loading="lazy">

                        <div class="msp-restaurant-caption">L'art de la table</div>
                    </div>

                    <div class="msp-restaurant-content msp-reveal msp-delay-1">

                        <div class="msp-eyebrow">Saveurs &amp; convivialité</div>

                        <h2 class="msp-section-title" id="msp-restaurant-title">
                            Une table,<br>
                            mille <em>saveurs.</em>
                        </h2>

                        <p class="msp-description">
                            Prolongez votre expérience autour d'un petit-déjeuner ou
                            d'un repas au restaurant Délice International, et profitez
                            d'un moment convivial au bar de l'hôtel.
                        </p>

                        <ul class="msp-service-list">
                            <li>Restaurant Délice International</li>
                            <li>Cuisine marocaine traditionnelle</li>
                            <li>Petit-déjeuner</li>
                            <li>Bar de style anglais</li>
                        </ul>

                    </div>

                </div>
            </section>

            <!-- DÉTENTE & SOIRÉES -->
            <section class="msp-evening msp-anchor" id="msp-evening" aria-labelledby="msp-evening-title">
                <div class="msp-container">

                    <div class="msp-evening-heading msp-reveal">

                        <div>
                            <div class="msp-eyebrow">Moments à partager</div>

                            <h2 class="msp-section-title" id="msp-evening-title">
                                Les instants<br>
                                qui <em>restent.</em>
                            </h2>
                        </div>

                        <p class="msp-description">
                            Entre moments de tranquillité en terrasse et animations
                            en soirée, profitez d'autres façons de vivre votre séjour.
                        </p>

                    </div>

                    <div class="msp-evening-grid">

                        <article class="msp-evening-card msp-reveal">
                            <img src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1200&q=85"
                                alt="Terrasse de l'hôtel" loading="lazy">

                            <div class="msp-evening-card-content">
                                <small>Détente</small>
                                <h3>La terrasse</h3>
                                <p>
                                    Un espace pour profiter d'un moment agréable et faire
                                    une pause au rythme de votre séjour.
                                </p>
                            </div>
                        </article>

                        <article class="msp-evening-card msp-reveal msp-delay-2">
                            <img src="https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&w=900&q=85"
                                alt="Ambiance de soirée au Sphinx" loading="lazy">

                            <div class="msp-evening-card-content">
                                <small>Divertissement</small>
                                <h3>Le Sphinx</h3>
                                <p>
                                    Découvrez l'espace de divertissement nocturne de
                                    l'hôtel et ses animations en soirée.
                                </p>
                            </div>
                        </article>

                    </div>
                </div>
            </section>

            <!-- SERVICES PRATIQUES -->
            <section class="msp-practical msp-anchor" id="msp-practical" aria-labelledby="msp-practical-title">

                <div class="msp-container">

                    <div class="msp-practical-heading msp-reveal">

                        <div class="msp-eyebrow">Votre confort au quotidien</div>

                        <h2 class="msp-section-title" id="msp-practical-title">
                            Les attentions <em>essentielles.</em>
                        </h2>

                        <p class="msp-description">
                            Des services pratiques pour vous accompagner tout au long
                            de votre séjour à Fès.
                        </p>

                    </div>

                    <div class="msp-practical-grid">

                        <div class="msp-practical-item msp-reveal">
                            <div class="msp-practical-icon"><i data-lucide="clock"></i></div>
                            <h3>Réception 24h/24</h3>
                            <p>Une réception disponible à toute heure.</p>
                        </div>

                        <div class="msp-practical-item msp-reveal msp-delay-1">
                            <div class="msp-practical-icon"><i data-lucide="wifi"></i></div>
                            <h3>Wi-Fi gratuit</h3>
                            <p>Une connexion Wi-Fi dans l'établissement.</p>
                        </div>

                        <div class="msp-practical-item msp-reveal msp-delay-2">
                            <div class="msp-practical-icon"><i data-lucide="users"></i></div>
                            <h3>Chambres familiales</h3>
                            <p>Des solutions adaptées aux séjours en famille.</p>
                        </div>

                        <div class="msp-practical-item msp-reveal msp-delay-3">
                            <div class="msp-practical-icon"><i data-lucide="wind"></i></div>
                            <h3>Chambres non-fumeurs</h3>
                            <p>Des espaces dédiés aux séjours non-fumeurs.</p>
                        </div>

                        <div class="msp-practical-item msp-reveal">
                            <div class="msp-practical-icon"><i data-lucide="snowflake"></i></div>
                            <h3>Climatisation</h3>
                            <p>Des chambres climatisées pour votre confort.</p>
                        </div>

                        <div class="msp-practical-item msp-reveal msp-delay-1">
                            <div class="msp-practical-icon"><i data-lucide="tv"></i></div>
                            <h3>Télévision satellite</h3>
                            <p>Un équipement disponible dans les chambres.</p>
                        </div>

                        <div class="msp-practical-item msp-reveal msp-delay-2">
                            <div class="msp-practical-icon"><i data-lucide="bath"></i></div>
                            <h3>Salle de bain privée</h3>
                            <p>Une salle de bain privative avec baignoire.</p>
                        </div>

                        <div class="msp-practical-item msp-reveal msp-delay-3">
                            <div class="msp-practical-icon"><i data-lucide="sun"></i></div>
                            <h3>Terrasse</h3>
                            <p>Un espace supplémentaire pour vos moments de détente.</p>
                        </div>

                    </div>

                </div>
            </section>

        </main>

        <!-- FINAL CTA -->
        <section class="msp-cta" aria-labelledby="msp-cta-title">

            <div class="msp-reveal">

                <div class="msp-eyebrow">Hôtel Mounia · Fès</div>

                <h2 id="msp-cta-title">
                    Votre séjour<br>
                    commence <em>ici.</em>
                </h2>

                <p>
                    Découvrez nos chambres et préparez votre prochaine
                    expérience à Fès.
                </p>

                <a href="{{ url('/rooms#reservation') }}" class="msp-cta-link">
                    Découvrir nos chambres
                    <i data-lucide="arrow-up-right"></i>
                </a>

            </div>

        </section>

    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            var page = document.querySelector('.msp-page');
            if (!page) return;

            var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // ---------- Scroll reveal ----------
            var revealElements = page.querySelectorAll('.msp-reveal');

            if ('IntersectionObserver' in window && !reduceMotion) {

                var revealObserver = new IntersectionObserver(function(entries) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('msp-visible');
                            revealObserver.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.12,
                    rootMargin: '0px 0px -35px 0px'
                });

                revealElements.forEach(function(element) {
                    revealObserver.observe(element);
                });

            } else {
                revealElements.forEach(function(element) {
                    element.classList.add('msp-visible');
                });
            }

            // ---------- Pause hero animations when out of view ----------
            var hero = page.querySelector('.msp-hero');

            if (hero && 'IntersectionObserver' in window) {
                new IntersectionObserver(function(entries) {
                    hero.classList.toggle('msp-paused', !entries[0].isIntersecting);
                }, {
                    threshold: 0
                }).observe(hero);
            }

            // ---------- Smooth in-page anchors ----------
            page.querySelectorAll('[data-msp-scroll]').forEach(function(link) {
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

            // ---------- Active section highlight in sticky nav ----------
            var navLinks = page.querySelectorAll('.msp-service-nav a');
            var sections = [];

            navLinks.forEach(function(link) {
                var section = document.querySelector(link.getAttribute('href'));
                if (section) sections.push({
                    link: link,
                    section: section
                });
            });

            if ('IntersectionObserver' in window && sections.length) {

                var navObserver = new IntersectionObserver(function(entries) {
                    entries.forEach(function(entry) {
                        if (!entry.isIntersecting) return;

                        sections.forEach(function(item) {
                            var isActive = item.section === entry.target;
                            item.link.classList.toggle('msp-active', isActive);

                            if (isActive) {
                                item.link.setAttribute('aria-current', 'true');
                                item.link.scrollIntoView({
                                    block: 'nearest',
                                    inline: 'center',
                                    behavior: reduceMotion ? 'auto' : 'smooth'
                                });
                            } else {
                                item.link.removeAttribute('aria-current');
                            }
                        });
                    });
                }, {
                    rootMargin: '-45% 0px -50% 0px',
                    threshold: 0
                });

                sections.forEach(function(item) {
                    navObserver.observe(item.section);
                });
            }

            // ---------- Lucide icons ----------
            if (window.lucide) {
                window.lucide.createIcons();
            }

        });
    </script>
@endpush
