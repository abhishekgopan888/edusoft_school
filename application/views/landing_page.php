<?php
defined('BASEPATH') or exit('No direct script access allowed');

$school_name   = !empty($sch_setting->name) ? $sch_setting->name : 'EduSoft Public School';
$school_email  = !empty($sch_setting->email) ? $sch_setting->email : '';
$school_phone  = !empty($sch_setting->phone) ? $sch_setting->phone : '';
$school_addr   = !empty($sch_setting->address) ? $sch_setting->address : '';
$admin_logo    = $this->setting_model->getAdminlogo();
$small_logo    = $this->setting_model->getAdminsmalllogo();
$logo_url      = !empty($admin_logo) ? base_url('uploads/school_content/admin_logo/' . $admin_logo) : '';
$favicon_url   = !empty($small_logo) ? base_url('uploads/school_content/admin_small_logo/' . $small_logo) : '';
$is_admin_in   = $this->session->has_userdata('admin');
$is_student_in = $this->session->has_userdata('student');
$staff_url     = $is_admin_in ? site_url('admin/admin/dashboard') : site_url('site/login');
$user_url      = $is_student_in ? site_url('user/user/dashboard') : site_url('site/userlogin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#8b5cf6" />
    <title><?php echo htmlspecialchars($school_name); ?> | School Portal</title>
    <?php if ($favicon_url): ?>
        <link href="<?php echo $favicon_url; ?>" rel="shortcut icon" type="image/x-icon">
    <?php endif; ?>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="<?php echo base_url('backend/usertemplate/assets/bootstrap/css/bootstrap.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('backend/usertemplate/assets/font-awesome/css/font-awesome.min.css'); ?>">
    <style>
        :root {
            --brand-magenta: #da22ff;
            --brand-violet: #8b5cf6;
            --brand-blue: #3b82f6;
            --brand-gradient: linear-gradient(90deg, #da22ff 0%, #8b5cf6 50%, #3b82f6 100%);
            --brand-gradient-diag: linear-gradient(135deg, #da22ff 0%, #8b5cf6 50%, #3b82f6 100%);
            --theme-dark: #0f172a;
            --theme-text: #334155;
            --theme-muted: #64748b;
            --glass-bg: rgba(255, 255, 255, 0.82);
            --glass-border: rgba(255, 255, 255, 0.48);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: var(--theme-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            background: #0f172a;
            position: relative;
        }

        /* Animated Background Image & Overlay */
        .bg-hero-image {
            position: fixed;
            inset: 0;
            z-index: -2;
            background: url('<?php echo base_url('backend/usertemplate/assets/img/backgrounds/landing_robot_bg.jpg?v=2'); ?>') center center / cover no-repeat;
            animation: bgKenBurns 20s ease-in-out infinite alternate;
            will-change: transform;
        }

        .bg-hero-overlay {
            position: fixed;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            background:
                linear-gradient(135deg, rgba(15, 23, 42, 0.42) 0%, rgba(15, 23, 42, 0.36) 100%),
                linear-gradient(135deg, rgba(218, 34, 255, 0.38) 0%, rgba(139, 92, 246, 0.42) 50%, rgba(59, 130, 246, 0.46) 100%);
        }

        @keyframes bgKenBurns {
            0% {
                transform: scale(1) translate(0, 0);
            }
            50% {
                transform: scale(1.06) translate(-1%, -0.5%);
            }
            100% {
                transform: scale(1.1) translate(1%, 0.5%);
            }
        }

        /* Animated Background Orbs */
        .bg-orbs {
            position: fixed;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
            z-index: 0;
        }

        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.45;
            animation: floatOrb 14s ease-in-out infinite alternate;
        }

        .orb-1 {
            width: 380px;
            height: 380px;
            background: #da22ff;
            top: -90px;
            left: -80px;
            animation-delay: 0s;
        }

        .orb-2 {
            width: 420px;
            height: 420px;
            background: #3b82f6;
            bottom: -120px;
            right: -100px;
            animation-delay: -5s;
        }

        .orb-3 {
            width: 280px;
            height: 280px;
            background: #8b5cf6;
            top: 40%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation-delay: -9s;
        }

        @keyframes floatOrb {
            0% {
                transform: translate(0, 0) scale(1);
            }
            50% {
                transform: translate(28px, -22px) scale(1.08);
            }
            100% {
                transform: translate(-20px, 24px) scale(0.95);
            }
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(24px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes gradientShift {
            0% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
            100% {
                background-position: 0% 50%;
            }
        }

        @keyframes pulseGlow {
            0%, 100% {
                box-shadow: 0 0 0 0 rgba(218, 34, 255, 0.35);
            }
            50% {
                box-shadow: 0 0 0 10px rgba(218, 34, 255, 0);
            }
        }

        /* Navbar */
        .landing-nav {
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(18px) saturate(160%);
            -webkit-backdrop-filter: blur(18px) saturate(160%);
            border-bottom: 1px solid rgba(255, 255, 255, 0.16);
            position: sticky;
            top: 0;
            z-index: 100;
            padding: 12px 0;
            box-shadow: 0 8px 30px rgba(15, 23, 42, 0.22);
        }

        .landing-nav::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--brand-gradient);
            background-size: 200% 200%;
            animation: gradientShift 6s ease infinite;
        }

        .nav-inner {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
        }

        .brand-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #ffffff;
            transition: transform 0.25s ease;
        }

        .brand-wrap:hover {
            text-decoration: none;
            color: #ffffff;
            transform: translateY(-1px);
        }

        .brand-logo-pill {
            background: white;
            border: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 999px;
            padding: 6px 16px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.2);
            display: inline-flex;
            align-items: center;
        }

        .brand-logo {
            max-height: 34px;
            width: auto;
            object-fit: contain;
        }

        .brand-name {
            font-size: 18px;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: #ffffff;
            text-shadow: 0 2px 10px rgba(15, 23, 42, 0.3);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-nav-outline {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 18px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            color: #fff;
            background: var(--brand-gradient);
            background-size: 200% 200%;
            animation: gradientShift 6s ease infinite;
            text-decoration: none;
            box-shadow: 0 6px 18px rgba(139, 92, 246, 0.3);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .btn-nav-outline:hover {
            color: #fff;
            text-decoration: none;
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(218, 34, 255, 0.38);
        }

        /* Main Content Wrapper */
        .main-stage {
            position: relative;
            z-index: 1;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 44px 0 56px;
        }

        /* Hero */
        .hero-section {
            text-align: center;
            margin-bottom: 42px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 18px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.36);
            backdrop-filter: blur(10px);
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 18px;
            animation: fadeUp 0.6s ease-out both, pulseGlow 3s infinite;
        }

        .hero-title {
            font-size: clamp(28px, 4.2vw, 46px);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.03em;
            color: #ffffff;
            margin: 0 auto 14px;
            max-width: 780px;
            text-shadow: 0 6px 24px rgba(15, 23, 42, 0.25);
            animation: fadeUp 0.7s ease-out 0.1s both;
        }

        .hero-subtitle {
            font-size: clamp(14px, 1.5vw, 17px);
            line-height: 1.65;
            color: rgba(255, 255, 255, 0.92);
            max-width: 640px;
            margin: 0 auto;
            font-weight: 500;
            animation: fadeUp 0.7s ease-out 0.2s both;
        }

        /* Portal Cards */
        .portals-row {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: flex-start;
        }

        .portal-col {
            display: flex;
            margin-bottom: 24px;
        }

        @keyframes dashRun {
            to {
                stroke-dashoffset: -180;
            }
        }

        .portal-card {
            width: 100%;
            background: white;
            backdrop-filter: blur(24px) saturate(180%);
            -webkit-backdrop-filter: blur(24px) saturate(180%);
            border: 10px solid #b087ff;
            border-radius: 26px;
            padding: 36px 28px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
            box-shadow: 0 24px 55px rgba(15, 23, 42, 0.25), inset 0 1px 0 rgba(255, 255, 255, 0.75);
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s ease, border-color 0.35s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .card-dash-border {
            position: absolute;
            inset: 4px;
            width: calc(100% - 8px);
            height: calc(100% - 8px);
            pointer-events: none;
            z-index: 2;
        }

        .card-dash-border rect {
            fill: none;
            stroke: rgba(139, 92, 246, 0.45);
            stroke-width: 2;
            stroke-dasharray: 10 8;
            animation: dashRun 10s linear infinite;
        }

        .portal-card:hover .card-dash-border rect {
            stroke: rgba(218, 34, 255, 0.75);
        }

        .portal-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: -120%;
            width: 60%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.45), transparent);
            transform: skewX(-20deg);
            transition: left 0.65s ease;
            pointer-events: none;
        }

        .portal-card:hover::after {
            left: 140%;
        }

        .portal-col:nth-child(1) .portal-card {
            animation: fadeUp 0.7s ease-out 0.28s both;
        }

        .portal-col:nth-child(2) .portal-card {
            animation: fadeUp 0.7s ease-out 0.4s both;
        }

        .portal-col:nth-child(3) .portal-card {
            animation: fadeUp 0.7s ease-out 0.52s both;
        }

        .portal-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 28px 60px rgba(15, 23, 42, 0.24), 0 0 0 1px rgba(139, 92, 246, 0.25);
        }

        .portal-icon-box {
            width: 76px;
            height: 76px;
            border-radius: 22px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: #fff;
            margin-bottom: 18px;
            background: var(--brand-gradient-diag);
            background-size: 200% 200%;
            animation: gradientShift 6s ease infinite;
            box-shadow: 0 12px 26px rgba(139, 92, 246, 0.35), 0 0 0 6px rgba(139, 92, 246, 0.12);
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s ease;
        }

        .portal-card:hover .portal-icon-box {
            transform: scale(1.1) rotate(-4deg);
            box-shadow: 0 16px 32px rgba(218, 34, 255, 0.4), 0 0 0 8px rgba(218, 34, 255, 0.16);
        }

        .portal-role-tag {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 999px;
            background: rgba(139, 92, 246, 0.1);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--brand-violet);
            margin-bottom: 10px;
        }

        .portal-title {
            font-size: 25px;
            font-weight: 800;
            color: var(--theme-dark);
            margin: 0 0 8px;
            letter-spacing: -0.02em;
        }

        .portal-desc {
            font-size: 13.5px;
            line-height: 1.55;
            color: var(--theme-muted);
            margin: 0 0 24px;
            max-width: 240px;
        }

        .btn-portal {
            margin-top: auto;
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 13px 20px;
            border-radius: 14px;
            font-size: 14px;
            font-weight: 700;
            color: #fff;
            text-decoration: none;
            background: var(--brand-gradient);
            background-size: 200% 200%;
            box-shadow: 0 10px 22px rgba(139, 92, 246, 0.32);
            transition: transform 0.25s ease, box-shadow 0.25s ease, background-position 0.4s ease;
        }

        .btn-portal:hover,
        .btn-portal:focus {
            color: #fff;
            text-decoration: none;
            background-position: 100% 50%;
            transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(218, 34, 255, 0.38);
        }

        .btn-portal .fa-arrow-right {
            transition: transform 0.25s ease;
        }

        .btn-portal:hover .fa-arrow-right {
            transform: translateX(4px);
        }

        /* Footer */
        .landing-footer {
            position: relative;
            z-index: 1;
            background: rgba(15, 23, 42, 0.72);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-top: 1px solid rgba(255, 255, 255, 0.14);
            color: rgba(255, 255, 255, 0.9);
            padding: 18px 0;
            font-size: 13px;
        }

        .footer-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .footer-contact {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
        }

        .footer-contact span {
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .footer-links {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .footer-links a:hover {
            color: #ffffff;
            text-decoration: underline;
        }

        /* Fixed Right-Side Floating Dock */
        .right-floating-dock {
            position: fixed;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 95;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 10px;
        }

        .dock-item {
            display: inline-flex;
            align-items: center;
            justify-content: flex-end;
            height: 44px;
            padding: 0 13px;
            border-radius: 999px;
            background: var(--brand-gradient);
            background-size: 200% 200%;
            animation: gradientShift 6s ease infinite;
            border: 1px solid rgba(255, 255, 255, 0.35);
            color: #ffffff;
            text-decoration: none;
            box-shadow: 0 10px 25px rgba(139, 92, 246, 0.35);
            transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
            overflow: hidden;
        }

        .dock-item i {
            font-size: 16px;
            width: 18px;
            text-align: center;
            flex-shrink: 0;
            color: #ffffff;
            transition: transform 0.25s ease;
        }

        .dock-label {
            max-width: 0;
            opacity: 0;
            white-space: nowrap;
            overflow: hidden;
            font-size: 12.5px;
            font-weight: 700;
            margin-right: 0;
            transition: max-width 0.35s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.25s ease, margin-right 0.3s ease;
        }

        .dock-item:hover,
        .dock-item:focus {
            color: #ffffff;
            text-decoration: none;
            background: var(--brand-gradient);
            border-color: rgba(255, 255, 255, 0.45);
            box-shadow: 0 12px 28px rgba(139, 92, 246, 0.42);
            transform: translateX(-4px);
        }

        .dock-item:hover i,
        .dock-item:focus i {
            color: #ffffff;
        }

        .dock-item:hover .dock-label,
        .dock-item:focus .dock-label {
            max-width: 180px;
            opacity: 1;
            margin-right: 10px;
        }

        @media (max-width: 767px) {
            .right-floating-dock {
                right: 10px;
                gap: 8px;
            }
            .dock-item {
                height: 38px;
                padding: 0 10px;
            }
        }

        @media (max-width: 767px) {
            .main-stage {
                padding: 28px 0 36px;
            }
            .footer-inner {
                flex-direction: column;
                text-align: center;
            }
            .footer-contact {
                justify-content: center;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body>

    <div class="bg-hero-image" aria-hidden="true"></div>
    <div class="bg-hero-overlay" aria-hidden="true"></div>
    <div class="bg-orbs" aria-hidden="true">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
    </div>

    <!-- Navbar -->
    <header class="landing-nav">
        <div class="container">
            <div class="nav-inner">
                <a href="<?php echo site_url(); ?>" class="brand-wrap">
                    <?php if ($logo_url): ?>
                        <span class="brand-logo-pill">
                            <img src="<?php echo $logo_url; ?>" alt="<?php echo htmlspecialchars($school_name); ?>" class="brand-logo">
                        </span>
                    <?php endif; ?>
                    <span class="brand-name"><?php echo htmlspecialchars($school_name); ?></span>
                </a>
                <div class="nav-actions">
                    <?php if (!empty($sch_setting->online_admission)): ?>
                        <a href="<?php echo site_url('online_admission'); ?>" class="btn-nav-outline">
                            <i class="fa fa-file-text-o"></i> Online Admission
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Stage -->
    <main class="main-stage">
        <div class="container">
            <!-- Hero -->
            <section class="hero-section">
                <div class="hero-badge">
                    <i class="fa fa-graduation-cap"></i> Welcome to <?php echo htmlspecialchars($school_name); ?>
                </div>
                <h1 class="hero-title">Smart School Portal for Staff, Students &amp; Parents</h1>
                <p class="hero-subtitle">
                    Select your portal below to access academics, attendance, homework, fees, examinations, and live transport updates.
                </p>
            </section>

            <!-- Three User Portals -->
            <section class="portals-section">
                <div class="row portals-row">

                    <!-- 1. Staff Portal -->
                    <div class="col-md-4 col-sm-12 portal-col">
                        <div class="portal-card">
                            <svg class="card-dash-border" aria-hidden="true"><rect x="1" y="1" width="calc(100% - 2px)" height="calc(100% - 2px)" rx="22" ry="22" /></svg>
                            <div class="portal-icon-box">
                                <i class="fa fa-briefcase"></i>
                            </div>
                            <span class="portal-role-tag">Administration &amp; Faculty</span>
                            <h2 class="portal-title">Staff</h2>
                            <p class="portal-desc">Manage classes, attendance, exams, and school operations.</p>
                            <a href="<?php echo $staff_url; ?>" class="btn-portal">
                                <i class="fa fa-lock"></i>
                                <?php echo $is_admin_in ? 'Go to Staff Dashboard' : 'Staff Login'; ?>
                                <i class="fa fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- 2. Student Portal -->
                    <div class="col-md-4 col-sm-12 portal-col">
                        <div class="portal-card">
                            <svg class="card-dash-border" aria-hidden="true"><rect x="1" y="1" width="calc(100% - 2px)" height="calc(100% - 2px)" rx="22" ry="22" /></svg>
                            <div class="portal-icon-box">
                                <i class="fa fa-graduation-cap"></i>
                            </div>
                            <span class="portal-role-tag">Learners &amp; Scholars</span>
                            <h2 class="portal-title">Student</h2>
                            <p class="portal-desc">Access homework, timetable, results, and study materials.</p>
                            <a href="<?php echo $user_url; ?>" class="btn-portal">
                                <i class="fa fa-user"></i>
                                <?php echo $is_student_in ? 'Go to Student Dashboard' : 'Student Login'; ?>
                                <i class="fa fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- 3. Parent Portal -->
                    <div class="col-md-4 col-sm-12 portal-col">
                        <div class="portal-card">
                            <svg class="card-dash-border" aria-hidden="true"><rect x="1" y="1" width="calc(100% - 2px)" height="calc(100% - 2px)" rx="22" ry="22" /></svg>
                            <div class="portal-icon-box">
                                <i class="fa fa-users"></i>
                            </div>
                            <span class="portal-role-tag">Parents &amp; Guardians</span>
                            <h2 class="portal-title">Parent</h2>
                            <p class="portal-desc">Track fees, attendance, report cards, and live transport.</p>
                            <a href="<?php echo $user_url; ?>" class="btn-portal">
                                <i class="fa fa-shield"></i>
                                <?php echo $is_student_in ? 'Go to Parent Dashboard' : 'Parent Login'; ?>
                                <i class="fa fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                </div>
            </section>
        </div>
    </main>

    <!-- Fixed Right-Side Floating Dock -->
    <nav class="right-floating-dock" aria-label="School Contact">
        <?php if ($school_phone): ?>
            <a href="tel:<?php echo htmlspecialchars($school_phone); ?>" class="dock-item" title="<?php echo htmlspecialchars($school_phone); ?>">
                <span class="dock-label"><?php echo htmlspecialchars($school_phone); ?></span>
                <i class="fa fa-phone"></i>
            </a>
        <?php endif; ?>
        <?php if ($school_email): ?>
            <a href="mailto:<?php echo htmlspecialchars($school_email); ?>" class="dock-item" title="<?php echo htmlspecialchars($school_email); ?>">
                <span class="dock-label"><?php echo htmlspecialchars($school_email); ?></span>
                <i class="fa fa-envelope"></i>
            </a>
        <?php endif; ?>
        <?php if ($school_addr): ?>
            <a href="#contact-footer" class="dock-item" title="<?php echo htmlspecialchars($school_addr); ?>">
                <span class="dock-label"><?php echo htmlspecialchars($school_addr); ?></span>
                <i class="fa fa-map-marker"></i>
            </a>
        <?php endif; ?>
    </nav>

    <!-- Footer -->
    <footer class="landing-footer" id="contact-footer">
        <div class="container">
            <div class="footer-inner">
                <div>
                    &copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($school_name); ?>. All rights reserved.
                </div>
                <div class="footer-links">
                    <a href="<?php echo site_url('privacy-policy'); ?>">Privacy Policy</a>
                    <a href="<?php echo site_url('terms-and-conditions'); ?>">Terms &amp; Conditions</a>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
