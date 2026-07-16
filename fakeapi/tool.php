<?php
require_once 'private.php';
$key = isset($_GET['key']) ? $_GET['key'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light dark">
    <title><?php echo empty($key) ? 'FakeAPI · Free Online Mock API Tool' : 'FakeAPI · Mock API Workspace'; ?></title>
    <meta name="description" content="Create free mock API endpoints in seconds. Store JSON or text responses, test frontend integrations, and manage everything from a simple browser workspace.">
    <meta name="robots" content="<?php echo empty($key) ? 'index, follow, max-image-preview:large' : 'noindex, nofollow, noarchive'; ?>">
    <link rel="canonical" href="https://fakeapi.vuba.one/">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="FakeAPI">
    <meta property="og:title" content="FakeAPI · Free Online Mock API Tool">
    <meta property="og:description" content="Create and manage mock JSON or text API endpoints instantly from your browser.">
    <meta property="og:url" content="https://fakeapi.vuba.one/">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="FakeAPI · Free Online Mock API Tool">
    <meta name="twitter:description" content="Create and manage mock JSON or text API endpoints instantly from your browser.">
    <?php if (empty($key)): ?>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebApplication",
        "name": "FakeAPI",
        "url": "https://fakeapi.vuba.one/",
        "description": "A free browser-based mock API tool for creating JSON or text endpoints for frontend development and testing.",
        "applicationCategory": "DeveloperApplication",
        "operatingSystem": "Any",
        "isAccessibleForFree": true,
        "codeRepository": "https://github.com/vubaone/fakeapi",
        "publisher": {
            "@type": "Organization",
            "name": "VUBA",
            "url": "https://vuba.one/"
        }
    }
    </script>
    <?php endif; ?>
    <script>
        // Apply the saved theme before first paint to avoid a flash.
        (function () {
            try {
                var saved = localStorage.getItem('fakeapi-theme');
                var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                document.documentElement.dataset.theme = saved || (prefersDark ? 'dark' : 'light');
            } catch (e) {
                document.documentElement.dataset.theme = 'light';
            }
        })();
    </script>
    <style>
        :root {
            --font-sans: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Helvetica Neue', sans-serif;
            --font-mono: ui-monospace, 'SF Mono', 'SFMono-Regular', Menlo, Monaco, Consolas, 'Liberation Mono', monospace;

            --accent: #6366f1;
            --accent-strong: #4f46e5;
            --accent-contrast: #ffffff;
            --accent-soft: rgba(99, 102, 241, 0.12);
            --accent-ring: rgba(99, 102, 241, 0.35);

            --bg: #eef1f6;
            --bg-glow-1: rgba(99, 102, 241, 0.16);
            --bg-glow-2: rgba(168, 85, 247, 0.12);
            --surface: #ffffff;
            --surface-2: #f6f7fb;
            --surface-hover: #f1f2f8;
            --border: #e3e6ee;
            --border-strong: #d3d8e4;

            --text: #10151f;
            --text-muted: #5b6577;
            --text-faint: #8b93a4;

            --success: #16a34a;
            --success-soft: rgba(22, 163, 74, 0.14);
            --danger: #e5484d;
            --danger-soft: rgba(229, 72, 77, 0.14);
            --warning: #d97706;
            --warning-soft: rgba(217, 119, 6, 0.16);
            --info: #0ea5e9;
            --info-soft: rgba(14, 165, 233, 0.14);

            --shadow-sm: 0 1px 2px rgba(16, 21, 31, 0.06), 0 1px 3px rgba(16, 21, 31, 0.05);
            --shadow-md: 0 6px 20px rgba(16, 21, 31, 0.08), 0 2px 6px rgba(16, 21, 31, 0.05);
            --shadow-lg: 0 24px 60px rgba(16, 21, 31, 0.22);

            --radius-sm: 8px;
            --radius: 12px;
            --radius-lg: 18px;
            --radius-pill: 999px;
        }

        :root[data-theme="dark"] {
            --accent: #818cf8;
            --accent-strong: #6366f1;
            --accent-contrast: #0b0f17;
            --accent-soft: rgba(129, 140, 248, 0.16);
            --accent-ring: rgba(129, 140, 248, 0.4);

            --bg: #0a0e16;
            --bg-glow-1: rgba(99, 102, 241, 0.22);
            --bg-glow-2: rgba(168, 85, 247, 0.16);
            --surface: #131926;
            --surface-2: #0f141f;
            --surface-hover: #1a2130;
            --border: #232b3a;
            --border-strong: #2e3749;

            --text: #eef1f7;
            --text-muted: #99a3b5;
            --text-faint: #6b7688;

            --success: #3ec77a;
            --success-soft: rgba(62, 199, 122, 0.16);
            --danger: #ff6369;
            --danger-soft: rgba(255, 99, 105, 0.16);
            --warning: #f5a524;
            --warning-soft: rgba(245, 165, 36, 0.16);
            --info: #38bdf8;
            --info-soft: rgba(56, 189, 248, 0.16);

            --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.4);
            --shadow-md: 0 8px 24px rgba(0, 0, 0, 0.5);
            --shadow-lg: 0 28px 70px rgba(0, 0, 0, 0.7);
        }

        * { box-sizing: border-box; }

        html, body { height: 100%; }

        body {
            margin: 0;
            font-family: var(--font-sans);
            color: var(--text);
            background-color: var(--bg);
            background-image:
                radial-gradient(1200px 600px at 12% -8%, var(--bg-glow-1), transparent 60%),
                radial-gradient(1000px 500px at 100% 0%, var(--bg-glow-2), transparent 55%);
            background-attachment: fixed;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
            line-height: 1.5;
        }

        .icon {
            width: 1.15rem;
            height: 1.15rem;
            flex: none;
            display: block;
        }

        /* ---------- Buttons ---------- */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            font-family: inherit;
            font-size: 0.9rem;
            font-weight: 600;
            line-height: 1;
            padding: 0.7rem 1.05rem;
            border-radius: var(--radius-sm);
            border: 1px solid transparent;
            cursor: pointer;
            transition: transform 0.12s ease, box-shadow 0.2s ease, background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
            white-space: nowrap;
            user-select: none;
            -webkit-tap-highlight-color: transparent;
        }
        .btn:active { transform: translateY(1px); }
        .btn:focus-visible { outline: none; box-shadow: 0 0 0 4px var(--accent-ring); }

        .btn--primary {
            background: linear-gradient(180deg, var(--accent) 0%, var(--accent-strong) 100%);
            color: var(--accent-contrast);
            box-shadow: 0 6px 16px -6px var(--accent-ring);
        }
        .btn--primary:hover { box-shadow: 0 10px 22px -8px var(--accent-ring); transform: translateY(-1px); }

        .btn--ghost {
            background: transparent;
            color: var(--text-muted);
            border-color: var(--border-strong);
        }
        .btn--ghost:hover { background: var(--surface-hover); color: var(--text); }

        .btn--danger {
            background: var(--danger-soft);
            color: var(--danger);
            border-color: transparent;
        }
        .btn--danger:hover { background: var(--danger); color: #fff; }
        .btn--danger.is-armed { background: var(--danger); color: #fff; box-shadow: 0 0 0 4px var(--danger-soft); }

        .btn--sm { padding: 0.45rem 0.7rem; font-size: 0.8rem; }
        .btn .icon { width: 1rem; height: 1rem; }

        .icon-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.3rem;
            height: 2.3rem;
            padding: 0;
            border-radius: var(--radius-sm);
            border: 1px solid var(--border);
            background: var(--surface);
            color: var(--text-muted);
            cursor: pointer;
            transition: transform 0.12s ease, background-color 0.2s ease, color 0.2s ease, border-color 0.2s ease;
            text-decoration: none;
            -webkit-tap-highlight-color: transparent;
        }
        .icon-btn:hover { background: var(--surface-hover); color: var(--text); border-color: var(--border-strong); }
        .icon-btn:active { transform: scale(0.94); }
        .icon-btn:focus-visible { outline: none; box-shadow: 0 0 0 4px var(--accent-ring); }
        .icon-btn--accent:hover { background: var(--accent-soft); color: var(--accent); border-color: transparent; }
        .icon-btn.is-success { background: var(--success-soft); color: var(--success); border-color: transparent; }

        /* ---------- Top bar ---------- */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 50;
            background: color-mix(in srgb, var(--surface) 82%, transparent);
            backdrop-filter: saturate(1.4) blur(14px);
            -webkit-backdrop-filter: saturate(1.4) blur(14px);
            border-bottom: 1px solid var(--border);
        }
        .topbar__inner {
            max-width: 880px;
            margin: 0 auto;
            padding: 0.85rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }
        .brand { display: flex; align-items: center; gap: 0.75rem; min-width: 0; }
        .brand__mark {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.5rem;
            height: 2.5rem;
            border-radius: var(--radius);
            background: linear-gradient(140deg, var(--accent) 0%, var(--accent-strong) 100%);
            color: var(--accent-contrast);
            box-shadow: 0 8px 20px -8px var(--accent-ring);
            flex: none;
        }
        .brand__mark .icon { width: 1.4rem; height: 1.4rem; }
        .brand__text { display: flex; flex-direction: column; min-width: 0; }
        .brand__name { font-weight: 700; font-size: 1.05rem; letter-spacing: -0.01em; }
        .brand__sub { font-size: 0.75rem; color: var(--text-faint); }
        .topbar__actions { display: flex; align-items: center; gap: 0.5rem; }

        .key-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            max-width: 42vw;
            padding: 0.4rem 0.7rem;
            border-radius: var(--radius-pill);
            background: var(--accent-soft);
            color: var(--accent);
            font-size: 0.8rem;
            font-weight: 600;
            border: 1px solid transparent;
        }
        .key-chip .icon { width: 0.95rem; height: 0.95rem; }
        .key-chip span { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

        /* ---------- Layout ---------- */
        .container {
            max-width: 880px;
            margin: 0 auto;
            padding: 1.75rem 1.25rem 5rem;
        }
        .toolbar {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1.25rem;
        }
        .search {
            position: relative;
            flex: 1;
            min-width: 0;
            display: flex;
            align-items: center;
        }
        .search .icon {
            position: absolute;
            left: 0.85rem;
            color: var(--text-faint);
            pointer-events: none;
        }
        .search__input {
            width: 100%;
            font-family: inherit;
            font-size: 0.9rem;
            color: var(--text);
            padding: 0.7rem 0.9rem 0.7rem 2.6rem;
            border-radius: var(--radius-sm);
            border: 1px solid var(--border);
            background: var(--surface);
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .search__input::placeholder { color: var(--text-faint); }
        .search__input:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 4px var(--accent-ring); }

        .list-meta {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            margin: 0 0.15rem 0.6rem;
            font-size: 0.78rem;
            color: var(--text-faint);
            letter-spacing: 0.02em;
            text-transform: uppercase;
            font-weight: 600;
        }

        /* ---------- API cards ---------- */
        .stack { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 0.65rem; }
        .api-card {
            display: flex;
            align-items: center;
            gap: 0.9rem;
            padding: 0.9rem 1rem;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
            cursor: pointer;
            transition: transform 0.15s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }
        .api-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            border-color: var(--border-strong);
        }
        .api-card:focus-visible { outline: none; box-shadow: 0 0 0 4px var(--accent-ring); }
        .api-card__icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.6rem;
            height: 2.6rem;
            border-radius: var(--radius-sm);
            background: var(--accent-soft);
            color: var(--accent);
            flex: none;
        }
        .api-card__icon .icon { width: 1.3rem; height: 1.3rem; }
        .api-card__meta { display: flex; flex-direction: column; gap: 0.15rem; min-width: 0; flex: 1; }
        .api-card__name { font-weight: 650; font-size: 0.98rem; color: var(--text); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .api-card__path {
            font-family: var(--font-mono);
            font-size: 0.76rem;
            color: var(--text-faint);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .api-card__actions { display: flex; align-items: center; gap: 0.4rem; flex: none; }
        .api-card__actions .icon-btn { width: 2.15rem; height: 2.15rem; }

        /* ---------- Empty state ---------- */
        .empty-state {
            text-align: center;
            padding: 3.5rem 1.5rem;
            background: var(--surface);
            border: 1px dashed var(--border-strong);
            border-radius: var(--radius-lg);
            color: var(--text-muted);
        }
        .empty-state__icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 3.5rem;
            height: 3.5rem;
            border-radius: var(--radius);
            background: var(--accent-soft);
            color: var(--accent);
            margin-bottom: 1rem;
        }
        .empty-state__icon .icon { width: 1.8rem; height: 1.8rem; }
        .empty-state h3 { margin: 0 0 0.35rem; font-size: 1.1rem; color: var(--text); }
        .empty-state p { margin: 0 0 1.25rem; font-size: 0.9rem; }

        /* ---------- Dialog ---------- */
        .dialog-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(9, 12, 20, 0.55);
            backdrop-filter: blur(3px);
            -webkit-backdrop-filter: blur(3px);
            z-index: 9998;
            animation: fade-in 0.2s ease;
        }
        .dialog {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: min(680px, calc(100vw - 2rem));
            max-height: min(88vh, 780px);
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            z-index: 9999;
            flex-direction: column;
            overflow: hidden;
            transition: top 0.25s ease, left 0.25s ease, width 0.25s ease, height 0.25s ease, transform 0.25s ease, border-radius 0.25s ease;
            animation: pop-in 0.22s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .dialog.is-open { display: flex; }
        .dialog.is-expanded {
            top: 0;
            left: 0;
            transform: none;
            width: 100vw;
            max-width: 100vw;
            height: 100vh;
            max-height: 100vh;
            border-radius: 0;
        }
        .dialog.is-expanded .dialog__body { flex: 1 1 auto; min-height: 0; }
        .dialog.is-expanded .field--response { flex: 1 1 auto; min-height: 0; }
        .dialog.is-expanded .field--response .textarea { flex: 1 1 auto; min-height: 0; height: auto; resize: none; }
        .dialog-backdrop.is-open { display: block; }
        .dialog__header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1.1rem 1.25rem;
            border-bottom: 1px solid var(--border);
        }
        .dialog__header h2 { margin: 0; font-size: 1.1rem; font-weight: 700; letter-spacing: -0.01em; }
        .dialog__header-actions { display: flex; align-items: center; gap: 0.4rem; flex: none; }
        .dialog__body {
            display: flex;
            flex-direction: column;
            gap: 1.1rem;
            padding: 1.25rem;
            overflow-y: auto;
        }
        .field { display: flex; flex-direction: column; gap: 0.45rem; }
        .field__labelrow { display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; }
        .field label { font-size: 0.82rem; font-weight: 600; color: var(--text-muted); }
        .field__hint {
            font-family: var(--font-mono);
            font-size: 0.74rem;
            color: var(--text-faint);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .input, .textarea {
            width: 100%;
            font-family: inherit;
            font-size: 0.95rem;
            color: var(--text);
            padding: 0.75rem 0.85rem;
            border: 1px solid var(--border-strong);
            border-radius: var(--radius-sm);
            background: var(--surface-2);
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }
        .input::placeholder, .textarea::placeholder { color: var(--text-faint); }
        .input:focus, .textarea:focus {
            outline: none;
            border-color: var(--accent);
            background: var(--surface);
            box-shadow: 0 0 0 4px var(--accent-ring);
        }
        .textarea {
            font-family: var(--font-mono);
            font-size: 0.85rem;
            line-height: 1.6;
            resize: vertical;
            min-height: 280px;
            tab-size: 2;
        }
        .dialog__footer {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 1rem 1.25rem;
            border-top: 1px solid var(--border);
            background: var(--surface-2);
        }
        .dialog__footer .spacer { flex: 1; }
        .dialog__footer.is-new #delete-btn { display: none; }

        /* ---------- Toasts ---------- */
        .toast-stack {
            position: fixed;
            top: 1rem;
            right: 1rem;
            left: auto;
            z-index: 10000;
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
            max-width: min(360px, calc(100vw - 2rem));
        }
        .toast {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.8rem 0.95rem;
            border-radius: var(--radius);
            background: var(--surface);
            color: var(--text);
            box-shadow: var(--shadow-md);
            border: 1px solid var(--border);
            border-left: 3px solid var(--text-faint);
            font-size: 0.88rem;
            animation: toast-in 0.28s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .toast.dismissing { animation: toast-out 0.25s ease forwards; }
        .toast .icon { width: 1.2rem; height: 1.2rem; flex: none; }
        .toast.success { border-left-color: var(--success); }
        .toast.success .icon { color: var(--success); }
        .toast.error { border-left-color: var(--danger); }
        .toast.error .icon { color: var(--danger); }
        .toast.warning { border-left-color: var(--warning); }
        .toast.warning .icon { color: var(--warning); }
        .toast.info { border-left-color: var(--info); }
        .toast.info .icon { color: var(--info); }

        /* ---------- Login ---------- */
        .auth {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .auth__card {
            width: 100%;
            max-width: 460px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            padding: 2.25rem;
            text-align: center;
        }
        .auth__mark {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 3.5rem;
            height: 3.5rem;
            border-radius: var(--radius);
            background: linear-gradient(140deg, var(--accent) 0%, var(--accent-strong) 100%);
            color: var(--accent-contrast);
            box-shadow: 0 12px 26px -10px var(--accent-ring);
            margin-bottom: 1.25rem;
        }
        .auth__mark .icon { width: 1.9rem; height: 1.9rem; }
        .auth__eyebrow {
            margin: 0 0 0.55rem;
            color: var(--accent);
            font-family: var(--font-mono);
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }
        .auth__card h1 { margin: 0 0 0.45rem; font-size: 1.65rem; letter-spacing: -0.03em; }
        .auth__lead { margin: 0; color: var(--text-muted); font-size: 0.92rem; line-height: 1.65; }
        .auth__benefits {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0.45rem;
            list-style: none;
            margin: 1.35rem 0 1.5rem;
            padding: 0;
        }
        .auth__benefits li {
            padding: 0.65rem 0.45rem;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            background: var(--surface-2);
            color: var(--text-muted);
            font-size: 0.72rem;
            font-weight: 600;
            line-height: 1.35;
        }
        .auth__benefits strong { display: block; color: var(--text); font-size: 0.78rem; }
        .auth__form { display: flex; flex-direction: column; gap: 0.75rem; text-align: left; }
        .auth__form label { font-size: 0.82rem; font-weight: 600; color: var(--text-muted); }
        .auth__form .btn { margin-top: 0.25rem; padding: 0.85rem; }
        .auth__foot { margin: 1.25rem 0 0; font-size: 0.78rem; color: var(--text-faint); }
        .auth__foot code { font-family: var(--font-mono); color: var(--text-muted); }
        .project-link {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            margin-top: 1rem;
            color: var(--text-muted);
            font-size: 0.78rem;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        .project-link:hover { color: var(--accent); }
        .project-link .icon { width: 1rem; height: 1rem; }

        .master-link {
            position: fixed;
            top: 1rem;
            left: 1rem;
            z-index: 60;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            min-height: 2.3rem;
            padding: 0 0.8rem;
            border: 1px solid var(--border);
            border-radius: var(--radius-pill);
            background: var(--surface);
            color: var(--text-muted);
            box-shadow: var(--shadow-sm);
            font-family: var(--font-mono);
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-decoration: none;
            transition: transform 0.15s ease, color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .master-link:hover {
            transform: translateY(-1px);
            color: var(--accent);
            border-color: var(--border-strong);
            box-shadow: var(--shadow-md);
        }
        .master-link:focus-visible { outline: none; box-shadow: 0 0 0 4px var(--accent-ring); }
        .master-link .icon { width: 0.9rem; height: 0.9rem; }

        .theme-fab {
            position: fixed;
            top: 1rem;
            right: 1rem;
            z-index: 60;
        }

        /* ---------- Animations ---------- */
        @keyframes fade-in { from { opacity: 0; } to { opacity: 1; } }
        @keyframes pop-in { from { opacity: 0; transform: translate(-50%, -46%) scale(0.97); } to { opacity: 1; transform: translate(-50%, -50%) scale(1); } }
        @keyframes toast-in { from { opacity: 0; transform: translateX(16px); } to { opacity: 1; transform: translateX(0); } }
        @keyframes toast-out { from { opacity: 1; transform: translateX(0); } to { opacity: 0; transform: translateX(16px); } }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation-duration: 0.001ms !important; transition-duration: 0.001ms !important; }
        }

        /* ---------- Responsive ---------- */
        @media (max-width: 640px) {
            .brand__sub { display: none; }
            .key-chip { max-width: 34vw; }
            .container { padding: 1.25rem 1rem 4rem; }
            .toolbar { flex-wrap: wrap; }
            .toolbar .btn--primary { width: 100%; }
            .dialog {
                top: 0;
                left: 0;
                transform: none;
                width: 100vw;
                max-width: 100vw;
                height: 100vh;
                max-height: 100vh;
                border-radius: 0;
                border: none;
                animation: fade-in 0.2s ease;
            }
            .dialog__body { flex: 1; }
            #expand-btn { display: none; }
            .dialog__footer { flex-wrap: wrap; }
            .dialog__footer .btn { flex: 1; }
            .dialog__footer #delete-btn { flex-basis: 100%; order: 3; }
            .toast-stack { left: 1rem; right: 1rem; max-width: none; }
            .auth { align-items: flex-start; padding: 4.5rem 1rem 1.5rem; }
            .auth__card { padding: 1.75rem 1.25rem; }
        }
    </style>
</head>
<body>
    <?php if (empty($key)): ?>
        <a class="master-link" href="https://vuba.one/" rel="home" aria-label="Visit the VUBA main website">
            VUBA
            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>
        </a>
        <button class="icon-btn theme-fab" id="theme-toggle" type="button" aria-label="Toggle theme"></button>
        <div class="auth">
            <div class="auth__card">
                <div class="auth__mark">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3H7a2 2 0 0 0-2 2v5a2 2 0 0 1-2 2 2 2 0 0 1 2 2v5a2 2 0 0 0 2 2h1"/><path d="M16 3h1a2 2 0 0 1 2 2v5a2 2 0 0 0 2 2 2 2 0 0 0-2 2v5a2 2 0 0 1-2 2h-1"/></svg>
                </div>
                <p class="auth__eyebrow">Free · Open source · No signup</p>
                <h1>Build a mock API in seconds</h1>
                <p class="auth__lead">FakeAPI gives frontend developers an instant URL for any JSON or text response—useful for prototypes, demos, and integration testing.</p>
                <ul class="auth__benefits" aria-label="FakeAPI benefits">
                    <li><strong>Instant</strong>No setup</li>
                    <li><strong>Flexible</strong>JSON or text</li>
                    <li><strong>Private</strong>Key workspace</li>
                </ul>
                <form class="auth__form" method="GET" action="tool.php">
                    <label for="key">Workspace key</label>
                    <input class="input" type="text" id="key" name="key" placeholder="e.g. myproject" required autofocus autocomplete="off" spellcheck="false">
                    <button class="btn btn--primary" type="submit">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        Open workspace
                    </button>
                </form>
                <p class="auth__foot">Each key gets its own isolated, encrypted storage. Try <code>myproject</code>.</p>
                <a class="project-link" href="https://github.com/vubaone/fakeapi" target="_blank" rel="noopener noreferrer">
                    <svg class="icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 .7a11.5 11.5 0 0 0-3.64 22.41c.58.11.79-.25.79-.56v-2.23c-3.22.7-3.9-1.37-3.9-1.37-.53-1.34-1.29-1.7-1.29-1.7-1.05-.72.08-.71.08-.71 1.17.08 1.78 1.2 1.78 1.2 1.04 1.78 2.72 1.27 3.38.97.1-.75.4-1.27.74-1.56-2.57-.29-5.27-1.29-5.27-5.68 0-1.26.45-2.28 1.19-3.09-.12-.29-.52-1.47.11-3.05 0 0 .97-.31 3.16 1.18a10.94 10.94 0 0 1 5.75 0c2.2-1.49 3.16-1.18 3.16-1.18.63 1.58.23 2.76.11 3.05.74.81 1.19 1.83 1.19 3.09 0 4.4-2.71 5.38-5.29 5.67.42.36.79 1.06.79 2.14v3.17c0 .31.21.68.8.56A11.5 11.5 0 0 0 12 .7Z"/></svg>
                    View source and self-host on GitHub
                </a>
            </div>
        </div>
    <?php else:
        $folder = "data";

        // Include private functions and sample data
        require_once 'private.php';
        require_once 'sample.php';

        // Get existing data from consolidated file
        $storageData = getStorageData($key, $secret_key);

        // Migration: Check for old individual files and consolidate them
        $oldFiles = is_dir($folder) ? glob("$folder/*-$key-$secret_key.bin") : [];
        if (!empty($oldFiles) && empty($storageData)) {
            foreach ($oldFiles as $file) {
                $fileName = basename($file);
                // Extract API name from old filename format
                $apiName = preg_replace('/-\w+-' . preg_quote($secret_key, '/') . '\.bin$/', '', $fileName);
                if ($apiName && $apiName !== $fileName) {
                    $content = file_get_contents($file);
                    if ($content !== false) {
                        $storageData[$apiName] = $content;
                    }
                }
            }

            // Save migrated data and delete old files
            if (!empty($storageData)) {
                saveStorageData($key, $secret_key, $storageData);
                // Clean up old files
                foreach ($oldFiles as $file) {
                    unlink($file);
                }
            }
        }

        // Create sample APIs only if the file doesn't exist (new key)
        $file_name = "$folder/$key-$secret_key.bin";
        if (!file_exists($file_name)) {
            // Get sample data from sample.php
            $storageData = getSampleData();

            // Save consolidated data
            saveStorageData($key, $secret_key, $storageData);
        }
        ?>
        <header class="topbar">
            <div class="topbar__inner">
                <div class="brand">
                    <span class="brand__mark">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3H7a2 2 0 0 0-2 2v5a2 2 0 0 1-2 2 2 2 0 0 1 2 2v5a2 2 0 0 0 2 2h1"/><path d="M16 3h1a2 2 0 0 1 2 2v5a2 2 0 0 0 2 2 2 2 0 0 0-2 2v5a2 2 0 0 1-2 2h-1"/></svg>
                    </span>
                    <div class="brand__text">
                        <span class="brand__name">FakeAPI</span>
                        <span class="brand__sub">Mock API workspace</span>
                    </div>
                </div>
                <div class="topbar__actions">
                    <span class="key-chip" title="Active workspace key">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z"/><circle cx="7.5" cy="7.5" r=".5" fill="currentColor"/></svg>
                        <span><?php echo htmlspecialchars($key); ?></span>
                    </span>
                    <button class="icon-btn" id="theme-toggle" type="button" aria-label="Toggle theme"></button>
                    <a class="icon-btn" href="tool.php" title="Switch workspace" aria-label="Switch workspace">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/></svg>
                    </a>
                </div>
            </div>
        </header>

        <main class="container">
            <div class="toolbar">
                <div class="search">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input class="search__input" id="search" type="text" placeholder="Search endpoints…" autocomplete="off" spellcheck="false" aria-label="Search endpoints">
                </div>
                <button class="btn btn--primary" type="button" onclick="showPopup()">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
                    New API
                </button>
            </div>

            <div class="list-meta">
                <span id="api-count"></span>
            </div>

            <ul class="stack" id="api-stack"></ul>
        </main>

        <div id="popup-overlay" class="dialog-backdrop"></div>
        <div id="popup" class="dialog" role="dialog" aria-modal="true" aria-labelledby="popup-title">
            <div class="dialog__header">
                <h2 id="popup-title">New API</h2>
                <div class="dialog__header-actions">
                    <button class="icon-btn" type="button" id="expand-btn" onclick="toggleExpand()" aria-label="Expand" title="Expand">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3H5a2 2 0 0 0-2 2v3"/><path d="M21 8V5a2 2 0 0 0-2-2h-3"/><path d="M3 16v3a2 2 0 0 0 2 2h3"/><path d="M16 21h3a2 2 0 0 0 2-2v-3"/></svg>
                    </button>
                    <button class="icon-btn" type="button" onclick="closePopup()" aria-label="Close" title="Close">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                    </button>
                </div>
            </div>
            <form id="popup-form" class="dialog__body">
                <div class="field">
                    <label for="name">Endpoint name</label>
                    <input class="input" type="text" id="name" name="name" placeholder="e.g. users" required autocomplete="off" spellcheck="false">
                    <span class="field__hint" id="endpoint-hint"></span>
                </div>
                <div class="field field--response">
                    <div class="field__labelrow">
                        <label for="response">Response body</label>
                        <button class="btn btn--ghost btn--sm" type="button" id="format-btn" onclick="formatJSON()">Format JSON</button>
                    </div>
                    <textarea class="textarea" id="response" name="response" placeholder='{ "message": "Hello, world" }' required spellcheck="false"></textarea>
                </div>

                <input type="hidden" id="file-name" name="file-name">

                <div class="dialog__footer is-new" id="popup-buttons">
                    <button class="btn btn--danger" type="button" id="delete-btn" onclick="deleteAPI(this)">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                        Delete
                    </button>
                    <div class="spacer"></div>
                    <button class="btn btn--ghost" type="button" onclick="closePopup()">Cancel</button>
                    <button class="btn btn--primary" type="submit">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        Save
                    </button>
                </div>
            </form>
        </div>

        <div id="toast-container" class="toast-stack" aria-live="polite" aria-atomic="false"></div>

        <script>
            const FAKEAPI = {
                key: <?php echo json_encode($key, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>,
                names: <?php echo json_encode(array_values(array_keys($storageData)), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>
            };

            const SW = 'viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"';
            const svg = (inner) => `<svg class="icon" ${SW}>${inner}</svg>`;
            const P = {
                braces: '<path d="M8 3H7a2 2 0 0 0-2 2v5a2 2 0 0 1-2 2 2 2 0 0 1 2 2v5a2 2 0 0 0 2 2h1"/><path d="M16 3h1a2 2 0 0 1 2 2v5a2 2 0 0 0 2 2 2 2 0 0 0-2 2v5a2 2 0 0 1-2 2h-1"/>',
                copy: '<rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>',
                external: '<path d="M15 3h6v6"/><path d="M10 14 21 3"/><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>',
                edit: '<path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/>',
                maximize: '<path d="M8 3H5a2 2 0 0 0-2 2v3"/><path d="M21 8V5a2 2 0 0 0-2-2h-3"/><path d="M3 16v3a2 2 0 0 0 2 2h3"/><path d="M16 21h3a2 2 0 0 0 2-2v-3"/>',
                minimize: '<path d="M8 3v3a2 2 0 0 1-2 2H3"/><path d="M21 8h-3a2 2 0 0 1-2-2V3"/><path d="M3 16h3a2 2 0 0 1 2 2v3"/><path d="M16 21v-3a2 2 0 0 1 2-2h3"/>',
                check: '<path d="M20 6 9 17l-5-5"/>',
                inbox: '<path d="M22 12h-6l-2 3h-4l-2-3H2"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/>',
                warning: '<path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>',
                error: '<circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/>',
                info: '<circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/>'
            };

            // ---------- Toasts ----------
            const TOAST_ICONS = { success: P.check, error: P.error, warning: P.warning, info: P.info };
            function showToast(message, type = 'info') {
                const container = document.getElementById('toast-container');
                if (!container) return;
                const toast = document.createElement('div');
                toast.className = `toast ${type}`;
                toast.innerHTML = svg(TOAST_ICONS[type] || P.info);
                const text = document.createElement('span');
                text.textContent = message;
                toast.appendChild(text);
                container.appendChild(toast);
                setTimeout(() => {
                    toast.classList.add('dismissing');
                    setTimeout(() => toast.remove(), 260);
                }, 2700);
            }

            // ---------- Endpoint URL helpers ----------
            function endpointURL(apiName) {
                const url = new URL('get.php', window.location.href);
                url.search = new URLSearchParams({ name: apiName, key: FAKEAPI.key }).toString();
                return url.toString();
            }
            function endpointPath(apiName) {
                const name = apiName || '…';
                return `GET /get.php?name=${name}&key=${FAKEAPI.key}`;
            }

            // ---------- List rendering ----------
            let apiNames = Array.isArray(FAKEAPI.names) ? FAKEAPI.names.slice() : [];
            let filterText = '';

            function buildCard(apiName) {
                const li = document.createElement('li');
                li.className = 'api-card';
                li.tabIndex = 0;
                li.setAttribute('role', 'button');
                li.dataset.apiName = apiName;

                const icon = document.createElement('span');
                icon.className = 'api-card__icon';
                icon.innerHTML = svg(P.braces);

                const meta = document.createElement('div');
                meta.className = 'api-card__meta';
                const name = document.createElement('span');
                name.className = 'api-card__name';
                name.textContent = apiName;
                const path = document.createElement('span');
                path.className = 'api-card__path';
                path.textContent = endpointPath(apiName);
                meta.append(name, path);

                const actions = document.createElement('div');
                actions.className = 'api-card__actions';
                actions.innerHTML =
                    `<button type="button" class="icon-btn" data-action="copy" title="Copy request URL" aria-label="Copy request URL">${svg(P.copy)}</button>` +
                    `<button type="button" class="icon-btn" data-action="open" title="Open response in new tab" aria-label="Open response">${svg(P.external)}</button>` +
                    `<button type="button" class="icon-btn icon-btn--accent" data-action="edit" title="Edit" aria-label="Edit">${svg(P.edit)}</button>`;

                li.append(icon, meta, actions);
                return li;
            }

            function renderList() {
                const stack = document.getElementById('api-stack');
                const countEl = document.getElementById('api-count');
                if (!stack) return;

                const q = filterText.trim().toLowerCase();
                const visible = q ? apiNames.filter(n => n.toLowerCase().includes(q)) : apiNames.slice();
                visible.sort((a, b) => a.localeCompare(b));

                stack.innerHTML = '';

                if (countEl) {
                    const total = apiNames.length;
                    countEl.textContent = q
                        ? `${visible.length} of ${total} endpoint${total === 1 ? '' : 's'}`
                        : `${total} endpoint${total === 1 ? '' : 's'}`;
                }

                if (visible.length === 0) {
                    const empty = document.createElement('div');
                    empty.className = 'empty-state';
                    if (apiNames.length === 0) {
                        empty.innerHTML =
                            `<div class="empty-state__icon">${svg(P.inbox)}</div>` +
                            `<h3>No endpoints yet</h3>` +
                            `<p>Create your first mock API to start serving responses.</p>`;
                        const btn = document.createElement('button');
                        btn.className = 'btn btn--primary';
                        btn.type = 'button';
                        btn.innerHTML = `${svg('<path d="M12 5v14"/><path d="M5 12h14"/>')} New API`;
                        btn.addEventListener('click', showPopup);
                        empty.appendChild(btn);
                    } else {
                        empty.innerHTML =
                            `<div class="empty-state__icon">${svg(P.inbox)}</div>` +
                            `<h3>No matches</h3>` +
                            `<p>No endpoints match “${escapeHTML(filterText)}”.</p>`;
                    }
                    stack.appendChild(empty);
                    return;
                }

                const frag = document.createDocumentFragment();
                visible.forEach(name => frag.appendChild(buildCard(name)));
                stack.appendChild(frag);
            }

            function escapeHTML(str) {
                const div = document.createElement('div');
                div.textContent = str;
                return div.innerHTML;
            }

            // Event delegation for card interactions.
            document.getElementById('api-stack').addEventListener('click', function (event) {
                const card = event.target.closest('.api-card');
                if (!card) return;
                const apiName = card.dataset.apiName;
                const actionBtn = event.target.closest('[data-action]');
                if (actionBtn) {
                    event.stopPropagation();
                    const action = actionBtn.dataset.action;
                    if (action === 'copy') copyEndpoint(apiName, actionBtn);
                    else if (action === 'open') testAPI(apiName);
                    else if (action === 'edit') editAPI(apiName);
                    return;
                }
                editAPI(apiName);
            });
            document.getElementById('api-stack').addEventListener('keydown', function (event) {
                if (event.key !== 'Enter' && event.key !== ' ') return;
                const card = event.target.closest('.api-card');
                if (!card || event.target.closest('[data-action]')) return;
                event.preventDefault();
                editAPI(card.dataset.apiName);
            });

            document.getElementById('search').addEventListener('input', function (event) {
                filterText = event.target.value;
                renderList();
            });

            // ---------- Copy / open ----------
            async function copyEndpoint(apiName, btn) {
                const url = endpointURL(apiName);
                let ok = false;
                try {
                    if (navigator.clipboard && window.isSecureContext) {
                        await navigator.clipboard.writeText(url);
                        ok = true;
                    }
                } catch (e) { ok = false; }
                if (!ok) ok = legacyCopy(url);

                if (ok) {
                    showToast('Request URL copied to clipboard', 'success');
                    if (btn) {
                        const original = btn.innerHTML;
                        btn.classList.add('is-success');
                        btn.innerHTML = svg(P.check);
                        setTimeout(() => { btn.innerHTML = original; btn.classList.remove('is-success'); }, 1200);
                    }
                } else {
                    showToast('Could not copy URL', 'error');
                }
            }
            function legacyCopy(text) {
                try {
                    const ta = document.createElement('textarea');
                    ta.value = text;
                    ta.style.position = 'fixed';
                    ta.style.opacity = '0';
                    document.body.appendChild(ta);
                    ta.select();
                    const ok = document.execCommand('copy');
                    ta.remove();
                    return ok;
                } catch (e) { return false; }
            }

            function testAPI(apiName) {
                window.open(endpointURL(apiName), '_blank', 'noopener');
            }

            // ---------- Popup ----------
            let isSaving = false;

            function isPopupOpen() {
                const popup = document.getElementById('popup');
                return popup && popup.classList.contains('is-open');
            }
            function openDialog() {
                document.getElementById('popup-overlay').classList.add('is-open');
                document.getElementById('popup').classList.add('is-open');
                document.body.style.overflow = 'hidden';
            }
            function setMode(isNew) {
                document.getElementById('popup-buttons').classList.toggle('is-new', isNew);
                document.getElementById('popup-title').textContent = isNew ? 'New API' : 'Edit API';
                resetDeleteButton();
            }
            function updateHint() {
                const name = document.getElementById('name').value.trim();
                document.getElementById('endpoint-hint').textContent = endpointPath(name);
            }

            function showPopup() {
                setMode(true);
                document.getElementById('name').value = '';
                document.getElementById('response').value = '';
                document.getElementById('file-name').value = '';
                updateHint();
                openDialog();
                document.getElementById('name').focus();
            }

            function closePopup() {
                document.getElementById('popup').classList.remove('is-open');
                document.getElementById('popup-overlay').classList.remove('is-open');
                document.body.style.overflow = '';
                resetDeleteButton();
                resetExpand();
            }

            function updateExpandButton(expanded) {
                const btn = document.getElementById('expand-btn');
                if (!btn) return;
                btn.innerHTML = svg(expanded ? P.minimize : P.maximize);
                btn.setAttribute('aria-label', expanded ? 'Collapse' : 'Expand');
                btn.title = expanded ? 'Collapse' : 'Expand';
            }
            function toggleExpand() {
                const expanded = document.getElementById('popup').classList.toggle('is-expanded');
                updateExpandButton(expanded);
            }
            function resetExpand() {
                document.getElementById('popup').classList.remove('is-expanded');
                updateExpandButton(false);
            }

            function editAPI(apiName) {
                fetch(`get.php?name=${encodeURIComponent(apiName)}&key=${encodeURIComponent(FAKEAPI.key)}&edit=1`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.error_code === 0) {
                            setMode(false);
                            document.getElementById('name').value = apiName;
                            document.getElementById('response').value = data.content;
                            document.getElementById('file-name').value = apiName;
                            updateHint();
                            openDialog();
                            document.getElementById('response').focus();
                        } else {
                            showToast(data.error_message, 'error');
                        }
                    })
                    .catch(() => showToast('Error fetching API data.', 'error'));
            }

            function formatJSON() {
                const textarea = document.getElementById('response');
                const value = textarea.value.trim();
                if (!value) { showToast('Nothing to format yet.', 'info'); return; }
                try {
                    textarea.value = JSON.stringify(JSON.parse(value), null, 2);
                    showToast('Formatted as JSON', 'success');
                } catch (e) {
                    showToast('Response is not valid JSON.', 'warning');
                }
            }

            function saveAPI() {
                if (isSaving) return;

                const name = document.getElementById('name').value.trim();
                const response = document.getElementById('response').value.trim();
                const fileName = document.getElementById('file-name').value.trim();

                if (!name || !response) {
                    showToast('Name and response are required.', 'warning');
                    return;
                }

                const formData = new FormData();
                formData.append('name', name);
                formData.append('response', response);
                formData.append('original_name', fileName);
                formData.append('key', FAKEAPI.key);

                isSaving = true;
                fetch('save.php', { method: 'POST', body: formData })
                    .then(response => response.json())
                    .then(data => {
                        if (data.error_code !== 0) {
                            throw new Error(data.error_message || 'Error saving API.');
                        }
                        // Update the in-memory list (handle rename + create).
                        const previous = fileName;
                        if (previous && previous !== name) {
                            apiNames = apiNames.filter(n => n !== previous);
                        }
                        if (!apiNames.includes(name)) {
                            apiNames.push(name);
                        }
                        renderList();
                        document.getElementById('file-name').value = name;
                        setMode(false);
                        showToast('API saved successfully!', 'success');
                    })
                    .catch(err => showToast(err.message || 'Error saving API.', 'error'))
                    .finally(() => { isSaving = false; });
            }

            // ---------- Delete (two-step confirm) ----------
            let deleteArmTimer = null;
            function resetDeleteButton() {
                const btn = document.getElementById('delete-btn');
                if (!btn) return;
                btn.dataset.armed = '';
                btn.classList.remove('is-armed');
                setDeleteLabel('Delete');
                if (deleteArmTimer) { clearTimeout(deleteArmTimer); deleteArmTimer = null; }
            }
            function setDeleteLabel(text) {
                const btn = document.getElementById('delete-btn');
                if (!btn) return;
                // The button has an SVG then a text node; rewrite the trailing text.
                const nodes = Array.from(btn.childNodes);
                const textNode = nodes.reverse().find(n => n.nodeType === 3 && n.textContent.trim().length);
                if (textNode) textNode.textContent = ` ${text}`;
                else btn.appendChild(document.createTextNode(` ${text}`));
            }

            function deleteAPI(btn) {
                const apiName = document.getElementById('file-name').value;
                if (!apiName) {
                    showToast('No API selected for deletion.', 'warning');
                    return;
                }

                if (btn && btn.dataset.armed !== 'yes') {
                    btn.dataset.armed = 'yes';
                    btn.classList.add('is-armed');
                    setDeleteLabel('Click again to confirm');
                    deleteArmTimer = setTimeout(resetDeleteButton, 3000);
                    return;
                }

                fetch(`delete.php?name=${encodeURIComponent(apiName)}&key=${encodeURIComponent(FAKEAPI.key)}`, { method: 'GET' })
                    .then(response => response.json())
                    .then(data => {
                        if (data && data.error_code !== 0) {
                            throw new Error(data.error_message || 'Error deleting API.');
                        }
                        apiNames = apiNames.filter(n => n !== apiName);
                        renderList();
                        closePopup();
                        showToast('API deleted successfully!', 'success');
                    })
                    .catch(err => showToast(err.message || 'Error deleting API.', 'error'));
            }

            // ---------- Global keyboard + form ----------
            document.getElementById('name').addEventListener('input', updateHint);

            document.getElementById('popup-form').addEventListener('submit', function (event) {
                event.preventDefault();
                saveAPI();
            });

            // Tab inserts two spaces inside the response editor.
            document.getElementById('response').addEventListener('keydown', function (event) {
                if (event.key !== 'Tab') return;
                event.preventDefault();
                const el = event.target;
                const start = el.selectionStart;
                const end = el.selectionEnd;
                el.value = el.value.slice(0, start) + '  ' + el.value.slice(end);
                el.selectionStart = el.selectionEnd = start + 2;
            });

            document.addEventListener('keydown', function (event) {
                if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 's' && isPopupOpen()) {
                    event.preventDefault();
                    saveAPI();
                    return;
                }
                if (event.key === 'Escape' && isPopupOpen()) {
                    closePopup();
                }
            });

            document.getElementById('popup-overlay').addEventListener('click', closePopup);

            // Initial paint.
            renderList();
        </script>
    <?php endif; ?>

    <script>
        // Theme toggle (shared by both views).
        (function () {
            const sunIcon = '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.9 4.9 1.4 1.4"/><path d="m17.7 17.7 1.4 1.4"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.3 17.7-1.4 1.4"/><path d="m19.1 4.9-1.4 1.4"/></svg>';
            const moonIcon = '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>';
            const toggle = document.getElementById('theme-toggle');
            function syncIcon() {
                if (!toggle) return;
                const dark = document.documentElement.dataset.theme === 'dark';
                toggle.innerHTML = dark ? sunIcon : moonIcon;
                toggle.title = dark ? 'Switch to light mode' : 'Switch to dark mode';
            }
            syncIcon();
            if (toggle) {
                toggle.addEventListener('click', function () {
                    const next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
                    document.documentElement.dataset.theme = next;
                    try { localStorage.setItem('fakeapi-theme', next); } catch (e) {}
                    syncIcon();
                });
            }
        })();
    </script>
</body>
</html>
