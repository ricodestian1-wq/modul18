<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? $pageTitle . ' — Portal Berita' : 'Portal Berita' ?></title>
    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Source+Sans+3:wght@300;400;600&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        :root {
            --primary:   #1a1a2e;
            --secondary: #16213e;
            --accent:    #e94560;
            --accent2:   #0f3460;
            --light-bg:  #f8f9fc;
            --card-shadow: 0 4px 24px rgba(0,0,0,.08);
        }

        body {
            font-family: 'Source Sans 3', sans-serif;
            background: var(--light-bg);
            color: #333;
        }

        /* ---- SIDEBAR ---- */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: linear-gradient(160deg, var(--primary) 0%, var(--secondary) 100%);
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
            transition: transform .3s;
            box-shadow: 4px 0 20px rgba(0,0,0,.2);
        }

        .sidebar-brand {
            padding: 1.5rem 1.5rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }

        .sidebar-brand h4 {
            font-family: 'Playfair Display', serif;
            color: #fff;
            margin: 0;
            font-size: 1.4rem;
            letter-spacing: .5px;
        }

        .sidebar-brand span { color: var(--accent); }

        .sidebar-user {
            padding: .75rem 1.5rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }

        .sidebar-user .avatar {
            width: 38px; height: 38px;
            border-radius: 50%;
            background: var(--accent);
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-weight: 700; font-size: .9rem;
            flex-shrink: 0;
        }

        .sidebar-user .user-info small { color: rgba(255,255,255,.5); font-size: .7rem; }
        .sidebar-user .user-info strong { color: #fff; font-size: .85rem; display: block; }
        .badge-level {
            font-size: .65rem; padding: .25em .6em;
            background: var(--accent); color: #fff; border-radius: 20px;
        }

        .sidebar-nav { padding: .5rem 0; }
        .nav-section-title {
            color: rgba(255,255,255,.3);
            font-size: .65rem; font-weight: 700;
            letter-spacing: 1.5px; text-transform: uppercase;
            padding: .75rem 1.5rem .25rem;
        }

        .sidebar-nav .nav-link {
            color: rgba(255,255,255,.7);
            padding: .6rem 1.5rem;
            display: flex; align-items: center; gap: .75rem;
            font-size: .875rem;
            border-left: 3px solid transparent;
            transition: all .2s;
        }

        .sidebar-nav .nav-link:hover,
        .sidebar-nav .nav-link.active {
            background: rgba(255,255,255,.07);
            color: #fff;
            border-left-color: var(--accent);
        }

        .sidebar-nav .nav-link i { font-size: 1rem; width: 20px; }

        /* ---- MAIN CONTENT ---- */
        .main-content {
            margin-left: 260px;
            min-height: 100vh;
            display: flex; flex-direction: column;
        }

        .top-header {
            background: #fff;
            padding: .875rem 1.75rem;
            border-bottom: 1px solid #e8ecf0;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 50;
            box-shadow: 0 2px 8px rgba(0,0,0,.04);
        }

        .top-header .page-heading {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            font-weight: 700;
            margin: 0;
            color: var(--primary);
        }

        .content-area { padding: 1.75rem; flex: 1; }

        /* ---- CARDS ---- */
        .stat-card {
            border: none;
            border-radius: 14px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
            transition: transform .2s, box-shadow .2s;
        }

        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 32px rgba(0,0,0,.12); }

        .stat-card .card-body { padding: 1.5rem; }
        .stat-card .icon-box {
            width: 52px; height: 52px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
        }

        /* ---- TABLES ---- */
        .table-card {
            border: none; border-radius: 14px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
        }

        .table-card .card-header {
            background: #fff;
            border-bottom: 1px solid #f0f2f5;
            padding: 1rem 1.5rem;
            font-weight: 700;
            font-family: 'Playfair Display', serif;
            font-size: 1rem;
            color: var(--primary);
        }

        .table thead th {
            background: #f8f9fc;
            font-size: .75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .8px;
            color: #888;
            border-bottom: 2px solid #eee;
            padding: .875rem 1rem;
        }

        .table tbody td { padding: .875rem 1rem; vertical-align: middle; font-size: .875rem; }
        .table tbody tr { transition: background .15s; }
        .table tbody tr:hover { background: #f8f9fc; }

        /* ---- BUTTONS ---- */
        .btn-accent {
            background: var(--accent);
            color: #fff; border: none;
            font-weight: 600;
        }

        .btn-accent:hover { background: #c73652; color: #fff; }

        /* ---- FORMS ---- */
        .form-card {
            border: none; border-radius: 14px;
            box-shadow: var(--card-shadow);
            background: #fff;
        }

        .form-label { font-weight: 600; font-size: .85rem; color: #555; }
        .form-control, .form-select {
            border-radius: 8px;
            border: 1.5px solid #e0e4ea;
            font-size: .875rem;
            transition: border-color .2s, box-shadow .2s;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(233,69,96,.12);
        }

        /* ---- ALERTS ---- */
        .alert { border-radius: 10px; border: none; font-size: .875rem; }

        /* ---- BADGES ---- */
        .badge-publish { background: #d1fae5; color: #065f46; }
        .badge-draft   { background: #fef3c7; color: #92400e; }
        .badge-admin   { background: #ede9fe; color: #5b21b6; }
        .badge-user    { background: #dbeafe; color: #1e40af; }

        /* ---- FOOTER ---- */
        .content-footer {
            text-align: center;
            padding: 1rem;
            font-size: .75rem;
            color: #aaa;
            border-top: 1px solid #eee;
            background: #fff;
        }

        /* ---- RESPONSIVE ---- */
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-260px); }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>
