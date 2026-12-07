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
    <meta name="theme-color" content="#7b1fa2" />
    <title><?php echo htmlspecialchars($school_name); ?> | School Portal</title>
    <?php if ($favicon_url): ?>
        <link href="<?php echo $favicon_url; ?>" rel="shortcut icon" type="image/x-icon">
    <?php endif; ?>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="<?php echo base_url('backend/usertemplate/assets/bootstrap/css/bootstrap.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('backend/usertemplate/assets/font-awesome/css/font-awesome.min.css'); ?>">
    <style>
        :root {
            --theme-magenta: #a8329e;
            --theme-purple: #7b1fa2;
            --theme-violet: #6d28d9;
            --theme-gradient: linear-gradient(135deg, #b832a6 0%, #8e24aa 48%, #6d28d9 100%);
            --theme-btn-gradient: linear-gradient(135deg, #8e24aa 0%, #6d28d9 100%);
            --theme-dark: #1e1b4b;
            --theme-muted: #64748b;
            --surface-bg: #f6f4fb;
            --card-border: #ece7f8;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: var(--theme-dark);
            background:
                linear-gradient(180deg, rgba(123, 31, 162, 0.45) 0%, rgba(109, 40, 217, 0.35) 45%, rgba(246, 244, 251, 0.82) 100%),
                url('<?php echo base_url('backend/usertemplate/assets/img/backgrounds/landing_student_bg.jpg?v=2'); ?>') center center / cover no-repeat fixed;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        /* Navbar */
        .landing-nav {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--card-border);
            position: sticky;
            top: 0;
            z-index: 100;
            padding: 12px 0;
            box-shadow: 0 2px 12px rgba(109, 40, 217, 0.05);
        }

        .nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .brand-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: var(--theme-dark);
        }

        .brand-wrap:hover {
            text-decoration: none;
            color: var(--theme-dark);
        }

        .brand-logo-pill {
            background: #fff;
            border: 1px solid var(--card-border);
            border-radius: 999px;
            padding: 6px 16px;
            box-shadow: 0 3px 10px rgba(109, 40, 217, 0.08);
            display: inline-flex;
            align-items: center;
        }

        .brand-logo {
            max-height: 34px;
            width: auto;
            object-fit: contain;
        }

        .brand-name {
            font-size: 17px;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--theme-dark);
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
            gap: 6px;
            padding: 9px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            color: var(--theme-purple);
            border: 1px solid #ddd6fe;
            background: #faf5ff;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-nav-outline:hover {
            border-color: var(--theme-violet);
            color: var(--theme-violet);
            text-decoration: none;
            background: #f3e8ff;
        }

        .btn-nav-primary {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            color: #fff;
            background: var(--theme-btn-gradient);
            border: none;
            text-decoration: none;
            box-shadow: 0 4px 14px rgba(123, 31, 162, 0.28);
            transition: all 0.2s ease;
        }

        .btn-nav-primary:hover {
            color: #fff;
            text-decoration: none;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(123, 31, 162, 0.38);
        }

        /* Hero Section */
        .hero-section {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, rgba(168, 50, 158, 0.42) 0%, rgba(123, 31, 162, 0.46) 48%, rgba(91, 33, 182, 0.54) 100%);
            color: #fff;
            padding: 72px 0 124px;
            text-shadow: 0 2px 10px rgba(30, 27, 75, 0.45);
        }

        .hero-section::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.07) 1px, transparent 1px);
            background-size: 38px 38px;
            pointer-events: none;
        }

        .hero-glow {
            position: absolute;
            width: 460px;
            height: 460px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(240, 171, 252, 0.32) 0%, transparent 70%);
            top: -160px;
            right: -90px;
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            max-width: 760px;
            margin: 0 auto;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 16px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.28);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #fdf4ff;
            margin-bottom: 18px;
        }

        .hero-title {
            font-size: 40px;
            font-weight: 800;
            line-height: 1.18;
            letter-spacing: -0.03em;
            margin: 0 0 14px;
            color: #fff;
        }

        .hero-subtitle {
            font-size: 16.5px;
            line-height: 1.6;
            color: #f3e8ff;
            margin: 0 auto;
            max-width: 620px;
        }

        /* Portal Cards Section */
        .portals-section {
            position: relative;
            z-index: 5;
            margin-top: -74px;
            padding-bottom: 48px;
        }

        .portal-card {
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(8px);
            border: 1px solid var(--card-border);
            border-radius: 18px;
            padding: 32px 26px;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            box-shadow: 0 10px 30px rgba(109, 40, 217, 0.08);
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
            margin-bottom: 24px;
        }

        .portal-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 40px rgba(109, 40, 217, 0.16);
        }

        .portal-card.staff-card:hover {
            border-color: #8e24aa;
        }

        .portal-card.student-card:hover {
            border-color: #f59e0b;
        }

        .portal-card.parent-card:hover {
            border-color: #0284c7;
        }

        .portal-icon-box {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 18px;
            box-shadow: inset 0 0 0 1px rgba(0, 0, 0, 0.03);
        }

        /* Matched to dashboard pastel icon squares */
        .staff-card .portal-icon-box {
            background: #f3e8ff;
            color: #7c3aed;
        }

        .student-card .portal-icon-box {
            background: #fef3c7;
            color: #d97706;
        }

        .parent-card .portal-icon-box {
            background: #e0f2fe;
            color: #0284c7;
        }

        .portal-role-tag {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .staff-card .portal-role-tag { color: #7c3aed; }
        .student-card .portal-role-tag { color: #d97706; }
        .parent-card .portal-role-tag { color: #0284c7; }

        .portal-title {
            font-size: 22px;
            font-weight: 800;
            margin: 0 0 10px;
            color: var(--theme-dark);
        }

        .portal-desc {
            font-size: 14px;
            line-height: 1.6;
            color: var(--theme-muted);
            margin-bottom: 18px;
        }

        .portal-features {
            list-style: none;
            padding: 0;
            margin: 0 0 24px;
            flex-grow: 1;
        }

        .portal-features li {
            font-size: 13.5px;
            color: #334155;
            padding: 6px 0;
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .staff-card .portal-features i { color: #7c3aed; }
        .student-card .portal-features i { color: #d97706; }
        .parent-card .portal-features i { color: #0284c7; }

        .btn-portal {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 13px 20px;
            border-radius: 12px;
            font-size: 14.5px;
            font-weight: 700;
            color: #fff;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-portal:hover {
            color: #fff;
            text-decoration: none;
            filter: brightness(1.06);
        }

        .btn-staff {
            background: linear-gradient(135deg, #9c27b0, #6d28d9);
            box-shadow: 0 6px 16px rgba(124, 58, 237, 0.28);
        }

        .btn-student {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            box-shadow: 0 6px 16px rgba(217, 119, 6, 0.28);
        }

        .btn-parent {
            background: linear-gradient(135deg, #0ea5e9, #0284c7);
            box-shadow: 0 6px 16px rgba(2, 132, 199, 0.28);
        }

        /* Highlights Strip */
        .highlights-section {
            padding: 10px 0 52px;
        }

        .highlight-box {
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(8px);
            border: 1px solid var(--card-border);
            border-radius: 16px;
            padding: 20px;
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 20px;
            box-shadow: 0 4px 14px rgba(109, 40, 217, 0.04);
        }

        .highlight-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: #f3e8ff;
            color: #7c3aed;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .highlight-box h4 {
            font-size: 15px;
            font-weight: 700;
            margin: 0 0 4px;
            color: var(--theme-dark);
        }

        .highlight-box p {
            font-size: 13px;
            line-height: 1.5;
            color: var(--theme-muted);
            margin: 0;
        }

        /* Footer */
        .landing-footer {
            background: linear-gradient(135deg, #3b0764 0%, #1e1b4b 100%);
            color: #e9d5ff;
            padding: 26px 0;
            font-size: 13px;
        }

        .footer-inner {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .footer-contact {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
        }

        .footer-contact span i {
            color: #f0abfc;
            margin-right: 6px;
        }

        @media (max-width: 767px) {
            .hero-title {
                font-size: 28px;
            }
            .hero-subtitle {
                font-size: 15px;
            }
            .brand-name {
                font-size: 15px;
            }
            .portals-section {
                margin-top: -52px;
            }
        }
    </style>
</head>
<body>

    <!-- Header / Navbar -->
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

    <!-- Hero Banner -->
    <section class="hero-section">
        <div class="hero-glow"></div>
        <div class="container">
            <div class="hero-content">
                <div class="hero-badge">
                    <i class="fa fa-graduation-cap"></i> Welcome to <?php echo htmlspecialchars($school_name); ?>
                </div>
                <h1 class="hero-title">Smart School Portal for Staff, Students &amp; Parents</h1>
                <p class="hero-subtitle">
                    Select your portal below to access academics, attendance, homework, fees, examinations, and live transport updates.
                </p>
            </div>
        </div>
    </section>

    <!-- Three User Portals -->
    <section class="portals-section">
        <div class="container">
            <div class="row" style="display: flex; flex-wrap: wrap;">

                <!-- 1. Staff Portal -->
                <div class="col-md-4 col-sm-12" style="display: flex;">
                    <div class="portal-card staff-card" style="width: 100%;">
                        <div class="portal-icon-box">
                            <i class="fa fa-briefcase"></i>
                        </div>
                        <span class="portal-role-tag">Administration &amp; Faculty</span>
                        <h2 class="portal-title" style="margin-bottom: 22px;">Staff</h2>
                        <a href="<?php echo $staff_url; ?>" class="btn-portal btn-staff">
                            <i class="fa fa-lock"></i>
                            <?php echo $is_admin_in ? 'Go to Staff Dashboard' : 'Staff Login'; ?>
                            <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <!-- 2. Student Portal -->
                <div class="col-md-4 col-sm-12" style="display: flex;">
                    <div class="portal-card student-card" style="width: 100%;">
                        <div class="portal-icon-box">
                            <i class="fa fa-graduation-cap"></i>
                        </div>
                        <span class="portal-role-tag">Learners &amp; Scholars</span>
                        <h2 class="portal-title" style="margin-bottom: 22px;">Student</h2>
                        <a href="<?php echo $user_url; ?>" class="btn-portal btn-student">
                            <i class="fa fa-user"></i>
                            <?php echo $is_student_in ? 'Go to Student Dashboard' : 'Student Login'; ?>
                            <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <!-- 3. Parent Portal -->
                <div class="col-md-4 col-sm-12" style="display: flex;">
                    <div class="portal-card parent-card" style="width: 100%;">
                        <div class="portal-icon-box">
                            <i class="fa fa-users"></i>
                        </div>
                        <span class="portal-role-tag">Parents &amp; Guardians</span>
                        <h2 class="portal-title" style="margin-bottom: 22px;">Parent</h2>
                        <a href="<?php echo $user_url; ?>" class="btn-portal btn-parent">
                            <i class="fa fa-shield"></i>
                            <?php echo $is_student_in ? 'Go to Parent Dashboard' : 'Parent Login'; ?>
                            <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="landing-footer">
        <div class="container">
            <div class="footer-inner">
                <div>
                    &copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($school_name); ?>. All rights reserved.
                </div>
                <div class="footer-contact">
                    <?php if ($school_phone): ?>
                        <span><i class="fa fa-phone"></i><?php echo htmlspecialchars($school_phone); ?></span>
                    <?php endif; ?>
                    <?php if ($school_email): ?>
                        <span><i class="fa fa-envelope"></i><?php echo htmlspecialchars($school_email); ?></span>
                    <?php endif; ?>
                    <?php if ($school_addr): ?>
                        <span><i class="fa fa-map-marker"></i><?php echo htmlspecialchars($school_addr); ?></span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
