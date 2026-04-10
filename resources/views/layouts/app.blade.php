<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Ultimate Multi-Racing Tournament Management System - Manage racing tournaments, teams, and leaderboards.">
    <title>@yield('title', 'MultiRacing System') | MRS</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;700;900&family=Inter:wght@300;400;500;600;700&family=Rajdhani:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* ══════════════════════════════════════════════════════
           DESIGN TOKENS
        ══════════════════════════════════════════════════════ */
        :root {
            --red:          #e63946;
            --red-dark:     #b5202d;
            --red-glow:     rgba(230, 57, 70, 0.4);
            --orange:       #ff6b35;
            --cyan:         #00f5d4;
            --cyan-dark:    #00bbf9;
            --cyan-glow:    rgba(0, 245, 212, 0.3);
            --gold:         #ffd700;
            --gold-glow:    rgba(255, 215, 0, 0.3);

            --bg-base:      #060709;
            --bg-surface:   #0d0f14;
            --bg-card:      #111520;
            --bg-card-2:    #161b2e;
            --bg-input:     #0a0c13;

            --border:       rgba(255,255,255,0.06);
            --border-glow:  rgba(0, 245, 212, 0.25);

            --text-white:   #f0f2ff;
            --text-silver:  #a8b2d8;
            --text-muted:   #5a6480;

            --radius-sm:    8px;
            --radius-md:    14px;
            --radius-lg:    20px;
            --radius-xl:    28px;

            --transition:   all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            --shadow-glow-red:  0 0 30px rgba(230,57,70,0.2), 0 8px 32px rgba(0,0,0,0.5);
            --shadow-glow-cyan: 0 0 30px rgba(0,245,212,0.15), 0 8px 32px rgba(0,0,0,0.5);
        }

        /* ══════════════════════════════════════════════════════
           RESET AND BASE
        ══════════════════════════════════════════════════════ */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-base);
            color: var(--text-white);
            min-height: 100vh;
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* Animated background grid */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(0,245,212,0.025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0,245,212,0.025) 1px, transparent 1px);
            background-size: 60px 60px;
            pointer-events: none;
            z-index: 0;
        }

        /* Animated top speed line */
        body::after {
            content: '';
            position: fixed;
            top: 0; left: -100%;
            width: 300%;
            height: 2px;
            background: linear-gradient(90deg,
                transparent 0%,
                var(--cyan) 40%,
                var(--red) 60%,
                transparent 100%);
            animation: speed-sweep 7s ease-in-out infinite 2s;
            z-index: 9999;
            opacity: 0.7;
        }

        @keyframes speed-sweep {
            0%   { transform: translateX(-50%); opacity: 0; }
            10%  { opacity: 0.7; }
            90%  { opacity: 0.7; }
            100% { transform: translateX(80%); opacity: 0; }
        }

        /* ══════════════════════════════════════════════════════
           SCROLLBAR
        ══════════════════════════════════════════════════════ */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: var(--bg-base); }
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, var(--red), var(--cyan));
            border-radius: 10px;
        }

        /* ══════════════════════════════════════════════════════
           NAVBAR
        ══════════════════════════════════════════════════════ */
        .navbar {
            background: rgba(6,7,9,0.88) !important;
            backdrop-filter: blur(24px) saturate(180%);
            -webkit-backdrop-filter: blur(24px) saturate(180%);
            border-bottom: 1px solid var(--border) !important;
            box-shadow: 0 2px 40px rgba(0,0,0,0.6);
            padding: 0.7rem 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0; right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent 0%, var(--cyan) 40%, var(--red) 70%, transparent 100%);
            opacity: 0.35;
        }

        .navbar-brand {
            font-family: 'Orbitron', monospace;
            font-weight: 900;
            font-size: 1.2rem;
            letter-spacing: 2px;
            color: var(--text-white) !important;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-icon {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, var(--red), var(--red-dark));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            box-shadow: 0 0 16px var(--red-glow);
            flex-shrink: 0;
        }

        .brand-text span { color: var(--red); }

        .nav-link {
            color: var(--text-silver) !important;
            font-weight: 500;
            font-size: 0.875rem;
            letter-spacing: 0.4px;
            padding: 0.45rem 0.85rem !important;
            border-radius: var(--radius-sm);
            transition: var(--transition);
            position: relative;
        }

        .nav-link:hover {
            color: var(--cyan) !important;
            background: rgba(0,245,212,0.06);
        }

        .nav-link.active {
            color: var(--cyan) !important;
            background: rgba(0,245,212,0.08);
        }

        .navbar-toggler {
            border-color: var(--border) !important;
            padding: 4px 8px;
        }
        .navbar-toggler-icon { filter: invert(0.8); }

        /* Nav avatar */
        .nav-avatar {
            width: 34px; height: 34px;
            background: linear-gradient(135deg, var(--red), var(--red-dark));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            font-weight: 700;
            color: #fff;
            box-shadow: 0 0 14px var(--red-glow);
            border: 2px solid rgba(230,57,70,0.3);
            flex-shrink: 0;
        }

        /* Dropdown */
        .dropdown-menu {
            background: var(--bg-card-2) !important;
            border: 1px solid var(--border) !important;
            border-radius: var(--radius-md) !important;
            box-shadow: 0 20px 60px rgba(0,0,0,0.7) !important;
            padding: 0.5rem !important;
            backdrop-filter: blur(20px);
            min-width: 200px;
        }

        .dropdown-item {
            color: var(--text-silver) !important;
            border-radius: var(--radius-sm);
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
            transition: var(--transition);
        }

        .dropdown-item:hover {
            background: rgba(255,255,255,0.05) !important;
            color: var(--text-white) !important;
        }

        .dropdown-divider { border-color: var(--border) !important; }

        /* ══════════════════════════════════════════════════════
           CARDS - GLASSMORPHISM
        ══════════════════════════════════════════════════════ */
        .card {
            background: linear-gradient(145deg, rgba(17,21,32,0.97), rgba(13,15,20,0.92));
            border: 1px solid var(--border);
            border-radius: var(--radius-lg) !important;
            backdrop-filter: blur(20px);
            box-shadow: 0 4px 24px rgba(0,0,0,0.4);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.08), transparent);
        }

        .card:hover {
            border-color: rgba(0,245,212,0.14);
            box-shadow: 0 12px 40px rgba(0,0,0,0.55), 0 0 24px rgba(0,245,212,0.04);
            transform: translateY(-2px);
        }

        .card-header {
            background: linear-gradient(135deg, rgba(22,27,46,0.9), rgba(17,21,32,0.7)) !important;
            border-bottom: 1px solid var(--border) !important;
            border-radius: var(--radius-lg) var(--radius-lg) 0 0 !important;
            font-family: 'Orbitron', monospace;
            font-size: 0.75rem;
            letter-spacing: 2px;
            color: var(--text-silver) !important;
            padding: 1rem 1.5rem !important;
        }

        .card-body { padding: 1.5rem !important; }

        /* ══════════════════════════════════════════════════════
           STAT CARDS
        ══════════════════════════════════════════════════════ */
        .stat-card {
            border-radius: var(--radius-lg) !important;
            padding: 1.75rem;
            position: relative;
            overflow: hidden;
            transition: var(--transition);
            border: 1px solid rgba(255,255,255,0.05);
        }

        .stat-card::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.04) 0%, transparent 60%);
            pointer-events: none;
        }

        .stat-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.55);
        }

        .stat-card .icon {
            font-size: 3.2rem;
            opacity: 0.1;
            position: absolute;
            right: 1.2rem;
            bottom: 0.8rem;
            line-height: 1;
        }

        .stat-card h2 {
            font-family: 'Orbitron', monospace;
            font-size: 2.4rem;
            font-weight: 900;
            line-height: 1;
            margin-bottom: 0.4rem;
        }

        .stat-card .stat-label {
            font-size: 0.68rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-weight: 700;
            margin-bottom: 0.4rem;
            opacity: 0.7;
        }

        /* Pulse glow for active stat */
        .pulse-dot {
            display: inline-block;
            width: 8px; height: 8px;
            border-radius: 50%;
            background: var(--cyan);
            box-shadow: 0 0 8px var(--cyan);
            animation: pulse-anim 2s ease-in-out infinite;
            margin-right: 6px;
            vertical-align: middle;
        }

        @keyframes pulse-anim {
            0%, 100% { opacity: 1; transform: scale(1); }
            50%       { opacity: 0.35; transform: scale(0.65); }
        }

        /* ══════════════════════════════════════════════════════
           BUTTONS
        ══════════════════════════════════════════════════════ */
        .btn {
            border-radius: var(--radius-sm) !important;
            font-weight: 600;
            font-size: 0.875rem;
            letter-spacing: 0.3px;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        /* Red / Racing */
        .btn-racing {
            background: linear-gradient(135deg, var(--red) 0%, var(--red-dark) 100%);
            border: none;
            color: #fff;
            box-shadow: 0 4px 15px var(--red-glow);
        }

        .btn-racing:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px var(--red-glow);
            color: #fff;
        }

        .btn-racing:active { transform: translateY(0); }

        /* Cyan */
        .btn-cyan {
            background: linear-gradient(135deg, var(--cyan) 0%, var(--cyan-dark) 100%);
            border: none;
            color: #000;
            box-shadow: 0 4px 15px var(--cyan-glow);
            font-weight: 700;
        }

        .btn-cyan:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px var(--cyan-glow);
            color: #000;
        }

        /* Outlines */
        .btn-outline-racing {
            border: 1.5px solid var(--red) !important;
            color: var(--red) !important;
            background: transparent !important;
        }

        .btn-outline-racing:hover {
            background: var(--red) !important;
            color: #fff !important;
            box-shadow: 0 4px 15px var(--red-glow);
            transform: translateY(-1px);
        }

        .btn-outline-cyan {
            border: 1.5px solid var(--cyan) !important;
            color: var(--cyan) !important;
            background: transparent !important;
        }

        .btn-outline-cyan:hover {
            background: var(--cyan) !important;
            color: #000 !important;
            box-shadow: 0 4px 15px var(--cyan-glow);
            transform: translateY(-1px);
        }

        .btn-ghost {
            border: 1px solid var(--border) !important;
            color: var(--text-silver) !important;
            background: rgba(255,255,255,0.03) !important;
        }

        .btn-ghost:hover {
            background: rgba(255,255,255,0.07) !important;
            color: var(--text-white) !important;
            border-color: rgba(255,255,255,0.15) !important;
        }

        /* ══════════════════════════════════════════════════════
           TABLES
        ══════════════════════════════════════════════════════ */
        .table {
            color: var(--text-white);
            --bs-table-bg: transparent;
            --bs-table-hover-bg: rgba(0,245,212,0.03);
        }

        .table thead th {
            color: var(--cyan);
            font-family: 'Orbitron', monospace;
            font-size: 0.68rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            border-bottom: 1px solid rgba(0,245,212,0.2) !important;
            border-top: none;
            padding: 0.9rem 1rem;
            background: rgba(0,245,212,0.025);
            white-space: nowrap;
        }

        .table tbody td {
            border-color: var(--border);
            vertical-align: middle;
            padding: 0.85rem 1rem;
            font-size: 0.875rem;
            color: var(--text-silver);
        }

        .table tbody tr { transition: var(--transition); }
        .table tbody tr:hover td { color: var(--text-white); }
        .table tbody tr:last-child td { border-bottom: none; }

        /* ══════════════════════════════════════════════════════
           BADGES
        ══════════════════════════════════════════════════════ */
        .badge {
            font-weight: 600;
            font-size: 0.7rem;
            letter-spacing: 0.5px;
            padding: 0.4em 0.8em;
            border-radius: 6px;
        }

        /* Status badges - current and legacy naming */
        .badge-upcoming, .badge-status-upcoming {
            background: rgba(255,215,0,0.1);
            color: var(--gold);
            border: 1px solid rgba(255,215,0,0.2);
        }

        .badge-ongoing, .badge-status-ongoing {
            background: rgba(0,245,212,0.1);
            color: var(--cyan);
            border: 1px solid rgba(0,245,212,0.22);
        }

        .badge-completed, .badge-status-completed {
            background: rgba(100,116,139,0.12);
            color: #94a3b8;
            border: 1px solid rgba(100,116,139,0.2);
        }

        .badge-approved, .badge-status-approved {
            background: rgba(34,197,94,0.1);
            color: #4ade80;
            border: 1px solid rgba(34,197,94,0.2);
        }

        .badge-pending, .badge-status-pending {
            background: rgba(251,188,5,0.1);
            color: #fbbf04;
            border: 1px solid rgba(251,188,5,0.2);
        }

        .badge-rejected, .badge-status-rejected {
            background: rgba(230,57,70,0.1);
            color: var(--red);
            border: 1px solid rgba(230,57,70,0.2);
        }

        /* ══════════════════════════════════════════════════════
           FORM CONTROLS
        ══════════════════════════════════════════════════════ */
        .form-control,
        .form-select {
            background: var(--bg-input) !important;
            border: 1.5px solid rgba(255,255,255,0.07) !important;
            color: var(--text-white) !important;
            border-radius: var(--radius-sm) !important;
            padding: 0.65rem 0.9rem;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .form-control::placeholder { color: var(--text-muted) !important; }

        .form-control:focus,
        .form-select:focus {
            background: var(--bg-input) !important;
            border-color: var(--cyan) !important;
            box-shadow: 0 0 0 3px rgba(0,245,212,0.1), 0 0 16px rgba(0,245,212,0.06) !important;
            color: var(--text-white) !important;
            outline: none !important;
        }

        .form-select option {
            background: var(--bg-card-2);
            color: var(--text-white);
        }

        .form-label {
            color: var(--text-silver);
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            margin-bottom: 0.45rem;
        }

        .form-check-input {
            background-color: var(--bg-input) !important;
            border-color: rgba(255,255,255,0.18) !important;
        }

        .form-check-input:checked {
            background-color: var(--cyan) !important;
            border-color: var(--cyan) !important;
        }

        .form-check-label { color: var(--text-silver); font-size: 0.875rem; }

        /* Input groups */
        .input-group-text {
            background: rgba(0,245,212,0.05) !important;
            border: 1.5px solid rgba(255,255,255,0.07) !important;
            color: var(--cyan) !important;
        }

        /* ══════════════════════════════════════════════════════
           ALERTS
        ══════════════════════════════════════════════════════ */
        .alert {
            border-radius: var(--radius-md) !important;
            font-size: 0.875rem;
        }

        .alert-racing {
            background: rgba(230,57,70,0.08);
            border: 1px solid rgba(230,57,70,0.22) !important;
            color: #fca5a5;
        }

        .alert-success-dark {
            background: rgba(34,197,94,0.08);
            border: 1px solid rgba(34,197,94,0.22) !important;
            color: #86efac;
        }

        .alert-info-dark {
            background: rgba(0,245,212,0.07);
            border: 1px solid rgba(0,245,212,0.22) !important;
            color: var(--cyan);
        }

        .btn-close-white { filter: invert(1) grayscale(1); }

        /* ══════════════════════════════════════════════════════
           TYPOGRAPHY
        ══════════════════════════════════════════════════════ */
        .section-title {
            font-family: 'Orbitron', monospace;
            font-weight: 900;
            letter-spacing: 2px;
            background: linear-gradient(135deg, var(--text-white) 40%, var(--cyan));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .section-title.red-grad {
            background: linear-gradient(135deg, var(--text-white) 30%, var(--red));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .page-subtitle {
            color: var(--text-muted);
            font-size: 0.875rem;
        }

        .divider-glow {
            border: none;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--cyan), transparent);
            opacity: 0.22;
            margin: 1.5rem 0;
        }

        /* Animated gradient text */
        .gradient-text-animate {
            background: linear-gradient(270deg, var(--cyan), var(--red), var(--gold), var(--cyan));
            background-size: 400%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: gradient-shift 8s ease infinite;
        }

        @keyframes gradient-shift {
            0%, 100% { background-position: 0% 50%; }
            50%       { background-position: 100% 50%; }
        }

        /* ══════════════════════════════════════════════════════
           ADMIN SIDEBAR
        ══════════════════════════════════════════════════════ */
        .admin-sidebar {
            min-height: calc(100vh - 73px);
            background: linear-gradient(180deg, rgba(10,12,18,0.99), rgba(7,8,12,0.99));
            border-right: 1px solid var(--border);
            width: 240px;
            flex-shrink: 0;
        }

        .admin-sidebar .sidebar-label {
            font-size: 0.6rem;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            color: var(--text-muted);
            font-weight: 700;
            padding: 0.5rem 0.75rem;
        }

        .admin-sidebar .nav-link {
            border-radius: var(--radius-sm) !important;
            padding: 0.65rem 0.85rem !important;
            margin-bottom: 2px;
            display: flex !important;
            align-items: center;
            gap: 0.65rem;
            font-size: 0.88rem;
            font-weight: 500;
            color: var(--text-muted) !important;
            transition: var(--transition);
        }

        .admin-sidebar .nav-link:hover {
            color: var(--text-white) !important;
            background: rgba(255,255,255,0.05) !important;
        }

        .admin-sidebar .nav-link.active {
            background: linear-gradient(135deg, rgba(0,245,212,0.12), rgba(0,245,212,0.04)) !important;
            color: var(--cyan) !important;
            border: 1px solid rgba(0,245,212,0.15) !important;
        }

        /* Disable default nav underline on sidebar */
        .admin-sidebar .nav-link::after { display: none !important; }

        .admin-sidebar .nav-link i {
            font-size: 1rem;
            width: 18px;
            text-align: center;
        }

        .sidebar-admin-badge {
            background: linear-gradient(135deg, rgba(0,245,212,0.07), rgba(0,245,212,0.02));
            border: 1px solid rgba(0,245,212,0.12);
            border-radius: var(--radius-md);
            padding: 1rem;
            text-align: center;
        }

        /* ══════════════════════════════════════════════════════
           PAGINATION
        ══════════════════════════════════════════════════════ */
        .pagination .page-link {
            background: var(--bg-card) !important;
            border-color: var(--border) !important;
            color: var(--text-silver);
            border-radius: var(--radius-sm) !important;
            margin: 0 2px;
            font-size: 0.85rem;
            transition: var(--transition);
        }

        .pagination .page-link:hover {
            background: rgba(0,245,212,0.1) !important;
            border-color: rgba(0,245,212,0.3) !important;
            color: var(--cyan);
        }

        .pagination .active .page-link {
            background: linear-gradient(135deg, var(--red), var(--red-dark)) !important;
            border-color: var(--red) !important;
            color: #fff;
            box-shadow: 0 4px 12px var(--red-glow);
        }

        /* ══════════════════════════════════════════════════════
           LEADERBOARD RANKS
        ══════════════════════════════════════════════════════ */
        .rank-1 { color: var(--gold); font-weight: 900; text-shadow: 0 0 12px rgba(255,215,0,0.5); }
        .rank-2 { color: #c0c0c0; font-weight: 700; }
        .rank-3 { color: #cd7f32; font-weight: 700; }

        /* ══════════════════════════════════════════════════════
           FOOTER
        ══════════════════════════════════════════════════════ */
        footer {
            background: rgba(6,7,9,0.92);
            border-top: 1px solid var(--border);
            font-size: 0.8rem;
            color: var(--text-muted);
            position: relative;
        }

        footer::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent 0%, var(--red) 50%, transparent 100%);
            opacity: 0.28;
        }

        footer a { color: var(--text-muted); text-decoration: none; transition: color 0.2s; }
        footer a:hover { color: var(--cyan); }

        /* ══════════════════════════════════════════════════════
           UTILITY CLASSES
        ══════════════════════════════════════════════════════ */
        .text-cyan   { color: var(--cyan) !important; }
        .text-red    { color: var(--red) !important; }
        .text-gold   { color: var(--gold) !important; }
        .text-silver { color: var(--text-silver) !important; }
        .text-racing { color: var(--red) !important; }

        .bg-card  { background: var(--bg-card) !important; }
        .bg-card2 { background: var(--bg-card-2) !important; }

        .border-subtle { border-color: var(--border) !important; }

        .glow-cyan { box-shadow: 0 0 20px rgba(0,245,212,0.18) !important; }
        .glow-red  { box-shadow: 0 0 20px rgba(230,57,70,0.2) !important; }

        .font-orbitron { font-family: 'Orbitron', monospace !important; }

        .flash-container { padding: 0 1rem; margin-top: 0.75rem; }

        main { position: relative; z-index: 1; }

        @yield('extra-css')
    </style>
</head>
<body>

{{-- Navbar --}}
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid px-4">
        <a class="navbar-brand" href="{{ route('home') }}">
            <div class="brand-icon">
                <i class="bi bi-speedometer2"></i>
            </div>
            <span class="brand-text">Multi<span>Racing</span></span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-1 ms-3">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        <i class="bi bi-house me-1"></i>Home
                    </a>
                </li>
                @auth
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('tournaments.*') ? 'active' : '' }}" href="{{ route('tournaments.index') }}">
                        <i class="bi bi-trophy me-1"></i>Tournaments
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('teams.*') ? 'active' : '' }}" href="{{ route('teams.index') }}">
                        <i class="bi bi-people me-1"></i>Teams
                    </a>
                </li>
                @endauth
            </ul>

            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center gap-1">
                @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-racing btn-sm px-3" href="{{ route('register') }}">
                            <i class="bi bi-person-plus me-1"></i>Register
                        </a>
                    </li>
                @else
                    @if(auth()->user()->isAdmin())
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-shield-check me-1"></i>Admin Panel
                        </a>
                    </li>
                    @else
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}" href="{{ route('user.dashboard') }}">
                            <i class="bi bi-grid me-1"></i>Dashboard
                        </a>
                    </li>
                    @endif
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                            <div class="nav-avatar">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <span class="d-none d-md-inline" style="font-size:0.875rem">{{ auth()->user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <div class="px-3 py-2">
                                    <div style="font-size:0.82rem;font-weight:600;color:var(--text-white)">{{ auth()->user()->name }}</div>
                                    <div style="font-size:0.75rem;color:var(--text-muted)">{{ auth()->user()->email }}</div>
                                </div>
                            </li>
                            <li><hr class="dropdown-divider mx-2 my-1"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item" style="color:var(--red)">
                                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

{{-- Flash Messages --}}
@if(session('success'))
<div class="flash-container">
    <div class="alert alert-success-dark alert-dismissible fade show mt-2 mb-0" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
    </div>
</div>
@endif
@if(session('error'))
<div class="flash-container">
    <div class="alert alert-racing alert-dismissible fade show mt-2 mb-0" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
    </div>
</div>
@endif

{{-- Main Content --}}
<main>
    @yield('content')
</main>

{{-- Footer --}}
<footer class="py-4 mt-5 text-center">
    <div class="container">
        <div class="d-flex align-items-center justify-content-center gap-2 flex-wrap">
            <i class="bi bi-speedometer2" style="color:var(--red)"></i>
            <span>&#169; {{ date('Y') }} <strong style="color:var(--text-white)">MultiRacing System</strong></span>
            <span style="opacity:0.2">|</span>
            <span>MCA Lab Project &mdash; Laravel 12 &amp; MySQL</span>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('extra-js')
</body>
</html>
