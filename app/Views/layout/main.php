<?php
$uri = service('uri');
$segment1 = $uri->getSegment(1);
$isDashboard = $segment1 === '' || $segment1 === 'dashboard';
$isCourses = $segment1 === 'courses';

$sessionNotificationTimeout = (int) (session()->getFlashdata('notification_timeout') ?? 0);
$validationErrors = session('errors') ?? [];
$notifications = [];

if ($success = session()->getFlashdata('success')) {
    $notifications[] = [
        'type' => 'success',
        'title' => 'Saved successfully',
        'message' => $success,
        'duration' => $sessionNotificationTimeout > 0 ? $sessionNotificationTimeout : 4200,
    ];
}

if ($error = session()->getFlashdata('error')) {
    $notifications[] = [
        'type' => 'error',
        'title' => 'Something needs attention',
        'message' => $error,
        'duration' => $sessionNotificationTimeout > 0 ? $sessionNotificationTimeout : 6200,
    ];
}

if ($info = session()->getFlashdata('info')) {
    $notifications[] = [
        'type' => 'info',
        'title' => 'Update applied',
        'message' => $info,
        'duration' => $sessionNotificationTimeout > 0 ? $sessionNotificationTimeout : 4200,
    ];
}

if (!empty($validationErrors)) {
    $notifications[] = [
        'type' => 'error',
        'title' => 'Validation failed',
        'message' => 'Please review the highlighted fields and try again.',
        'items' => array_values($validationErrors),
        'duration' => $sessionNotificationTimeout > 0 ? $sessionNotificationTimeout : 7600,
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Course Management') ?> | Academic Control Center</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <style>
        :root {
            --bg: #f4ede4;
            --bg-soft: #fbf7f1;
            --surface: rgba(255, 253, 248, 0.78);
            --surface-strong: #fffdf9;
            --surface-dark: #101727;
            --line: rgba(29, 41, 57, 0.08);
            --line-strong: rgba(255, 255, 255, 0.12);
            --text: #162033;
            --muted: #6e768a;
            --muted-dark: rgba(255, 255, 255, 0.72);
            --accent: #ff7a59;
            --accent-2: #11b8c9;
            --accent-3: #f3b83d;
            --success: #189d6c;
            --danger: #df5a47;
            --shadow-xl: 0 30px 80px rgba(24, 27, 38, 0.14);
            --shadow-lg: 0 18px 40px rgba(24, 27, 38, 0.1);
            --shadow-sm: 0 10px 24px rgba(24, 27, 38, 0.08);
            --radius-xl: 28px;
            --radius-lg: 22px;
            --sidebar-width: 310px;
            --accent-gradient: linear-gradient(135deg, #ff7a59 0%, #f3b83d 45%, #11b8c9 100%);
            --accent-gradient-soft: linear-gradient(135deg, rgba(255, 122, 89, 0.18) 0%, rgba(243, 184, 61, 0.16) 45%, rgba(17, 184, 201, 0.2) 100%);
            --panel-gradient: linear-gradient(180deg, rgba(255, 255, 255, 0.86) 0%, rgba(255, 250, 244, 0.76) 100%);
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Manrope', sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at top left, rgba(255, 122, 89, 0.14), transparent 30%),
                radial-gradient(circle at top right, rgba(17, 184, 201, 0.14), transparent 25%),
                linear-gradient(180deg, #f7f1e8 0%, #f1e9df 100%);
            overflow-x: hidden;
        }

        body::before,
        body::after {
            content: "";
            position: fixed;
            width: 32rem;
            height: 32rem;
            border-radius: 50%;
            filter: blur(90px);
            opacity: 0.35;
            pointer-events: none;
            z-index: 0;
        }

        body::before {
            top: -10rem;
            right: -12rem;
            background: rgba(255, 122, 89, 0.22);
        }

        body::after {
            bottom: -12rem;
            left: -10rem;
            background: rgba(17, 184, 201, 0.18);
        }

        a {
            color: inherit;
        }

        img {
            max-width: 100%;
            display: block;
        }

        .app-shell {
            position: relative;
            z-index: 1;
        }

        .sidebar {
            position: fixed;
            top: 24px;
            left: 24px;
            bottom: 24px;
            width: var(--sidebar-width);
            padding: 1.35rem;
            border-radius: 32px;
            background: linear-gradient(180deg, rgba(16, 23, 39, 0.98) 0%, rgba(20, 31, 52, 0.96) 100%);
            box-shadow: var(--shadow-xl);
            color: white;
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
            border: 1px solid var(--line-strong);
            transition: transform 0.35s ease;
            z-index: 1200;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 0.95rem;
            padding: 0.75rem;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.06);
        }

        .brand-mark {
            width: 54px;
            height: 54px;
            border-radius: 18px;
            display: grid;
            place-items: center;
            background: var(--accent-gradient);
            color: #fff;
            font-size: 1.25rem;
            box-shadow: 0 18px 28px rgba(255, 122, 89, 0.32);
        }

        .brand-copy h1,
        .brand-copy p {
            margin: 0;
        }

        .brand-copy h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.1rem;
            font-weight: 700;
            letter-spacing: -0.03em;
        }

        .brand-copy p {
            color: var(--muted-dark);
            font-size: 0.8rem;
        }

        .sidebar-card {
            padding: 1rem 1.05rem;
            border-radius: 24px;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.08) 0%, rgba(255, 255, 255, 0.04) 100%);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .sidebar-card .eyebrow,
        .sidebar-card .metric-note {
            color: var(--muted-dark);
        }

        .sidebar-card .metric-value {
            color: white;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            margin-bottom: 0.8rem;
            padding: 0.35rem 0.7rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            gap: 0.5rem;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.9rem;
            padding: 0.95rem 1rem;
            border-radius: 18px;
            text-decoration: none;
            color: var(--muted-dark);
            background: transparent;
            border: 1px solid transparent;
            transition: transform 0.25s ease, background 0.25s ease, border-color 0.25s ease, color 0.25s ease;
        }

        .sidebar-link:hover,
        .sidebar-link:focus {
            color: #fff;
            transform: translateX(4px);
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(255, 255, 255, 0.06);
        }

        .sidebar-link.active {
            color: #fff;
            background: linear-gradient(135deg, rgba(255, 122, 89, 0.28), rgba(17, 184, 201, 0.22));
            border-color: rgba(255, 255, 255, 0.12);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.06);
        }

        .sidebar-link-main {
            display: flex;
            align-items: center;
            gap: 0.85rem;
        }

        .sidebar-icon {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            background: rgba(255, 255, 255, 0.08);
            font-size: 1rem;
        }

        .sidebar-label strong,
        .sidebar-label span {
            display: block;
        }

        .sidebar-label strong {
            font-size: 0.95rem;
            font-weight: 700;
        }

        .sidebar-label span {
            font-size: 0.76rem;
            color: rgba(255, 255, 255, 0.62);
        }

        .sidebar-link-badge {
            min-width: 2rem;
            padding: 0.28rem 0.55rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
            text-align: center;
            font-size: 0.74rem;
            font-weight: 700;
        }

        .sidebar-footer {
            margin-top: auto;
        }

        .sidebar-footer .sidebar-card {
            background: linear-gradient(180deg, rgba(255, 122, 89, 0.15) 0%, rgba(17, 184, 201, 0.08) 100%);
        }

        .main-content {
            margin-left: calc(var(--sidebar-width) + 48px);
            padding: 24px 24px 40px 0;
        }

        .content-shell {
            min-height: calc(100vh - 48px);
            border-radius: 38px;
            padding: 2rem;
            background: rgba(255, 252, 247, 0.58);
            border: 1px solid rgba(255, 255, 255, 0.7);
            box-shadow: var(--shadow-xl);
            backdrop-filter: blur(22px);
            position: relative;
        }

        .content-shell::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            background:
                linear-gradient(180deg, rgba(255, 255, 255, 0.38), transparent 20%),
                linear-gradient(90deg, rgba(255, 255, 255, 0.15), transparent 12%, transparent 88%, rgba(255, 255, 255, 0.1));
            pointer-events: none;
        }

        .content-shell > * {
            position: relative;
            z-index: 1;
        }

        .content-shell-tight {
            padding: 1.2rem 1.45rem 1.35rem;
        }

        .content-shell-tight .top-bar {
            gap: 0.85rem;
            margin-bottom: 0.8rem;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 1.25rem;
            margin-bottom: 1.75rem;
        }

        .header-copy {
            max-width: min(38rem, 100%);
        }

        .topbar-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-bottom: 0.9rem;
        }

        .meta-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.45rem 0.75rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.78);
            border: 1px solid var(--line);
            color: var(--muted);
            font-size: 0.8rem;
            font-weight: 700;
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.04);
        }

        .page-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: clamp(2rem, 4vw, 3rem);
            line-height: 1;
            margin: 0 0 0.45rem;
            letter-spacing: -0.05em;
        }

        .page-subtitle {
            margin: 0;
            max-width: 46rem;
            color: var(--muted);
            font-size: 1rem;
        }

        .multi-line-subtext span {
            display: block;
            line-height: 1.6;
        }

        /* Hide any leftover header stats block from earlier iterations */
        .header-stats,
        .header-stat-pill,
        .header-stat-icon,
        .header-stat-copy,
        .header-stat-value,
        .header-stat-label {
            display: none !important;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 0.9rem;
        }

        .user-chip {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            padding: 0.7rem 0.85rem;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.88);
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: var(--shadow-sm);
        }

        .user-chip img {
            width: 48px;
            height: 48px;
            border-radius: 16px;
            object-fit: cover;
            border: 3px solid rgba(255, 122, 89, 0.18);
        }

        .user-chip strong,
        .user-chip span {
            display: block;
        }

        .user-chip strong {
            font-size: 0.9rem;
        }

        .user-chip span {
            color: var(--muted);
            font-size: 0.78rem;
        }

        .menu-toggle {
            display: none;
            width: 48px;
            height: 48px;
            border: 0;
            border-radius: 16px;
            background: var(--surface-dark);
            color: #fff;
            box-shadow: var(--shadow-lg);
        }

        .overlay {
            position: fixed;
            inset: 0;
            background: rgba(7, 10, 18, 0.52);
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.25s ease, visibility 0.25s ease;
            z-index: 1100;
        }

        .overlay.show {
            opacity: 1;
            visibility: visible;
        }

        .panel,
        .table-shell,
        .hero-surface,
        .metric-card,
        .info-card {
            background: var(--panel-gradient);
            border: 1px solid rgba(255, 255, 255, 0.82);
            box-shadow: var(--shadow-lg);
            backdrop-filter: blur(18px);
        }

        .panel,
        .table-shell,
        .info-card {
            border-radius: var(--radius-lg);
        }

        .hero-surface {
            border-radius: calc(var(--radius-xl) + 4px);
            padding: 1.6rem;
            overflow: hidden;
            position: relative;
        }

        .hero-surface::after {
            content: "";
            position: absolute;
            inset: auto -4rem -7rem auto;
            width: 16rem;
            height: 16rem;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(17, 184, 201, 0.18), transparent 62%);
        }

        .hero-surface::before {
            content: "";
            position: absolute;
            inset: -7rem auto auto -6rem;
            width: 18rem;
            height: 18rem;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 122, 89, 0.18), transparent 58%);
        }

        .metric-grid {
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            gap: 1rem;
        }

        .metric-grid > * {
            min-width: 0;
        }

        .metric-card {
            border-radius: 26px;
            padding: 1.3rem 1.25rem 1.15rem;
            position: relative;
            overflow: hidden;
            isolation: isolate;
            border: 1px solid rgba(255, 255, 255, 0.92);
            box-shadow:
                0 24px 54px rgba(20, 24, 38, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.78);
            transition: transform 0.28s ease, box-shadow 0.28s ease, border-color 0.28s ease;
        }

        .metric-card:hover {
            transform: translateY(-6px);
            box-shadow:
                0 30px 60px rgba(20, 24, 38, 0.14),
                0 0 0 1px rgba(255, 255, 255, 0.85),
                inset 0 1px 0 rgba(255, 255, 255, 0.9);
        }

        .metric-card::before,
        .metric-card::after {
            content: "";
            position: absolute;
            inset: auto;
            pointer-events: none;
            z-index: -1;
        }

        .metric-card::before {
            width: 180px;
            height: 180px;
            top: -82px;
            right: -72px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.92), rgba(255, 255, 255, 0));
            opacity: 0.7;
        }

        .metric-card::after {
            top: -26px;
            right: 18px;
            width: 86px;
            height: 86px;
            border-radius: 24px;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.55), rgba(255, 255, 255, 0.08));
            transform: rotate(20deg);
            opacity: 0.75;
        }

        .metric-icon {
            width: 56px;
            height: 56px;
            display: grid;
            place-items: center;
            border-radius: 20px;
            background: var(--accent-gradient-soft);
            color: var(--text);
            font-size: 1.15rem;
            margin-bottom: 1.1rem;
            box-shadow:
                0 16px 32px rgba(255, 122, 89, 0.16),
                inset 0 1px 0 rgba(255, 255, 255, 0.68);
        }

        .metric-value {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 2.5rem;
            line-height: 1;
            margin: 0 0 0.35rem;
            letter-spacing: -0.05em;
        }

        .metric-label {
            margin: 0;
            font-size: 0.92rem;
            font-weight: 700;
            color: rgba(22, 32, 51, 0.9);
        }

        .metric-note {
            margin: 0.65rem 0 0;
            color: var(--muted);
            font-size: 0.82rem;
        }

        .metric-progress {
            height: 0.5rem;
            border-radius: 999px;
            background: rgba(22, 32, 51, 0.07);
            overflow: hidden;
            margin-top: 1.15rem;
            box-shadow: inset 0 1px 2px rgba(22, 32, 51, 0.06);
        }

        .metric-progress span {
            display: block;
            height: 100%;
            border-radius: inherit;
            background: var(--accent-gradient);
            box-shadow: 0 0 18px rgba(17, 184, 201, 0.26);
        }



        .metric-card-total {
            background:
                radial-gradient(circle at top right, rgba(17, 184, 201, 0.14), transparent 34%),
                radial-gradient(circle at top left, rgba(255, 122, 89, 0.16), transparent 28%),
                linear-gradient(180deg, rgba(255, 255, 255, 0.95), rgba(255, 249, 243, 0.88));
        }

        .metric-card-active {
            background:
                radial-gradient(circle at top right, rgba(69, 211, 154, 0.2), transparent 32%),
                radial-gradient(circle at top left, rgba(17, 184, 201, 0.13), transparent 26%),
                linear-gradient(180deg, rgba(255, 255, 255, 0.95), rgba(247, 255, 251, 0.9));
        }

        .metric-card-inactive {
            background:
                radial-gradient(circle at top right, rgba(255, 151, 112, 0.2), transparent 32%),
                radial-gradient(circle at top left, rgba(223, 90, 71, 0.12), transparent 28%),
                linear-gradient(180deg, rgba(255, 255, 255, 0.95), rgba(255, 248, 244, 0.9));
        }

        .section-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .section-title h2,
        .section-title h3 {
            font-family: 'Space Grotesk', sans-serif;
            margin: 0;
            letter-spacing: -0.04em;
            font-size: clamp(1.55rem, 2vw, 2rem);
        }

        .section-title p {
            margin: 0.35rem 0 0;
            color: var(--muted);
            font-size: 0.92rem;
        }

        .chip {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.45rem 0.75rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.72);
            border: 1px solid var(--line);
            color: var(--muted);
            font-size: 0.78rem;
            font-weight: 700;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.5rem 0.75rem;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.02em;
        }

        .status-badge.is-active {
            background: rgba(24, 157, 108, 0.12);
            color: var(--success);
        }

        .status-badge.is-inactive {
            background: rgba(223, 90, 71, 0.12);
            color: var(--danger);
        }

        .btn {
            border-radius: 16px;
            font-weight: 800;
            padding: 0.8rem 1.15rem;
            border: none;
            transition: transform 0.24s ease, box-shadow 0.24s ease, background 0.24s ease, color 0.24s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-primary {
            background: var(--accent-gradient);
            color: #fff;
            box-shadow: 0 18px 28px rgba(255, 122, 89, 0.24);
        }

        .btn-primary:hover,
        .btn-primary:focus {
            color: #fff;
            box-shadow: 0 22px 34px rgba(255, 122, 89, 0.3);
        }

        .btn-light,
        .btn-outline-secondary {
            background: rgba(255, 255, 255, 0.82);
            color: var(--text);
            border: 1px solid var(--line);
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.05);
        }

        .btn-soft {
            background: rgba(17, 184, 201, 0.12);
            color: #0c7280;
        }

        .btn-ghost {
            background: rgba(16, 23, 39, 0.06);
            color: var(--text);
        }

        .btn-action {
            width: 42px;
            height: 42px;
            padding: 0;
            display: inline-grid;
            place-items: center;
            border-radius: 14px;
            text-decoration: none;
            border: none;
            box-shadow: none;
        }

        .btn-edit {
            background: rgba(17, 184, 201, 0.12);
            color: #0c7280;
        }

        .btn-preview {
            background: rgba(111, 124, 246, 0.12);
            color: #4b59d4;
        }

        .btn-delete {
            background: rgba(223, 90, 71, 0.12);
            color: var(--danger);
        }

        .btn-action:hover {
            transform: translateY(-2px);
        }

        .table-shell {
            padding: 1.3rem;
        }

        .table {
            --bs-table-bg: transparent;
            margin-bottom: 0;
        }

        .table thead th {
            padding: 1rem 1rem 1.1rem;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.09em;
            font-size: 0.72rem;
            border-bottom: 1px solid rgba(22, 32, 51, 0.08);
            background: rgba(255, 255, 255, 0.4);
        }

        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-color: rgba(22, 32, 51, 0.07);
        }

        .table tbody tr {
            transition: background 0.2s ease;
        }

        .table tbody tr:hover {
            background: rgba(255, 255, 255, 0.48);
        }

        .course-code {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.45rem 0.7rem;
            border-radius: 14px;
            background: rgba(255, 122, 89, 0.1);
            color: #ca5a3f;
            font-weight: 800;
        }

        .course-name {
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .subtext {
            color: var(--muted);
            font-size: 0.84rem;
        }

        .panel {
            padding: 1.35rem;
        }

        .dashboard-visual-panel {
            position: relative;
            overflow: hidden;
            border-radius: 30px;
            background:
                radial-gradient(circle at top right, rgba(17, 184, 201, 0.11), transparent 28%),
                radial-gradient(circle at top left, rgba(255, 122, 89, 0.12), transparent 24%),
                linear-gradient(180deg, rgba(255, 255, 255, 0.95), rgba(255, 250, 245, 0.9));
            border: 1px solid rgba(255, 255, 255, 0.92);
            box-shadow:
                0 24px 56px rgba(20, 24, 38, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.8);
        }

        .dashboard-visual-panel::before {
            content: "";
            position: absolute;
            top: -90px;
            right: -70px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.72), rgba(255, 255, 255, 0));
            pointer-events: none;
        }

        .chart-wrap {
            position: relative;
            height: 310px;
            padding: 0.85rem 0.55rem 0.15rem;
        }

        .chart-wrap-glow::before {
            content: "";
            position: absolute;
            inset: 12% 18% auto 18%;
            height: 44%;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(17, 184, 201, 0.1), rgba(255, 122, 89, 0.06) 45%, transparent 72%);
            filter: blur(30px);
            pointer-events: none;
        }

        .info-card {
            padding: 1.2rem;
        }

        .info-list {
            display: grid;
            gap: 0.8rem;
        }

        .info-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 0.85rem 0.95rem;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.56);
            border: 1px solid rgba(22, 32, 51, 0.06);
        }

        .info-row strong,
        .info-row span {
            display: block;
        }

        .info-row span {
            color: var(--muted);
            font-size: 0.8rem;
        }

        .form-shell {
            display: grid;
            grid-template-columns: minmax(0, 1.2fr) minmax(280px, 0.8fr);
            gap: 1.25rem;
        }

        .form-panel,
        .side-panel {
            padding: 1.45rem;
            border-radius: var(--radius-xl);
            background: var(--panel-gradient);
            border: 1px solid rgba(255, 255, 255, 0.82);
            box-shadow: var(--shadow-lg);
            backdrop-filter: blur(18px);
        }

        .field-grid {
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            gap: 1rem;
        }

        .field-card {
            grid-column: span 6;
            padding: 1rem;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.56);
            border: 1px solid rgba(22, 32, 51, 0.06);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.55);
        }

        .field-card.span-full {
            grid-column: 1 / -1;
        }

        .field-label {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: 0.6rem;
        }

        .field-label label {
            margin: 0;
            font-size: 0.86rem;
            font-weight: 800;
        }

        .field-hint {
            color: var(--muted);
            font-size: 0.76rem;
        }

        .form-control,
        .form-select {
            border-radius: 16px;
            border: 1px solid rgba(22, 32, 51, 0.1);
            background: rgba(255, 255, 255, 0.9);
            color: var(--text);
            padding: 0.9rem 1rem;
            min-height: 54px;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.5);
        }

        .compact-filter-control {
            min-height: 46px;
            padding-top: 0.7rem;
            padding-bottom: 0.7rem;
            border-radius: 14px;
        }

        .compact-department-filter {
            min-height: 42px;
            padding-top: 0.55rem;
            padding-bottom: 0.55rem;
            font-size: 0.95rem;
        }

        .compact-search-filter {
            min-height: 42px;
            padding-top: 0.55rem;
            padding-bottom: 0.55rem;
            font-size: 0.95rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: rgba(17, 184, 201, 0.55);
            box-shadow: 0 0 0 0.25rem rgba(17, 184, 201, 0.12);
            background: #fff;
        }

        .form-control[readonly] {
            background: rgba(22, 32, 51, 0.06);
            color: var(--muted);
        }

        .form-control.is-invalid,
        .form-select.is-invalid {
            border-color: rgba(223, 90, 71, 0.7);
            background-image: none;
        }

        .invalid-feedback {
            font-size: 0.76rem;
            font-weight: 700;
        }

        .preview-card {
            padding: 1.2rem;
            border-radius: 26px;
            background: linear-gradient(145deg, rgba(16, 23, 39, 0.96), rgba(25, 38, 61, 0.94));
            color: white;
            box-shadow: 0 25px 45px rgba(16, 23, 39, 0.28);
        }

        .preview-code {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.7rem 0.9rem;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.08);
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.15rem;
            font-weight: 700;
            letter-spacing: -0.04em;
        }

        .preview-meta {
            display: grid;
            gap: 0.8rem;
            margin-top: 1rem;
        }

        .preview-meta-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 0.75rem 0.85rem;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.06);
            color: rgba(255, 255, 255, 0.86);
        }

        .preview-meta-item span {
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.62);
        }

        .empty-state {
            padding: 2.5rem 1.5rem;
            text-align: center;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.5);
            border: 1px dashed rgba(22, 32, 51, 0.14);
        }

        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 1rem;
        }

        .dataTables_wrapper .dataTables_length label,
        .dataTables_wrapper .dataTables_filter label,
        .dataTables_wrapper .dataTables_info {
            color: var(--muted);
            font-size: 0.85rem;
            font-weight: 700;
        }

        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            border-radius: 14px;
            border: 1px solid rgba(22, 32, 51, 0.1);
            background: rgba(255, 255, 255, 0.86);
            min-height: 42px;
            padding: 0.45rem 0.8rem;
        }

        .dataTables_wrapper .dataTables_filter input {
            min-width: 240px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            margin: 0 0.2rem !important;
            padding: 0.5rem 0.85rem !important;
            border: none !important;
            border-radius: 12px !important;
            background: rgba(255, 255, 255, 0.78) !important;
            color: var(--muted) !important;
            font-weight: 800 !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            color: #fff !important;
            background: var(--accent-gradient) !important;
            box-shadow: 0 12px 24px rgba(255, 122, 89, 0.22);
        }

        .modern-toast {
            min-width: 320px;
            max-width: 360px;
            padding: 0.95rem;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid rgba(255, 255, 255, 0.88);
            box-shadow: var(--shadow-lg);
            display: flex;
            align-items: flex-start;
            gap: 0.8rem;
            transform: translateX(120%);
            transition: transform 0.4s ease, opacity 0.3s ease;
            overflow: hidden;
            position: relative;
            opacity: 0;
        }

        .modern-toast.show {
            transform: translateX(0);
            opacity: 1;
        }

        .modern-toast::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 4px;
            background: var(--accent-gradient);
            transform-origin: left center;
            animation: toast-timer var(--toast-duration, 4200ms) linear forwards;
        }

        .modern-toast.success::after {
            background: linear-gradient(90deg, #189d6c, #45d39a);
        }

        .modern-toast.error::after {
            background: linear-gradient(90deg, #df5a47, #ff9770);
        }

        .modern-toast.info::after {
            background: linear-gradient(90deg, #11b8c9, #7ad6df);
        }

        .toast-icon {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            color: #fff;
            flex-shrink: 0;
            box-shadow: var(--shadow-sm);
        }

        .modern-toast.success .toast-icon {
            background: linear-gradient(135deg, #189d6c, #45d39a);
        }

        .modern-toast.error .toast-icon {
            background: linear-gradient(135deg, #df5a47, #ff9770);
        }

        .modern-toast.info .toast-icon {
            background: linear-gradient(135deg, #11b8c9, #7ad6df);
        }

        .toast-title {
            font-weight: 800;
            margin-bottom: 0.2rem;
        }

        .toast-message {
            color: var(--muted);
            font-size: 0.86rem;
        }

        .toast-list {
            margin: 0.45rem 0 0;
            padding-left: 1rem;
            color: var(--muted);
            font-size: 0.82rem;
        }

        .toast-list li + li {
            margin-top: 0.2rem;
        }

        .modern-toast.is-hiding {
            transform: translateX(120%);
            opacity: 0;
        }

        .confirm-backdrop {
            position: fixed;
            inset: 0;
            display: grid;
            place-items: center;
            padding: 1rem;
            background: rgba(7, 10, 18, 0.55);
            backdrop-filter: blur(8px);
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.25s ease, visibility 0.25s ease;
            z-index: 1500;
        }

        .confirm-backdrop.show {
            opacity: 1;
            visibility: visible;
        }

        .confirm-dialog {
            width: min(460px, calc(100vw - 2rem));
            padding: 1.25rem;
            border-radius: 28px;
            background: rgba(255, 252, 247, 0.96);
            border: 1px solid rgba(255, 255, 255, 0.92);
            box-shadow: 0 28px 60px rgba(16, 23, 39, 0.26);
            transform: translateY(24px) scale(0.96);
            transition: transform 0.28s ease;
        }

        .confirm-backdrop.show .confirm-dialog {
            transform: translateY(0) scale(1);
        }

        .confirm-head {
            display: flex;
            align-items: flex-start;
            gap: 0.9rem;
            margin-bottom: 1rem;
        }

        .confirm-icon {
            width: 52px;
            height: 52px;
            border-radius: 18px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, rgba(223, 90, 71, 0.15), rgba(255, 151, 112, 0.18));
            color: var(--danger);
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .confirm-title {
            margin: 0 0 0.3rem;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.3rem;
            letter-spacing: -0.04em;
        }

        .confirm-text {
            margin: 0;
            color: var(--muted);
            line-height: 1.6;
        }

        .confirm-actions {
            display: flex;
            justify-content: flex-end;
            gap: 0.75rem;
            margin-top: 1.4rem;
        }

        .preview-backdrop {
            position: fixed;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            background: rgba(7, 10, 18, 0.55);
            backdrop-filter: blur(8px);
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.25s ease, visibility 0.25s ease;
            z-index: 1500;
            overflow-y: auto;
        }

        .preview-backdrop.show {
            opacity: 1;
            visibility: visible;
        }

        .preview-dialog {
            width: min(760px, calc(100vw - 3rem));
            max-height: calc(100vh - 3rem);
            padding: 1.45rem;
            border-radius: 32px;
            background:
                radial-gradient(circle at top right, rgba(17, 184, 201, 0.12), transparent 24%),
                radial-gradient(circle at top left, rgba(255, 122, 89, 0.14), transparent 26%),
                rgba(255, 252, 247, 0.98);
            border: 1px solid rgba(255, 255, 255, 0.92);
            box-shadow: 0 28px 60px rgba(16, 23, 39, 0.26);
            transform: translateY(24px) scale(0.96);
            transition: transform 0.28s ease;
            overflow-y: auto;
        }

        .preview-backdrop.show .preview-dialog {
            transform: translateY(0) scale(1);
        }

        .preview-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.25rem;
        }

        .preview-head-main {
            display: flex;
            align-items: flex-start;
            gap: 0.95rem;
        }

        .preview-mark {
            width: 56px;
            height: 56px;
            border-radius: 18px;
            display: grid;
            place-items: center;
            background: var(--accent-gradient-soft);
            color: var(--text);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.6);
            flex-shrink: 0;
        }

        .preview-title {
            margin: 0;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.3rem;
            letter-spacing: -0.04em;
        }

        .preview-close {
            width: 42px;
            height: 42px;
            padding: 0;
            border: 1px solid var(--line);
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.82);
            color: var(--text);
            display: grid;
            place-items: center;
        }

        .preview-hero {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1rem 1.1rem;
            border-radius: 24px;
            background: linear-gradient(135deg, rgba(16, 23, 39, 0.96), rgba(26, 39, 62, 0.94));
            color: white;
            box-shadow: 0 20px 36px rgba(16, 23, 39, 0.22);
            margin-bottom: 1rem;
        }

        .preview-hero-label {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.35rem 0.7rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 0.6rem;
        }

        .preview-hero-code {
            margin: 0;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.4rem;
            letter-spacing: -0.04em;
        }

        .preview-hero-name {
            margin: 0.2rem 0 0;
            color: rgba(255, 255, 255, 0.82);
            font-size: 0.95rem;
        }

        .preview-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.65rem 0.9rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
            font-weight: 800;
            white-space: nowrap;
        }

        .preview-status-pill.is-active {
            color: #73dfb1;
        }

        .preview-status-pill.is-inactive {
            color: #ffad9a;
        }

        .preview-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.9rem;
        }

        .preview-data-card {
            padding: 1rem 1.05rem;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.68);
            border: 1px solid rgba(22, 32, 51, 0.06);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.55);
        }

        .preview-data-card span,
        .preview-data-card strong {
            display: block;
        }

        .preview-data-card span {
            color: var(--muted);
            font-size: 0.82rem;
            margin-bottom: 0.35rem;
        }

        .preview-data-card strong {
            font-size: 1.05rem;
            letter-spacing: -0.02em;
        }

        .preview-data-card.is-wide {
            grid-column: 1 / -1;
        }

        @keyframes toast-timer {
            from {
                transform: scaleX(1);
            }
            to {
                transform: scaleX(0);
            }
        }

        @media (max-width: 1199.98px) {
            .form-shell {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 991.98px) {
            .sidebar {
                top: 0;
                left: 0;
                bottom: 0;
                border-radius: 0 30px 30px 0;
                transform: translateX(-110%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                padding: 16px;
            }

            .content-shell {
                min-height: calc(100vh - 32px);
                border-radius: 28px;
                padding: 1.3rem;
            }

            .menu-toggle {
                display: inline-grid;
                place-items: center;
            }

            .top-bar {
                flex-direction: column;
                align-items: stretch;
            }

            .header-actions {
                justify-content: space-between;
            }


        }

        @media (max-width: 767.98px) {
            .metric-grid,
            .field-grid {
                grid-template-columns: 1fr;
            }

            .metric-grid > * {
                grid-column: 1 / -1 !important;
            }

            .field-card {
                grid-column: span 1;
            }

            .page-title {
                font-size: 2.3rem;
            }

            .user-chip .copy {
                display: none;
            }

            .table-shell {
                padding: 1rem;
            }



            .modern-toast {
                min-width: 0;
                width: calc(100vw - 2rem);
            }

            .preview-backdrop {
                align-items: flex-start;
                padding: 1rem;
            }

            .preview-dialog {
                width: 100%;
                max-height: calc(100vh - 2rem);
                border-radius: 26px;
            }

            .preview-hero {
                flex-direction: column;
                align-items: flex-start;
            }

            .preview-grid {
                grid-template-columns: 1fr;
            }

            .preview-data-card.is-wide {
                grid-column: auto;
            }
        }
    </style>
</head>
<body>
<div class="app-shell">
    <div class="overlay" id="pageOverlay"></div>

    <div id="toast-container" class="position-fixed top-0 end-0 p-3 p-md-4" style="z-index: 1400;">
        <?php foreach ($notifications as $notification): ?>
            <div
                class="modern-toast <?= esc($notification['type']) ?> show mb-3"
                role="alert"
                data-duration="<?= esc((string) ($notification['duration'] ?? 4200)) ?>"
                style="--toast-duration: <?= esc((string) ($notification['duration'] ?? 4200)) ?>ms;"
            >
                <div class="toast-icon">
                    <i class="fas <?= $notification['type'] === 'success' ? 'fa-check' : ($notification['type'] === 'info' ? 'fa-circle-info' : 'fa-triangle-exclamation') ?>"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="toast-title"><?= esc($notification['title']) ?></div>
                    <div class="toast-message"><?= esc($notification['message']) ?></div>
                    <?php if (!empty($notification['items'])): ?>
                        <ul class="toast-list">
                            <?php foreach ($notification['items'] as $item): ?>
                                <li><?= esc($item) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
                <button type="button" class="btn-close" aria-label="Close"></button>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="confirm-backdrop" id="confirmBackdrop" aria-hidden="true">
        <div class="confirm-dialog" role="dialog" aria-modal="true" aria-labelledby="confirmTitle" aria-describedby="confirmText">
            <div class="confirm-head">
                <div class="confirm-icon">
                    <i class="fas fa-trash-can"></i>
                </div>
                <div>
                    <h2 class="confirm-title" id="confirmTitle">Confirm action</h2>
                    <p class="confirm-text" id="confirmText">Are you sure you want to continue?</p>
                </div>
            </div>
            <div class="confirm-actions">
                <button type="button" class="btn btn-light" id="confirmCancel">Cancel</button>
                <button type="button" class="btn btn-primary" id="confirmAccept">Continue</button>
            </div>
        </div>
    </div>
    <aside class="sidebar" id="appSidebar">
        <div class="sidebar-brand">
            <div class="brand-mark">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <div class="brand-copy">
                <h1>Nova Campus</h1>
                <p>Academic control center</p>
            </div>
        </div>

        <ul class="sidebar-menu">
            <li>
                <a href="<?= base_url('dashboard') ?>" class="sidebar-link <?= $isDashboard ? 'active' : '' ?>">
                    <div class="sidebar-link-main">
                        <div class="sidebar-icon"><i class="fas fa-chart-line"></i></div>
                        <div class="sidebar-label">
                            <strong>Dashboard</strong>
                            <span>Trends, charts, and highlights</span>
                        </div>
                    </div>
                    <div class="sidebar-link-badge">01</div>
                </a>
            </li>
            <li>
                <a href="<?= base_url('courses') ?>" class="sidebar-link <?= $isCourses ? 'active' : '' ?>">
                    <div class="sidebar-link-main">
                        <div class="sidebar-icon"><i class="fas fa-book-open"></i></div>
                        <div class="sidebar-label">
                            <strong>Courses</strong>
                            <span>Manage curriculum records</span>
                        </div>
                    </div>
                    <div class="sidebar-link-badge">02</div>
                </a>
            </li>
        </ul>
    </aside>

    <main class="main-content">
        <div class="content-shell<?= $isCourses ? ' content-shell-tight' : '' ?>">
            <div class="top-bar">
                <div class="header-copy">
                    <h1 class="page-title"><?= esc($title ?? 'Dashboard') ?></h1>
                    <?php if (!empty($pageSubtitle ?? null)): ?>
                        <p class="page-subtitle"><?= esc($pageSubtitle) ?></p>
                    <?php endif; ?>
                </div>

                <div class="header-actions">
                    <button class="menu-toggle" id="menuToggle" type="button" aria-label="Toggle menu">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="user-chip">
                        <img src="https://ui-avatars.com/api/?name=Academic+Admin&background=101727&color=fff" alt="Academic Admin">
                        <div class="copy">
                            <strong>Academic Admin</strong>
                            <span>Admin</span>
                        </div>
                    </div>
                </div>
            </div>

            <?= $this->renderSection('content') ?>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function dismissToast(toast) {
        if (!toast || toast.dataset.dismissed === 'true') {
            return;
        }

        toast.dataset.dismissed = 'true';
        toast.classList.add('is-hiding');
        setTimeout(() => toast.remove(), 350);
    }

    document.querySelectorAll('.modern-toast').forEach((toast) => {
        const closeButton = toast.querySelector('.btn-close');
        const duration = Number(toast.dataset.duration || 4200);

        if (closeButton) {
            closeButton.addEventListener('click', () => dismissToast(toast));
        }

        window.setTimeout(() => dismissToast(toast), duration);
    });

    const menuToggle = document.getElementById('menuToggle');
    const pageOverlay = document.getElementById('pageOverlay');
    const appSidebar = document.getElementById('appSidebar');
    const confirmBackdrop = document.getElementById('confirmBackdrop');
    const confirmTitle = document.getElementById('confirmTitle');
    const confirmText = document.getElementById('confirmText');
    const confirmCancel = document.getElementById('confirmCancel');
    const confirmAccept = document.getElementById('confirmAccept');
    let pendingConfirmForm = null;

    function closeSidebar() {
        appSidebar.classList.remove('open');
        pageOverlay.classList.remove('show');
    }

    function toggleSidebar() {
        appSidebar.classList.toggle('open');
        pageOverlay.classList.toggle('show');
    }

    if (menuToggle) {
        menuToggle.addEventListener('click', toggleSidebar);
    }

    if (pageOverlay) {
        pageOverlay.addEventListener('click', closeSidebar);
    }

    window.addEventListener('resize', () => {
        if (window.innerWidth > 991) {
            closeSidebar();
        }
    });

    function closeConfirmDialog() {
        confirmBackdrop.classList.remove('show');
        confirmBackdrop.setAttribute('aria-hidden', 'true');
        pendingConfirmForm = null;
    }

    function openConfirmDialog(form) {
        pendingConfirmForm = form;
        confirmTitle.textContent = form.dataset.confirmTitle || 'Confirm action';
        confirmText.textContent = form.dataset.confirmMessage || 'Are you sure you want to continue?';
        confirmAccept.textContent = form.dataset.confirmButton || 'Continue';
        confirmBackdrop.classList.add('show');
        confirmBackdrop.setAttribute('aria-hidden', 'false');
    }

    document.querySelectorAll('form[data-confirm-submit]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (form.dataset.confirmed === 'true') {
                form.dataset.confirmed = 'false';
                return;
            }

            event.preventDefault();
            openConfirmDialog(form);
        });
    });

    confirmCancel.addEventListener('click', closeConfirmDialog);
    confirmBackdrop.addEventListener('click', (event) => {
        if (event.target === confirmBackdrop) {
            closeConfirmDialog();
        }
    });

    confirmAccept.addEventListener('click', () => {
        if (!pendingConfirmForm) {
            return;
        }

        pendingConfirmForm.dataset.confirmed = 'true';
        pendingConfirmForm.requestSubmit();
        closeConfirmDialog();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && confirmBackdrop.classList.contains('show')) {
            closeConfirmDialog();
        }
    });
</script>
</body>
</html>
