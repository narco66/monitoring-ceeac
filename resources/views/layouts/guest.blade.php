<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

        <style>
            :root {
                --ceeac-blue: #1E4ED8;
                --ceeac-ink: #0F1E4D;
                --ceeac-mint: #22C55E;
                --surface: #FFFFFF;
                --surface-veil: rgba(255, 255, 255, 0.92);
                --stroke: #D7E3FF;
                --text: #1F2937;
                --muted: #64748B;
            }
            * { box-sizing: border-box; }
            body {
                margin: 0;
                font-family: "Manrope", sans-serif;
                color: var(--text);
                background: linear-gradient(180deg, #F5F9FF 0%, #FFFFFF 45%, #F3F6FF 100%);
            }
            .auth-shell {
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 56px 20px;
                position: relative;
                overflow: hidden;
            }
            .auth-orb {
                position: absolute;
                width: 360px;
                height: 360px;
                border-radius: 999px;
                background: radial-gradient(circle at 30% 30%, rgba(30, 78, 216, 0.22), rgba(30, 78, 216, 0) 60%);
                filter: blur(2px);
                opacity: 0.8;
                animation: float 14s ease-in-out infinite;
            }
            .auth-orb--left {
                top: -120px;
                left: -140px;
            }
            .auth-orb--right {
                bottom: -140px;
                right: -120px;
                background: radial-gradient(circle at 70% 30%, rgba(34, 197, 94, 0.18), rgba(34, 197, 94, 0) 62%);
                animation-delay: 1.5s;
            }
            .auth-card {
                width: min(440px, 100%);
                background: var(--surface-veil);
                border: 1px solid var(--stroke);
                border-radius: 24px;
                padding: 28px 28px 32px;
                box-shadow: 0 24px 60px rgba(15, 23, 42, 0.14);
                position: relative;
                z-index: 1;
                backdrop-filter: blur(12px);
                animation: fadeUp 0.7s ease both;
            }
            .auth-brand {
                display: flex;
                align-items: center;
                gap: 16px;
                margin-bottom: 24px;
            }
            .auth-logo {
                width: 58px;
                height: 58px;
                border-radius: 18px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                background: #FFFFFF;
                border: 1px solid var(--stroke);
                box-shadow: 0 10px 24px rgba(15, 23, 42, 0.12);
            }
            .auth-kicker {
                text-transform: uppercase;
                font-size: 11px;
                letter-spacing: 0.2em;
                color: var(--muted);
                margin: 0 0 4px;
            }
            .auth-title {
                font-family: "Playfair Display", serif;
                font-size: 24px;
                font-weight: 700;
                color: var(--ceeac-ink);
                margin: 0;
            }
            .auth-subtitle {
                margin: 6px 0 0;
                color: var(--muted);
                font-size: 13px;
            }
            .auth-heading {
                margin-bottom: 20px;
            }
            .auth-heading h1 {
                margin: 0 0 8px;
                font-size: 22px;
                color: var(--ceeac-ink);
            }
            .auth-heading p {
                margin: 0;
                color: var(--muted);
                font-size: 14px;
                line-height: 1.5;
            }
            .auth-field { margin-top: 16px; }
            .auth-label {
                color: var(--ceeac-ink);
                font-weight: 600;
                letter-spacing: 0.2px;
            }
            .auth-input {
                border-radius: 14px;
                border: 1px solid var(--stroke);
                background: rgba(255, 255, 255, 0.95);
                padding: 0.75rem 1rem;
                font-size: 0.95rem;
                box-shadow: 0 10px 20px rgba(15, 23, 42, 0.06);
                transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
            }
            .auth-input:focus {
                border-color: var(--ceeac-blue);
                box-shadow: 0 0 0 4px rgba(30, 78, 216, 0.15);
                transform: translateY(-1px);
            }
            .auth-meta {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                flex-wrap: wrap;
                margin-top: 18px;
            }
            .auth-checkbox {
                width: 18px;
                height: 18px;
                border-radius: 6px;
                border: 1px solid var(--stroke);
                accent-color: var(--ceeac-blue);
            }
            .auth-link {
                color: var(--ceeac-blue);
                font-weight: 600;
            }
            .auth-button {
                width: 100%;
                margin-top: 18px;
                border-radius: 14px;
                padding: 0.85rem 1rem;
                background: linear-gradient(135deg, var(--ceeac-blue), #1536A4);
                box-shadow: 0 12px 24px rgba(30, 78, 216, 0.28);
                text-transform: none;
                letter-spacing: 0.2px;
                font-size: 14px;
            }
            .auth-button:hover {
                filter: brightness(1.03);
                transform: translateY(-1px);
            }
            .auth-button:active { transform: translateY(0); }
            .reveal {
                animation: fadeUp 0.6s ease both;
                animation-delay: var(--delay, 0s);
            }
            @keyframes fadeUp {
                from { opacity: 0; transform: translateY(16px); }
                to { opacity: 1; transform: translateY(0); }
            }
            @keyframes float {
                0%, 100% { transform: translateY(0); }
                50% { transform: translateY(16px); }
            }
            @media (max-width: 640px) {
                .auth-card { padding: 24px; }
                .auth-brand { flex-direction: column; align-items: flex-start; }
            }
        </style>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased">
        <div class="auth-shell">
            <div class="auth-orb auth-orb--left"></div>
            <div class="auth-orb auth-orb--right"></div>

            <div class="auth-card">
                <div class="auth-brand">
                    <a class="auth-logo" href="/">
                        <x-application-logo class="w-10 h-10 fill-current text-gray-500" />
                    </a>
                    <div>
                        <p class="auth-kicker">Commission CEEAC</p>
                        <p class="auth-title">MONITORING-CEEAC</p>
                        <p class="auth-subtitle">Plateforme de suivi et pilotage institutionnel</p>
                    </div>
                </div>

                {{ $slot }}
            </div>
        </div>
    </body>
</html>
