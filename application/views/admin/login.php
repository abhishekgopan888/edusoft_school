<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#8b5cf6" />
        <title>Login : <?php echo $name; ?></title>
        <link href="<?php echo base_url(); ?>uploads/school_content/admin_small_logo/<?php echo $this->setting_model->getAdminsmalllogo(); ?>" rel="shortcut icon" type="image/x-icon">
        <!-- CSS -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/usertemplate/assets/bootstrap/css/bootstrap.min.css">
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/usertemplate/assets/font-awesome/css/font-awesome.min.css">
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/usertemplate/assets/css/jquery.mCustomScrollbar.min.css">
        <style>
            :root {
                --brand-magenta: #da22ff;
                --brand-violet: #8b5cf6;
                --brand-blue: #3b82f6;
                --brand-gradient: linear-gradient(90deg, #da22ff 0%, #8b5cf6 50%, #3b82f6 100%);
                --theme-dark: #0f172a;
                --theme-muted: #64748b;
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
                align-items: center;
                justify-content: center;
                padding: 24px;
                overflow-x: hidden;
                -webkit-font-smoothing: antialiased;
                background: #0f172a;
                position: relative;
            }

            .bg-hero-image {
                position: fixed;
                inset: 0;
                z-index: -2;
                background: url('<?php echo base_url('backend/usertemplate/assets/img/backgrounds/admin_login_robot_bg.jpg'); ?>') center center / cover no-repeat;
                filter: blur(2px);
                animation: bgKenBurns 20s ease-in-out infinite alternate;
                will-change: transform;
            }

            @keyframes bgKenBurns {
                0% {
                    transform: scale(1.02) translate(0, 0);
                }
                50% {
                    transform: scale(1.07) translate(-1%, -0.5%);
                }
                100% {
                    transform: scale(1.11) translate(1%, 0.5%);
                }
            }

            .bg-hero-overlay {
                position: fixed;
                inset: 0;
                z-index: -1;
                pointer-events: none;
                background:
                    linear-gradient(135deg, rgba(15, 23, 42, 0.55) 0%, rgba(15, 23, 42, 0.48) 100%),
                    linear-gradient(135deg, rgba(218, 34, 255, 0.32) 0%, rgba(139, 92, 246, 0.36) 50%, rgba(59, 130, 246, 0.4) 100%);
            }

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
                filter: blur(85px);
                opacity: 0.45;
                animation: floatOrb 14s ease-in-out infinite alternate;
            }

            .orb-1 {
                width: 360px;
                height: 360px;
                background: #da22ff;
                top: -80px;
                left: -80px;
            }

            .orb-2 {
                width: 400px;
                height: 400px;
                background: #3b82f6;
                bottom: -100px;
                right: -90px;
                animation-delay: -6s;
            }

            @keyframes floatOrb {
                0% { transform: translate(0, 0) scale(1); }
                100% { transform: translate(30px, -24px) scale(1.08); }
            }

            @keyframes gradientShift {
                0% { background-position: 0% 50%; }
                50% { background-position: 100% 50%; }
                100% { background-position: 0% 50%; }
            }

            @keyframes fadeUp {
                from {
                    opacity: 0;
                    transform: translateY(22px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .login-wrapper {
                position: relative;
                z-index: 1;
                display: flex;
                width: 100%;
                max-width: 1075px;
                min-height: 670px;
                border-radius: 28px;
                overflow: hidden;
                background: rgba(255, 255, 255, 0.92);
                backdrop-filter: blur(24px) saturate(180%);
                -webkit-backdrop-filter: blur(24px) saturate(180%);
                border: 1px solid rgba(255, 255, 255, 0.55);
                box-shadow: 0 32px 70px rgba(15, 23, 42, 0.45);
                animation: fadeUp 0.65s ease-out both;
            }

            /* Left Form Panel */
            .login-left {
                flex: 0 0 490px;
                max-width: 100%;
                background: #fdedff;
                display: flex;
                flex-direction: column;
                justify-content: center;
                padding: 44px 40px;
                position: relative;
                z-index: 2;
            }

            .login-left::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 4px;
                background: var(--brand-gradient);
                background-size: 200% 200%;
                animation: gradientShift 6s ease infinite;
            }

            .login-card-inner {
                width: 100%;
                max-width: 400px;
                margin: 0 auto;
                animation: fadeUp 0.6s ease-out both;
            }

            .brand-logo-wrap {
                margin-bottom: 26px;
                text-align: center;
            }

            .brand-logo-wrap img {
                max-height: 46px;
                width: auto;
                object-fit: contain;
            }

            .login-badge {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 5px 12px;
                border-radius: 999px;
                background: rgba(139, 92, 246, 0.1);
                color: var(--brand-violet);
                font-size: 11px;
                font-weight: 800;
                letter-spacing: 0.08em;
                text-transform: uppercase;
                margin-bottom: 10px;
            }

            .login-heading {
                font-size: 26px;
                font-weight: 800;
                color: var(--theme-dark);
                margin: 0 0 6px;
                letter-spacing: -0.02em;
            }

            .login-subheading {
                font-size: 13.5px;
                color: var(--theme-muted);
                margin: 0 0 26px;
            }

            .form-group {
                margin-bottom: 18px;
                position: relative;
            }

            .form-control {
                height: 48px;
                border-radius: 12px;
                border: 1.5px solid #e2e8f0;
                background: #f8fafc;
                padding: 10px 42px 10px 16px;
                font-size: 14px;
                font-weight: 500;
                color: var(--theme-dark);
                box-shadow: none;
                transition: border-color 0.25s ease, background-color 0.25s ease, box-shadow 0.25s ease;
            }

            .form-control:focus {
                background: #ffffff;
                border-color: var(--brand-violet);
                box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.14);
                outline: none;
            }

            .form-control.input-error {
                border-color: #ef4444;
                box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.12);
            }

            .form-control-feedback {
                position: absolute;
                right: 12px;
                top: 7px;
                width: 34px;
                height: 34px;
                line-height: 34px;
                text-align: center;
                color: #94a3b8;
                font-size: 15px;
            }

            .toggle-password:hover {
                color: var(--brand-violet);
            }

            .btn-signin {
                width: 100%;
                height: 48px;
                border: none;
                border-radius: 12px;
                background: var(--brand-gradient);
                background-size: 200% 200%;
                animation: gradientShift 6s ease infinite;
                color: #ffffff;
                font-size: 15px;
                font-weight: 700;
                letter-spacing: 0.01em;
                box-shadow: 0 10px 24px rgba(139, 92, 246, 0.32);
                transition: transform 0.25s ease, box-shadow 0.25s ease;
                margin-top: 6px;
            }

            .btn-signin:hover,
            .btn-signin:focus {
                color: #ffffff;
                transform: translateY(-2px);
                box-shadow: 0 14px 30px rgba(218, 34, 255, 0.38);
                outline: none;
            }

            .login-links {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-top: 18px;
                font-size: 13px;
            }

            .login-links a {
                color: var(--theme-muted);
                font-weight: 600;
                text-decoration: none;
                transition: color 0.2s ease;
            }

            .login-links a:hover {
                color: var(--brand-violet);
            }

            .catpcha {
                cursor: pointer;
                color: var(--brand-violet);
                margin-left: 8px;
                font-size: 16px;
                vertical-align: middle;
            }

            .alert {
                border-radius: 12px;
                font-size: 13px;
                padding: 10px 14px;
                margin-bottom: 18px;
            }

            /* Right Showcase Panel */
            .login-right {
                flex: 1;
                position: relative;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 40px;
                background: url('<?php echo base_url(); ?>uploads/school_content/login_image/<?php echo $school['admin_login_page_background']; ?>') center center / cover no-repeat;
                overflow: hidden;
            }

            .login-right::before {
                content: '';
                position: absolute;
                inset: 0;
                background: linear-gradient(135deg, rgba(15, 23, 42, 0.35) 0%, rgba(139, 92, 246, 0.28) 50%, rgba(59, 130, 246, 0.35) 100%);
                pointer-events: none;
            }

            .notice-glass {
                position: relative;
                z-index: 1;
                width: 100%;
                max-width: 540px;
                background: rgba(15, 23, 42, 0.65);
                backdrop-filter: blur(18px) saturate(160%);
                -webkit-backdrop-filter: blur(18px) saturate(160%);
                border: 1px solid rgba(255, 255, 255, 0.2);
                border-radius: 22px;
                padding: 28px 30px;
                color: #ffffff;
                box-shadow: 0 24px 50px rgba(15, 23, 42, 0.35);
                animation: fadeUp 0.7s ease-out 0.15s both;
            }

            .notice-glass h3 {
                margin: 0 0 18px;
                font-size: 20px;
                font-weight: 800;
                color: #ffffff;
            }

            .loginright {
                max-height: 360px;
                overflow-y: auto;
                padding-right: 8px;
            }

            .loginright h4 {
                font-size: 15px;
                font-weight: 700;
                color: #e2e8f0;
                margin: 0 0 6px;
            }

            .loginright p {
                font-size: 13.5px;
                color: rgba(255, 255, 255, 0.8);
                margin: 0 0 12px;
                line-height: 1.55;
            }

            .loginright a.more {
                color: #da22ff;
                font-weight: 700;
            }

            .logdivider {
                height: 1px;
                background: rgba(255, 255, 255, 0.14);
                margin: 12px 0;
            }

            @media (max-width: 991px) {
                .login-wrapper {
                    flex-direction: column;
                }
                .login-left {
                    flex: none;
                    width: 100%;
                    padding: 36px 24px;
                }
                .login-right {
                    min-height: 320px;
                    padding: 28px 20px;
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
        </div>
        <div class="login-wrapper">
            <!-- Left Login Panel -->
            <div class="login-left">
                <div class="login-card-inner">
                    <div class="brand-logo-wrap">
                        <img src="<?php echo base_url(); ?>uploads/school_content/admin_logo/<?php echo $this->setting_model->getAdminlogo(); ?>" alt="<?php echo htmlspecialchars($name); ?>" />
                    </div>

                    <div class="login-badge">
                        <i class="fa fa-shield"></i> Staff &amp; Admin Portal
                    </div>
                    <h1 class="login-heading"><?php echo $this->lang->line('admin_login'); ?></h1>
                    <p class="login-subheading">Sign in to access your school administration dashboard.</p>

                    <?php
                    if (isset($error_message)) {
                        echo "<div class='alert alert-danger'>" . $error_message . "</div>";
                    }
                    if ($this->session->flashdata('message')) {
                        echo "<div class='alert alert-success'>" . $this->session->flashdata('message') . "</div>";
                        $this->session->unset_userdata('message');
                    }
                    if ($this->session->flashdata('disable_message')) {
                        echo "<div class='alert alert-danger'>" . $this->session->flashdata('disable_message') . "</div>";
                        $this->session->unset_userdata('disable_message');
                    }
                    ?>

                    <form action="<?php echo site_url('site/login') ?>" method="post" class="login-form">
                        <?php echo $this->customlib->getCSRF(); ?>
                        <div class="form-group has-feedback">
                            <input type="text" name="username" placeholder="<?php echo $this->lang->line('username'); ?>" value="<?php echo set_value('username') ?>" class="form-username form-control" id="form-username">
                            <span class="fa fa-envelope form-control-feedback"></span>
                            <span class="text-danger"><?php echo form_error('username'); ?></span>
                        </div>
                        <div class="form-group has-feedback">
                            <input type="password" value="<?php echo set_value('password') ?>" name="password" placeholder="<?php echo $this->lang->line('password'); ?>" class="form-password form-control" id="form-password">
                            <span class="fa fa-eye form-control-feedback toggle-password" style="cursor: pointer; pointer-events: auto;" title="Show / Hide password"></span>
                            <span class="text-danger"><?php echo form_error('password'); ?></span>
                        </div>
                        <?php if ($is_captcha) { ?>
                        <div class="form-group has-feedback row">
                            <div class="col-lg-7 col-md-12 col-sm-6">
                                <span id="captcha_image"><?php echo $captcha_image; ?></span>
                                <span title="Refresh Captcha" class="fa fa-refresh catpcha" onclick="refreshCaptcha()"></span>
                            </div>
                            <div class="col-lg-5 col-md-12 col-sm-6">
                                <input type="text" name="captcha" placeholder="<?php echo $this->lang->line('captcha'); ?>" class="form-control" autocomplete="off" id="captcha">
                                <span class="text-danger"><?php echo form_error('captcha'); ?></span>
                            </div>
                        </div>
                        <?php } ?>
                        <button type="submit" class="btn btn-signin"><?php echo $this->lang->line('sign_in'); ?></button>
                    </form>

                    <div class="login-links">
                        <a href="<?php echo site_url('site/forgotpassword') ?>" class="forgot"><i class="fa fa-key"></i> <?php echo $this->lang->line('forgot_password'); ?>?</a>
                        <a href="<?php echo site_url(); ?>"><i class="fa fa-arrow-left"></i> Back to Portal</a>
                    </div>
                </div>
            </div>

            <!-- Right Showcase / Notice Panel -->
            <div class="login-right">
                <?php if ($notice) { ?>
                    <div class="notice-glass">
                        <h3><?php echo $this->lang->line('whats_new_in'); ?> <?php echo $school['name']; ?></h3>
                        <div class="loginright mCustomScrollbar">
                            <div class="messages">
                                <?php foreach ($notice as $notice_key => $notice_value) { ?>
                                    <h4><?php echo $notice_value['title']; ?></h4>
                                    <?php
                                    $string = strip_tags($notice_value['description']);
                                    if (mb_strlen($string, 'UTF-8') > 50) {
                                        $stringCut = mb_substr($string, 0, 50, 'UTF-8');
                                        $endPoint = mb_strrpos($stringCut, ' ', 0, 'UTF-8');
                                        $string = $endPoint !== false
                                            ? mb_substr($stringCut, 0, $endPoint, 'UTF-8')
                                            : $stringCut;
                                        $string .= '... <a class="more" href="' . site_url('read/' . $notice_value['slug']) . '" target="_blank">'
                                            . $this->lang->line('read_more') . '</a>';
                                    }
                                    echo '<p>' . $string . '</p>';
                                    ?>
                                    <div class="logdivider"></div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>

        <!-- Javascript -->
        <script src="<?php echo base_url(); ?>backend/usertemplate/assets/js/jquery-1.11.1.min.js"></script>
        <script src="<?php echo base_url(); ?>backend/usertemplate/assets/bootstrap/js/bootstrap.min.js"></script>
        <script src="<?php echo base_url(); ?>backend/usertemplate/assets/js/jquery.mCustomScrollbar.min.js"></script>
        <script src="<?php echo base_url(); ?>backend/usertemplate/assets/js/jquery.mousewheel.min.js"></script>
        <script type="text/javascript">
            $(document).ready(function () {
                $(document).on('click', '.toggle-password', function () {
                    var input = $(this).siblings('input.form-password');
                    if (!input.length) {
                        input = $(this).closest('.form-group').find('input[type="password"], input[type="text"]');
                    }
                    if (input.attr('type') === 'password') {
                        input.attr('type', 'text');
                        $(this).removeClass('fa-eye').addClass('fa-eye-slash');
                    } else {
                        input.attr('type', 'password');
                        $(this).removeClass('fa-eye-slash').addClass('fa-eye');
                    }
                });

                $('.login-form input[type="text"], .login-form input[type="password"], .login-form textarea').on('focus', function () {
                    $(this).removeClass('input-error');
                });
                $('.login-form').on('submit', function (e) {
                    $(this).find('input[type="text"], input[type="password"], textarea').each(function () {
                        if ($(this).val() == "") {
                            e.preventDefault();
                            $(this).addClass('input-error');
                        } else {
                            $(this).removeClass('input-error');
                        }
                    });
                });
            });

            function refreshCaptcha() {
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url('site/refreshCaptcha'); ?>",
                    data: {},
                    success: function (captcha) {
                        $("#captcha_image").html(captcha);
                    }
                });
            }
        </script>
    </body>
</html>
