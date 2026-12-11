@extends('layout.layout-page', ['active' => [], 'hidePageHeader' => true])

@section('title', $pageTitle ?? ($item['brand'] . ' — Graha Dhuafa Indonesia'))

@section('style')
<style>
    @font-face {
        font-family: 'Handflair';
        src: url('{{ asset("website/assets/fonts/Handflair.ttf") }}') format('truetype');
    }

    @font-face {
        font-family: 'TanFont';
        src: url('{{ asset("website/assets/fonts/tan.otf") }}') format('opentype');
    }
    html {
        scroll-behavior: smooth;
    }

    .page-wrapper {
        overflow-x: clip !important;
        overflow-y: visible !important;
        background-color: #faf8f1;
    }

    .custom-cursor__cursor,
    .custom-cursor__cursor-two {
        display: none !important;
        opacity: 0 !important;
        visibility: hidden !important;
        pointer-events: none !important;
    }

    .main-header-two {
        position: relative;
        background: linear-gradient(135deg, #04231a 0%, #06301f 50%, #0a4a2e 100%);
    }

    /* Sticky Stacking: khusus Hero ditimpa pelan oleh "Tentang Program" */
    section.kb-stack-panel {
        position: sticky;
        top: var(--sticky-top, 0px);
        z-index: 10;
        will-change: transform;
    }

    section.kb-stack-panel .kb-hero__inner {
        will-change: transform, opacity;
        transform-origin: center center;
    }

    section.kb-stack-panel::after {
        content: "";
        position: absolute;
        inset: 0;
        background: #041f15;
        opacity: var(--panel-dim, 0);
        pointer-events: none;
        z-index: 9;
    }

    section.kb-stack-overlap {
        position: relative;
        z-index: 20;
        border-radius: 36px 36px 0 0;
        box-shadow: 0 -28px 68px rgba(4, 35, 26, 0.16);
        will-change: transform;
    }

    .kb-section {
        position: relative;
        z-index: 20;
        padding: 84px 0;
        background-color: #ffffff;
    }

    .kb-section--alt {
        background-color: #f6fbf8;
    }

    .site-footer {
        position: relative;
        z-index: 20;
    }

    /* ================= 1. HERO ================= */
    .kb-hero {
        position: relative;
        z-index: 1;
        overflow: hidden;
        min-height: calc(100vh - 96px);
        display: flex;
        align-items: center;
        padding: 64px 0 80px;
        background-color: #faf8f1;
        color: #1f2a24;
    }

    .kb-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(0, 135, 90, 0.09) 1.2px, transparent 1.2px);
        background-size: 26px 26px;
        pointer-events: none;
        z-index: 0;
    }

    .kb-hero__inner {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: 1240px;
        margin: 0 auto;
        padding: 0 40px;
        display: flex;
        align-items: center;
        gap: 48px;
    }

    .kb-hero__content {
        flex: 1 1 50%;
        min-width: 0;
    }

    .kb-hero__visual {
        flex: 1 1 50%;
        position: relative;
        display: flex;
        justify-content: center;
        padding: 20px 0 10px;
    }

    .kb-hero__brand {
        position: relative;
        display: inline-block;
        transform: rotate(-1.5deg);
        font-family: var(--kb-brand-font, 'Handflair', cursive);
        font-size: clamp(50px, 5vw, 38px);
        font-weight: 400;
        font-style: normal;
        line-height: 1.15;
        letter-spacing: 0.01em;
        color: var(--kb-accent-color, #1a8b4c);
        margin-bottom: 14px;
    }

    .kb-hero__brand-sparkle {
        position: absolute;
        top: -12px;
        right: -28px;
        display: inline-flex;
        color: var(--kb-sparkle-color, #f59e0b);
        transform: rotate(12deg);
    }

    .kb-hero__brand-sparkle svg {
        width: 22px;
        height: 22px;
    }

    .kb-hero__tagline {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 10px 22px;
        border-radius: 12px;
        background: #eef5ea;
        border: 1px solid #dcead8;
        color: #2f7d3b;
        font-size: 17px;
        font-weight: 700;
        font-style: italic;
        margin-bottom: 20px;
    }

    .kb-hero__tagline svg {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
        color: #1a8b4c;
    }

    .kb-hero__title {
        font-size: clamp(38px, 4.8vw, 60px);
        font-weight: 800;
        line-height: 1.12;
        color: #20242b;
        margin-bottom: 22px;
    }

    .kb-hero__title-accent {
        position: relative;
        display: inline-block;
        color: var(--kb-accent-color, #1a8b4c);
    }

    .kb-hero__squiggle {
        position: absolute;
        left: 0;
        bottom: -14px;
        width: 100%;
        height: 12px;
    }

    .kb-hero__desc {
        font-size: 17.5px;
        line-height: 1.8;
        color: #46534c;
        max-width: 520px;
        margin-bottom: 26px;
    }

    .kb-hero__chips {
        display: flex;
        flex-wrap: wrap;
        gap: 11px;
        max-width: 540px;
    }

    .kb-chip {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 10px 18px;
        border-radius: 999px;
        background: #ffffff;
        border: 1px solid #e3e9e5;
        box-shadow: 0 3px 10px rgba(20, 58, 44, 0.07);
        font-size: 14px;
        font-weight: 600;
        color: #26332c;
    }

    .kb-chip svg {
        width: 17px;
        height: 17px;
        flex-shrink: 0;
        color: #1a8b4c;
    }

    .kb-hero__cta {
        margin-top: 30px;
    }

    .kb-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 16px 34px;
        border-radius: 999px;
        font-size: 15.5px;
        font-weight: 700;
        text-decoration: none !important;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .kb-btn svg {
        width: 19px;
        height: 19px;
        transition: transform 0.25s ease;
    }

    .kb-btn--green {
        background: linear-gradient(135deg, #0f7a3d, #1a8b4c);
        color: #ffffff !important;
        box-shadow: 0 14px 34px rgba(15, 122, 61, 0.30);
    }

    .kb-btn--green:hover {
        transform: translateY(-3px);
        box-shadow: 0 20px 44px rgba(15, 122, 61, 0.40);
        color: #ffffff !important;
    }

    .kb-btn--green:hover svg {
        transform: translateX(4px);
    }

    .kb-hero__showcase {
        position: relative;
        width: min(580px, 100%);
    }

    .kb-hero__photo-card {
        position: relative;
        border-radius: 26px;
        overflow: hidden;
        aspect-ratio: 4 / 4.2;
        background: #0d3a24;
        box-shadow: 0 28px 60px -18px rgba(10, 48, 32, 0.30);
        border: 4px solid #ffffff;
        will-change: transform;
        animation: kbPhotoFloat 4.2s ease-in-out infinite alternate;
    }

    @keyframes kbPhotoFloat {
        from { transform: translate3d(0, 0, 0); }
        to   { transform: translate3d(0, -13px, 0); }
    }

    .kb-hero__float-shadow {
        width: 68%;
        height: 22px;
        margin: 18px auto 0;
        border-radius: 50%;
        background: radial-gradient(50% 50% at 50% 50%, rgba(10, 48, 32, 0.22), transparent 72%);
        animation: kbShadowPulse 4.2s ease-in-out infinite alternate;
    }

    @keyframes kbShadowPulse {
        from { transform: scale(1); opacity: 0.9; }
        to   { transform: scale(0.86); opacity: 0.52; }
    }

    @media (prefers-reduced-motion: reduce) {
        .kb-hero__photo-card,
        .kb-hero__float-shadow,
        .gn-scene,
        .gn-lantern,
        .gn-ustadz-head,
        .gn-ustadz-arm,
        .gn-santri-body,
        .gn-quran-glow,
        .gn-sparkle-1,
        .gn-sparkle-2,
        .gn-sparkle-3,
        .gn-eye-blink,
        .aq-star-spin,
        .aq-beam-pulse,
        .aq-page-flip,
        .aq-ribbon-sway,
        .dz-head-bow,
        .dz-tasbih-hand,
        .dz-tasbih-loop,
        .dz-ripple-1,
        .dz-ripple-2 {
            animation: none !important;
        }
    }

    /* Animasi Ilustrasi Orang Berdzikir (Bandung Berdzikir) */
    .dz-head-bow {
        transform-origin: 230px 186px;
        animation: dzHeadBow 4.6s ease-in-out infinite alternate;
    }

    .dz-tasbih-hand {
        transform-origin: 256px 244px;
        animation: dzTasbihCount 2.4s ease-in-out infinite alternate;
    }

    .dz-tasbih-loop {
        transform-origin: 244px 258px;
        animation: dzTasbihSway 3.2s ease-in-out infinite alternate;
    }

    .dz-ripple-1 {
        transform-box: fill-box;
        transform-origin: center;
        animation: dzRipple 4.4s ease-out infinite;
    }

    .dz-ripple-2 {
        transform-box: fill-box;
        transform-origin: center;
        animation: dzRipple 4.4s ease-out -2.2s infinite;
    }

    @keyframes dzHeadBow {
        from { transform: rotate(-2deg) translateY(0); }
        to   { transform: rotate(4deg) translateY(3px); }
    }

    @keyframes dzTasbihCount {
        from { transform: rotate(-4deg) translateY(0); }
        to   { transform: rotate(5deg) translateY(-3px); }
    }

    @keyframes dzTasbihSway {
        from { transform: rotate(-5deg); }
        to   { transform: rotate(5deg); }
    }

    @keyframes dzRipple {
        0%   { transform: scale(0.75); opacity: 0.45; }
        100% { transform: scale(1.28); opacity: 0; }
    }

    /* Animasi Ilustrasi Al-Qur'an (Sedekah Al-Qur'an) */
    .aq-star-spin {
        transform-origin: 230px 188px;
        animation: aqStarSpin 38s linear infinite;
    }

    .aq-beam-pulse {
        transform-origin: 230px 218px;
        animation: aqBeamPulse 4.2s ease-in-out infinite alternate;
    }

    .aq-page-flip {
        transform-origin: 230px 218px;
        animation: aqPageFlip 5.6s cubic-bezier(0.45, 0.05, 0.55, 0.95) infinite;
    }

    .aq-ribbon-sway {
        transform-origin: 230px 236px;
        animation: aqRibbonSway 3.6s ease-in-out infinite alternate;
    }

    @keyframes aqStarSpin {
        from { transform: rotate(0deg); }
        to   { transform: rotate(360deg); }
    }

    @keyframes aqBeamPulse {
        from { transform: scaleY(0.92) scaleX(0.95); opacity: 0.52; }
        to   { transform: scaleY(1.06) scaleX(1.04); opacity: 0.92; }
    }

    @keyframes aqPageFlip {
        0%, 14%   { transform: scaleX(1) skewY(0deg); opacity: 0; }
        20%       { transform: scaleX(1) skewY(0deg); opacity: 0.96; }
        50%       { transform: scaleX(0.06) skewY(-10deg); opacity: 0.92; }
        78%       { transform: scaleX(-1) skewY(0deg); opacity: 0.96; }
        86%, 100% { transform: scaleX(-1) skewY(0deg); opacity: 0; }
    }

    @keyframes aqRibbonSway {
        from { transform: rotate(-6deg); }
        to   { transform: rotate(6deg); }
    }

    /* Animasi Ilustrasi Program CINTA (Cinta Bersama, Bersatu, Bergerak, Insan Kreatif) */
    .ct-heart-beat {
        transform-box: fill-box;
        transform-origin: center;
        animation: ctHeartBeat 1.8s ease-in-out infinite;
    }

    .ct-ecg-line {
        stroke-dasharray: 240;
        stroke-dashoffset: 240;
        animation: ctEcgDraw 2.8s cubic-bezier(0.4, 0, 0.2, 1) infinite;
    }

    .ct-float-slow {
        animation: ctFloatItem 3.6s ease-in-out infinite alternate;
    }

    .ct-float-delay {
        animation: ctFloatItem 3.6s ease-in-out -1.8s infinite alternate;
    }

    .ct-flag-wave {
        transform-origin: 230px 104px;
        animation: ctFlagWave 2.4s ease-in-out infinite alternate;
    }

    .ct-box-bob {
        animation: ctBoxBob 3.2s ease-in-out infinite alternate;
    }

    .ct-bag-sway {
        transform-origin: 230px 150px;
        animation: ctBagSway 3.8s ease-in-out infinite alternate;
    }

    .ct-cart-rock {
        transform-origin: 230px 306px;
        animation: ctCartRock 3.4s ease-in-out infinite alternate;
    }

    .ct-wheel-spin {
        transform-box: fill-box;
        transform-origin: center;
        animation: aqStarSpin 10s linear infinite;
    }

    .ct-coin-rise-1 {
        animation: gnSparkleRise 3.8s ease-in-out infinite;
    }

    .ct-coin-rise-2 {
        animation: gnSparkleRise 4.4s ease-in-out -1.5s infinite;
    }

    @keyframes ctHeartBeat {
        0%, 100% { transform: scale(1); }
        16%      { transform: scale(1.09); }
        32%      { transform: scale(1.01); }
        48%      { transform: scale(1.07); }
        68%      { transform: scale(1); }
    }

    @keyframes ctEcgDraw {
        0%   { stroke-dashoffset: 240; opacity: 0.25; }
        45%  { stroke-dashoffset: 0; opacity: 1; }
        80%  { stroke-dashoffset: 0; opacity: 1; }
        100% { stroke-dashoffset: -240; opacity: 0.2; }
    }

    @keyframes ctFloatItem {
        from { transform: translateY(3px); }
        to   { transform: translateY(-7px); }
    }

    @keyframes ctFlagWave {
        from { transform: skewY(-4deg) scaleX(0.96); }
        to   { transform: skewY(5deg) scaleX(1.04); }
    }

    @keyframes ctBoxBob {
        from { transform: translateY(2px) rotate(-1.2deg); }
        to   { transform: translateY(-6px) rotate(1.2deg); }
    }

    @keyframes ctBagSway {
        from { transform: rotate(-2.4deg) translateY(2px); }
        to   { transform: rotate(2.4deg) translateY(-5px); }
    }

    @keyframes ctCartRock {
        from { transform: translateY(0px) rotate(-0.8deg); }
        to   { transform: translateY(-4px) rotate(0.8deg); }
    }

    /* Ilustrasi Frameless Guru Mengajar Mengaji */
    .gn-scene {
        position: relative;
        width: min(580px, 100%);
        margin: 0 auto;
        will-change: transform;
        animation: kbPhotoFloat 4.6s ease-in-out infinite alternate;
    }

    .gn-svg {
        width: 100%;
        height: auto;
        display: block;
        overflow: visible;
    }

    .gn-lantern {
        transform-origin: 230px 18px;
        animation: gnLanternSwing 4.8s ease-in-out infinite alternate;
    }

    .gn-ustadz-head {
        transform-origin: 158px 186px;
        animation: gnUstadzNod 4.2s ease-in-out infinite alternate;
    }

    .gn-ustadz-arm {
        transform-origin: 174px 232px;
        animation: gnPointerMove 2.8s ease-in-out infinite alternate;
    }

    .gn-santri-body {
        transform-origin: 326px 294px;
        animation: gnSantriSway 3.4s ease-in-out infinite alternate;
    }

    .gn-quran-glow {
        transform-box: fill-box;
        transform-origin: center;
        animation: gnQuranGlow 3.8s ease-in-out infinite alternate;
    }

    .gn-sparkle-1 {
        animation: gnSparkleRise 4.2s ease-in-out infinite;
    }
    .gn-sparkle-2 {
        animation: gnSparkleRise 5.0s ease-in-out -1.6s infinite;
    }
    .gn-sparkle-3 {
        animation: gnSparkleRise 4.6s ease-in-out -2.8s infinite;
    }

    .gn-eye-blink {
        transform-box: fill-box;
        transform-origin: center;
        animation: gnBlink 4.8s ease-in-out infinite;
    }

    @keyframes gnLanternSwing {
        from { transform: rotate(-4deg); }
        to   { transform: rotate(4deg); }
    }
    @keyframes gnUstadzNod {
        0%, 100% { transform: rotate(-2deg); }
        50%      { transform: rotate(5deg); }
    }
    @keyframes gnPointerMove {
        from { transform: rotate(-5deg); }
        to   { transform: rotate(7deg); }
    }
    @keyframes gnSantriSway {
        from { transform: rotate(-2.5deg); }
        to   { transform: rotate(3deg); }
    }
    @keyframes gnQuranGlow {
        from { transform: scale(0.92); opacity: 0.55; }
        to   { transform: scale(1.1); opacity: 0.95; }
    }
    @keyframes gnSparkleRise {
        0%   { transform: translate3d(0, 8px, 0) scale(0.8); opacity: 0; }
        35%  { opacity: 0.95; }
        100% { transform: translate3d(0, -24px, 0) scale(1.12); opacity: 0; }
    }
    @keyframes gnBlink {
        0%, 92%, 100% { transform: scaleY(1); }
        96%           { transform: scaleY(0.12); }
    }

    .kb-hero__photo-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .kb-hero__photo-card::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(4, 35, 22, 0.74) 0%, transparent 50%);
        pointer-events: none;
    }

    .kb-hero__photo-label {
        position: absolute;
        left: 20px;
        right: 20px;
        bottom: 18px;
        z-index: 2;
        color: #ffffff;
        font-size: 14.5px;
        font-weight: 700;
        line-height: 1.4;
    }

    /* ================= 2. TENTANG PROGRAM (OVERLAP) ================= */
    .kb-about {
        position: relative;
        padding: 84px 0 92px;
        text-align: center;
        background-color: #f7f6f1;
        color: #1f2a24;
    }

    .kb-about__inner {
        position: relative;
        z-index: 1;
        max-width: 1080px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .kb-about__tagline {
        display: block;
        color: #2f7d3b;
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 0.22em;
        text-transform: uppercase;
        margin-bottom: 12px;
    }

    .kb-about__title {
        font-size: clamp(30px, 4vw, 44px);
        font-weight: 800;
        color: #20242b;
        margin-bottom: 18px;
    }

    .kb-about__desc {
        font-size: 16.5px;
        line-height: 1.85;
        color: #46534c;
        max-width: 700px;
        margin: 0 auto 44px;
    }

    .kb-about__grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 22px;
    }

    .kb-stat {
        position: relative;
        overflow: hidden;
        background: #ffffff;
        border-radius: 18px;
        padding: 30px 24px 26px;
        text-align: left;
        min-height: 148px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        box-shadow: 0 10px 26px rgba(20, 58, 44, 0.08);
        border: 1px solid #e7efe9;
        transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
    }

    .kb-stat:hover {
        transform: translateY(-6px);
        border-color: rgba(13, 122, 78, 0.28);
        box-shadow: 0 22px 44px rgba(26, 139, 76, 0.16);
    }

    .kb-stat__icon {
        position: absolute;
        right: -12px;
        bottom: -18px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #00875A;
        font-size: 122px;
        line-height: 1;
        opacity: 0.10;
        pointer-events: none;
        z-index: 1;
        transform: rotate(-20deg);
        transition: transform 0.35s ease, opacity 0.35s ease;
    }

    .kb-stat:hover .kb-stat__icon {
        opacity: 0.18;
        transform: rotate(-6deg) scale(1.18);
    }

    .kb-stat__icon svg {
        display: block;
        width: 1em;
        height: 1em;
    }

    .kb-stat__value {
        position: relative;
        z-index: 2;
        display: block;
        font-size: 36px;
        font-weight: 800;
        color: #0b2b1e;
        line-height: 1.15;
        margin-bottom: 8px;
        font-variant-numeric: tabular-nums;
    }

    .kb-stat__label {
        position: relative;
        z-index: 2;
        display: block;
        font-size: 11.5px;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: #5b6b66;
    }

    /* Tujuan / Sasaran / Asnaf (Konsep 1: Horizontal Expanding) */
    .kb-about__pillars {
        display: flex;
        align-items: stretch;
        gap: 20px;
        margin-top: 10px;
    }

    .kb-pillar {
        position: relative;
        overflow: hidden;
        flex: 1 1 0;
        min-width: 0;
        min-height: 206px;
        background: #ffffff;
        border: 1px solid #dfece4;
        border-radius: 20px;
        padding: 30px 28px;
        display: flex;
        align-items: center;
        text-align: left;
        cursor: pointer;
        box-shadow: 0 12px 30px -16px rgba(20, 58, 44, 0.12);
        transition:
            flex 0.55s cubic-bezier(0.22, 1, 0.36, 1),
            transform 0.35s ease,
            box-shadow 0.35s ease,
            border-color 0.32s ease,
            opacity 0.32s ease;
        outline: none;
    }

    .kb-about__pillars:hover .kb-pillar:not(:hover) {
        flex: 0.68 1 0;
        opacity: 0.84;
    }

    .kb-pillar:hover,
    .kb-pillar:focus-visible,
    .kb-pillar.is-open {
        flex: 2.75 1 0 !important;
        opacity: 1 !important;
        transform: translateY(-4px);
        border-color: rgba(0, 135, 90, 0.34);
        background: linear-gradient(135deg, #ffffff 0%, #f4fbf7 100%);
        box-shadow: 0 24px 48px -18px rgba(10, 58, 38, 0.18);
    }

    .kb-pillar__icon {
        position: absolute;
        right: -14px;
        bottom: -20px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #00875A;
        font-size: 132px;
        line-height: 1;
        opacity: 0.10;
        pointer-events: none;
        z-index: 1;
        transform: rotate(-20deg);
        transition: transform 0.35s ease, opacity 0.35s ease;
    }

    .kb-pillar:hover .kb-pillar__icon,
    .kb-pillar:focus-visible .kb-pillar__icon,
    .kb-pillar.is-open .kb-pillar__icon {
        opacity: 0.18;
        transform: rotate(-6deg) scale(1.18);
    }

    .kb-pillar__icon svg {
        display: block;
        width: 1em;
        height: 1em;
    }

    .kb-pillar__lead {
        position: relative;
        z-index: 2;
        flex: 0 0 auto;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .kb-pillar__num {
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.14em;
        color: #9db8aa;
        margin-bottom: 10px;
    }

    .kb-pillar__title {
        font-size: 24px;
        font-weight: 800;
        color: #0b2b1e;
        margin: 0;
        white-space: nowrap;
        transition: color 0.3s ease;
    }

    .kb-pillar:hover .kb-pillar__title,
    .kb-pillar:focus-visible .kb-pillar__title,
    .kb-pillar.is-open .kb-pillar__title {
        color: #00875A;
    }

    .kb-pillar__hint {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 12px;
        font-size: 12px;
        font-weight: 700;
        color: #0d7a4e;
        opacity: 0.72;
        transition: opacity 0.25s ease, transform 0.25s ease;
    }

    .kb-pillar__hint svg {
        width: 14px;
        height: 14px;
    }

    .kb-pillar:hover .kb-pillar__hint,
    .kb-pillar:focus-visible .kb-pillar__hint,
    .kb-pillar.is-open .kb-pillar__hint {
        opacity: 0;
        transform: translateX(6px);
    }

    .kb-pillar__reveal {
        position: relative;
        z-index: 2;
        max-width: 0;
        opacity: 0;
        overflow: hidden;
        padding-left: 0;
        margin-left: 0;
        border-left: 1.5px solid transparent;
        transform: translateX(14px);
        transition:
            max-width 0.55s cubic-bezier(0.22, 1, 0.36, 1),
            opacity 0.34s ease 0.08s,
            transform 0.44s cubic-bezier(0.22, 1, 0.36, 1) 0.05s,
            padding-left 0.45s ease,
            margin-left 0.45s ease,
            border-color 0.35s ease;
    }

    .kb-pillar:hover .kb-pillar__reveal,
    .kb-pillar:focus-visible .kb-pillar__reveal,
    .kb-pillar.is-open .kb-pillar__reveal {
        max-width: 440px;
        opacity: 1;
        transform: translateX(0);
        padding-left: 24px;
        margin-left: 24px;
        border-left-color: #cde6d8;
    }

    .kb-pillar__desc {
        min-width: 260px;
        max-width: 390px;
        font-size: 14.5px;
        line-height: 1.75;
        color: #4a5d54;
        margin: 0;
    }

    /* ================= 3. TAHAPAN / RANGKAIAN ================= */
    .kb-section__head {
        text-align: center;
        max-width: 680px;
        margin: 0 auto 48px;
        padding: 0 20px;
    }

    .kb-section__tagline {
        display: inline-block;
        color: #ff6600;
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        background: rgba(255, 102, 0, 0.08);
        border: 1px solid rgba(255, 102, 0, 0.25);
        padding: 7px 18px;
        border-radius: 999px;
        margin-bottom: 14px;
    }

    .kb-section__title {
        font-size: clamp(26px, 3vw, 34px);
        font-weight: 800;
        color: #143a2c;
        line-height: 1.3;
    }

    .kb-section__title::after {
        content: "";
        display: block;
        width: 68px;
        height: 4px;
        border-radius: 999px;
        margin: 16px auto 0;
        background: linear-gradient(90deg, #ff8a3d, #1a8b4c);
    }

    .kb-steps {
        max-width: 1140px;
        margin: 0 auto;
        padding: 0 20px;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }

    .kb-step-card {
        position: relative;
        overflow: hidden;
        background: #ffffff;
        border: 1px solid #e4ede8;
        border-radius: 20px;
        padding: 32px 28px;
        box-shadow: 0 12px 30px -16px rgba(20, 58, 44, 0.12);
        transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
    }

    .kb-step-card:hover {
        transform: translateY(-6px);
        border-color: #bfe8d4;
        box-shadow: 0 22px 44px -16px rgba(26, 139, 76, 0.18);
    }

    .kb-step-card__head {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: flex-start;
        margin-bottom: 14px;
    }

    .kb-step-card__icon {
        position: absolute;
        right: -14px;
        bottom: -20px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #00875A;
        font-size: 132px;
        line-height: 1;
        opacity: 0.10;
        pointer-events: none;
        z-index: 1;
        transform: rotate(-20deg);
        transition: transform 0.35s ease, opacity 0.35s ease;
    }

    .kb-step-card:hover .kb-step-card__icon {
        opacity: 0.18;
        transform: rotate(-6deg) scale(1.18);
    }

    .kb-step-card__icon svg {
        display: block;
        width: 1em;
        height: 1em;
    }

    .kb-step-card__num {
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 0.08em;
        color: #9cb5a8;
    }

    .kb-step-card__title {
        position: relative;
        z-index: 2;
        font-size: 19px;
        font-weight: 800;
        color: #143a2c;
        line-height: 1.35;
        margin-bottom: 10px;
    }

    .kb-step-card__desc {
        position: relative;
        z-index: 2;
        font-size: 14.5px;
        color: #5b6b66;
        line-height: 1.75;
        margin: 0;
    }

    /* ================= 4. GALERI STACK CARD CAROUSEL ================= */
    .kb-gallery-section {
        overflow: hidden;
    }

    .kb-stack-wrap {
        max-width: 960px;
        margin: 0 auto;
        padding: 0 24px;
        position: relative;
    }

    .kb-stack {
        position: relative;
        width: 100%;
        max-width: 680px;
        height: 420px;
        margin: 0 auto;
        perspective: 1200px;
        touch-action: pan-y;
        user-select: none;
    }

    .kb-stack__card {
        position: absolute;
        inset: 0;
        border-radius: 24px;
        overflow: hidden;
        background: #0d2b1f;
        border: 1px solid rgba(255, 255, 255, 0.65);
        box-shadow: 0 22px 54px -16px rgba(10, 48, 32, 0.28);
        transform-origin: center center;
        transition:
            transform 0.58s cubic-bezier(0.22, 1, 0.36, 1),
            opacity 0.45s ease,
            filter 0.45s ease,
            box-shadow 0.45s ease;
        cursor: grab;
        will-change: transform, opacity;
    }

    .kb-stack__card:active {
        cursor: grabbing;
    }

    .kb-stack__card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        pointer-events: none;
    }

    .kb-stack__card::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(4, 34, 22, 0.84) 0%, rgba(4, 34, 22, 0.28) 38%, transparent 68%);
        pointer-events: none;
    }

    .kb-stack__caption {
        position: absolute;
        left: 28px;
        right: 28px;
        bottom: 24px;
        z-index: 2;
        margin: 0;
        color: #ffffff;
        font-size: 20px;
        font-weight: 700;
        line-height: 1.35;
        text-shadow: 0 2px 12px rgba(0, 0, 0, 0.45);
        pointer-events: none;
    }

    .kb-stack__counter {
        position: absolute;
        top: 18px;
        right: 20px;
        z-index: 2;
        padding: 5px 13px;
        border-radius: 999px;
        background: rgba(4, 34, 22, 0.56);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        color: rgba(255, 255, 255, 0.94);
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.08em;
        font-variant-numeric: tabular-nums;
        pointer-events: none;
    }

    .kb-stack__card[data-pos="0"] {
        z-index: 5;
        opacity: 1;
        filter: brightness(1);
        transform: translate3d(0, 0, 0) scale(1) rotate(0deg);
        box-shadow: 0 28px 64px -18px rgba(10, 48, 32, 0.34);
    }

    .kb-stack__card[data-pos="1"] {
        z-index: 4;
        opacity: 0.92;
        filter: brightness(0.84);
        transform: translate3d(62px, 16px, 0) scale(0.92) rotate(3.4deg);
        cursor: pointer;
    }

    .kb-stack__card[data-pos="-1"] {
        z-index: 4;
        opacity: 0.92;
        filter: brightness(0.84);
        transform: translate3d(-62px, 16px, 0) scale(0.92) rotate(-3.4deg);
        cursor: pointer;
    }

    .kb-stack__card[data-pos="2"] {
        z-index: 3;
        opacity: 0.65;
        filter: brightness(0.72);
        transform: translate3d(104px, 30px, 0) scale(0.84) rotate(6deg);
        cursor: pointer;
    }

    .kb-stack__card[data-pos="-2"] {
        z-index: 3;
        opacity: 0.65;
        filter: brightness(0.72);
        transform: translate3d(-104px, 30px, 0) scale(0.84) rotate(-6deg);
        cursor: pointer;
    }

    .kb-stack__card[data-pos="hidden"] {
        z-index: 1;
        opacity: 0;
        pointer-events: none;
        transform: translate3d(0, 32px, 0) scale(0.8);
    }

    .kb-stack__controls {
        margin-top: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 18px;
    }

    .kb-stack__btn {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        border: 1px solid rgba(26, 139, 76, 0.25);
        background: #ffffff;
        color: #143a2c;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 6px 18px rgba(20, 58, 44, 0.08);
        transition: background 0.22s ease, color 0.22s ease, transform 0.22s ease, border-color 0.22s ease;
    }

    .kb-stack__btn:hover {
        background: #00875A;
        border-color: #00875A;
        color: #ffffff;
        transform: translateY(-2px);
    }

    .kb-stack__btn svg {
        width: 20px;
        height: 20px;
    }

    .kb-stack__dots {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .kb-stack__dot {
        width: 8px;
        height: 8px;
        padding: 0;
        border: none;
        border-radius: 999px;
        background: rgba(20, 58, 44, 0.22);
        cursor: pointer;
        transition: width 0.3s ease, background 0.3s ease;
    }

    .kb-stack__dot.is-active {
        width: 28px;
        background: #00875A;
    }

    /* ================= RESPONSIVE ================= */
    @media (max-width: 991px) {
        .kb-hero {
            padding: 60px 0 70px;
        }

        .kb-hero__inner {
            flex-direction: column;
            align-items: stretch;
            gap: 40px;
            padding: 0 20px;
        }

        .kb-hero__desc,
        .kb-hero__chips {
            max-width: none;
        }

        .kb-hero__float-pill {
            right: 8px;
        }

        .kb-about__grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .kb-about__pillars {
            flex-direction: column;
            gap: 14px;
        }

        .kb-about__pillars:hover .kb-pillar:not(:hover) {
            flex: 1 1 0;
            opacity: 1;
        }

        .kb-pillar {
            min-height: 0;
            flex-direction: column;
            align-items: flex-start;
            padding: 24px 22px;
        }

        .kb-pillar:hover,
        .kb-pillar:focus-visible,
        .kb-pillar.is-open {
            flex: 1 1 0 !important;
        }

        .kb-pillar__reveal {
            max-width: none;
            width: 100%;
            max-height: 0;
            padding-left: 0 !important;
            margin-left: 0 !important;
            border-left: none !important;
            transform: translateY(8px);
            transition: max-height 0.42s ease, opacity 0.3s ease, transform 0.35s ease, margin-top 0.35s ease;
        }

        .kb-pillar:hover .kb-pillar__reveal,
        .kb-pillar:focus-visible .kb-pillar__reveal,
        .kb-pillar.is-open .kb-pillar__reveal {
            max-width: none;
            max-height: 220px;
            margin-top: 14px;
            padding-top: 14px;
            border-top: 1.5px solid #cde6d8;
            transform: translateY(0);
        }

        .kb-pillar__desc {
            min-width: 0;
            max-width: none;
        }

        .kb-steps {
            grid-template-columns: 1fr;
        }

        .kb-stack {
            height: 360px;
            max-width: 560px;
        }

        .kb-stack__card[data-pos="1"] {
            transform: translate3d(36px, 14px, 0) scale(0.93) rotate(2.6deg);
        }

        .kb-stack__card[data-pos="-1"] {
            transform: translate3d(-36px, 14px, 0) scale(0.93) rotate(-2.6deg);
        }
    }

    @media (max-width: 575px) {
        .kb-about__grid {
            grid-template-columns: 1fr;
        }

        section.kb-stack-overlap {
            border-radius: 24px 24px 0 0;
        }

        .kb-stack {
            height: 290px;
        }

        .kb-stack__caption {
            left: 18px;
            right: 18px;
            bottom: 16px;
            font-size: 16px;
        }

        .kb-stack__card[data-pos="1"] {
            transform: translate3d(20px, 10px, 0) scale(0.94) rotate(2deg);
        }

        .kb-stack__card[data-pos="-1"] {
            transform: translate3d(-20px, 10px, 0) scale(0.94) rotate(-2deg);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .gn-scene,
        .gn-scene *,
        .kb-hero__float-shadow {
            animation: none !important;
        }
    }
</style>
@endsection

@section('pageGeneral')
@php
    $kbSvg = [
        'award'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>',
        'book'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>',
        'gift'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="8" width="18" height="4" rx="1"/><path d="M12 8v13"/><path d="M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7"/><path d="M7.5 8a2.5 2.5 0 0 1 0-5A4.8 8 0 0 1 12 8a4.8 8 0 0 1 4.5-5 2.5 2.5 0 0 1 0 5"/></svg>',
        'hand-heart' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M11 14h2a2 2 0 1 0 0-4h-3c-.6 0-1.1.2-1.4.6L3 16"/><path d="m7 20 1.6-1.4c.3-.4.8-.6 1.4-.6h4c1.1 0 2.1-.4 2.8-1.2l4.6-4.4a2 2 0 0 0-2.75-2.91l-4.2 3.9"/><path d="m2 15 6 6"/><path d="M19.5 8.5c.7-.7 1.5-1.6 1.5-2.7A2.73 2.73 0 0 0 16 4a2.78 2.78 0 0 0-5 1.8c0 1.2.8 2 1.5 2.8L16 12Z"/></svg>',
        'map-pin'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
        'mosque'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3c-2.8 2.2-5 4.6-5 7.5h10C17 7.6 14.8 5.2 12 3Z"/><path d="M12 2v1"/><path d="M5 10.5h14v9.5H5z"/><path d="M10 20v-4a2 2 0 0 1 4 0v4"/><path d="M3 20h18"/></svg>',
        'shield'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>',
        'target'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>',
        'truck'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>',
        'users'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
    ];

    $brandBg = $item['brand_bg'] ?? '#0b4f26';
    $tujuanText = @$dokumentasi->tujuan ?: $item['tujuan'];
    $sasaranText = @$dokumentasi->sasaran ?: $item['sasaran'];
    $ashnafText = @$dokumentasi->ashnaf ?: $item['ashnaf'];

    $heroThemes = [
        ['accent' => '#1a8b4c', 'shadow' => 'rgba(45, 212, 167, 0.26)', 'sparkle' => '#f59e0b', 'font' => "'Handflair', cursive"],
        ['accent' => '#e05a2b', 'shadow' => 'rgba(253, 127, 75, 0.25)', 'sparkle' => '#1a8b4c', 'font' => "'TanFont', serif"],
        ['accent' => '#0d7490', 'shadow' => 'rgba(45, 212, 191, 0.26)', 'sparkle' => '#f59e0b', 'font' => "'Handflair', cursive"],
        ['accent' => '#b45309', 'shadow' => 'rgba(245, 158, 11, 0.28)', 'sparkle' => '#1a8b4c', 'font' => "'TanFont', serif"],
        ['accent' => '#3730a3', 'shadow' => 'rgba(129, 140, 248, 0.25)', 'sparkle' => '#f59e0b', 'font' => "'Handflair', cursive"],
        ['accent' => '#be185d', 'shadow' => 'rgba(244, 114, 182, 0.25)', 'sparkle' => '#f59e0b', 'font' => "'TanFont', serif"],
        ['accent' => '#166534', 'shadow' => 'rgba(74, 222, 128, 0.26)', 'sparkle' => '#e05a2b', 'font' => "'Handflair', cursive"],
    ];
    $heroTheme = $heroThemes[array_rand($heroThemes)];
@endphp

<!-- 1. HERO (STICKY PANEL) -->
<section class="kb-hero kb-stack-panel" data-kb-hero-sticky style="--kb-brand-bg: {{ $brandBg }}; --kb-accent-color: {{ $heroTheme['accent'] }}; --kb-accent-shadow: {{ $heroTheme['shadow'] }}; --kb-sparkle-color: {{ $heroTheme['sparkle'] }}; --kb-brand-font: {{ $heroTheme['font'] }};">
    <div class="kb-hero__inner">
        <div class="kb-hero__content">
            <div class="kb-hero__brand">
                {{ $item['brand'] }}
                <span class="kb-hero__brand-sparkle" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/></svg>
                </span>
            </div>

            <h1 class="kb-hero__title">
                {{ $item['title_main'] }}
                <span class="kb-hero__title-accent">
                    {{ $item['title_accent'] }}
                    <svg class="kb-hero__squiggle" viewBox="0 0 220 14" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M3 9 Q 16 3 29 9 T 55 9 T 81 9 T 107 9 T 133 9 T 159 9 T 185 9 T 211 9"
                              fill="none" stroke="{{ $heroTheme['accent'] }}" stroke-width="5" stroke-linecap="round"/>
                    </svg>
                </span>
            </h1>

            <p class="kb-hero__desc">{{ $item['description'] }}</p>
        </div>

        <div class="kb-hero__visual">
            <div class="kb-hero__showcase">
                @if(($item['hero_scene'] ?? '') === 'guru-ngaji')
                    <div class="gn-scene" aria-label="Ilustrasi animasi guru ngaji mengajar anak membaca Al-Qur'an">
                        <svg class="gn-svg" viewBox="0 0 460 390" fill="none" xmlns="http://www.w3.org/2000/svg" role="img">
                            <defs>
                                <linearGradient id="gnAura" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0%" stop-color="#dcfce7" stop-opacity="0.92"/>
                                    <stop offset="100%" stop-color="#ffedd5" stop-opacity="0.82"/>
                                </linearGradient>
                                <radialGradient id="gnLight" cx="50%" cy="50%" r="50%">
                                    <stop offset="0%" stop-color="#fde047" stop-opacity="0.72"/>
                                    <stop offset="60%" stop-color="#fbbf24" stop-opacity="0.22"/>
                                    <stop offset="100%" stop-color="#fbbf24" stop-opacity="0"/>
                                </radialGradient>
                                <linearGradient id="gnRugTop" x1="0" y1="0" x2="1" y2="0">
                                    <stop offset="0%" stop-color="#0d6e43"/>
                                    <stop offset="50%" stop-color="#15803d"/>
                                    <stop offset="100%" stop-color="#0d6e43"/>
                                </linearGradient>
                                <linearGradient id="gnRugEdge" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#0a4a2e"/>
                                    <stop offset="100%" stop-color="#06301f"/>
                                </linearGradient>
                            </defs>

                            <!-- Aura Organik Lembut (Frameless) -->
                            <path d="M84 260 C46 204 66 106 132 72 C198 38 302 44 362 96 C422 148 424 236 378 292 C332 348 122 316 84 260 Z" fill="url(#gnAura)"/>

                            <!-- Siluet Lengkungan Mihrab / Jendela Masjid Halus -->
                            <path d="M168 318 V156 C168 112 200 84 236 68 C272 84 304 112 304 156 V318 Z" fill="#ffffff" opacity="0.52"/>
                            <path d="M180 318 V162 C180 124 206 100 236 86 C266 100 292 124 292 162 V318 Z" fill="#bbf7d0" opacity="0.34"/>

                            <!-- Lentera Gantung Hangat Berayun Pelan -->
                            <g class="gn-lantern">
                                <line x1="236" y1="18" x2="236" y2="74" stroke="#15803d" stroke-width="2.2"/>
                                <path d="M226 74 H246 L250 86 C250 96 244 104 236 108 C228 104 222 96 222 86 L226 74 Z" fill="#f59e0b"/>
                                <path d="M229 82 H243 L245 89 C245 95 241 100 236 102 C231 100 227 95 227 89 L229 82 Z" fill="#fef08a"/>
                                <circle cx="236" cy="91" r="18" fill="url(#gnLight)"/>
                            </g>

                            <!-- Alas Sajadah / Karpet Mengambang -->
                            <ellipse cx="236" cy="346" rx="184" ry="26" fill="url(#gnRugEdge)"/>
                            <ellipse cx="236" cy="338" rx="186" ry="28" fill="url(#gnRugTop)"/>
                            <ellipse cx="236" cy="338" rx="164" ry="20" stroke="#fbbf24" stroke-width="2" stroke-dasharray="6 6" opacity="0.65"/>

                            <!-- Bayangan Figur di Karpet -->
                            <ellipse cx="146" cy="336" rx="58" ry="11" fill="#052e16" opacity="0.35"/>
                            <ellipse cx="238" cy="339" rx="34" ry="8" fill="#052e16" opacity="0.30"/>
                            <ellipse cx="328" cy="337" rx="46" ry="10" fill="#052e16" opacity="0.35"/>

                            <!-- ================= GURU NGAJI (USTADZ — KIRI) ================= -->
                            <g>
                                <!-- Sarung Duduk Bersila -->
                                <path d="M98 318 C98 296 126 286 154 286 C182 286 204 298 204 320 C204 332 184 338 152 338 C118 338 98 330 98 318 Z" fill="#0b4f26"/>
                                <path d="M114 316 Q152 308 190 318" stroke="#34d399" stroke-width="2.5" opacity="0.45" fill="none"/>

                                <!-- Baju Koko Putih -->
                                <path d="M118 220 C118 204 134 196 154 196 C174 196 188 206 190 224 L196 294 C180 302 126 302 110 294 L118 220 Z" fill="#ffffff"/>
                                <!-- Garis Kerah & Kancing Koko -->
                                <path d="M154 198 V254" stroke="#0f7a3d" stroke-width="2.5" stroke-linecap="round"/>
                                <circle cx="154" cy="216" r="2" fill="#0f7a3d"/>
                                <circle cx="154" cy="230" r="2" fill="#0f7a3d"/>

                                <!-- Sorban / Rida Hijau-Emas di Bahu -->
                                <path d="M126 200 Q138 232 132 276" stroke="#16a34a" stroke-width="11" stroke-linecap="round" fill="none"/>
                                <path d="M126 200 Q138 232 132 276" stroke="#fbbf24" stroke-width="2" stroke-dasharray="4 5" stroke-linecap="round" fill="none"/>

                                <!-- Lengan Kanan + Tongkat Penunjuk Mengaji (Bergerak Halus) -->
                                <g class="gn-ustadz-arm">
                                    <path d="M174 226 Q198 242 206 260" stroke="#ffffff" stroke-width="18" stroke-linecap="round" fill="none"/>
                                    <circle cx="209" cy="262" r="8.5" fill="#f1c27d"/>
                                    <!-- Penunjuk Ngaji Kayu -->
                                    <line x1="210" y1="262" x2="244" y2="274" stroke="#92400e" stroke-width="3.2" stroke-linecap="round"/>
                                </g>

                                <!-- Kepala Ustadz Mengangguk Lembut -->
                                <g class="gn-ustadz-head">
                                    <!-- Leher -->
                                    <rect x="147" y="182" width="16" height="18" rx="7" fill="#e0ac69"/>
                                    <!-- Wajah -->
                                    <circle cx="156" cy="164" r="26" fill="#f1c27d"/>
                                    <!-- Telinga -->
                                    <circle cx="130" cy="165" r="5.5" fill="#e0ac69"/>
                                    <!-- Peci Hitam Rapi -->
                                    <path d="M132 152 C132 136 142 130 156 130 C170 130 180 136 180 152 Z" fill="#1e293b"/>
                                    <rect x="132" y="147" width="48" height="6" rx="2" fill="#0f172a"/>
                                    <!-- Mata Ramah & Senyum -->
                                    <circle class="gn-eye-blink" cx="164" cy="162" r="3" fill="#1e293b"/>
                                    <circle class="gn-eye-blink" cx="175" cy="162" r="2.8" fill="#1e293b"/>
                                    <path d="M161 174 Q169 180 176 174" stroke="#7c2d12" stroke-width="2.2" stroke-linecap="round" fill="none"/>
                                    <!-- Janggut Tipis Rapi -->
                                    <path d="M150 184 Q163 194 176 183" stroke="#334155" stroke-width="3.2" stroke-linecap="round" fill="none" opacity="0.65"/>
                                </g>
                            </g>

                            <!-- ================= MEJA REHAL & AL-QUR'AN TERBUKA (TENGAH) ================= -->
                            <g>
                                <!-- Pendaran Cahaya Hangat dari Mushaf -->
                                <circle class="gn-quran-glow" cx="244" cy="264" r="46" fill="url(#gnLight)"/>

                                <!-- Kaki Silang Rehal Kayu -->
                                <path d="M214 334 L268 286" stroke="#92400e" stroke-width="9" stroke-linecap="round"/>
                                <path d="M274 334 L220 286" stroke="#b45309" stroke-width="9" stroke-linecap="round"/>

                                <!-- Papan Atas Rehal -->
                                <path d="M206 276 L244 294 L282 276" stroke="#78350f" stroke-width="7" stroke-linecap="round" stroke-linejoin="round" fill="none"/>

                                <!-- Mushaf Al-Qur'an Terbuka -->
                                <path d="M212 272 Q228 265 244 282 Q260 265 276 272 L272 288 Q258 281 244 292 Q230 281 216 288 Z" fill="#fffbeb" stroke="#d97706" stroke-width="2"/>
                                <line x1="244" y1="281" x2="244" y2="292" stroke="#d97706" stroke-width="1.8"/>
                                <!-- Garis Ayat Halus -->
                                <path d="M220 276 L236 281 M220 281 L235 285 M268 276 L252 281 M268 281 L253 285" stroke="#94a3b8" stroke-width="1.4" stroke-linecap="round"/>
                            </g>

                            <!-- ================= SANTRI KECIL MENGAJI (KANAN) ================= -->
                            <g class="gn-santri-body">
                                <!-- Sarung Anak Duduk Bersila -->
                                <path d="M286 320 C286 302 308 294 330 294 C354 294 372 304 372 322 C372 332 356 338 330 338 C302 338 286 330 286 320 Z" fill="#1e3a5f"/>

                                <!-- Baju Koko Oranye Hangat -->
                                <path d="M298 242 C298 228 312 222 328 222 C344 222 356 230 358 246 L362 300 C346 306 308 306 294 298 L298 242 Z" fill="#f97316"/>
                                <path d="M318 224 V262" stroke="#ffedd5" stroke-width="2.5" stroke-linecap="round"/>

                                <!-- Tangan Anak Memegang Tepian Rehal -->
                                <path d="M304 248 Q286 262 278 276" stroke="#f97316" stroke-width="14" stroke-linecap="round" fill="none"/>
                                <circle cx="276" cy="278" r="7" fill="#f1c27d"/>

                                <!-- Kepala Santri -->
                                <rect x="319" y="210" width="14" height="14" rx="6" fill="#e0ac69"/>
                                <circle cx="324" cy="194" r="22" fill="#f1c27d"/>
                                <circle cx="346" cy="195" r="4.8" fill="#e0ac69"/>

                                <!-- Peci Putih Anak -->
                                <path d="M303 184 C304 170 312 164 325 164 C338 164 345 170 346 184 Z" fill="#ffffff" stroke="#cbd5e1" stroke-width="1.5"/>

                                <!-- Mata Antusias & Senyum -->
                                <circle class="gn-eye-blink" cx="315" cy="193" r="2.7" fill="#1e293b"/>
                                <circle class="gn-eye-blink" cx="306" cy="193" r="2.5" fill="#1e293b"/>
                                <path d="M307 204 Q312 208 317 204" stroke="#7c2d12" stroke-width="2" stroke-linecap="round" fill="none"/>
                            </g>

                            <!-- Kilau Ilmu Mengalir ke Atas -->
                            <g fill="#f59e0b">
                                <path class="gn-sparkle-1" d="M232 232 l2.5 -7 l2.5 7 l7 2.5 l-7 2.5 l-2.5 7 l-2.5 -7 l-7 -2.5 z"/>
                                <path class="gn-sparkle-2" d="M262 214 l2 -5.5 l2 5.5 l5.5 2 l-5.5 2 l-2 5.5 l-2 -5.5 l-5.5 -2 z" fill="#16a34a"/>
                                <path class="gn-sparkle-3" d="M214 210 l1.8 -5 l1.8 5 l5 1.8 l-5 1.8 l-1.8 5 l-1.8 -5 l-5 -1.8 z"/>
                            </g>
                        </svg>
                    </div>
                    <div class="kb-hero__float-shadow" aria-hidden="true"></div>
                @elseif(($item['hero_scene'] ?? '') === 'sedekah-alquran')
                    <div class="gn-scene" aria-label="Ilustrasi animasi mushaf Al-Qur'an terbuka bercahaya di atas rehal kayu">
                        <svg class="gn-svg" viewBox="0 0 460 390" fill="none" xmlns="http://www.w3.org/2000/svg" role="img">
                            <defs>
                                <linearGradient id="aqAura" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0%" stop-color="#dcfce7" stop-opacity="0.92"/>
                                    <stop offset="100%" stop-color="#fef3c7" stop-opacity="0.82"/>
                                </linearGradient>
                                <linearGradient id="aqBeam" x1="0" y1="1" x2="0" y2="0">
                                    <stop offset="0%" stop-color="#fbbf24" stop-opacity="0.48"/>
                                    <stop offset="65%" stop-color="#fde047" stop-opacity="0.14"/>
                                    <stop offset="100%" stop-color="#fde047" stop-opacity="0"/>
                                </linearGradient>
                                <radialGradient id="aqGlow" cx="50%" cy="50%" r="50%">
                                    <stop offset="0%" stop-color="#fef08a" stop-opacity="0.88"/>
                                    <stop offset="60%" stop-color="#fbbf24" stop-opacity="0.24"/>
                                    <stop offset="100%" stop-color="#fbbf24" stop-opacity="0"/>
                                </radialGradient>
                                <linearGradient id="aqWoodDark" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0%" stop-color="#92400e"/>
                                    <stop offset="100%" stop-color="#652b09"/>
                                </linearGradient>
                                <linearGradient id="aqWoodLight" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0%" stop-color="#c26a21"/>
                                    <stop offset="100%" stop-color="#8b4212"/>
                                </linearGradient>
                                <linearGradient id="aqPageLeft" x1="0" y1="0" x2="1" y2="0">
                                    <stop offset="0%" stop-color="#fffdf4"/>
                                    <stop offset="85%" stop-color="#fef3c7"/>
                                    <stop offset="100%" stop-color="#e5d09b"/>
                                </linearGradient>
                                <linearGradient id="aqPageRight" x1="0" y1="0" x2="1" y2="0">
                                    <stop offset="0%" stop-color="#e5d09b"/>
                                    <stop offset="15%" stop-color="#fef3c7"/>
                                    <stop offset="100%" stop-color="#fffdf4"/>
                                </linearGradient>
                            </defs>

                            <!-- Aura Organik Lembut (Frameless) -->
                            <path d="M86 264 C48 206 68 106 136 72 C204 38 302 48 360 98 C418 148 422 238 374 294 C326 350 124 322 86 264 Z" fill="url(#aqAura)"/>

                            <!-- Ornamen Bintang Islami 8-Sudut (Rub el Hizb) Berputar Sangat Pelan -->
                            <g class="aq-star-spin" opacity="0.20" stroke="#0d7a4e" stroke-width="1.8" fill="none">
                                <rect x="148" y="106" width="164" height="164" rx="8"/>
                                <rect x="148" y="106" width="164" height="164" rx="8" transform="rotate(45 230 188)"/>
                                <circle cx="230" cy="188" r="102" stroke-dasharray="5 7"/>
                            </g>

                            <!-- Bulan Sabit Lembut di Pojok Kiri Atas -->
                            <g class="gn-lantern" style="transform-origin: 92px 66px;">
                                <path d="M94 64 C82 64 74 74 74 86 C74 97 83 106 95 106 C88 102 85 95 85 86 C85 77 90 69 98 65 C96.7 64.3 95.4 64 94 64 Z" fill="#f59e0b"/>
                                <circle cx="104" cy="84" r="3" fill="#f59e0b"/>
                            </g>

                            <!-- Pendaran Cahaya Hangat Memancar ke Atas dari Mushaf -->
                            <path class="aq-beam-pulse" d="M124 202 L152 64 H308 L336 202 Z" fill="url(#aqBeam)"/>
                            <circle class="gn-quran-glow" cx="230" cy="204" r="82" fill="url(#aqGlow)"/>

                            <!-- Bayangan Rehal di Dasar -->
                            <ellipse cx="230" cy="348" rx="132" ry="18" fill="#063d23" opacity="0.22"/>

                            <!-- ================= REHAL KAYU BERUKIR ================= -->
                            <g>
                                <!-- Kaki Silang Kiri-Kanan -->
                                <path d="M138 340 L276 238 L294 252 L162 346 C152 350 142 347 138 340 Z" fill="url(#aqWoodDark)"/>
                                <path d="M322 340 L184 238 L166 252 L298 346 C308 350 318 347 322 340 Z" fill="url(#aqWoodLight)"/>
                                <!-- Engsel / Aksen Emas Tengah Rehal -->
                                <circle cx="230" cy="288" r="8" fill="#fbbf24" opacity="0.85"/>
                                <circle cx="230" cy="288" r="4" fill="#78350f"/>

                                <!-- Papan Penopang Atas Rehal -->
                                <path d="M98 188 L230 250 L362 188 L354 204 L230 264 L106 204 Z" fill="#78350f"/>
                            </g>

                            <!-- ================= MUSHAF AL-QUR'AN TERBUKA ================= -->
                            <g>
                                <!-- Sampul Keras Hijau Zamrud & List Emas -->
                                <path d="M96 176 L230 238 L364 176 L358 192 L230 252 L102 192 Z" fill="#0b4f26" stroke="#eab308" stroke-width="2"/>

                                <!-- Tumpukan Tebal Halaman Kiri & Kanan -->
                                <path d="M104 174 Q166 146 230 220 Q294 146 356 174 L354 186 Q292 160 230 234 Q168 160 106 186 Z" fill="#f3e2b3"/>

                                <!-- Halaman Utama Kiri -->
                                <path d="M108 162 Q168 134 230 212 V226 Q168 150 106 176 Z" fill="url(#aqPageLeft)" stroke="#d97706" stroke-width="1.6"/>
                                <!-- Halaman Utama Kanan -->
                                <path d="M352 162 Q292 134 230 212 V226 Q292 150 354 176 Z" fill="url(#aqPageRight)" stroke="#d97706" stroke-width="1.6"/>

                                <!-- Bingkai Ornamen Tipis di Halaman Kiri -->
                                <path d="M124 166 Q172 146 218 202" stroke="#0d7a4e" stroke-width="1.8" stroke-linecap="round" opacity="0.55"/>
                                <path d="M128 175 Q172 157 215 208" stroke="#92400e" stroke-width="1.6" stroke-linecap="round" opacity="0.45"/>
                                <path d="M132 184 Q173 168 212 214" stroke="#92400e" stroke-width="1.6" stroke-linecap="round" opacity="0.45"/>

                                <!-- Bingkai Ornamen Tipis di Halaman Kanan -->
                                <path d="M336 166 Q288 146 242 202" stroke="#0d7a4e" stroke-width="1.8" stroke-linecap="round" opacity="0.55"/>
                                <path d="M332 175 Q288 157 245 208" stroke="#92400e" stroke-width="1.6" stroke-linecap="round" opacity="0.45"/>
                                <path d="M328 184 Q287 168 248 214" stroke="#92400e" stroke-width="1.6" stroke-linecap="round" opacity="0.45"/>

                                <!-- Lembaran Halaman yang Membalik Halus (Animasi Page Flip) -->
                                <path class="aq-page-flip" d="M230 212 Q286 138 344 162 L342 174 Q286 152 230 224 Z" fill="#fffdf6" stroke="#eab308" stroke-width="1.4"/>

                                <!-- Pita Pembatas Hijau-Emas Bergoyang Lembut -->
                                <g class="aq-ribbon-sway">
                                    <path d="M230 226 L236 276 L230 268 L224 276 Z" fill="#0d7a4e"/>
                                    <path d="M230 226 L230 268" stroke="#fbbf24" stroke-width="1.4"/>
                                </g>
                            </g>

                            <!-- Kilau Cahaya Halus Melayang Naik dari Mushaf -->
                            <g fill="#f59e0b">
                                <path class="gn-sparkle-1" d="M230 144 l3 -8 l3 8 l8 3 l-8 3 l-3 8 l-3 -8 l-8 -3 z"/>
                                <path class="gn-sparkle-2" d="M174 126 l2.2 -6 l2.2 6 l6 2.2 l-6 2.2 l-2.2 6 l-2.2 -6 l-6 -2.2 z" fill="#16a34a"/>
                                <path class="gn-sparkle-3" d="M286 122 l2.2 -6 l2.2 6 l6 2.2 l-6 2.2 l-2.2 6 l-2.2 -6 l-6 -2.2 z"/>
                            </g>
                        </svg>
                    </div>
                    <div class="kb-hero__float-shadow" aria-hidden="true"></div>
                @elseif(($item['hero_scene'] ?? '') === 'bandung-berdzikir')
                    <div class="gn-scene" aria-label="Ilustrasi animasi orang sedang berdzikir dengan tasbih penuh kekhusyukan">
                        <svg class="gn-svg" viewBox="0 0 460 390" fill="none" xmlns="http://www.w3.org/2000/svg" role="img">
                            <defs>
                                <linearGradient id="dzAura" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0%" stop-color="#dcfce7" stop-opacity="0.92"/>
                                    <stop offset="100%" stop-color="#fef3c7" stop-opacity="0.78"/>
                                </linearGradient>
                                <linearGradient id="dzArch" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#0a4a2e"/>
                                    <stop offset="100%" stop-color="#15803d"/>
                                </linearGradient>
                                <radialGradient id="dzHalo" cx="50%" cy="50%" r="50%">
                                    <stop offset="0%" stop-color="#fef08a" stop-opacity="0.75"/>
                                    <stop offset="65%" stop-color="#fbbf24" stop-opacity="0.18"/>
                                    <stop offset="100%" stop-color="#fbbf24" stop-opacity="0"/>
                                </radialGradient>
                                <linearGradient id="dzRugTop" x1="0" y1="0" x2="1" y2="0">
                                    <stop offset="0%" stop-color="#0d6e43"/>
                                    <stop offset="50%" stop-color="#16894b"/>
                                    <stop offset="100%" stop-color="#0d6e43"/>
                                </linearGradient>
                                <linearGradient id="dzRugEdge" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#0a4a2e"/>
                                    <stop offset="100%" stop-color="#052e16"/>
                                </linearGradient>
                            </defs>

                            <!-- Aura Organik Lembut (Frameless) -->
                            <path d="M84 262 C46 204 66 106 134 72 C202 38 302 46 362 96 C422 146 424 236 376 292 C328 348 122 320 84 262 Z" fill="url(#dzAura)"/>

                            <!-- Lengkungan Mihrab Malam Penuh Ketenangan -->
                            <path d="M138 326 V154 C138 106 180 74 230 54 C280 74 322 106 322 154 V326 Z" fill="url(#dzArch)" opacity="0.16"/>
                            <path d="M152 326 V160 C152 118 188 90 230 72 C272 90 308 118 308 160 V326 Z" stroke="#0d7a4e" stroke-width="1.8" stroke-dasharray="5 6" opacity="0.32" fill="none"/>

                            <!-- Gelombang Ketenangan Dzikir di Belakang Figur -->
                            <circle class="dz-ripple-1" cx="230" cy="214" r="76" stroke="#16a34a" stroke-width="2" fill="none"/>
                            <circle class="dz-ripple-2" cx="230" cy="214" r="76" stroke="#f59e0b" stroke-width="1.8" fill="none"/>
                            <circle class="gn-quran-glow" cx="230" cy="206" r="78" fill="url(#dzHalo)"/>

                            <!-- Bulan Sabit & Lentera Malam Muhasabah -->
                            <g class="gn-lantern" style="transform-origin: 230px 24px;">
                                <line x1="230" y1="24" x2="230" y2="74" stroke="#15803d" stroke-width="2"/>
                                <path d="M221 74 H239 L243 85 C243 94 237 101 230 105 C223 101 217 94 217 85 L221 74 Z" fill="#f59e0b"/>
                                <path d="M224 81 H236 L238 87 C238 92 234 96 230 98 C226 96 222 92 222 87 L224 81 Z" fill="#fef08a"/>
                            </g>
                            <path d="M104 72 C92 72 84 82 84 94 C84 105 93 114 105 114 C98 110 95 103 95 94 C95 85 100 77 108 73 C106.7 72.3 105.4 72 104 72 Z" fill="#f59e0b" opacity="0.9"/>

                            <!-- Sajadah Mengambang -->
                            <ellipse cx="230" cy="346" rx="164" ry="24" fill="url(#dzRugEdge)"/>
                            <ellipse cx="230" cy="338" rx="166" ry="26" fill="url(#dzRugTop)"/>
                            <ellipse cx="230" cy="338" rx="142" ry="18" stroke="#fbbf24" stroke-width="1.8" stroke-dasharray="6 6" opacity="0.65"/>

                            <!-- Bayangan Figur di Sajadah -->
                            <ellipse cx="230" cy="336" rx="74" ry="13" fill="#052e16" opacity="0.35"/>

                            <!-- ================= FIGUR JAMAAH BERDZIKIR KHUSYUK ================= -->
                            <g>
                                <!-- Sarung Duduk Bersila -->
                                <path d="M162 320 C162 294 196 284 230 284 C264 284 298 294 298 320 C298 334 270 340 230 340 C190 340 162 334 162 320 Z" fill="#0b4f26"/>
                                <path d="M180 318 Q230 308 280 318" stroke="#34d399" stroke-width="2.5" opacity="0.45" fill="none"/>

                                <!-- Baju Koko Putih Bersih -->
                                <path d="M184 218 C184 198 204 190 230 190 C256 190 276 198 276 218 L282 296 C262 304 198 304 178 296 L184 218 Z" fill="#ffffff"/>
                                <!-- Garis Kerah & Kancing -->
                                <path d="M230 192 V248" stroke="#0f7a3d" stroke-width="2.6" stroke-linecap="round"/>
                                <circle cx="230" cy="210" r="2.2" fill="#0f7a3d"/>
                                <circle cx="230" cy="224" r="2.2" fill="#0f7a3d"/>

                                <!-- Sorban Hijau-Emas di Bahu Kiri -->
                                <path d="M196 196 Q204 236 198 282" stroke="#16a34a" stroke-width="11" stroke-linecap="round" fill="none"/>
                                <path d="M196 196 Q204 236 198 282" stroke="#fbbf24" stroke-width="2" stroke-dasharray="4 5" stroke-linecap="round" fill="none"/>

                                <!-- Tangan Kiri Menengadah Lembut -->
                                <path d="M186 226 Q180 256 208 262" stroke="#ffffff" stroke-width="19" stroke-linecap="round" fill="none"/>
                                <ellipse cx="214" cy="262" rx="11" ry="8" fill="#f1c27d"/>

                                <!-- Tangan Kanan Memegang & Memutar Tasbih (Bergerak Halus) -->
                                <g class="dz-tasbih-hand">
                                    <path d="M274 226 Q280 256 250 260" stroke="#ffffff" stroke-width="19" stroke-linecap="round" fill="none"/>
                                    <ellipse cx="246" cy="260" rx="11" ry="8" fill="#f1c27d"/>

                                    <!-- Untaian Biji Tasbih Bergoyang Pelan -->
                                    <g class="dz-tasbih-loop">
                                        <path d="M242 262 C230 286 238 308 250 308 C262 308 268 286 252 262" stroke="#92400e" stroke-width="1.8" fill="none"/>
                                        <circle cx="238" cy="274" r="3.6" fill="#f59e0b"/>
                                        <circle cx="236" cy="285" r="3.6" fill="#d97706"/>
                                        <circle cx="239" cy="296" r="3.6" fill="#f59e0b"/>
                                        <circle cx="246" cy="305" r="3.8" fill="#0d7a4e"/>
                                        <circle cx="255" cy="304" r="3.6" fill="#f59e0b"/>
                                        <circle cx="261" cy="295" r="3.6" fill="#d97706"/>
                                        <circle cx="262" cy="284" r="3.6" fill="#f59e0b"/>
                                        <circle cx="258" cy="274" r="3.6" fill="#d97706"/>
                                        <!-- Rumbai Tasbih -->
                                        <path d="M250 308 L247 322 M250 308 L250 324 M250 308 L253 322" stroke="#0d7a4e" stroke-width="2" stroke-linecap="round"/>
                                    </g>
                                </g>

                                <!-- Kepala Menunduk Khusyuk -->
                                <g class="dz-head-bow">
                                    <rect x="222" y="178" width="16" height="18" rx="7" fill="#e0ac69"/>
                                    <circle cx="230" cy="160" r="27" fill="#f1c27d"/>
                                    <circle cx="203" cy="162" r="5.5" fill="#e0ac69"/>
                                    <circle cx="257" cy="162" r="5.5" fill="#e0ac69"/>

                                    <!-- Peci Hitam Rapi -->
                                    <path d="M205 148 C205 130 215 124 230 124 C245 124 255 130 255 148 Z" fill="#1e293b"/>
                                    <rect x="205" y="143" width="50" height="6" rx="2" fill="#0f172a"/>

                                    <!-- Mata Terpejam Damai (Khusyuk Berdzikir) -->
                                    <path d="M215 160 Q220 165 225 160" stroke="#1e293b" stroke-width="2.4" stroke-linecap="round" fill="none"/>
                                    <path d="M235 160 Q240 165 245 160" stroke="#1e293b" stroke-width="2.4" stroke-linecap="round" fill="none"/>
                                    <!-- Senyum Teduh -->
                                    <path d="M223 172 Q230 177 237 172" stroke="#7c2d12" stroke-width="2.1" stroke-linecap="round" fill="none"/>
                                </g>
                            </g>

                            <!-- Kilau Doa & Keberkahan Melayang ke Langit -->
                            <g fill="#f59e0b">
                                <path class="gn-sparkle-1" d="M168 154 l2.5 -7 l2.5 7 l7 2.5 l-7 2.5 l-2.5 7 l-2.5 -7 l-7 -2.5 z"/>
                                <path class="gn-sparkle-2" d="M294 146 l2.2 -6 l2.2 6 l6 2.2 l-6 2.2 l-2.2 6 l-2.2 -6 l-6 -2.2 z" fill="#16a34a"/>
                                <path class="gn-sparkle-3" d="M266 106 l1.8 -5 l1.8 5 l5 1.8 l-5 1.8 l-1.8 5 l-1.8 -5 l-5 -1.8 z"/>
                            </g>
                        </svg>
                    </div>
                    <div class="kb-hero__float-shadow" aria-hidden="true"></div>
                @elseif(($item['hero_scene'] ?? '') === 'cinta-bersama')
                    <div class="gn-scene" role="img" aria-label="Ilustrasi animasi Cinta Bersama pemulihan kesehatan masyarakat dhuafa">
                        <svg class="gn-svg" viewBox="0 0 460 390" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <radialGradient id="cbAura" cx="50%" cy="48%" r="48%">
                                    <stop offset="0%" stop-color="#10b981" stop-opacity="0.22"/>
                                    <stop offset="62%" stop-color="#34d399" stop-opacity="0.08"/>
                                    <stop offset="100%" stop-color="#10b981" stop-opacity="0"/>
                                </radialGradient>
                                <linearGradient id="cbShield" x1="150" y1="84" x2="310" y2="288" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#10b981"/>
                                    <stop offset="55%" stop-color="#0d7a4e"/>
                                    <stop offset="100%" stop-color="#065f46"/>
                                </linearGradient>
                                <linearGradient id="cbHeart" x1="186" y1="142" x2="274" y2="236" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#fb923c"/>
                                    <stop offset="100%" stop-color="#ea580c"/>
                                </linearGradient>
                                <linearGradient id="cbIsland" x1="88" y1="316" x2="372" y2="352" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#dcfce7"/>
                                    <stop offset="50%" stop-color="#bbf7d0"/>
                                    <stop offset="100%" stop-color="#dcfce7"/>
                                </linearGradient>
                            </defs>

                            <ellipse cx="230" cy="196" rx="184" ry="154" fill="url(#cbAura)"/>
                            <circle class="dz-ripple-1" cx="230" cy="186" r="102" stroke="#10b981" stroke-width="1.6" stroke-dasharray="6 8" opacity="0.35"/>
                            <circle class="dz-ripple-2" cx="230" cy="186" r="102" stroke="#f59e0b" stroke-width="1.4" stroke-dasharray="4 10" opacity="0.28"/>

                            <!-- Pulau Lembut Melayang -->
                            <ellipse cx="230" cy="336" rx="146" ry="22" fill="url(#cbIsland)"/>
                            <ellipse cx="230" cy="332" rx="116" ry="12" fill="#86efac" opacity="0.45"/>

                            <!-- Perisai Kesehatan Utama -->
                            <g class="ct-float-slow">
                                <path d="M230 78 L314 112 V186 C314 246 276 286 230 304 C184 286 146 246 146 186 V112 Z" fill="url(#cbShield)" stroke="#ffffff" stroke-width="4"/>
                                <path d="M230 92 L300 120 V184 C300 236 268 271 230 288 C192 271 160 236 160 184 V120 Z" fill="#ffffff" opacity="0.1"/>

                                <!-- Hati Berdetak + Palang Medis -->
                                <g class="ct-heart-beat">
                                    <path d="M230 244 C230 244 176 210 176 169 C176 149 191 135 209 135 C220 135 227 141 230 148 C233 141 240 135 251 135 C269 135 284 149 284 169 C284 210 230 244 230 244 Z" fill="url(#cbHeart)"/>
                                    <!-- Palang Medis Putih -->
                                    <rect x="223" y="162" width="14" height="44" rx="4" fill="#ffffff"/>
                                    <rect x="208" y="177" width="44" height="14" rx="4" fill="#ffffff"/>
                                </g>
                            </g>

                            <!-- Kartu Garis Detak Jantung (ECG) Melayang -->
                            <g class="ct-float-delay">
                                <rect x="86" y="218" width="118" height="46" rx="14" fill="#ffffff" stroke="#d1fae5" stroke-width="2"/>
                                <path d="M100 242 H122 L130 227 L140 255 L150 234 L158 242 H190" stroke="#e2e8f0" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                                <path class="ct-ecg-line" d="M100 242 H122 L130 227 L140 255 L150 234 L158 242 H190" stroke="#0d7a4e" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
                            </g>

                            <!-- Kapsul & Stetoskop Mini Melayang di Kanan -->
                            <g class="ct-box-bob">
                                <rect x="290" y="212" width="84" height="58" rx="16" fill="#ffffff" stroke="#fde68a" stroke-width="2"/>
                                <circle cx="316" cy="241" r="14" fill="#ecfdf5" stroke="#10b981" stroke-width="2.5"/>
                                <path d="M316 234 V248 M309 241 H323" stroke="#0d7a4e" stroke-width="2.8" stroke-linecap="round"/>
                                <rect x="338" y="232" width="24" height="7" rx="3.5" fill="#fb923c"/>
                                <rect x="338" y="244" width="18" height="6" rx="3" fill="#cbd5e1"/>
                            </g>

                            <!-- Kilau Kesehatan -->
                            <g fill="#f59e0b">
                                <path class="gn-sparkle-1" d="M132 134 l2.5 -7 l2.5 7 l7 2.5 l-7 2.5 l-2.5 7 l-2.5 -7 l-7 -2.5 z"/>
                                <path class="gn-sparkle-2" d="M338 122 l2.2 -6 l2.2 6 l6 2.2 l-6 2.2 l-2.2 6 l-2.2 -6 l-6 -2.2 z" fill="#10b981"/>
                                <path class="gn-sparkle-3" d="M230 56 l1.8 -5 l1.8 5 l5 1.8 l-5 1.8 l-1.8 5 l-1.8 -5 l-5 -1.8 z"/>
                            </g>
                        </svg>
                    </div>
                    <div class="kb-hero__float-shadow" aria-hidden="true"></div>
                @elseif(($item['hero_scene'] ?? '') === 'cinta-bersatu')
                    <div class="gn-scene" role="img" aria-label="Ilustrasi animasi Cinta Bersatu posko tanggap bencana alam dan pandemi">
                        <svg class="gn-svg" viewBox="0 0 460 390" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <radialGradient id="cbsAura" cx="50%" cy="52%" r="48%">
                                    <stop offset="0%" stop-color="#f59e0b" stop-opacity="0.2"/>
                                    <stop offset="60%" stop-color="#10b981" stop-opacity="0.1"/>
                                    <stop offset="100%" stop-color="#10b981" stop-opacity="0"/>
                                </radialGradient>
                                <linearGradient id="cbsTent" x1="120" y1="138" x2="340" y2="306" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#10b981"/>
                                    <stop offset="100%" stop-color="#065f46"/>
                                </linearGradient>
                                <linearGradient id="cbsBox" x1="176" y1="224" x2="284" y2="310" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#fbbf24"/>
                                    <stop offset="100%" stop-color="#d97706"/>
                                </linearGradient>
                            </defs>

                            <ellipse cx="230" cy="204" rx="186" ry="150" fill="url(#cbsAura)"/>
                            <!-- Gelombang Sinyal Tanggap Darurat -->
                            <circle class="dz-ripple-1" cx="230" cy="128" r="56" stroke="#f59e0b" stroke-width="2" opacity="0.45"/>
                            <circle class="dz-ripple-2" cx="230" cy="128" r="56" stroke="#10b981" stroke-width="1.8" opacity="0.4"/>

                            <!-- Pulau Tanah Posko -->
                            <ellipse cx="230" cy="336" rx="154" ry="22" fill="#dcfce7"/>
                            <ellipse cx="230" cy="332" rx="126" ry="12" fill="#bbf7d0"/>

                            <!-- Tiang & Bendera Posko Berkibar -->
                            <rect x="227" y="88" width="6" height="62" rx="3" fill="#064e3b"/>
                            <path class="ct-flag-wave" d="M233 92 Q256 85 278 96 L274 118 Q254 109 233 116 Z" fill="#ea580c"/>
                            <circle cx="230" cy="86" r="5" fill="#f59e0b"/>

                            <!-- Tenda Posko Tanggap Bencana -->
                            <path d="M230 132 L344 226 L360 326 H100 L116 226 Z" fill="url(#cbsTent)"/>
                            <path d="M230 132 L286 226 L296 326 H164 L174 226 Z" fill="#047857"/>
                            <!-- Aksen Strip Oranye Kemanusiaan -->
                            <path d="M116 226 H344 L348 242 H112 Z" fill="#f59e0b"/>
                            <!-- Pintu Tenda Terbuka -->
                            <path d="M230 198 L272 326 H188 Z" fill="#fef3c7"/>
                            <path d="M230 198 L248 326 H212 Z" fill="#fde68a" opacity="0.7"/>

                            <!-- Emblem Hati Relawan di Atap Tenda -->
                            <circle cx="230" cy="172" r="18" fill="#ffffff"/>
                            <path class="ct-heart-beat" d="M230 182 C230 182 218 174 218 166 C218 162 221 159 225 159 C227.5 159 229.2 160.4 230 162 C230.8 160.4 232.5 159 235 159 C239 159 242 162 242 166 C242 174 230 182 230 182 Z" fill="#ea580c"/>

                            <!-- Kardus Logistik Bantuan Melayang di Depan -->
                            <g class="ct-box-bob">
                                <rect x="116" y="266" width="66" height="58" rx="10" fill="url(#cbsBox)" stroke="#ffffff" stroke-width="2.5"/>
                                <path d="M116 286 H182 M149 266 V286" stroke="#92400e" stroke-width="2.5" opacity="0.45"/>
                                <rect x="137" y="295" width="24" height="16" rx="4" fill="#ffffff"/>
                                <path d="M149 299 V307 M145 303 H153" stroke="#0d7a4e" stroke-width="2.2" stroke-linecap="round"/>
                            </g>

                            <!-- Paket Air Bersih & Medis di Kanan -->
                            <g class="ct-float-delay">
                                <rect x="282" y="272" width="62" height="52" rx="10" fill="#ffffff" stroke="#10b981" stroke-width="2.5"/>
                                <rect x="302" y="262" width="22" height="12" rx="4" fill="#0d7a4e"/>
                                <rect x="309" y="286" width="8" height="24" rx="2.5" fill="#ea580c"/>
                                <rect x="301" y="294" width="24" height="8" rx="2.5" fill="#ea580c"/>
                            </g>

                            <!-- Kilau Harapan -->
                            <g fill="#f59e0b">
                                <path class="gn-sparkle-1" d="M138 148 l2.4 -6.5 l2.4 6.5 l6.5 2.4 l-6.5 2.4 l-2.4 6.5 l-2.4 -6.5 l-6.5 -2.4 z"/>
                                <path class="gn-sparkle-2" d="M326 142 l2.2 -6 l2.2 6 l6 2.2 l-6 2.2 l-2.2 6 l-2.2 -6 l-6 -2.2 z" fill="#10b981"/>
                                <path class="gn-sparkle-3" d="M294 94 l1.8 -5 l1.8 5 l5 1.8 l-5 1.8 l-1.8 5 l-1.8 -5 l-5 -1.8 z"/>
                            </g>
                        </svg>
                    </div>
                    <div class="kb-hero__float-shadow" aria-hidden="true"></div>
                @elseif(($item['hero_scene'] ?? '') === 'cinta-bergerak')
                    <div class="gn-scene" role="img" aria-label="Ilustrasi animasi Cinta Bergerak paket sembako LAZ Graha Dhuafa Indonesia">
                        <svg class="gn-svg" viewBox="0 0 460 390" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <radialGradient id="cbgAura" cx="50%" cy="52%" r="48%">
                                    <stop offset="0%" stop-color="#f59e0b" stop-opacity="0.22"/>
                                    <stop offset="65%" stop-color="#10b981" stop-opacity="0.09"/>
                                    <stop offset="100%" stop-color="#10b981" stop-opacity="0"/>
                                </radialGradient>
                                <linearGradient id="cbgBag" x1="142" y1="166" x2="318" y2="332" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#fffdf7"/>
                                    <stop offset="100%" stop-color="#f3ead8"/>
                                </linearGradient>
                                <linearGradient id="cbgOil" x1="254" y1="108" x2="292" y2="188" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#fde047"/>
                                    <stop offset="100%" stop-color="#eab308"/>
                                </linearGradient>
                            </defs>

                            <ellipse cx="230" cy="206" rx="184" ry="150" fill="url(#cbgAura)"/>
                            <ellipse cx="230" cy="340" rx="142" ry="20" fill="#dcfce7"/>
                            <ellipse cx="230" cy="336" rx="110" ry="11" fill="#bbf7d0"/>

                            <!-- Tas Sembako LAZ GDI Mengayun Lembut -->
                            <g class="ct-bag-sway">
                                <!-- Isi Sembako Menyembul dari Tas -->
                                <!-- Karung Beras -->
                                <rect x="164" y="114" width="66" height="74" rx="14" fill="#ffffff" stroke="#10b981" stroke-width="2.5"/>
                                <path d="M182 138 Q197 126 212 138 Q197 150 182 138 Z" fill="#10b981" opacity="0.22"/>
                                <circle cx="197" cy="138" r="5" fill="#0d7a4e"/>
                                <rect x="179" y="152" width="36" height="6" rx="3" fill="#0d7a4e" opacity="0.35"/>

                                <!-- Botol Minyak Goreng -->
                                <rect x="266" y="98" width="16" height="12" rx="3" fill="#ea580c"/>
                                <rect x="256" y="110" width="36" height="76" rx="12" fill="url(#cbgOil)" stroke="#ca8a04" stroke-width="2"/>
                                <rect x="262" y="132" width="24" height="22" rx="4" fill="#ffffff" opacity="0.85"/>

                                <!-- Roti / Bahan Pangan -->
                                <path d="M220 124 C220 106 254 106 254 124 V178 H220 Z" fill="#fb923c" stroke="#c2410c" stroke-width="2"/>
                                <path d="M228 134 L246 128 M228 148 L246 142" stroke="#fed7aa" stroke-width="2.5" stroke-linecap="round"/>

                                <!-- Tali Tas -->
                                <path d="M188 176 C188 122 272 122 272 176" stroke="#d97706" stroke-width="8" stroke-linecap="round" fill="none"/>

                                <!-- Badan Tas Kanvas Sembako -->
                                <path d="M148 172 H312 L302 326 C301 334 294 340 286 340 H174 C166 340 159 334 158 326 Z" fill="url(#cbgBag)" stroke="#d6cbb5" stroke-width="2.5"/>
                                <path d="M148 172 H312 L310 192 H150 Z" fill="#0d7a4e"/>

                                <!-- Logo Rumah GDI di Tengah Tas -->
                                <path d="M230 220 L256 240 H204 Z" fill="#ea580c"/>
                                <rect x="212" y="240" width="36" height="28" rx="4" fill="#0d7a4e"/>
                                <rect x="225" y="249" width="10" height="19" rx="3" fill="#fffdf7"/>
                                <text x="230" y="294" text-anchor="middle" font-family="Plus Jakarta Sans, sans-serif" font-size="16" font-weight="800" fill="#065f46" letter-spacing="1">LAZ GDI</text>
                                <rect x="194" y="304" width="72" height="6" rx="3" fill="#f59e0b" opacity="0.7"/>
                            </g>

                            <!-- Hati Kepedulian Melayang di Atas -->
                            <g class="ct-heart-beat">
                                <circle cx="340" cy="148" r="24" fill="#ffffff" stroke="#fed7aa" stroke-width="2"/>
                                <path d="M340 160 C340 160 326 151 326 142 C326 137 330 133 334.5 133 C337.2 133 339.1 134.6 340 136.5 C340.9 134.6 342.8 133 345.5 133 C350 133 354 137 354 142 C354 151 340 160 340 160 Z" fill="#ea580c"/>
                            </g>

                            <!-- Kilau Berbagi -->
                            <g fill="#f59e0b">
                                <path class="gn-sparkle-1" d="M126 142 l2.5 -7 l2.5 7 l7 2.5 l-7 2.5 l-2.5 7 l-2.5 -7 l-7 -2.5 z"/>
                                <path class="gn-sparkle-2" d="M354 224 l2.2 -6 l2.2 6 l6 2.2 l-6 2.2 l-2.2 6 l-2.2 -6 l-6 -2.2 z" fill="#10b981"/>
                                <path class="gn-sparkle-3" d="M228 74 l1.8 -5 l1.8 5 l5 1.8 l-5 1.8 l-1.8 5 l-1.8 -5 l-5 -1.8 z"/>
                            </g>
                        </svg>
                    </div>
                    <div class="kb-hero__float-shadow" aria-hidden="true"></div>
                @elseif(($item['hero_scene'] ?? '') === 'insan-kreatif')
                    <div class="gn-scene" role="img" aria-label="Ilustrasi animasi Insan Kreatif gerobak usaha UMKM dan pemberdayaan ekonomi dhuafa">
                        <svg class="gn-svg" viewBox="0 0 460 390" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <radialGradient id="ikAura" cx="50%" cy="52%" r="48%">
                                    <stop offset="0%" stop-color="#10b981" stop-opacity="0.2"/>
                                    <stop offset="65%" stop-color="#fbbf24" stop-opacity="0.1"/>
                                    <stop offset="100%" stop-color="#10b981" stop-opacity="0"/>
                                </radialGradient>
                                <linearGradient id="ikBody" x1="128" y1="226" x2="332" y2="302" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#10b981"/>
                                    <stop offset="100%" stop-color="#065f46"/>
                                </linearGradient>
                                <linearGradient id="ikGlass" x1="142" y1="154" x2="318" y2="226" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#fefce8"/>
                                    <stop offset="100%" stop-color="#ecfdf5"/>
                                </linearGradient>
                            </defs>

                            <ellipse cx="230" cy="204" rx="186" ry="150" fill="url(#ikAura)"/>
                            <ellipse cx="230" cy="342" rx="154" ry="20" fill="#dcfce7"/>
                            <ellipse cx="230" cy="338" rx="124" ry="10" fill="#bbf7d0"/>

                            <!-- Gerobak Usaha UMKM Bergoyang Dinamis -->
                            <g class="ct-cart-rock">
                                <!-- Gagang Dorong Gerobak -->
                                <path d="M98 206 H128 V238" stroke="#065f46" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="96" cy="206" r="5" fill="#ea580c"/>

                                <!-- Tiang Penyangga Kanopi -->
                                <rect x="136" y="140" width="8" height="92" fill="#065f46"/>
                                <rect x="316" y="140" width="8" height="92" fill="#065f46"/>

                                <!-- Etalase Kaca Produk UMKM -->
                                <rect x="144" y="156" width="172" height="72" rx="6" fill="url(#ikGlass)" stroke="#0d7a4e" stroke-width="3"/>
                                <line x1="144" y1="194" x2="316" y2="194" stroke="#10b981" stroke-width="2" opacity="0.5"/>
                                <!-- Produk Makanan/Jajanan di Etalase -->
                                <rect x="160" y="172" width="28" height="20" rx="5" fill="#fbbf24"/>
                                <rect x="196" y="168" width="32" height="24" rx="5" fill="#fb923c"/>
                                <rect x="236" y="174" width="26" height="18" rx="5" fill="#34d399"/>
                                <rect x="270" y="170" width="30" height="22" rx="5" fill="#f59e0b"/>
                                <rect x="164" y="202" width="42" height="18" rx="5" fill="#fde68a"/>
                                <rect x="216" y="200" width="36" height="20" rx="5" fill="#fed7aa"/>
                                <rect x="262" y="202" width="38" height="18" rx="5" fill="#a7f3d0"/>

                                <!-- Kanopi Bergaris Hijau-Kuning (Khas Gerobak GDI) -->
                                <path d="M118 144 L134 106 H326 L342 144 Z" fill="#0d7a4e"/>
                                <path d="M158 106 H190 L182 144 H148 Z" fill="#fbbf24"/>
                                <path d="M222 106 H254 L254 144 H222 Z" fill="#fbbf24"/>
                                <path d="M286 106 H318 L328 144 H296 Z" fill="#fbbf24"/>
                                <!-- Rumbai Bawah Kanopi -->
                                <path d="M118 144 Q134 156 150 144 Q166 156 182 144 Q198 156 214 144 Q230 156 246 144 Q262 156 278 144 Q294 156 310 144 Q326 156 342 144" fill="#065f46"/>

                                <!-- Badan Bawah Gerobak -->
                                <rect x="128" y="226" width="204" height="76" rx="12" fill="url(#ikBody)" stroke="#ffffff" stroke-width="3"/>
                                <rect x="148" y="242" width="164" height="44" rx="8" fill="#ffffff" opacity="0.95"/>
                                <text x="230" y="264" text-anchor="middle" font-family="Plus Jakarta Sans, sans-serif" font-size="13.5" font-weight="800" fill="#065f46" letter-spacing="0.8">UMKM INSAN KREATIF</text>
                                <rect x="176" y="272" width="108" height="6" rx="3" fill="#f59e0b"/>

                                <!-- Roda Gerobak Berputar Halus -->
                                <g class="ct-wheel-spin">
                                    <circle cx="176" cy="316" r="24" fill="#1e293b" stroke="#f8fafc" stroke-width="3"/>
                                    <circle cx="176" cy="316" r="14" fill="#f8fafc"/>
                                    <path d="M176 302 V330 M162 316 H190" stroke="#0d7a4e" stroke-width="2.5"/>
                                    <circle cx="176" cy="316" r="5" fill="#f59e0b"/>
                                </g>
                                <g class="ct-wheel-spin">
                                    <circle cx="288" cy="316" r="24" fill="#1e293b" stroke="#f8fafc" stroke-width="3"/>
                                    <circle cx="288" cy="316" r="14" fill="#f8fafc"/>
                                    <path d="M288 302 V330 M274 316 H302" stroke="#0d7a4e" stroke-width="2.5"/>
                                    <circle cx="288" cy="316" r="5" fill="#f59e0b"/>
                                </g>
                            </g>

                            <!-- Koin Kemandirian & Ide Kreatif Naik ke Atas -->
                            <g class="ct-coin-rise-1">
                                <circle cx="348" cy="116" r="15" fill="#fbbf24" stroke="#ffffff" stroke-width="2.5"/>
                                <path d="M348 109 V123 M343 114 L348 109 L353 114" stroke="#78350f" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                            </g>
                            <g class="ct-coin-rise-2">
                                <circle cx="116" cy="126" r="13" fill="#10b981" stroke="#ffffff" stroke-width="2.5"/>
                                <path d="M111 128 L115 124 L118 127 L122 121" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                            </g>

                            <!-- Kilau Pemberdayaan -->
                            <g fill="#f59e0b">
                                <path class="gn-sparkle-1" d="M230 62 l2.6 -7.2 l2.6 7.2 l7.2 2.6 l-7.2 2.6 l-2.6 7.2 l-2.6 -7.2 l-7.2 -2.6 z"/>
                                <path class="gn-sparkle-2" d="M366 184 l2.2 -6 l2.2 6 l6 2.2 l-6 2.2 l-2.2 6 l-2.2 -6 l-6 -2.2 z" fill="#10b981"/>
                                <path class="gn-sparkle-3" d="M98 166 l1.8 -5 l1.8 5 l5 1.8 l-5 1.8 l-1.8 5 l-1.8 -5 l-5 -1.8 z"/>
                            </g>
                        </svg>
                    </div>
                    <div class="kb-hero__float-shadow" aria-hidden="true"></div>
                @elseif(($item['hero_scene'] ?? '') === 'senyum-bahagia')
                    <div class="gn-scene" role="img" aria-label="Ilustrasi animasi Senyum Bahagia bantuan pendidikan kesehatan dan kesejahteraan yatim dhuafa">
                        <svg class="gn-svg" viewBox="0 0 460 390" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <radialGradient id="sbAura" cx="50%" cy="48%" r="48%">
                                    <stop offset="0%" stop-color="#fbbf24" stop-opacity="0.26"/>
                                    <stop offset="62%" stop-color="#10b981" stop-opacity="0.09"/>
                                    <stop offset="100%" stop-color="#10b981" stop-opacity="0"/>
                                </radialGradient>
                                <linearGradient id="sbBag" x1="156" y1="156" x2="304" y2="322" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#10b981"/>
                                    <stop offset="100%" stop-color="#065f46"/>
                                </linearGradient>
                                <linearGradient id="sbSun" x1="186" y1="70" x2="274" y2="158" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#fde047"/>
                                    <stop offset="100%" stop-color="#f97316"/>
                                </linearGradient>
                            </defs>

                            <ellipse cx="230" cy="198" rx="186" ry="152" fill="url(#sbAura)"/>
                            <ellipse cx="230" cy="340" rx="146" ry="20" fill="#dcfce7"/>
                            <ellipse cx="230" cy="336" rx="116" ry="10" fill="#bbf7d0"/>

                            <!-- Matahari Senyum Ceria di Atas -->
                            <g class="ct-float-slow">
                                <circle cx="230" cy="116" r="42" fill="url(#sbSun)" stroke="#ffffff" stroke-width="3.5"/>
                                <circle cx="216" cy="110" r="3.6" fill="#7c2d12"/>
                                <circle cx="244" cy="110" r="3.6" fill="#7c2d12"/>
                                <path d="M214 124 Q230 138 246 124" stroke="#7c2d12" stroke-width="3.2" stroke-linecap="round" fill="none"/>
                                <circle cx="206" cy="119" r="4.5" fill="#fb7185" opacity="0.5"/>
                                <circle cx="254" cy="119" r="4.5" fill="#fb7185" opacity="0.5"/>
                            </g>

                            <!-- Tas Sekolah Yatim & Perlengkapan Belajar -->
                            <g class="ct-bag-sway">
                                <!-- Gagang Tas -->
                                <path d="M206 178 C206 154 254 154 254 178" stroke="#065f46" stroke-width="7" stroke-linecap="round" fill="none"/>
                                <!-- Badan Ransel -->
                                <rect x="162" y="176" width="136" height="148" rx="34" fill="url(#sbBag)" stroke="#ffffff" stroke-width="3.5"/>
                                <!-- Tutup Atas Ransel -->
                                <path d="M166 206 C166 178 294 178 294 206 V232 C294 244 282 252 270 252 H190 C178 252 166 244 166 232 Z" fill="#0d9488" opacity="0.35"/>
                                <!-- Kantong Depan Kuning Hangat -->
                                <rect x="184" y="248" width="92" height="58" rx="16" fill="#fef3c7" stroke="#f59e0b" stroke-width="2.5"/>
                                <path d="M196 266 H264" stroke="#f59e0b" stroke-width="3" stroke-linecap="round"/>
                                <!-- Emblem Hati di Tengah -->
                                <path class="ct-heart-beat" d="M230 296 C230 296 216 287 216 279 C216 274 220 271 224.5 271 C227 271 229 272.5 230 274.5 C231 272.5 233 271 235.5 271 C240 271 244 274 244 279 C244 287 230 296 230 296 Z" fill="#ea580c"/>
                            </g>

                            <!-- Buku & Pensil Pendidikan di Kiri -->
                            <g class="ct-float-delay">
                                <rect x="86" y="218" width="66" height="52" rx="12" fill="#ffffff" stroke="#10b981" stroke-width="2.5"/>
                                <path d="M100 234 H138 M100 246 H132 M100 258 H124" stroke="#0d7a4e" stroke-width="3" stroke-linecap="round"/>
                                <circle cx="144" cy="224" r="9" fill="#fbbf24"/>
                            </g>

                            <!-- Paket Bingkisan Kesejahteraan di Kanan -->
                            <g class="ct-box-bob">
                                <rect x="310" y="220" width="66" height="58" rx="14" fill="#fb923c" stroke="#ffffff" stroke-width="2.5"/>
                                <rect x="338" y="220" width="10" height="58" fill="#fef3c7"/>
                                <rect x="310" y="244" width="66" height="10" fill="#fef3c7"/>
                                <path d="M343 220 C334 206 322 214 333 220 M343 220 C352 206 364 214 353 220" stroke="#fef3c7" stroke-width="3.5" stroke-linecap="round"/>
                            </g>

                            <!-- Kilau Kebahagiaan -->
                            <g fill="#f59e0b">
                                <path class="gn-sparkle-1" d="M134 134 l2.5 -7 l2.5 7 l7 2.5 l-7 2.5 l-2.5 7 l-2.5 -7 l-7 -2.5 z"/>
                                <path class="gn-sparkle-2" d="M332 132 l2.2 -6 l2.2 6 l6 2.2 l-6 2.2 l-2.2 6 l-2.2 -6 l-6 -2.2 z" fill="#10b981"/>
                                <path class="gn-sparkle-3" d="M292 78 l1.8 -5 l1.8 5 l5 1.8 l-5 1.8 l-1.8 5 l-1.8 -5 l-5 -1.8 z"/>
                            </g>
                        </svg>
                    </div>
                    <div class="kb-hero__float-shadow" aria-hidden="true"></div>
                @elseif(($item['hero_scene'] ?? '') === 'senyum-taqwa')
                    <div class="gn-scene" role="img" aria-label="Ilustrasi animasi Senyum Taqwa dukungan pendidikan dan kesejahteraan adik-adik tahfidz">
                        <svg class="gn-svg" viewBox="0 0 460 390" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <radialGradient id="stAura" cx="50%" cy="48%" r="48%">
                                    <stop offset="0%" stop-color="#10b981" stop-opacity="0.24"/>
                                    <stop offset="65%" stop-color="#fbbf24" stop-opacity="0.1"/>
                                    <stop offset="100%" stop-color="#10b981" stop-opacity="0"/>
                                </radialGradient>
                                <linearGradient id="stCrown" x1="184" y1="82" x2="276" y2="146" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#fde047"/>
                                    <stop offset="100%" stop-color="#d97706"/>
                                </linearGradient>
                                <linearGradient id="stRehal" x1="146" y1="248" x2="314" y2="332" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#b45309"/>
                                    <stop offset="100%" stop-color="#78350f"/>
                                </linearGradient>
                            </defs>

                            <ellipse cx="230" cy="200" rx="186" ry="152" fill="url(#stAura)"/>
                            <circle class="dz-ripple-1" cx="230" cy="186" r="96" stroke="#10b981" stroke-width="1.5" stroke-dasharray="5 8" opacity="0.35"/>
                            <ellipse cx="230" cy="340" rx="146" ry="20" fill="#dcfce7"/>
                            <ellipse cx="230" cy="336" rx="116" ry="10" fill="#bbf7d0"/>

                            <!-- Mahkota Cahaya Penghafal Al-Qur'an Melayang di Atas -->
                            <g class="ct-float-slow">
                                <path d="M186 138 L178 98 L208 116 L230 84 L252 116 L282 98 L274 138 Z" fill="url(#stCrown)" stroke="#ffffff" stroke-width="3" stroke-linejoin="round"/>
                                <rect x="186" y="138" width="88" height="12" rx="6" fill="#f59e0b" stroke="#ffffff" stroke-width="2"/>
                                <circle cx="230" cy="84" r="6" fill="#fef08a"/>
                                <circle cx="178" cy="98" r="5" fill="#fef08a"/>
                                <circle cx="282" cy="98" r="5" fill="#fef08a"/>
                            </g>

                            <!-- Rehal Kayu & Mushaf Al-Qur'an Terbuka -->
                            <g class="ct-box-bob">
                                <!-- Kaki Rehal -->
                                <path d="M158 326 L230 256 L302 326 H276 L230 282 L184 326 Z" fill="url(#stRehal)"/>
                                <path d="M138 242 L230 284 L322 242 L310 258 L230 296 L150 258 Z" fill="#92400e"/>

                                <!-- Sampul Hijau Zamrud Mushaf -->
                                <path d="M126 232 L230 272 L334 232 L326 244 L230 282 L134 244 Z" fill="#065f46"/>
                                <!-- Halaman Kiri & Kanan Mushaf -->
                                <path d="M136 184 C172 174 206 182 230 202 V270 C206 254 172 246 136 234 Z" fill="#fffdf7" stroke="#d1fae5" stroke-width="2"/>
                                <path d="M324 184 C288 174 254 182 230 202 V270 C254 254 288 246 324 234 Z" fill="#fffdf7" stroke="#d1fae5" stroke-width="2"/>
                                <!-- Baris Ayat Emas -->
                                <path d="M154 202 Q182 198 214 210 M154 216 Q182 212 214 224 M154 230 Q182 226 214 238" stroke="#0d7a4e" stroke-width="2.4" stroke-linecap="round" opacity="0.6"/>
                                <path d="M306 202 Q278 198 246 210 M306 216 Q278 212 246 224 M306 230 Q278 226 246 238" stroke="#0d7a4e" stroke-width="2.4" stroke-linecap="round" opacity="0.6"/>
                                <!-- Pita Pembatas -->
                                <path class="aq-ribbon-sway" d="M230 264 L224 306 L230 299 L236 306 Z" fill="#ea580c"/>
                            </g>

                            <!-- Kilau Hafalan Qur'an -->
                            <g fill="#f59e0b">
                                <path class="gn-sparkle-1" d="M128 148 l2.5 -7 l2.5 7 l7 2.5 l-7 2.5 l-2.5 7 l-2.5 -7 l-7 -2.5 z"/>
                                <path class="gn-sparkle-2" d="M332 142 l2.2 -6 l2.2 6 l6 2.2 l-6 2.2 l-2.2 6 l-2.2 -6 l-6 -2.2 z" fill="#10b981"/>
                                <path class="gn-sparkle-3" d="M230 52 l2 -5.5 l2 5.5 l5.5 2 l-5.5 2 l-2 5.5 l-2 -5.5 l-5.5 -2 z"/>
                            </g>
                        </svg>
                    </div>
                    <div class="kb-hero__float-shadow" aria-hidden="true"></div>
                @elseif(($item['hero_scene'] ?? '') === 'jumat-berbagi')
                    <div class="gn-scene" role="img" aria-label="Ilustrasi animasi Jumat Berbagi makanan bingkisan storytelling dan ATK untuk anak yatim dan tahfidz">
                        <svg class="gn-svg" viewBox="0 0 460 390" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <radialGradient id="jbAura" cx="50%" cy="50%" r="48%">
                                    <stop offset="0%" stop-color="#f97316" stop-opacity="0.22"/>
                                    <stop offset="65%" stop-color="#10b981" stop-opacity="0.1"/>
                                    <stop offset="100%" stop-color="#10b981" stop-opacity="0"/>
                                </radialGradient>
                                <linearGradient id="jbParcel" x1="150" y1="186" x2="310" y2="322" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#10b981"/>
                                    <stop offset="100%" stop-color="#065f46"/>
                                </linearGradient>
                                <linearGradient id="jbMeal" x1="112" y1="126" x2="218" y2="188" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#fbbf24"/>
                                    <stop offset="100%" stop-color="#ea580c"/>
                                </linearGradient>
                            </defs>

                            <ellipse cx="230" cy="202" rx="186" ry="152" fill="url(#jbAura)"/>
                            <ellipse cx="230" cy="340" rx="148" ry="20" fill="#dcfce7"/>
                            <ellipse cx="230" cy="336" rx="118" ry="10" fill="#bbf7d0"/>

                            <!-- Kotak Bingkisan Jumat Berbagi Utama -->
                            <g class="ct-box-bob">
                                <!-- Tutup Kotak -->
                                <rect x="148" y="180" width="164" height="32" rx="10" fill="#0d9488" stroke="#ffffff" stroke-width="3"/>
                                <!-- Badan Kotak -->
                                <rect x="158" y="210" width="144" height="114" rx="16" fill="url(#jbParcel)" stroke="#ffffff" stroke-width="3"/>
                                <!-- Pita Emas -->
                                <rect x="218" y="180" width="24" height="144" fill="#fbbf24"/>
                                <rect x="158" y="256" width="144" height="18" fill="#fbbf24" opacity="0.9"/>
                                <!-- Simpul Pita di Atas -->
                                <path d="M230 180 C212 152 186 164 206 180 M230 180 C248 152 274 164 254 180" fill="#fb923c" stroke="#ffffff" stroke-width="2.5"/>
                                <!-- Label Hati Jumat Berbagi -->
                                <circle cx="230" cy="265" r="19" fill="#ffffff"/>
                                <path class="ct-heart-beat" d="M230 274 C230 274 219 267 219 260 C219 256 222 253 225.5 253 C227.6 253 229.2 254.4 230 256 C230.8 254.4 232.4 253 234.5 253 C238 253 241 256 241 260 C241 267 230 274 230 274 Z" fill="#ea580c"/>
                            </g>

                            <!-- Kotak Makanan Siap Santap Melayang di Kiri Atas -->
                            <g class="ct-float-slow">
                                <rect x="92" y="114" width="94" height="58" rx="16" fill="url(#jbMeal)" stroke="#ffffff" stroke-width="3"/>
                                <path d="M108 142 H170" stroke="#ffffff" stroke-width="3" stroke-linecap="round"/>
                                <path d="M122 104 Q126 94 122 86 M140 104 Q144 94 140 86 M158 104 Q162 94 158 86" stroke="#f59e0b" stroke-width="2.8" stroke-linecap="round" opacity="0.75"/>
                            </g>

                            <!-- Buku Cerita (Storytelling) & Pensil ATK di Kanan Atas -->
                            <g class="ct-float-delay">
                                <rect x="278" y="106" width="90" height="66" rx="14" fill="#ffffff" stroke="#10b981" stroke-width="2.8"/>
                                <line x1="323" y1="108" x2="323" y2="170" stroke="#10b981" stroke-width="2"/>
                                <path d="M292 126 H314 M292 138 H314 M292 150 H310" stroke="#0d7a4e" stroke-width="2.5" stroke-linecap="round"/>
                                <path d="M332 126 H354 M332 138 H354 M332 150 H348" stroke="#f59e0b" stroke-width="2.5" stroke-linecap="round"/>
                                <!-- Pensil ATK -->
                                <path d="M356 88 L376 108 L368 116 L348 96 Z" fill="#fbbf24" stroke="#ffffff" stroke-width="2"/>
                            </g>

                            <!-- Kilau Berkah Jumat -->
                            <g fill="#f59e0b">
                                <path class="gn-sparkle-1" d="M230 66 l2.6 -7.2 l2.6 7.2 l7.2 2.6 l-7.2 2.6 l-2.6 7.2 l-2.6 -7.2 l-7.2 -2.6 z"/>
                                <path class="gn-sparkle-2" d="M108 232 l2.2 -6 l2.2 6 l6 2.2 l-6 2.2 l-2.2 6 l-2.2 -6 l-6 -2.2 z" fill="#10b981"/>
                                <path class="gn-sparkle-3" d="M352 224 l1.8 -5 l1.8 5 l5 1.8 l-5 1.8 l-1.8 5 l-1.8 -5 l-5 -1.8 z"/>
                            </g>
                        </svg>
                    </div>
                    <div class="kb-hero__float-shadow" aria-hidden="true"></div>
                @else
                    <div class="kb-hero__photo-card">
                        <img src="{{ $item['hero_photo'] }}" alt="{{ $item['brand'] }}"/>
                        <div class="kb-hero__photo-label">{{ $item['hero_caption'] }}</div>
                    </div>
                    <div class="kb-hero__float-shadow" aria-hidden="true"></div>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- 2. TENTANG PROGRAM (NAIK MENIMPA HERO) -->
<section class="kb-about kb-stack-overlap" data-kb-about-overlap>
    <div class="kb-about__inner">
        <span class="kb-about__tagline">Tentang Program</span>
        <h2 class="kb-about__title">{{ $item['about_title'] }}</h2>
        <p class="kb-about__desc">{!! $item['about_desc'] !!}</p>

        @php
            $kbPillars = [
                ['num' => '01', 'icon' => 'target',     'title' => 'Tujuan',  'desc' => $tujuanText],
                ['num' => '02', 'icon' => 'users',      'title' => 'Sasaran', 'desc' => $sasaranText],
                ['num' => '03', 'icon' => 'hand-heart', 'title' => 'Asnaf',   'desc' => $ashnafText],
            ];
        @endphp
        <div class="kb-about__pillars" id="kbPillars">
            @foreach($kbPillars as $kbp)
                <div class="kb-pillar" tabindex="0" role="button" aria-expanded="false">
                    <span class="kb-pillar__icon" aria-hidden="true">{!! $kbSvg[$kbp['icon']] !!}</span>
                    <div class="kb-pillar__lead">
                        <span class="kb-pillar__num">{{ $kbp['num'] }}</span>
                        <h3 class="kb-pillar__title">{{ $kbp['title'] }}</h3>
                        <span class="kb-pillar__hint" aria-hidden="true">
                            Selengkapnya
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                            </svg>
                        </span>
                    </div>
                    <div class="kb-pillar__reveal">
                        <p class="kb-pillar__desc">{!! nl2br(e($kbp['desc'])) !!}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@include('website.partials.subprogram-timeline', ['timelineTitle' => $item['brand'] ?? 'Program'])

<!-- 3. TAHAPAN / RANGKAIAN KEGIATAN -->
<section class="kb-section" id="tahapan" style="--kb-brand-bg: {{ $brandBg }};">
    <div class="kb-section__head">
        <h2 class="kb-section__title">{{ $item['steps_title'] }}</h2>
    </div>

    <div class="kb-steps">
        @foreach($item['steps'] as $sIdx => $step)
            <div class="kb-step-card">
                <span class="kb-step-card__icon" aria-hidden="true">{!! $kbSvg[$step['icon']] ?? $kbSvg['shield'] !!}</span>
                <div class="kb-step-card__head">
                    <span class="kb-step-card__num">{{ str_pad($sIdx + 1, 2, '0', STR_PAD_LEFT) }}</span>
                </div>
                <h3 class="kb-step-card__title">{{ $step['title'] }}</h3>
                <p class="kb-step-card__desc">{{ $step['desc'] }}</p>
            </div>
        @endforeach
    </div>
</section>

<!-- 4. GALERI STACK CARD CAROUSEL (1 TEKS PER FOTO) -->
@if(!empty($galeri))
<section class="kb-section kb-section--alt kb-gallery-section" id="galeri">
    <div class="kb-section__head">
        <h2 class="kb-section__title">{{ $item['gallery_title'] }}</h2>
    </div>

    <div class="kb-stack-wrap" id="kbStackCarousel">
        <div class="kb-stack" data-kb-stack>
            @foreach($galeri as $gIdx => $g)
                @php
                    $singleText = !empty($g['judul']) ? $g['judul'] : ($g['caption'] ?? '');
                @endphp
                <div class="kb-stack__card" data-stack-index="{{ $gIdx }}" data-pos="hidden">
                    <img src="{{ $g['src'] }}" alt="{{ $singleText ?: $item['brand'] }}" draggable="false"/>
                    <span class="kb-stack__counter">{{ str_pad($gIdx + 1, 2, '0', STR_PAD_LEFT) }} / {{ str_pad(count($galeri), 2, '0', STR_PAD_LEFT) }}</span>
                    @if($singleText !== '')
                        <p class="kb-stack__caption">{{ $singleText }}</p>
                    @endif
                </div>
            @endforeach
        </div>

        @if(count($galeri) > 1)
        <div class="kb-stack__controls">
            <button type="button" class="kb-stack__btn" data-stack-prev aria-label="Foto sebelumnya">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="15 18 9 12 15 6"/>
                </svg>
            </button>

            <div class="kb-stack__dots" role="tablist" aria-label="Navigasi galeri">
                @foreach($galeri as $gIdx => $g)
                    <button type="button"
                            class="kb-stack__dot {{ $gIdx === 0 ? 'is-active' : '' }}"
                            data-stack-dot="{{ $gIdx }}"
                            aria-label="Foto {{ $gIdx + 1 }}"></button>
                @endforeach
            </div>

            <button type="button" class="kb-stack__btn" data-stack-next aria-label="Foto berikutnya">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="9 18 15 12 9 6"/>
                </svg>
            </button>
        </div>
        @endif
    </div>
</section>
@endif

@include('website.partials.subprogram-gallery-compare', ['galeri' => $galeri ?? [], 'galleryTitle' => $item['brand'] ?? 'Program'])
@include('website.partials.subprogram-testimoni', ['testimoni' => $testimoni ?? null])
@include('website.partials.subprogram-faq', ['faq' => $faq ?? [], 'faqTitle' => $item['brand'] ?? 'Program'])
@include('website.partials.program-cta', ['ctaTitle' => $item['brand'] ?? 'Program'])

@endsection

@push('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script>
(function () {
    /* 1. Sticky Stacking Hero -> Tentang Program (scrub 2.2s) */
    var hero = document.querySelector('[data-kb-hero-sticky]');
    var heroInner = hero ? hero.querySelector('.kb-hero__inner') : null;
    var about = document.querySelector('[data-kb-about-overlap]');
    var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (hero && about) {
        function recalcTop() {
            var vh = window.innerHeight || document.documentElement.clientHeight;
            var h = hero.offsetHeight;
            hero.style.setProperty('--sticky-top', (h > vh ? (vh - h) : 0) + 'px');
        }
        recalcTop();
        window.addEventListener('resize', recalcTop, { passive: true });
        window.addEventListener('load', recalcTop);

        if (!prefersReduced && window.gsap && window.ScrollTrigger) {
            gsap.registerPlugin(ScrollTrigger);
            if (heroInner) {
                gsap.to(heroInner, {
                    scale: 0.93, y: -36, opacity: 0.65, ease: 'none',
                    scrollTrigger: { trigger: about, start: 'top bottom', end: 'top 10%', scrub: 2.2 }
                });
            }
            gsap.to(hero, {
                '--panel-dim': 0.22, ease: 'none',
                scrollTrigger: { trigger: about, start: 'top bottom', end: 'top 10%', scrub: 2.2 }
            });
            gsap.fromTo(about, { y: 120 }, {
                y: 0, ease: 'none',
                scrollTrigger: { trigger: about, start: 'top bottom', end: 'top 12%', scrub: 2.2 }
            });
        }
    }

    /* 2. Animasi Angka Statistik Saat Scroll */
    var statsGrid = document.getElementById('kbStatsGrid');
    if (statsGrid) {
        var counters = statsGrid.querySelectorAll('[data-kb-counter]');
        var counted = false;
        function runCount() {
            if (counted) return;
            counted = true;
            counters.forEach(function (el) {
                var target = parseInt(el.getAttribute('data-kb-counter'), 10) || 0;
                if (prefersReduced || target <= 1) { el.textContent = String(target); return; }
                var dur = target >= 500 ? 1650 : (target >= 50 ? 1300 : 1000);
                var startT = null;
                function step(ts) {
                    if (!startT) startT = ts;
                    var p = Math.min((ts - startT) / dur, 1);
                    var eased = p === 1 ? 1 : 1 - Math.pow(2, -10 * p);
                    el.textContent = String(Math.round(1 + (target - 1) * eased));
                    if (p < 1) window.requestAnimationFrame(step);
                    else el.textContent = String(target);
                }
                window.requestAnimationFrame(step);
            });
        }
        if ('IntersectionObserver' in window) {
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (e) { if (e.isIntersecting) { runCount(); io.disconnect(); } });
            }, { threshold: 0.25 });
            io.observe(statsGrid);
        } else {
            runCount();
        }
    }

    /* 3. Stack Card Gallery Carousel */
    var root = document.getElementById('kbStackCarousel');
    if (!root) return;
    var stack = root.querySelector('[data-kb-stack]');
    var cards = Array.prototype.slice.call(root.querySelectorAll('.kb-stack__card'));
    var dots = Array.prototype.slice.call(root.querySelectorAll('[data-stack-dot]'));
    var prevBtn = root.querySelector('[data-stack-prev]');
    var nextBtn = root.querySelector('[data-stack-next]');
    var total = cards.length;
    if (!total) return;

    var active = 0;
    var timer = null;

    function getOffset(index) {
        var diff = (index - active + total) % total;
        if (diff > total / 2) diff -= total;
        return diff;
    }

    function render() {
        cards.forEach(function (card, idx) {
            var offset = getOffset(idx);
            if (offset === 0) card.setAttribute('data-pos', '0');
            else if (offset === 1) card.setAttribute('data-pos', '1');
            else if (offset === -1) card.setAttribute('data-pos', '-1');
            else if (offset === 2) card.setAttribute('data-pos', '2');
            else if (offset === -2) card.setAttribute('data-pos', '-2');
            else card.setAttribute('data-pos', 'hidden');
        });
        dots.forEach(function (d, idx) { d.classList.toggle('is-active', idx === active); });
    }

    function goTo(idx) {
        active = (idx % total + total) % total;
        render();
    }

    function startAuto() {
        if (prefersReduced || total <= 1) return;
        stopAuto();
        timer = setInterval(function () { goTo(active + 1); }, 4500);
    }

    function stopAuto() {
        if (timer) { clearInterval(timer); timer = null; }
    }

    if (prevBtn) prevBtn.addEventListener('click', function () { goTo(active - 1); startAuto(); });
    if (nextBtn) nextBtn.addEventListener('click', function () { goTo(active + 1); startAuto(); });
    dots.forEach(function (dot) {
        dot.addEventListener('click', function () {
            goTo(parseInt(dot.getAttribute('data-stack-dot'), 10) || 0);
            startAuto();
        });
    });
    cards.forEach(function (card, idx) {
        card.addEventListener('click', function () {
            if (idx !== active) { goTo(idx); startAuto(); }
        });
    });

    var startX = 0;
    var dragging = false;
    if (stack && total > 1) {
        stack.addEventListener('pointerdown', function (e) {
            if (e.pointerType === 'mouse' && e.button !== 0) return;
            dragging = true;
            startX = e.clientX;
            stopAuto();
        });
        window.addEventListener('pointerup', function (e) {
            if (!dragging) return;
            dragging = false;
            var dx = e.clientX - startX;
            if (dx <= -45) goTo(active + 1);
            else if (dx >= 45) goTo(active - 1);
            startAuto();
        });
        root.addEventListener('mouseenter', stopAuto);
        root.addEventListener('mouseleave', startAuto);
    }

    render();
    startAuto();
})();

/* Konsep 1 Tujuan / Sasaran / Asnaf: dukungan tap/klik & keyboard */
(function () {
    var wrap = document.getElementById('kbPillars');
    if (!wrap) return;
    var cards = wrap.querySelectorAll('.kb-pillar');

    function toggleCard(card) {
        var willOpen = !card.classList.contains('is-open');
        cards.forEach(function (c) {
            c.classList.remove('is-open');
            c.setAttribute('aria-expanded', 'false');
        });
        if (willOpen) {
            card.classList.add('is-open');
            card.setAttribute('aria-expanded', 'true');
        }
    }

    cards.forEach(function (card) {
        card.addEventListener('click', function () { toggleCard(card); });
        card.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                toggleCard(card);
            }
        });
    });
})();
</script>
@endpush
