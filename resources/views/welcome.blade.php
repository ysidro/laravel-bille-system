<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Facturación — Demo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --gold: #C5A059;
            --gold-light: #D4B472;
            --black: #000000;
            --surface: #0A0A0A;
            --white: #FFFFFF;
            --muted: rgba(255,255,255,0.45);
        }

        html, body {
            height: 100%;
            background: var(--black);
            color: var(--white);
            font-family: 'Plus Jakarta Sans', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(197,160,89,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(197,160,89,0.04) 1px, transparent 1px);
            background-size: 60px 60px;
            pointer-events: none;
            z-index: 0;
        }

        body::after {
            content: '';
            position: fixed;
            top: -200px;
            left: 50%;
            transform: translateX(-50%);
            width: 700px;
            height: 400px;
            background: radial-gradient(ellipse, rgba(197,160,89,0.12) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        nav {
            position: relative;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 28px 48px;
            border-bottom: 1px solid rgba(197,160,89,0.12);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .logo-mark {
            width: 32px;
            height: 32px;
            border: 1.5px solid var(--gold);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-mark span {
            font-size: 13px;
            font-weight: 700;
            color: var(--gold);
            letter-spacing: -0.5px;
        }

        .logo-text {
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--white);
        }

        .nav-action a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 20px;
            border: 1px solid rgba(197,160,89,0.4);
            color: var(--gold);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 0.04em;
            transition: all 0.25s ease;
        }

        .nav-action a:hover {
            background: rgba(197,160,89,0.08);
            border-color: var(--gold);
        }

        main {
            position: relative;
            z-index: 1;
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 80px 24px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 16px;
            border: 1px solid rgba(197,160,89,0.25);
            background: rgba(197,160,89,0.06);
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 36px;
        }

        .badge-dot {
            width: 5px;
            height: 5px;
            background: var(--gold);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }

        h1 {
            font-size: clamp(42px, 7vw, 80px);
            font-weight: 700;
            line-height: 1.05;
            letter-spacing: -0.03em;
            margin-bottom: 24px;
            max-width: 800px;
        }

        h1 em {
            font-style: normal;
            color: var(--gold);
        }

        .subtitle {
            font-size: clamp(15px, 2vw, 18px);
            font-weight: 400;
            color: var(--muted);
            max-width: 480px;
            line-height: 1.65;
            margin-bottom: 52px;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 32px;
            background: var(--gold);
            color: var(--black);
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.04em;
            transition: all 0.25s ease;
        }

        .btn-primary:hover {
            background: var(--gold-light);
            transform: translateY(-1px);
        }

        .glass-card {
            margin-top: 64px;
            display: flex;
            gap: 1px;
            background: rgba(197,160,89,0.12);
            border: 1px solid rgba(197,160,89,0.12);
            max-width: 680px;
            width: 100%;
        }

        .feature {
            flex: 1;
            padding: 24px 20px;
            background: var(--surface);
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .feature-icon {
            width: 32px;
            height: 32px;
            color: var(--gold);
            margin-bottom: 4px;
        }

        .feature-title {
            font-size: 13px;
            font-weight: 600;
            color: var(--white);
        }

        .feature-desc {
            font-size: 12px;
            color: var(--muted);
            line-height: 1.6;
        }

        footer {
            position: relative;
            z-index: 10;
            text-align: center;
            padding: 24px;
            border-top: 1px solid rgba(255,255,255,0.05);
            font-size: 12px;
            color: rgba(255,255,255,0.2);
            letter-spacing: 0.04em;
        }

        footer a {
            color: rgba(197,160,89,0.5);
            text-decoration: none;
        }

        footer a:hover { color: var(--gold); }

        @media (max-width: 640px) {
            nav { padding: 20px 24px; }
            .glass-card { flex-direction: column; }
        }
    </style>
</head>
<body>

    <nav>
        <a href="/" class="logo">
            <div class="logo-mark"><span>BS</span></div>
            <span class="logo-text">Billing System</span>
        </a>
        <div class="nav-action">
            <a href="/admin">
                Acceder al panel
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>
    </nav>

    <main>
        <div class="badge">
            <span class="badge-dot"></span>
            Sistema interno · Uso exclusivo
        </div>

        <h1>
            Gestión de<br>
            <em>facturación</em><br>
            simplificada
        </h1>

        <p class="subtitle">
            Plataforma interna para la gestión de clientes, proyectos, facturas y pagos.
        </p>

        <a href="/admin" class="btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            Ingresar al sistema
        </a>

        <div class="glass-card">
            <div class="feature">
                <svg class="feature-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2z"/>
                </svg>
                <div class="feature-title">Facturas PDF</div>
                <div class="feature-desc">Generación automática con tu marca y envío directo por correo.</div>
            </div>
            <div class="feature">
                <svg class="feature-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
                <div class="feature-title">Clientes & Proyectos</div>
                <div class="feature-desc">Gestión centralizada de clientes, proyectos y presupuestos.</div>
            </div>
            <div class="feature">
                <svg class="feature-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                </svg>
                <div class="feature-title">Control de pagos</div>
                <div class="feature-desc">Registro de pagos, estados de facturas y métricas financieras.</div>
            </div>
        </div>
    </main>

    <footer>
        &copy; {{ date('Y') }} <a href="/">Billing System</a> &mdash; Uso interno
    </footer>

</body>
</html>
