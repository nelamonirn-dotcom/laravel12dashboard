<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sign in to manage your dashboard.">
    <title>Dashboard | Home</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #172033;
            background: #f7f9fc;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            background:
                radial-gradient(ellipse at 82% 18%, rgba(84, 125, 255, .13), transparent 34rem),
                #f7f9fc;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .page {
            width: min(1120px, calc(100% - 48px));
            margin: 0 auto;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 88px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            font-size: 17px;
            font-weight: 750;
            letter-spacing: -.04em;
        }

        .brand-mark {
            display: grid;
            width: 36px;
            height: 36px;
            place-items: center;
            border-radius: 11px;
            background: #315efb;
            color: white;
            font-size: 18px;
        }

        .top-link {
            color: #566178;
            font-size: 14px;
            font-weight: 650;
        }

        .top-link:hover,
        .text-link:hover {
            color: #315efb;
        }

        main {
            display: grid;
            grid-template-columns: 1.05fr .95fr;
            align-items: center;
            gap: 64px;
            min-height: calc(100vh - 144px);
            padding: 48px 0 84px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin: 0 0 20px;
            color: #315efb;
            font-size: 12px;
            font-weight: 750;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .eyebrow::before {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
            content: "";
        }

        h1 {
            max-width: 560px;
            margin: 0;
            font-size: clamp(42px, 6vw, 68px);
            line-height: 1.04;
            letter-spacing: -.065em;
        }

        .intro {
            max-width: 460px;
            margin: 22px 0 30px;
            color: #667085;
            font-size: 17px;
            line-height: 1.75;
        }

        .actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 22px;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 48px;
            padding: 0 21px;
            border-radius: 9px;
            background: #315efb;
            box-shadow: 0 8px 18px rgba(49, 94, 251, .2);
            color: white;
            font-size: 14px;
            font-weight: 700;
            transition: background .2s, transform .2s;
        }

        .button:hover {
            transform: translateY(-1px);
            background: #244fe5;
        }

        .text-link {
            color: #566178;
            font-size: 14px;
            font-weight: 650;
        }

        .preview {
            position: relative;
            padding: 18px;
            border: 1px solid rgba(220, 226, 238, .9);
            border-radius: 20px;
            background: rgba(255, 255, 255, .82);
            box-shadow: 0 28px 70px rgba(37, 55, 94, .12);
            transform: rotate(1deg);
        }

        .preview-window {
            overflow: hidden;
            min-height: 330px;
            border: 1px solid #edf0f6;
            border-radius: 12px;
            background: white;
        }

        .preview-bar {
            display: flex;
            align-items: center;
            gap: 6px;
            height: 43px;
            padding: 0 15px;
            border-bottom: 1px solid #edf0f6;
        }

        .preview-bar span {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #d7ddea;
        }

        .preview-content {
            padding: 25px;
        }

        .preview-label {
            margin: 0 0 7px;
            color: #7b8498;
            font-size: 11px;
            font-weight: 650;
        }

        .preview-title {
            margin: 0 0 23px;
            font-size: 20px;
            letter-spacing: -.04em;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .stat {
            padding: 15px;
            border: 1px solid #edf0f6;
            border-radius: 10px;
        }

        .stat strong {
            display: block;
            margin-bottom: 5px;
            font-size: 21px;
            letter-spacing: -.04em;
        }

        .stat span {
            color: #7b8498;
            font-size: 11px;
        }

        .chart {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 10px;
            height: 92px;
            margin-top: 17px;
            padding: 12px 14px 0;
            border-radius: 10px;
            background: #f5f7ff;
        }

        .chart i {
            width: 9%;
            min-height: 18%;
            border-radius: 4px 4px 0 0;
            background: #b6c5ff;
        }

        .chart i:nth-child(2) { height: 42%; }
        .chart i:nth-child(3) { height: 33%; }
        .chart i:nth-child(4) { height: 65%; }
        .chart i:nth-child(5) { height: 53%; }
        .chart i:nth-child(6) { height: 82%; }
        .chart i:nth-child(7) { height: 70%; }
        .chart i:nth-child(8) { height: 100%; background: #315efb; }

        footer {
            padding: 0 0 24px;
            color: #929bad;
            font-size: 12px;
        }

        @media (max-width: 760px) {
            .page {
                width: min(100% - 36px, 540px);
            }

            .topbar {
                min-height: 72px;
            }

            main {
                grid-template-columns: 1fr;
                gap: 42px;
                min-height: auto;
                padding: 55px 0 48px;
            }

            .preview {
                max-width: 500px;
                width: 100%;
                justify-self: center;
            }

            footer {
                padding-bottom: 20px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>
<body>
    <div class="page">
        <header class="topbar">
            <a class="brand" href="{{ url('/') }}" aria-label="Dashboard home">
                <span class="brand-mark" aria-hidden="true">D</span>
                <span>Dashboard</span>
            </a>
            @auth
                <a class="top-link" href="{{ route('dashboard') }}">Open dashboard &rarr;</a>
            @else
                <a class="top-link" href="{{ route('login') }}">Sign in</a>
            @endauth
        </header>

        <main>
            <section aria-labelledby="welcome-heading">
                <p class="eyebrow">Your workspace, simplified</p>
                <h1 id="welcome-heading">Everything you need, all in one place.</h1>
                <p class="intro">Welcome to your dashboard. Sign in to manage your workspace and get a clear view of what matters.</p>
                <div class="actions">
                    @auth
                        <a class="button" href="{{ route('dashboard') }}">Go to dashboard <span aria-hidden="true">&nbsp;&rarr;</span></a>
                    @else
                        <a class="button" href="{{ route('login') }}">Sign in to your dashboard <span aria-hidden="true">&nbsp;&rarr;</span></a>
                    @endauth
                    <a class="text-link" href="#overview">Take a look around</a>
                </div>
            </section>

            <aside class="preview" id="overview" aria-label="Dashboard preview">
                <div class="preview-window">
                    <div class="preview-bar" aria-hidden="true"><span></span><span></span><span></span></div>
                    <div class="preview-content">
                        <p class="preview-label">YOUR OVERVIEW</p>
                        <h2 class="preview-title">A clearer view of your work</h2>
                        <div class="stats">
                            <div class="stat"><strong>Simple</strong><span>Everything in one place</span></div>
                            <div class="stat"><strong>Secure</strong><span>Your workspace, protected</span></div>
                        </div>
                        <div class="chart" aria-hidden="true">
                            <i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i>
                        </div>
                    </div>
                </div>
            </aside>
        </main>

        <footer>&copy; {{ date('Y') }} Dashboard. All rights reserved.</footer>
    </div>
</body>
</html>