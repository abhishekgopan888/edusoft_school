<style type="text/css">
    @media (min-width: 992px) {
        .welcome-notice-row {
            display: flex;
            flex-wrap: wrap;
        }
        .welcome-notice-row > [class*="col-"] {
            display: flex;
            flex-direction: column;
        }
        .welcome-notice-row > [class*="col-"] > .box,
        .welcome-notice-row > [class*="col-"] > .student-welcome-card {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .welcome-notice-row > [class*="col-"] > .box > .box-body {
            flex: 1;
        }
    }

    .student-welcome-card {
        position: relative;
        overflow: hidden;
        border-radius: 18px !important;
        background: linear-gradient(135deg, #4e1d9c 0%, #6d28d9 48%, #c44ecc 100%) !important;
        border: 1px solid rgba(255, 255, 255, 0.22) !important;
        box-shadow: 0 14px 32px -8px rgba(96, 60, 216, 0.38), 0 4px 12px rgba(196, 78, 204, 0.18) !important;
        color: #ffffff;
        padding: 22px 24px;
        margin-bottom: 20px;
        justify-content: space-between;
    }

    .student-welcome-card::before {
        content: '';
        position: absolute;
        top: -55px;
        right: -45px;
        width: 190px;
        height: 190px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.22) 0%, rgba(255, 255, 255, 0) 70%);
        pointer-events: none;
    }

    .student-welcome-card::after {
        content: '';
        position: absolute;
        bottom: -70px;
        left: 35%;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(236, 106, 216, 0.26) 0%, rgba(236, 106, 216, 0) 72%);
        pointer-events: none;
    }

    .student-welcome-top {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        gap: 18px;
    }

    .student-welcome-avatar-wrap {
        position: relative;
        flex-shrink: 0;
    }

    .student-welcome-avatar {
        width: 82px;
        height: 82px;
        border-radius: 18px;
        object-fit: cover;
        border: 3px solid rgba(255, 255, 255, 0.5);
        background: rgba(255, 255, 255, 0.92);
        box-shadow: 0 8px 20px rgba(24, 6, 56, 0.28);
        display: block;
    }

    .student-welcome-status-dot {
        position: absolute;
        bottom: -2px;
        right: -2px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: #22c55e;
        border: 2.5px solid #6d28d9;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.25);
    }

    .student-welcome-heading {
        flex: 1;
        min-width: 0;
    }

    .student-welcome-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.9px;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.92);
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.24);
        border-radius: 999px;
        padding: 3px 10px;
        margin-bottom: 8px;
    }

    .student-welcome-name {
        margin: 0;
        font-size: 21px;
        font-weight: 700;
        line-height: 1.25;
        color: #ffffff;
        word-break: break-word;
    }

    .student-welcome-subtext {
        margin: 5px 0 0;
        font-size: 12.5px;
        line-height: 1.45;
        color: rgba(255, 255, 255, 0.88);
    }

    .student-welcome-subtext.is-warning {
        color: #fde68a;
        font-weight: 600;
    }

    .student-welcome-subtext.is-good {
        color: #bbf7d0;
        font-weight: 600;
    }

    .student-welcome-chips {
        position: relative;
        z-index: 2;
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 16px;
    }

    .student-welcome-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 11px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.22);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        font-size: 12px;
        font-weight: 600;
        color: #ffffff;
    }

    .student-welcome-chip i {
        font-size: 12px;
        opacity: 0.9;
    }

    .student-welcome-footer {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 18px;
        padding-top: 14px;
        border-top: 1px solid rgba(255, 255, 255, 0.18);
    }

    .student-welcome-codes {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .student-welcome-code-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #ffffff;
        border-radius: 9px;
        padding: 4px 8px;
        box-shadow: 0 3px 10px rgba(24, 6, 56, 0.18);
        transition: transform 0.2s ease;
    }

    .student-welcome-code-pill:hover {
        transform: translateY(-1px);
    }

    .student-welcome-code-pill img {
        display: block;
        max-height: 36px;
        width: auto;
    }

    body.dark .student-welcome-code-pill img.qrcodeimg,
    .student-welcome-code-pill img.qrcodeimg {
        filter: none !important;
        width: 36px;
        height: 36px;
    }

    .student-welcome-card .btn_student_analysis {
        margin-left: auto !important;
        background: #ffffff !important;
        background-image: none !important;
        color: #5b21b6 !important;
        border: 1px solid rgba(255, 255, 255, 0.9) !important;
        border-radius: 11px !important;
        padding: 9px 16px !important;
        font-size: 12.5px !important;
        font-weight: 700 !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 7px !important;
        box-shadow: 0 6px 16px rgba(24, 6, 56, 0.22) !important;
        transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease !important;
    }

    .student-welcome-card .btn_student_analysis:hover,
    .student-welcome-card .btn_student_analysis:focus {
        background: #f5f3ff !important;
        color: #4c1d95 !important;
        transform: translateY(-1px);
        box-shadow: 0 10px 22px rgba(24, 6, 56, 0.28) !important;
    }

    @media (max-width: 575px) {
        .student-welcome-card {
            padding: 18px 16px;
        }
        .student-welcome-top {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }
        .student-welcome-avatar {
            width: 68px;
            height: 68px;
        }
        .student-welcome-name {
            font-size: 18px;
        }
        .student-welcome-card .btn_student_analysis {
            width: 100%;
            justify-content: center !important;
            margin-left: 0 !important;
        }
    }

    /* Clean Scoped Styling for Dashboard Tables & Widget Lists */
    .user-dashboard-content .box.borderwhite .direct-chat-messages {
        height: 250px;
        padding: 14px 16px !important;
    }

    .user-dashboard-content .box.borderwhite .direct-chat-messages::-webkit-scrollbar,
    .user-dashboard-content .box.borderwhite .table-responsive::-webkit-scrollbar {
        width: 5px;
        height: 5px;
    }

    .user-dashboard-content .box.borderwhite .direct-chat-messages::-webkit-scrollbar-track,
    .user-dashboard-content .box.borderwhite .table-responsive::-webkit-scrollbar-track {
        background: transparent;
    }

    .user-dashboard-content .box.borderwhite .direct-chat-messages::-webkit-scrollbar-thumb,
    .user-dashboard-content .box.borderwhite .table-responsive::-webkit-scrollbar-thumb {
        background: rgba(96, 60, 216, 0.24);
        border-radius: 999px;
    }

    .user-dashboard-content .box.borderwhite .table-responsive {
        border: none !important;
        box-shadow: none !important;
        background: transparent !important;
        padding: 0 !important;
        margin: 0 !important;
        border-radius: 0 !important;
    }

    html body:not(.dark) .user-dashboard-content table.user-dash-table {
        width: 100% !important;
        margin-bottom: 0 !important;
        border-collapse: separate !important;
        border-spacing: 0 !important;
        border: 1px solid rgba(96, 60, 216, 0.11) !important;
        border-radius: 12px !important;
        overflow: hidden !important;
        background: #ffffff !important;
    }

    html body:not(.dark) .user-dashboard-content table.user-dash-table thead th,
    html body:not(.dark) .user-dashboard-content table.user-dash-table thead th:first-child,
    html body:not(.dark) .user-dashboard-content table.user-dash-table thead th:nth-child(2),
    html body:not(.dark) .user-dashboard-content table.user-dash-table thead th:nth-child(3),
    html body:not(.dark) .user-dashboard-content table.user-dash-table thead th:nth-child(4) {
        background: #f5f3ff !important;
        color: #4c2db3 !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px !important;
        padding: 10px 12px !important;
        border-top: none !important;
        border-bottom: 1.5px solid rgba(96, 60, 216, 0.14) !important;
        width: auto !important;
        min-width: 0 !important;
        max-width: none !important;
        text-align: left !important;
        white-space: nowrap !important;
    }

    html body:not(.dark) .user-dashboard-content table.user-dash-table tbody td,
    html body:not(.dark) .user-dashboard-content table.user-dash-table tbody td:first-child,
    html body:not(.dark) .user-dashboard-content table.user-dash-table tbody td:nth-child(2),
    html body:not(.dark) .user-dashboard-content table.user-dash-table tbody td:nth-child(3),
    html body:not(.dark) .user-dashboard-content table.user-dash-table tbody td:nth-child(4) {
        background: #ffffff !important;
        padding: 11px 12px !important;
        border-top: none !important;
        border-bottom: 1px solid rgba(96, 60, 216, 0.08) !important;
        vertical-align: middle !important;
        width: auto !important;
        min-width: 0 !important;
        max-width: none !important;
        text-align: left !important;
        white-space: normal !important;
        word-break: normal !important;
        overflow-wrap: break-word !important;
        font-size: 12.5px !important;
        color: #334155 !important;
    }

    html body:not(.dark) .user-dashboard-content table.user-dash-table tbody tr:last-child td {
        border-bottom: none !important;
    }

    html body:not(.dark) .user-dashboard-content table.user-dash-table tbody tr:hover td {
        background: #faf8ff !important;
    }

    html body:not(.dark) .user-dashboard-content table.subject-progress-table tbody td:first-child {
        width: 46% !important;
        font-weight: 600 !important;
        color: #1e1b4b !important;
        font-size: 12.5px !important;
    }

    html body:not(.dark) .user-dashboard-content table.subject-progress-table tbody td:nth-child(2) {
        width: 54% !important;
    }

    .dash-progress-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 5px;
    }

    .dash-progress-pct {
        font-size: 11.5px;
        font-weight: 700;
        color: #5b21b6;
        background: rgba(96, 60, 216, 0.09);
        border: 1px solid rgba(96, 60, 216, 0.16);
        border-radius: 999px;
        padding: 1px 8px;
        font-variant-numeric: tabular-nums;
    }

    .user-dashboard-content .progress.progress-minibar {
        height: 7px !important;
        border-radius: 999px !important;
        background: #ede9fe !important;
        box-shadow: none !important;
        overflow: hidden !important;
        margin-bottom: 0 !important;
    }

    .user-dashboard-content .progress.progress-minibar .progress-bar {
        background: linear-gradient(90deg, #603cd8 0%, #c44ecc 100%) !important;
        border-radius: 999px !important;
        box-shadow: none !important;
    }

    .user-dashboard-content .progress.progress-minibar .progress-bar.is-high {
        background: linear-gradient(90deg, #10b981 0%, #059669 100%) !important;
    }

    .dash-book-no-pill {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 7px;
        background: rgba(96, 60, 216, 0.09);
        color: #5b21b6;
        font-weight: 700;
        font-size: 11.5px;
        white-space: nowrap;
    }

    .dash-book-author {
        display: block;
        font-size: 11.5px;
        color: #64748b;
        margin-top: 2px;
    }

    /* Modern Soft-Lavender Cards for List Widgets */
    .user-dashboard-content ul.user-progress {
        margin: 0 !important;
        padding: 0 !important;
    }

    html body:not(.dark) .user-dashboard-content ul.user-progress li.lecture-list,
    html body:not(.dark) .user-dashboard-content ul.user-progress li.doc-file-type {
        background: linear-gradient(135deg, #ffffff 0%, #f5f1ff 100%) !important;
        border: 1px solid rgba(96, 60, 216, 0.20) !important;
        border-left: 3.5px solid #7c3aed !important;
        border-radius: 14px !important;
        padding: 11px 14px !important;
        margin-bottom: 10px !important;
        box-shadow: 0 3px 10px rgba(96, 60, 216, 0.06) !important;
        transition: background 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease !important;
    }

    html body:not(.dark) .user-dashboard-content ul.user-progress li.lecture-list:last-child,
    html body:not(.dark) .user-dashboard-content ul.user-progress li.doc-file-type:last-child {
        margin-bottom: 0 !important;
    }

    html body:not(.dark) .user-dashboard-content ul.user-progress li.lecture-list:hover,
    html body:not(.dark) .user-dashboard-content ul.user-progress li.doc-file-type:hover {
        background: linear-gradient(135deg, #ffffff 0%, #ede7ff 100%) !important;
        border-color: rgba(96, 60, 216, 0.38) !important;
        border-left-color: #603cd8 !important;
        box-shadow: 0 6px 16px rgba(96, 60, 216, 0.12) !important;
        transform: translateY(-1px);
    }

    .user-dashboard-content ul.user-progress li.lecture-list img.img-circle {
        width: 42px !important;
        height: 42px !important;
        min-width: 42px !important;
        border: 2px solid #d8b4fe !important;
        padding: 1.5px;
        background: #ffffff;
        box-shadow: 0 2px 8px rgba(96, 60, 216, 0.14);
    }

    .user-dashboard-content ul.user-progress li.lecture-list .media-title {
        color: #1e1b4b !important;
        font-weight: 700 !important;
        font-size: 13px !important;
        line-height: 1.3;
    }

    .dash-subject-pill {
        display: inline-block;
        margin-top: 4px;
        padding: 2px 8px;
        border-radius: 7px;
        background: rgba(96, 60, 216, 0.10);
        border: 1px solid rgba(96, 60, 216, 0.18);
        color: #5b21b6;
        font-size: 11px;
        font-weight: 600;
        line-height: 1.35;
    }

    .dash-room-pill {
        display: inline-block;
        padding: 2px 9px;
        border-radius: 8px;
        background: #ede9fe;
        color: #5b21b6;
        font-size: 11px;
        font-weight: 700;
        line-height: 1.4;
        margin-bottom: 4px;
    }

    .dash-time-meta {
        font-size: 11.5px;
        color: #64748b;
        font-weight: 500;
        white-space: nowrap;
    }

    .dash-teacher-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 4px;
    }

    .dash-emp-pill {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 7px;
        background: rgba(96, 60, 216, 0.09);
        border: 1px solid rgba(96, 60, 216, 0.16);
        color: #5b21b6;
        font-size: 11px;
        font-weight: 600;
    }

    .user-dashboard-content ul.user-progress li.lecture-list .ms-auto {
        text-align: right;
        flex-shrink: 0;
        padding-left: 10px;
    }

    .user-dashboard-content ul.user-progress li.lecture-list .set-flex .text-muted {
        font-size: 11.5px;
        color: #64748b !important;
        margin-bottom: 0 !important;
    }

    html body:not(.dark) .user-dashboard-content ul.user-progress li.doc-file-type {
        display: flex !important;
        align-items: center !important;
    }

    html body:not(.dark) .user-dashboard-content ul.user-progress li.doc-file-type:last-child {
        border-bottom: 1px solid rgba(96, 60, 216, 0.20) !important;
    }

    .user-dashboard-content ul.user-progress li.doc-file-type .set-flex {
        flex: 1 1 auto;
        min-width: 0;
        width: 100%;
    }

    .user-dashboard-content ul.user-progress li.doc-file-type .media-title a {
        color: #1e1b4b !important;
        font-weight: 600 !important;
        text-decoration: none !important;
    }

    .user-dashboard-content ul.user-progress li.doc-file-type .media-title a:hover {
        color: #603cd8 !important;
    }

    .dash-cert-row {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 12px !important;
        width: 100% !important;
        text-decoration: none !important;
    }

    .dash-cert-left {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 0;
        flex: 1;
    }

    .dash-cert-icon {
        width: 34px;
        height: 34px;
        min-width: 34px;
        border-radius: 10px;
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        border: 1px solid rgba(245, 158, 11, 0.30);
        color: #b45309;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        box-shadow: 0 2px 6px rgba(245, 158, 11, 0.16);
    }

    .dash-cert-info {
        min-width: 0;
        flex: 1;
    }

    .dash-cert-name {
        display: block;
        color: #1e1b4b;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.3;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .dash-cert-sub {
        display: block;
        color: #64748b;
        font-size: 11px;
        font-weight: 500;
        margin-top: 2px;
    }

    .dash-cert-arrow {
        width: 26px;
        height: 26px;
        min-width: 26px;
        border-radius: 50%;
        background: rgba(96, 60, 216, 0.10);
        color: #603cd8;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: 700;
        transition: transform 0.2s ease, background 0.2s ease, color 0.2s ease;
    }

    .dash-cert-row:hover .dash-cert-name {
        color: #603cd8;
    }

    .dash-cert-row:hover .dash-cert-arrow {
        background: #603cd8;
        color: #ffffff;
        transform: translateX(2px);
    }

    .user-dashboard-content .list-group-unbordered > .list-group-item {
        border-left: none !important;
        border-right: none !important;
        border-color: rgba(96, 60, 216, 0.10) !important;
        padding: 9px 4px !important;
        font-size: 12.5px;
    }
</style>
<div class="content-wrapper">
    <section class="content pb0 user-dashboard-content">
		<?php
        foreach ($unread_notifications as $notice_key => $notice_value) {
        ?>
            <div class="dashalert alert alert-success alert-dismissible" role="alert">
                <button type="button" class="alertclose close close_notice stualert" data-dismiss="alert" aria-label="Close" data-noticeid="<?php echo $notice_value->id; ?>"><span aria-hidden="true">&times;</span></button>
                <a href="<?php echo site_url('user/notification') ?>"><?php echo $notice_value->title; ?></a>
            </div>
        <?php
        }
        ?>
    	<div class="row welcome-notice-row">
    		<?php 

    		if ($this->customlib->get_user_dashboard_setting_status('welcome_student')) { ?>
    		<div class="col-lg-6 col-md-6 col-sm-12">
                <?php
                    if (!empty($student_data["image"])) {
                        $file = base_url() . $student_data["image"] . img_time();
                    } else {
                        if (isset($student_data['gender']) && $student_data['gender'] == 'Female') {
                            $file = base_url() . "uploads/student_images/default_female.jpg" . img_time();
                        } else {
                            $file = base_url() . "uploads/student_images/default_male.jpg" . img_time();
                        }
                    }

                    $welcome_name = trim((string) $studentsession_username);
                    if ($welcome_name === '' && !empty($student_detail)) {
                        $welcome_name = trim(implode(' ', array_filter(array(
                            isset($student_detail['firstname']) ? $student_detail['firstname'] : '',
                            isset($student_detail['middlename']) ? $student_detail['middlename'] : '',
                            isset($student_detail['lastname']) ? $student_detail['lastname'] : ''
                        ))));
                    }

                    $student_id_val = !empty($student_data['student_id']) ? $student_data['student_id'] : '';
                    $qr_rel = 'uploads/student_id_card/qrcode/' . $student_id_val . '.png';
                    $bc_rel = 'uploads/student_id_card/barcodes/' . $student_id_val . '.png';
                    $has_qr = ($student_id_val !== '' && file_exists(FCPATH . $qr_rel));
                    $has_bc = ($student_id_val !== '' && file_exists(FCPATH . $bc_rel));
                ?>
	    		<div class="student-welcome-card">
                    <div class="student-welcome-top">
                        <div class="student-welcome-avatar-wrap">
                            <img src="<?php echo $file; ?>" class="student-welcome-avatar" alt="Student Photo">
                            <span class="student-welcome-status-dot"></span>
                        </div>
                        <div class="student-welcome-heading">
                            <span class="student-welcome-eyebrow">
                                <i class="fa fa-graduation-cap"></i>
                                <?php echo $this->lang->line('welcome'); ?><?php
                                    if ($attendence_percentage > 0 && $attendence_percentage < $low_attendance_limit && $low_attendance_limit != '0.00') {
                                        echo ' &bull; ' . $this->lang->line('need_improvement');
                                    } elseif ($attendence_percentage > 0 && $attendence_percentage >= $low_attendance_limit && $low_attendance_limit != '0.00') {
                                        echo ' &bull; ' . $this->lang->line('keep_going');
                                    }
                                ?>
                            </span>
                            <h4 class="student-welcome-name">
                                <?php echo ($welcome_name !== '') ? $welcome_name : $this->lang->line('student'); ?>
                            </h4>
                            <?php if ($attendence_percentage > 0 && $attendence_percentage < $low_attendance_limit && $low_attendance_limit != '0.00') { ?>
                                <p class="student-welcome-subtext is-warning">
                                    <?php echo $this->lang->line('your_current_attendance_is'); ?> <?php echo $attendence_percentage; ?>% <?php echo $this->lang->line('which_is_lower_than'); ?> <?php echo $low_attendance_limit; ?>% <?php echo $this->lang->line('of_minimum_attendance_mark'); ?>.
                                </p>
                            <?php } elseif ($attendence_percentage > 0 && $attendence_percentage >= $low_attendance_limit && $low_attendance_limit != '0.00') { ?>
                                <p class="student-welcome-subtext is-good">
                                    <?php echo $this->lang->line('your_current_attendance_is'); ?> <?php echo $attendence_percentage; ?>% <?php echo $this->lang->line('which_is_above'); ?> <?php echo $low_attendance_limit; ?>% <?php echo $this->lang->line('of_minimum_attendance_mark'); ?>.
                                </p>
                            <?php } else { ?>
                                <p class="student-welcome-subtext">
                                    <?php echo $this->setting_model->getCurrentSchoolName(); ?>
                                </p>
                            <?php } ?>
                        </div>
                    </div>

                    <div class="student-welcome-chips">
                        <?php if (!empty($student_detail['class'])) { ?>
                            <span class="student-welcome-chip">
                                <i class="fa fa-university"></i>
                                <?php echo $this->lang->line('class'); ?>: <?php echo $student_detail['class'] . (!empty($student_detail['section']) ? ' (' . $student_detail['section'] . ')' : ''); ?>
                            </span>
                        <?php } ?>
                        <?php if (!empty($student_detail['admission_no'])) { ?>
                            <span class="student-welcome-chip">
                                <i class="fa fa-id-badge"></i>
                                <?php echo $this->lang->line('admission_no'); ?>: <?php echo $student_detail['admission_no']; ?>
                            </span>
                        <?php } ?>
                        <?php if (!empty($student_detail['roll_no'])) { ?>
                            <span class="student-welcome-chip">
                                <i class="fa fa-hashtag"></i>
                                <?php echo $this->lang->line('roll_no'); ?>: <?php echo $student_detail['roll_no']; ?>
                            </span>
                        <?php } ?>
                        <?php if ($attendence_percentage >= 0 && $attendence_percentage != '-1') { ?>
                            <span class="student-welcome-chip">
                                <i class="fa fa-calendar-check-o"></i>
                                <?php echo $this->lang->line('attendance'); ?>: <?php echo $attendence_percentage; ?>%
                            </span>
                        <?php } ?>
                    </div>

                    <div class="student-welcome-footer">
                        <?php if ($has_qr || $has_bc || $student_id_val !== '') { ?>
                            <div class="student-welcome-codes">
                                <?php if ($has_qr) { ?>
                                    <a class="student-welcome-code-pill" href="<?php echo $this->media_storage->getImageURL($qr_rel); ?>" target="_blank" title="QR Code">
                                        <img class="qrcodeimg" src="<?php echo $this->media_storage->getImageURL($qr_rel); ?>" alt="QR Code" onerror="this.parentElement.style.display='none'" />
                                    </a>
                                <?php } elseif ($student_id_val !== '') { ?>
                                    <a class="student-welcome-code-pill" id="welcome_qr_link" href="#" title="QR Code" style="display:none;">
                                        <img class="qrcodeimg" id="welcome_qr_img" src="" alt="QR Code" />
                                    </a>
                                <?php } ?>
                                <?php if ($has_bc) { ?>
                                    <a class="student-welcome-code-pill" href="<?php echo $this->media_storage->getImageURL($bc_rel); ?>" target="_blank" title="Barcode">
                                        <img src="<?php echo base_url($bc_rel); ?>" alt="Barcode" onerror="this.parentElement.style.display='none'" />
                                    </a>
                                <?php } ?>
                            </div>
                        <?php } ?>

                        <a href="javascript:void(0);" class="btn btn-primary btn-sm btn_student_analysis" data-student_id="<?php echo $student_id_val; ?>">
                            <i class="fa fa-line-chart"></i> Child Performance Analysis &amp; AI Insights
                        </a>
                    </div>
	            </div>   
	        </div><!--./col-lg-6-->

	    <?php } ?>
		
	    <?php if ($this->customlib->get_user_dashboard_setting_status('notice_board') && $this->module_lib->hasActive('communicate') && $this->studentmodule_lib->hasActive('notice_board')) { ?>
			<div class="col-lg-6 col-md-6 col-sm-12">	    		 
				<div class="box borderwhite shadow">
                    <div class="box-header with-border">
                        <h3 class="box-title"><?php echo $this->lang->line('notice_board'); ?></h3>      
                    </div>
                    <div class="box-body pb0">
						<?php if(!empty($notificationlist)){ ?>
                    	<ul class="user-progress ps mb0">
                    		<?php for($i=0;$i<4;$i++){
                    			$notification = array();
                    			if(!empty($notificationlist[$i])){
	                    			$notification=$notificationlist[$i];
                                }
	                    	?>
	                    <?php if(!empty($notification)){ ?>
			                <li class="doc-file-type">			                   
				                <div class="set-flex">
					                <div class="media-title"><?php if(!empty($notification)){ ?>
									<a href="<?php echo base_url(); ?>user/notification" class="displayinline text-muted" target="_blank">
									
					                	<?php if ($notification['notification_id'] == "read") { ?>
                                            <img src="<?php echo base_url() ?>/backend/images/read_one.png">
                                        <?php } else { ?>
                                            <img src="<?php echo base_url() ?>backend/images/unread_two.png">
                                        <?php }?>
										
										&nbsp;<?php  echo $notification['title']; ?> (<?php if(!empty($notification)){ echo "<i class='fa fa-clock-o text-aqua'></i>". ' '. date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($notification['date']));} ?>)
					                </a><?php } ?>
									</div>                

			            		</div>   
				               
			                </li><!-- /.item -->
			            <?php } } ?>
			                
			            </ul>  
						<?php }else{ ?>
							<img src="https://smart-school.in/ssappresource/images/addnewitem.svg"  width="150" class="center-block mt20">
						<?php } ?>
                    </div>                   
                </div>	 
	        </div><!--./col-lg-6-->  
	    <?php } ?>
    	</div><!--./row-->	
		 
		<div class="row">
			<?php if ($this->customlib->get_user_dashboard_setting_status('subject_progress') && $this->module_lib->hasActive('lesson_plan') && $this->studentmodule_lib->hasActive('syllabus_status')) { ?>
			<div class="col-lg-4 col-md-4 col-sm-12">
				<div class="box borderwhite shadow">
                    <div class="box-header with-border">
                        <h3 class="box-title"><?php echo $this->lang->line('subject_progress'); ?></h3>      
                    </div>
                    <div class="box-body direct-chat-messages">
                    	<div class="table-responsive">
							<?php   if (!empty($subjects_data)) {  ?>
                    		<table class="table table-hover user-dash-table subject-progress-table">
                    			<thead>
                    			<tr>
                    				<th><?php echo $this->lang->line('subject'); ?></th>
                    				<th><?php echo $this->lang->line('progress'); ?></th>
                    			</tr>
                    			</thead>
                    			<tbody>
                    		<?php 
                                    foreach ($subjects_data as $key => $value) {
                                        $pct = isset($value['complete']) ? (int) $value['complete'] : 0;
                            ?>
                    			<tr>
                    				<td><?php echo $value['lebel']; ?></td>
                    				<td>
                    					<div class="dash-progress-row">
                    						<span class="text-muted" style="font-size:11.5px;">Completed</span>
                    						<span class="dash-progress-pct"><?php echo $pct; ?>%</span>
                    					</div>
                    					<div class="progress progress-minibar">
										  <div class="progress-bar <?php echo ($pct >= 80) ? 'is-high' : ''; ?>" role="progressbar" aria-valuenow="<?php echo $pct; ?>"
										  aria-valuemin="0" aria-valuemax="100" style="width:<?php echo ($pct != 0) ? $pct : 0; ?>%">
										  </div>
										</div>
                    				</td>
                    			</tr>
                    		<?php }  ?>
                    			</tbody>
                    		</table>
							<?php }else{  ?>
								<img src="https://smart-school.in/ssappresource/images/addnewitem.svg"  width="150" class="center-block mt20">
							<?php } ?>
                    	</div>
                    </div>
                </div>
			</div><!--./col-lg-4-->
		<?php } ?>
		
		<?php if ($this->customlib->get_user_dashboard_setting_status('upcomming_class') && $this->module_lib->hasActive('academics') && $this->studentmodule_lib->hasActive('class_timetable')) { ?>
			<div class="col-lg-4 col-md-4 col-sm-12">
				<div class="box borderwhite shadow">
                    <div class="box-header with-border">
                        <h3 class="box-title"><?php echo $this->lang->line('upcomming_class'); ?></h3>      
                    </div>
                    <div class="box-body direct-chat-messages">					 
					
						<?php if (!empty($timetable)) { ?>
                    	<ul class="user-progress">

                    	<?php 
						//===========================
						$status=0;
                    	foreach ($timetable as $tm_key => $tm_value) {
                    		if (!empty($tm_value)) {
                    			$status=1;
                    			break;
                    		}
                    	}
                    	if($status==0){ ?>
                    		<img src="https://smart-school.in/ssappresource/images/addnewitem.svg"  width="150" class="center-block mt20">
                    	<?php }
                    	//===========================

                    		foreach ($timetable as $tm_key => $tm_value) {

                    			if (!$timetable[$tm_key]) {
                    	 ?>
			            <?php }else{ 
                                for($i=0;$i<5;$i++){

	                                $timetablelist = array();
	                    			if(!empty($timetable[$tm_key][$i])){
	                    				
		                    			$timetablelist=$timetable[$tm_key][$i];
		                 
	                                }
 
			             if(!empty($timetablelist)){ ?>
			            	<li class="lecture-list">

			            		<?php $profile_pic = '';
			            		if($timetablelist->image !=''){
				            	    $profile_pic = 'uploads/staff_images/'.$timetablelist->image;
				            	}else{
				            	    if($timetablelist->gender == 'Male'){
	                                    $profile_pic = 'uploads/staff_images/default_male.jpg';
				            		 }else{
	                                    $profile_pic = 'uploads/staff_images/default_female.jpg';
				            		} 
			            		}?>
			                    <img src="<?php echo base_url(); ?><?php echo $profile_pic.img_time(); ?>" alt="" class="img-circle msr-3 object-fit-cover fit-image-40" width="40" height="40">

				                <div class="set-flex">
					                <div class="media-title bmedium"><?php echo $timetablelist->name.' '.$timetablelist->surname.' (' . $timetablelist->employee_id .')'; ?> 
					                </div>
					                <div>
					                	<span class="dash-subject-pill"><?php
					                	if(!empty($timetablelist)){
                                            echo $timetablelist->subject_name;
                                            if ($timetablelist->code != '') {
                                                echo " (" . $timetablelist->code . ")";
                                            }
                                        }
                                        ?></span>
                                    </div>
			            		</div>    
				                 <div class="ms-auto">
					                <div><span class="dash-room-pill"><?php echo $this->lang->line('room_no'); ?>: <?php echo $timetablelist->room_no; ?></span></div>
					                <div class="dash-time-meta"><i class="fa fa-clock-o"></i> <?php echo $timetablelist->time_from ?> - <?php echo $timetablelist->time_to; ?></div>
				                 </div>
			                </li>
			           <?php } } } }  ?>
			               
			            </ul>
						<?php }else{  ?>
							<img src="https://smart-school.in/ssappresource/images/addnewitem.svg"  width="150" class="center-block mt20">
						<?php } ?>
                    </div>
                </div>
			</div><!--./col-lg-4-->
		<?php } ?>

		<?php if ($this->customlib->get_user_dashboard_setting_status('homework') && $this->module_lib->hasActive('homework') && $this->studentmodule_lib->hasActive('homework') ) { ?>
			<div class="col-lg-4 col-md-4 col-sm-12">
				<div class="box borderwhite shadow">
                    <div class="box-header with-border">
                        <h3 class="box-title"><?php echo $this->lang->line('homework'); ?></h3>      
                    </div>

                    <div class="box-body direct-chat-messages">
                    	
						<?php if(!empty($homeworklist)){ ?>
                    	<ul class="user-progress ps">
                    		<?php for($i=0;$i<5;$i++){
                    			$homework = array();
                    			if(!empty($homeworklist[$i])){
	                    			$homework=$homeworklist[$i];
                                }
	                    	?>
	                    <?php if(!empty($homework)){ ?>
			                <li class="doc-file-type">
				                <div class="set-flex">
					                <div class="media-title font-16"><?php if(!empty($homework)){ ?><a href="<?php echo base_url(); ?>user/homework" class="displayinline text-muted" target="_blank"><?php  echo $homework['subject_name']; ?> (<?php  echo $homework['subject_code']; ?>)									
									</a><?php } ?></div>
					                <div class="text-muted mb8"><?php if(!empty($homework)){ echo $this->lang->line('homework_date').': '. date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($homework['homework_date'])) .',';} ?> <?php if(!empty($homework)){ echo $this->lang->line('submission_date'). ': '. date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($homework['submit_date'])) .',';} ?> <?php if(!empty($homework)){

                                        if ($homework["status"] == 'submitted') {
                                            $status_class = "class= 'label label-warning'";
                                            $status_homework = $this->lang->line('submitted');
                                        }else{
                                            $status_class = "class= 'label label-danger'";
                                            $status_homework = $this->lang->line("pending");
                                        }
                      
                                        if ($homework["homework_evaluation_id"] != 0) {
                                           
                                            $status_class = "class= 'label label-success'";
                                            $status_homework = $this->lang->line("evaluated");
                                        }

                                        echo $this->lang->line('status').': ';
                                        ?>
                                        <label <?php echo $status_class; ?>><?php echo $status_homework; ?></label>
								    <?php	
								    }
									?>

					            </div>
			            		</div> 
			                </li><!-- /.item -->
			            <?php } } ?>			                
			            </ul> 
						<?php }else{ ?>
							<img src="https://smart-school.in/ssappresource/images/addnewitem.svg"  width="150" class="center-block mt20">
						<?php } ?>
                    </div>
                </div>
			</div><!--./col-lg-4-->	
		<?php } ?>
			
		
		</div><!--./row-->	

		<div class="row">
		<?php if ($this->customlib->get_user_dashboard_setting_status('teacher_list') && $this->module_lib->hasActive('human_resource')) { ?>
			<div class="col-lg-4 col-md-4 col-sm-12">
				<div class="box borderwhite shadow">
                    <div class="box-header with-border">
                        <h3 class="box-title"><?php echo $this->lang->line('teacher_list'); ?></h3>      
                    </div>

                    <div class="box-body direct-chat-messages">                    	
						<?php  					 
						 
							if(!empty($teacherlist)){   
								
						?>
                    	<ul class="user-progress ps">
                    		<?php foreach ($teacherlist as $teacher) {							 
								
								$class_teacher = '';
							
								if ($teacher[0]->class_teacher == $teacher[0]->staff_id) {
									$class_teacher = '<span class="label label-success bolds">' . $this->lang->line('class_teacher') . '</span>' ;
								}
							?>
							<li class="lecture-list">

			            		<?php 
										$profile_pic = '';
										
										if($teacher[0]->image !=''){
											$profile_pic = 'uploads/staff_images/'.$teacher[0]->image;
										}else{
											if($teacher[0]->gender == 'Male'){
												$profile_pic = 'uploads/staff_images/default_male.jpg';
											}else{
												$profile_pic = 'uploads/staff_images/default_female.jpg';
											} 
										}
								?>
			                    <img src="<?php echo base_url(); ?><?php echo $profile_pic.img_time(); ?>" alt="" class="img-circle msr-3 object-fit-cover fit-image-40" width="40" height="40">

				                <div class="set-flex">
					                <div class="media-title bmedium"><?php echo $teacher[0]->name . " " . $teacher[0]->surname; ?></div>
					                <div class="dash-teacher-meta">
					                    <span class="dash-emp-pill">ID: <?php echo $teacher[0]->employee_id; ?></span>
					                    <?php echo $class_teacher; ?>
					                </div>
			            		</div>  
			                </li>
							
			                <?php } ?>		            		                
			            </ul> 
						<?php  }else{ ?>
							<img src="https://smart-school.in/ssappresource/images/addnewitem.svg"  width="150" class="center-block mt20">
						<?php } ?>
                    </div>
                </div>
			</div><!--./col-lg-4-->	
		<?php } ?>	

		<?php if ($this->customlib->get_user_dashboard_setting_status('visitor_list') && $this->module_lib->hasActive('front_office') && $this->studentmodule_lib->hasActive('visitor_book')) { ?>
			<div class="col-lg-4 col-md-4 col-sm-12">
				<div class="box borderwhite shadow">
                    <div class="box-header with-border">
                        <h3 class="box-title"><?php echo $this->lang->line('visitor_list'); ?></h3>      
                    </div>
                    <div class="box-body direct-chat-messages">
						<?php if(!empty($visitor_list)){ ?>
                    	<ul class="user-progress ps">                    		 
	                    <?php 
							foreach($visitor_list as $visitor_value){
							?>
			                <li class="doc-file-type">			                   
				                <div class="set-flex">
					                <div class="text-muted mb8">
										<b><?php echo $visitor_value['name']; ?></b><br> (<?php echo $this->lang->line('purpose'); ?>: <?php echo $visitor_value['purpose']; ?>)				
									</div>									
					                <div class="text-muted mb8"><?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($visitor_value['date'])); ?>
					               </div>
			            		</div> 			               
			                </li><!-- /.item -->
			            <?php } ?>
			                
			            </ul>
						<?php }else{ ?>
						
						<img src="https://smart-school.in/ssappresource/images/addnewitem.svg"  width="150" class="center-block mt20">
						
						<?php } ?>					
                    </div>                   
                </div>    
			</div><!--./col-lg-4-->
		<?php } ?>	
		
		<?php if ($this->customlib->get_user_dashboard_setting_status('library') && $this->module_lib->hasActive('library') && $this->studentmodule_lib->hasActive('library')) { ?>
			<div class="col-lg-4 col-md-4 col-sm-12">
				<div class="box borderwhite shadow">
                    <div class="box-header with-border">
                        <h3 class="box-title"><?php echo $this->lang->line('library_book_issue_list');?></h3>      
                    </div>

                    <div class="box-body direct-chat-messages">
                        <?php
                        $unreturned_books = array();
                        if (!empty($bookList)) {
                            foreach ($bookList as $bk_val) {
                                if (isset($bk_val['is_returned']) && $bk_val['is_returned'] == 0) {
                                    $unreturned_books[] = $bk_val;
                                }
                            }
                        }
                        ?>
                        <?php if (empty($unreturned_books)) { ?>
                            <img src="https://smart-school.in/ssappresource/images/addnewitem.svg" width="150" class="center-block mt20">
                        <?php } else { ?>
                    	<div class="table-responsive">
                    		<table class="table table-hover user-dash-table library-issue-table">
                    			<thead>
                    			<tr>
                    				<th><?php echo $this->lang->line('book_no')?></th>
                    				<th><?php echo $this->lang->line('book_title')?></th>
                    				<th><?php echo $this->lang->line('issue_date')?></th>                    				 
                    				<th><?php echo $this->lang->line('due_return')?></th>
                    			</tr>
                    			</thead>
                    			<tbody>
                                <?php foreach ($unreturned_books as $value) { ?>
                                    <tr>	
										<td><span class="dash-book-no-pill"><?php echo $value['book_no']; ?></span></td>
                                        <td>
                                            <strong style="color:#1e1b4b;"><?php echo $value['book_title']; ?></strong>
                                            <?php if (!empty($value['author'])) { ?>
                                                <span class="dash-book-author"><?php echo $value['author']; ?></span>
                                            <?php } ?>
                                        </td>                                                         
                                        <td> 
                                            <?php
                                            if ($value['issue_date'] != '') {
                                                echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($value['issue_date']));
                                            }
                                            ?>
                                        </td> 
                                        <td>
                                            <?php
                                            if ($value['duereturn_date'] != '') {
                                                echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($value['duereturn_date']));
                                            }
                                            ?> 
                                        </td>                                   
                                    </tr>
								<?php } ?>
                    			</tbody>
                            </table>                    			
                    	</div>
                        <?php } ?>
                    </div>
                </div>    
			</div><!--./col-lg-4-->
		<?php } ?>

		<?php if ($this->module_lib->hasActive('certificate') && $this->studentmodule_lib->hasActive('certificate')) { ?>
			<div class="col-lg-4 col-md-4 col-sm-12">
				<div class="box borderwhite shadow">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-newspaper-o text-aqua"></i> <?php echo $this->lang->line('certificate'); ?></h3>
                        <div class="box-tools pull-right">
                            <a href="<?php echo base_url(); ?>user/certificate" class="btn btn-xs btn-primary"><i class="fa fa-eye"></i> <?php echo $this->lang->line('view_all'); ?></a>
                        </div>
                    </div>
                    <div class="box-body direct-chat-messages">
                        <?php if (!empty($certificateList)) { ?>
                            <ul class="user-progress ps mb0">
                                <?php foreach (array_slice($certificateList, 0, 5) as $cert) { ?>
                                    <li class="doc-file-type">
                                        <a href="<?php echo base_url(); ?>user/certificate" class="dash-cert-row">
                                            <div class="dash-cert-left">
                                                <span class="dash-cert-icon"><i class="fa fa-certificate"></i></span>
                                                <div class="dash-cert-info">
                                                    <span class="dash-cert-name"><?php echo $cert->certificate_name; ?></span>
                                                    <span class="dash-cert-sub"><?php echo $this->lang->line('certificate'); ?> &bull; <?php echo $this->lang->line('view'); ?></span>
                                                </div>
                                            </div>
                                            <span class="dash-cert-arrow"><i class="fa fa-angle-right"></i></span>
                                        </a>
                                    </li>
                                <?php } ?>
                            </ul>
                        <?php } else { ?>
                            <img src="https://smart-school.in/ssappresource/images/addnewitem.svg" width="150" class="center-block mt20">
                        <?php } ?>
                    </div>
                </div>    
			</div><!--./col-lg-4-->
		<?php } ?>

			<div class="col-lg-4 col-md-4 col-sm-12">
				<div class="box borderwhite shadow">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-id-card-o text-aqua"></i> <?php echo $this->lang->line('student_id_card'); ?></h3>
                        <div class="box-tools pull-right">
                            <button type="button" class="btn btn-xs btn-primary print_user_idcard"><i class="fa fa-print"></i> <?php echo $this->lang->line('view') . ' & ' . $this->lang->line('print'); ?></button>
                        </div>
                    </div>
                    <div class="box-body direct-chat-messages">
                        <div class="text-center mb10">
                            <?php   
                                if (!empty($student_data["image"])) {
                                    $file = base_url() . $student_data["image"].img_time();
                                } else {                            
                                    if ($student_data['gender'] == 'Female') {
                                        $file = base_url() . "uploads/student_images/default_female.jpg".img_time();
                                    } else {
                                        $file = base_url() . "uploads/student_images/default_male.jpg".img_time();
                                    }
                                }
                            ?>
                            <img src="<?php echo $file; ?>" class="img-circle" width="60" height="60" style="border: 2px solid #603cd8; object-fit: cover;">
                            <h4 class="mt5 mb0"><b><?php echo !empty($welcome_name) ? $welcome_name : $studentsession_username; ?></b></h4>
                        </div>
                        <ul class="list-group list-group-unbordered mb0">
                            <?php if (!empty($student_detail['admission_no'])) { ?>
                                <li class="list-group-item"><b><?php echo $this->lang->line('admission_no'); ?>:</b> <span class="pull-right"><?php echo $student_detail['admission_no']; ?></span></li>
                            <?php } ?>
                            <?php if (!empty($student_detail['roll_no'])) { ?>
                                <li class="list-group-item"><b><?php echo $this->lang->line('roll_no'); ?>:</b> <span class="pull-right"><?php echo $student_detail['roll_no']; ?></span></li>
                            <?php } ?>
                            <?php if (!empty($student_detail['class'])) { ?>
                                <li class="list-group-item"><b><?php echo $this->lang->line('class'); ?>:</b> <span class="pull-right"><?php echo $student_detail['class'] . ' (' . $student_detail['section'] . ')'; ?></span></li>
                            <?php } ?>
                            <?php if (!empty($student_detail['guardian_name'])) { ?>
                                <li class="list-group-item"><b><?php echo $this->lang->line('guardian_name'); ?>:</b> <span class="pull-right"><?php echo $student_detail['guardian_name']; ?></span></li>
                            <?php } ?>
                            <?php if (!empty($student_detail['dob'])) { ?>
                                <li class="list-group-item"><b><?php echo $this->lang->line('date_of_birth'); ?>:</b> <span class="pull-right"><?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($student_detail['dob'])); ?></span></li>
                            <?php } ?>
                        </ul>
                    </div>
                </div>    
			</div><!--./col-lg-4-->
		
		</div><!--./row--> 
	</section>
</div>	

<div class="modal fade" id="user_idcardModal" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><?php echo $this->lang->line('student_id_card'); ?></h4>
            </div>
            <div class="modal-body" id="user_idcard_detail">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo $this->lang->line('close'); ?></button>
                <button type="button" class="btn btn-primary" onclick="printIDCardContent()"><i class="fa fa-print"></i> <?php echo $this->lang->line('print'); ?></button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).on('click', '.print_user_idcard', function () {
        $.ajax({
            url: '<?php echo base_url(); ?>user/user/print_idcard',
            type: 'POST',
            success: function (data) {
                $('#user_idcard_detail').html(data);
                $('#user_idcardModal').modal('show');
            }
        });
    });

    function printIDCardContent() {
        var frame1 = $('<iframe />');
        frame1[0].name = "frame1";
        frame1.css({ "position": "absolute", "top": "-1000000px" });
        $("body").append(frame1);
        var frameDoc = frame1[0].contentWindow ? frame1[0].contentWindow : frame1[0].contentDocument.document ? frame1[0].contentDocument.document : frame1[0].contentDocument;
        frameDoc.document.open();
        frameDoc.document.write('<html><head><title></title>');
        frameDoc.document.write('<link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/idcard.css">');
        frameDoc.document.write('</head><body>');
        frameDoc.document.write($('#user_idcard_detail').html());
        frameDoc.document.write('</body></html>');
        frameDoc.document.close();
        setTimeout(function () {
            window.frames["frame1"].focus();
            window.frames["frame1"].print();
            frame1.remove();
        }, 500);
    }
</script>

<script type="text/javascript">
    $(document).ready(function() {
        $(document).on('click', '.close_notice', function() {
            var data = $(this).data();

            $.ajax({
                type: "POST",
                url: "<?php echo site_url("user/notification/read") ?>",   
                data: {
                    'notice': data.noticeid
                },
                dataType: "json",
                success: function(data) {
                    if (data.status == "fail") {

                        errorMsg(data.msg);
                    } else {
                        successMsg(data.msg);
                    }
                }
            });
        });
    });	
</script>

<!--====================== STUDENT ANALYSIS MODAL ============================-->
<div class="modal fade" id="modal_student_analysis" tabindex="-1" role="dialog" aria-labelledby="studentAnalysisModalLabel">
    <div class="modal-dialog modal-lg" role="document" style="width: 90%; max-width: 1050px;">
        <div class="modal-content" style="border-radius: 8px; overflow: hidden; box-shadow: 0 5px 25px rgba(0,0,0,0.25);">
            <div class="modal-header analysis-modal-header">
                <h4 class="modal-title"><i class="fa fa-line-chart"></i> Comprehensive Student Analysis &amp; Performance Insights</h4>
                <div class="analysis-header-actions">
                    <a href="#" id="btn_modal_export_top" target="_blank" class="btn btn-primary btn-sm"><i class="fa fa-print"></i> Export / Print Report</a>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
                </div>
            </div>

            <div class="modal-body" style="padding: 20px; background: #f8fafc; max-height: 80vh; overflow-y: auto;">
                <div id="analysis_loading" style="text-align: center; padding: 60px 20px;">
                    <i class="fa fa-spinner fa-spin fa-3x text-primary" style="color: #2a5298;"></i>
                    <h4 style="margin-top: 15px; color: #444;">Synthesizing Student Analytics & Exam Trends...</h4>
                    <p class="text-muted">Analyzing attendance, examination marks, and performance records.</p>
                </div>

                <div id="analysis_content" style="display:none;">
                    <!-- HERO STUDENT BANNER -->
                    <div style="background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px 20px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                        <div style="display: flex; align-items: center;">
                            <img id="ana_student_img" src="" alt="Avatar" style="width: 70px; height: 70px; border-radius: 50%; object-fit: cover; border: 3px solid #2a5298; margin-right: 18px;">
                            <div>
                                <h3 id="ana_student_name" style="margin: 0 0 4px 0; font-weight: bold; color: #1e293b; font-size: 20px;"></h3>
                                <div style="color: #64748b; font-size: 13px;">
                                    <span><strong>Adm No:</strong> <span id="ana_adm_no"></span></span> &nbsp;|&nbsp;
                                    <span><strong>Roll No:</strong> <span id="ana_roll_no"></span></span> &nbsp;|&nbsp;
                                    <span><strong>Class:</strong> <span id="ana_class_sec"></span></span>
                                </div>
                            </div>
                        </div>
                        <div style="text-align: right; margin-top: 10px;">
                            <div style="font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: bold;">Overall Performance Rating</div>
                            <div style="display:flex; align-items:center; justify-content:flex-end; gap:8px; margin-top: 2px;">
                                <span id="ana_composite_score" style="font-size: 24px; font-weight: bold; color: #1e3c72;"></span>
                                <span id="ana_perf_badge" class="label" style="font-size: 12px; padding: 4px 10px;"></span>
                            </div>
                        </div>
                    </div>

                    <!-- MODAL TABS -->
                    <div class="nav-tabs-custom" style="box-shadow: none; border-radius: 8px; border: 1px solid #e2e8f0;">
                        <ul class="nav nav-tabs" style="border-bottom: 2px solid #e2e8f0; background: #fff; border-radius: 8px 8px 0 0;">
                            <li class="active"><a href="#ana_tab_overview" data-toggle="tab"><i class="fa fa-dashboard text-blue"></i> Executive Overview</a></li>
                            <li><a href="#ana_tab_exams" data-toggle="tab"><i class="fa fa-graduation-cap text-purple"></i> Examination & Subjects</a></li>
                            <li><a href="#ana_tab_attendance" data-toggle="tab"><i class="fa fa-calendar-check-o text-green"></i> Attendance Trends</a></li>
                            <li><a href="#ana_tab_finance" data-toggle="tab"><i class="fa fa-credit-card text-orange"></i> Fees & Discipline</a></li>
                        </ul>

                        <div class="tab-content" style="padding: 20px; background: #fff; border-radius: 0 0 8px 8px;">
                            <!-- TAB 1: OVERVIEW -->
                            <div class="tab-pane active" id="ana_tab_overview">
                                <!-- 4 KPI CARDS -->
                                <div class="row" style="margin-bottom: 20px;">
                                    <div class="col-md-3 col-sm-6">
                                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 3px solid #6366f1; border-radius: 6px; padding: 12px; text-align: center;">
                                            <div style="font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: 600;">Composite Score</div>
                                            <div id="kpi_composite" style="font-size: 22px; font-weight: bold; color: #4338ca; margin: 4px 0;">0/100</div>
                                            <small id="kpi_composite_sub" class="text-muted"></small>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-6">
                                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 3px solid #3b82f6; border-radius: 6px; padding: 12px; text-align: center;">
                                            <div style="font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: 600;">Academic Score</div>
                                            <div id="kpi_academic" style="font-size: 22px; font-weight: bold; color: #1d4ed8; margin: 4px 0;">0%</div>
                                            <small id="kpi_academic_grade" class="text-muted"></small>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-6">
                                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 3px solid #10b981; border-radius: 6px; padding: 12px; text-align: center;">
                                            <div style="font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: 600;">Attendance Rate</div>
                                            <div id="kpi_attendance" style="font-size: 22px; font-weight: bold; color: #047857; margin: 4px 0;">0%</div>
                                            <small id="kpi_attendance_health" class="text-muted"></small>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-6">
                                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 3px solid #f59e0b; border-radius: 6px; padding: 12px; text-align: center;">
                                            <div style="font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: 600;">Fee Clearance</div>
                                            <div id="kpi_fee" style="font-size: 17px; font-weight: bold; color: #b45309; margin: 6px 0;">-</div>
                                            <small id="kpi_fee_sub" class="text-muted"></small>
                                        </div>
                                    </div>
                                </div>

                                <!-- EXECUTIVE SUMMARY -->
                                <div style="background: #eff6ff; border-left: 4px solid #3b82f6; border-radius: 4px; padding: 12px 16px; margin-bottom: 20px;">
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                                        <h4 style="margin: 0; font-size: 14px; font-weight: bold; color: #1e40af;"><i class="fa fa-info-circle"></i> Executive Performance Summary & AI Insights</h4>
                                        <span id="ana_ai_badge" class="badge" style="background:#8b5cf6; font-weight: 600; font-size: 11px; padding: 4px 8px; display: none;"><i class="fa fa-magic"></i> AI Insights</span>
                                    </div>
                                    <div id="ana_summary_text" style="color: #1e293b; font-size: 13.5px; line-height: 1.5;"></div>
                                </div>

                                <!-- STRENGTHS & FOCUS AREAS -->
                                <div class="row">
                                    <div class="col-md-6">
                                        <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-left: 4px solid #22c55e; border-radius: 6px; padding: 14px; min-height: 140px;">
                                            <h4 style="margin: 0 0 8px 0; font-size: 14px; font-weight: bold; color: #15803d;"><i class="fa fa-check-circle"></i> Key Strengths & Accomplishments</h4>
                                            <ul id="ana_strengths_list" style="margin: 0 0 0 16px; padding: 0; font-size: 13px; color: #166534; line-height: 1.6;"></ul>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div style="background: #fffbeb; border: 1px solid #fde68a; border-left: 4px solid #f59e0b; border-radius: 6px; padding: 14px; min-height: 140px;">
                                            <h4 style="margin: 0 0 8px 0; font-size: 14px; font-weight: bold; color: #b45309;"><i class="fa fa-bullseye"></i> Focus & Improvement Areas</h4>
                                            <ul id="ana_focus_list" style="margin: 0 0 0 16px; padding: 0; font-size: 13px; color: #92400e; line-height: 1.6;"></ul>
                                        </div>
                                    </div>
                                </div>

                                <!-- RECOMMENDATION -->
                                <div style="margin-top: 20px; background: #faf5ff; border: 1px solid #e9d5ff; border-left: 4px solid #a855f7; border-radius: 6px; padding: 14px;">
                                    <h4 style="margin: 0 0 6px 0; font-size: 14px; font-weight: bold; color: #6b21a8;"><i class="fa fa-mortar-board"></i> Faculty & Advisory Recommendations</h4>
                                    <div id="ana_recommendation_text" style="color: #581c87; font-size: 13px; line-height: 1.5;"></div>
                                </div>
                            </div>

                            <!-- TAB 2: EXAMS & SUBJECTS -->
                            <div class="tab-pane" id="ana_tab_exams">
                                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 12px;">
                                    <h4 style="margin:0; font-weight:bold; color:#1e293b;"><i class="fa fa-book text-purple"></i> Subject-Wise Performance Breakdown</h4>
                                    <div id="ana_exam_overall_badge"></div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped" id="table_subject_summary">
                                        <thead>
                                            <tr style="background:#f1f5f9;">
                                                <th>Subject Name</th>
                                                <th class="text-center" style="width: 140px;">Marks Scored / Max</th>
                                                <th style="width: 220px;">Average Score %</th>
                                                <th class="text-center" style="width: 90px;">Grade</th>
                                                <th class="text-center" style="width: 150px;">Proficiency Level</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tbody_subject_summary"></tbody>
                                    </table>
                                </div>

                                <h4 style="margin: 25px 0 12px 0; font-weight:bold; color:#1e293b;"><i class="fa fa-file-text-o text-blue"></i> Examination History & Records</h4>
                                <div id="ana_exams_history_list"></div>
                            </div>

                            <!-- TAB 3: ATTENDANCE -->
                            <div class="tab-pane" id="ana_tab_attendance">
                                <div class="row" style="margin-bottom: 20px;">
                                    <div class="col-md-3">
                                        <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; padding:15px; text-align:center;">
                                            <div style="font-size:12px; color:#64748b;">Total Working Days</div>
                                            <div id="att_box_total" style="font-size:24px; font-weight:bold; color:#1e293b; margin:4px 0;">0</div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:6px; padding:15px; text-align:center;">
                                            <div style="font-size:12px; color:#15803d;">Days Present</div>
                                            <div id="att_box_present" style="font-size:24px; font-weight:bold; color:#166534; margin:4px 0;">0</div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div style="background:#fef2f2; border:1px solid #fecaca; border-radius:6px; padding:15px; text-align:center;">
                                            <div style="font-size:12px; color:#b91c1c;">Days Absent</div>
                                            <div id="att_box_absent" style="font-size:24px; font-weight:bold; color:#991b1b; margin:4px 0;">0</div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div style="background:#fffbeb; border:1px solid #fde68a; border-radius:6px; padding:15px; text-align:center;">
                                            <div style="font-size:12px; color:#b45309;">Late / Half-Day</div>
                                            <div id="att_box_late" style="font-size:24px; font-weight:bold; color:#92400e; margin:4px 0;">0</div>
                                        </div>
                                    </div>
                                </div>

                                <h4 style="margin:0 0 12px 0; font-weight:bold; color:#1e293b;"><i class="fa fa-calendar text-green"></i> Month-by-Month Attendance Breakdown</h4>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead>
                                            <tr style="background:#f1f5f9;">
                                                <th>Month & Year</th>
                                                <th class="text-center">Recorded Days</th>
                                                <th class="text-center text-success">Present</th>
                                                <th class="text-center text-danger">Absent</th>
                                                <th class="text-center text-warning">Late</th>
                                                <th class="text-center">Attendance %</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tbody_monthly_attendance"></tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- TAB 4: FEES & BEHAVIOR -->
                            <div class="tab-pane" id="ana_tab_finance">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="box box-solid box-default" style="border:1px solid #e2e8f0;">
                                            <div class="box-header with-border" style="background:#f8fafc;">
                                                <h3 class="box-title" style="font-size:14px; font-weight:bold;"><i class="fa fa-money text-green"></i> Fee & Payment Compliance</h3>
                                            </div>
                                            <div class="box-body" style="padding:15px;">
                                                <table class="table table-striped" style="margin:0;">
                                                    <tr><td><strong>Total Assigned Fee:</strong></td><td id="fee_row_total" class="text-right font-weight-bold"></td></tr>
                                                    <tr><td><strong>Total Paid Amount:</strong></td><td id="fee_row_paid" class="text-right text-success font-weight-bold"></td></tr>
                                                    <tr><td><strong>Total Concession / Discount:</strong></td><td id="fee_row_discount" class="text-right"></td></tr>
                                                    <tr><td><strong>Total Fine:</strong></td><td id="fee_row_fine" class="text-right text-danger"></td></tr>
                                                    <tr style="font-size:14px; background:#f1f5f9;"><td><strong>Outstanding Balance:</strong></td><td id="fee_row_balance" class="text-right font-weight-bold text-danger"></td></tr>
                                                    <tr><td><strong>Compliance Status:</strong></td><td id="fee_row_status" class="text-right"></td></tr>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="box box-solid box-default" style="border:1px solid #e2e8f0;">
                                            <div class="box-header with-border" style="background:#f8fafc;">
                                                <h3 class="box-title" style="font-size:14px; font-weight:bold;"><i class="fa fa-shield text-purple"></i> Behavioral & Incident Metrics</h3>
                                            </div>
                                            <div class="box-body" style="padding:15px;">
                                                <table class="table table-striped" style="margin:0;">
                                                    <tr><td><strong>Behavior Incidents Recorded:</strong></td><td id="beh_row_incidents" class="text-right">0</td></tr>
                                                    <tr><td><strong>Cumulative Discipline Points:</strong></td><td id="beh_row_points" class="text-right font-weight-bold text-success">0</td></tr>
                                                    <tr><td><strong>Timeline Logged Activities:</strong></td><td id="beh_row_timeline" class="text-right">0</td></tr>
                                                    <tr><td><strong>Classroom Conduct Status:</strong></td><td id="beh_row_status" class="text-right text-success"><strong>Exemplary</strong></td></tr>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer" style="background: #f1f5f9; border-top: 1px solid #e2e8f0; padding: 12px 20px;">
                <a href="#" id="btn_modal_export_bottom" target="_blank" class="btn btn-primary"><i class="fa fa-print"></i> Export / Print Full Analysis</a>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
$(document).ready(function() {
    $(document).on('click', '.btn_student_analysis', function(e) {
        e.preventDefault();
        var studentId = $(this).data('student_id');

        $('#modal_student_analysis').modal('show');
        $('#analysis_loading').show();
        $('#analysis_content').hide();

        var exportUrl = "<?php echo base_url('user/user/export_analysis/'); ?>" + (studentId ? studentId : '');
        $('#btn_modal_export_top, #btn_modal_export_bottom').attr('href', exportUrl);

        $.ajax({
            url: "<?php echo base_url('user/user/get_student_analysis/'); ?>" + (studentId ? studentId : ''),
            type: "GET",
            dataType: "json",
            success: function(res) {
                $('#analysis_loading').hide();
                if (res.status === 'success' && res.data) {
                    var d = res.data;

                    // 1. Hero Student Info
                    $('#ana_student_img').attr('src', d.student.image);
                    $('#ana_student_name').text(d.student.name);
                    $('#ana_adm_no').text(d.student.admission_no);
                    $('#ana_roll_no').text(d.student.roll_no || 'N/A');
                    $('#ana_class_sec').text(d.student.class + ' - ' + d.student.section);

                    $('#ana_composite_score').text(d.overall_score.composite_score + '/100');
                    var badgeClass = (d.overall_score.composite_score >= 85) ? 'label-success' : ((d.overall_score.composite_score >= 70) ? 'label-primary' : ((d.overall_score.composite_score >= 50) ? 'label-warning' : 'label-danger'));
                    $('#ana_perf_badge').attr('class', 'label ' + badgeClass).text(d.overall_score.performance_label);

                    // 2. Overview Tab KPIs
                    $('#kpi_composite').text(d.overall_score.composite_score + '/100');
                    $('#kpi_composite_sub').text(d.overall_score.performance_label);

                    $('#kpi_academic').text(d.overall_score.academic_percentage + '%');
                    $('#kpi_academic_grade').text('Grade: ' + d.overall_score.academic_grade);

                    $('#kpi_attendance').text(d.attendance.percentage + '%');
                    $('#kpi_attendance_health').text(d.attendance.health_status);

                    $('#kpi_fee').text(d.fees.status);
                    $('#kpi_fee_sub').text(d.fees.balance_amount > 0 ? 'Due: ' + d.fees.balance_amount : 'No Due Balance');

                    // Summary & Insights
                    $('#ana_summary_text').html(d.insights.summary);

                    if (d.insights.source === 'ai_endpoint') {
                        $('#ana_ai_badge').html('<i class="fa fa-magic"></i> AI Powered Insights').css({'background': '#8b5cf6', 'color': '#ffffff'}).show();
                    } else {
                        $('#ana_ai_badge').html('<i class="fa fa-cogs"></i> Local Analytics Engine').css({'background': '#3b82f6', 'color': '#ffffff'}).show();
                    }

                    var strengthsHtml = '';
                    if (d.insights.strengths && d.insights.strengths.length > 0) {
                        $.each(d.insights.strengths, function(i, str) { strengthsHtml += '<li>' + str + '</li>'; });
                    } else {
                        strengthsHtml = '<li>Active participant in school activities.</li>';
                    }
                    $('#ana_strengths_list').html(strengthsHtml);

                    var focusHtml = '';
                    if (d.insights.focus_areas && d.insights.focus_areas.length > 0) {
                        $.each(d.insights.focus_areas, function(i, foc) { focusHtml += '<li>' + foc + '</li>'; });
                    } else {
                        focusHtml = '<li>Maintain current learning and attendance consistency.</li>';
                    }
                    $('#ana_focus_list').html(focusHtml);

                    $('#ana_recommendation_text').html(d.insights.recommendation);

                    // 3. Exams Tab
                    $('#ana_exam_overall_badge').html('<span class="label label-primary" style="font-size:12px; padding:4px 8px;">Overall: ' + d.examinations.overall_percentage + '% (' + d.examinations.overall_grade + ')</span>');

                    var subHtml = '';
                    if (d.examinations.subject_summary && d.examinations.subject_summary.length > 0) {
                        $.each(d.examinations.subject_summary, function(i, sub) {
                            var barColor = (sub.avg_percentage >= 80) ? '#22c55e' : ((sub.avg_percentage >= 60) ? '#3b82f6' : ((sub.avg_percentage >= 40) ? '#f59e0b' : '#ef4444'));
                            var profText = (sub.avg_percentage >= 85) ? 'Advanced Mastery' : ((sub.avg_percentage >= 70) ? 'Proficient' : ((sub.avg_percentage >= 50) ? 'Developing' : 'Requires Focus'));

                            subHtml += '<tr>';
                            subHtml += '<td><strong>' + sub.subject + '</strong></td>';
                            subHtml += '<td class="text-center">' + sub.total_obtained + ' / ' + sub.total_max + '</td>';
                            subHtml += '<td><div style="display:flex; align-items:center;"><div class="progress" style="height:8px; flex-grow:1; margin-bottom:0; background:#e2e8f0; border-radius:4px;"><div class="progress-bar" style="width:' + sub.avg_percentage + '%; background:' + barColor + ';"></div></div><span style="margin-left:10px; font-weight:bold; font-size:12px; width:45px; text-align:right;">' + sub.avg_percentage + '%</span></div></td>';
                            subHtml += '<td class="text-center"><span class="badge" style="background:#f1f5f9; color:#1e293b; font-weight:bold;">' + sub.grade + '</span></td>';
                            subHtml += '<td class="text-center"><span style="color:' + barColor + '; font-weight:600;">' + profText + '</span></td>';
                            subHtml += '</tr>';
                        });
                    } else {
                        subHtml = '<tr><td colspan="5" class="text-center text-muted" style="padding: 20px;">No examination marks recorded for this student yet.</td></tr>';
                    }
                    $('#tbody_subject_summary').html(subHtml);

                    var exListHtml = '';
                    if (d.examinations.exams_list && d.examinations.exams_list.length > 0) {
                        $.each(d.examinations.exams_list, function(i, ex) {
                            exListHtml += '<div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; padding:12px 15px; margin-bottom:12px;">';
                            exListHtml += '<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">';
                            exListHtml += '<h5 style="margin:0; font-weight:bold; color:#1e293b;">' + ex.exam_name + '</h5>';
                            exListHtml += '<div><span class="label label-info" style="margin-right:5px;">' + ex.marks_obtained + ' / ' + ex.max_marks + ' (' + ex.percentage + '%)</span><span class="label ' + (ex.status === 'Pass' ? 'label-success' : 'label-danger') + '">' + ex.status + ' (' + ex.grade + ')</span></div>';
                            exListHtml += '</div>';

                            if (ex.subjects && ex.subjects.length > 0) {
                                exListHtml += '<div style="display:flex; flex-wrap:wrap; gap:8px;">';
                                $.each(ex.subjects, function(si, sub) {
                                    exListHtml += '<span style="background:#fff; border:1px solid #cbd5e1; border-radius:4px; padding:4px 8px; font-size:12px;">' + sub.subject + ': <strong>' + sub.marks_obtained + '/' + sub.max_marks + '</strong> (' + sub.grade + ')</span>';
                                });
                                exListHtml += '</div>';
                            }
                            exListHtml += '</div>';
                        });
                    } else {
                        exListHtml = '<p class="text-muted" style="font-style:italic;">No examination history available.</p>';
                    }
                    $('#ana_exams_history_list').html(exListHtml);

                    // 4. Attendance Tab
                    $('#att_box_total').text(d.attendance.total_working_days);
                    $('#att_box_present').text(d.attendance.present);
                    $('#att_box_absent').text(d.attendance.absent);
                    $('#att_box_late').text(d.attendance.late + d.attendance.half_day);

                    var attHtml = '';
                    if (d.attendance.monthly_trend && d.attendance.monthly_trend.length > 0) {
                        $.each(d.attendance.monthly_trend, function(i, m) {
                            attHtml += '<tr>';
                            attHtml += '<td><strong>' + m.month + ' ' + m.year + '</strong></td>';
                            attHtml += '<td class="text-center">' + m.total_days + '</td>';
                            attHtml += '<td class="text-center text-success font-weight-bold">' + m.present + '</td>';
                            attHtml += '<td class="text-center text-danger font-weight-bold">' + m.absent + '</td>';
                            attHtml += '<td class="text-center text-warning font-weight-bold">' + m.late + '</td>';
                            attHtml += '<td class="text-center"><strong>' + m.percentage + '%</strong></td>';
                            attHtml += '</tr>';
                        });
                    } else {
                        attHtml = '<tr><td colspan="6" class="text-center text-muted" style="padding:20px;">No monthly attendance records found.</td></tr>';
                    }
                    $('#tbody_monthly_attendance').html(attHtml);

                    // 5. Fees & Behavior Tab
                    $('#fee_row_total').text(d.fees.total_amount);
                    $('#fee_row_paid').text(d.fees.paid_amount);
                    $('#fee_row_discount').text(d.fees.discount_amount);
                    $('#fee_row_fine').text(d.fees.fine_amount);
                    $('#fee_row_balance').text(d.fees.balance_amount);
                    $('#fee_row_status').html('<span class="label label-' + d.fees.status_class + '">' + d.fees.status + '</span>');

                    $('#beh_row_incidents').text(d.behavior.incident_count);
                    $('#beh_row_points').text(d.behavior.total_points);
                    $('#beh_row_timeline').text(d.behavior.timeline_count);
                    $('#beh_row_status').html(d.behavior.incident_count === 0 ? '<span class="text-success"><strong>Exemplary Conduct</strong></span>' : '<span class="text-warning"><strong>Review Required</strong></span>');

                    $('#analysis_content').fadeIn(200);
                } else {
                    $('#analysis_loading').html('<div class="alert alert-danger" style="margin:20px;">Unable to load student analytics data. ' + (res.message || '') + '</div>');
                }
            },
            error: function() {
                $('#analysis_loading').html('<div class="alert alert-danger" style="margin:20px;">Connection failed while loading student analysis. Please try again.</div>');
            }
        });
    });
});
</script>
<?php if (isset($has_qr) && !$has_qr && !empty($student_id_val)) { ?>
<script src="<?php echo base_url(); ?>backend/js/qrcode.min.js"></script>
<script type="text/javascript">
(function() {
    if (typeof QRCode === 'undefined') return;
    var qrEl = document.getElementById('welcome_qr_img');
    var qrLink = document.getElementById('welcome_qr_link');
    if (!qrEl || !qrLink) return;

    var tempDiv = document.createElement('div');
    tempDiv.style.display = 'none';
    document.body.appendChild(tempDiv);

    try {
        new QRCode(tempDiv, {
            text: <?php echo json_encode((string) $student_id_val); ?>,
            width: 128,
            height: 128,
            colorDark: "#000000",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.M
        });
        var canvas = tempDiv.querySelector('canvas');
        var dataUrl = canvas ? canvas.toDataURL("image/png") : '';
        if (dataUrl) {
            qrEl.src = dataUrl;
            qrLink.style.display = 'inline-flex';
            qrLink.addEventListener('click', function(e) {
                e.preventDefault();
                var w = window.open('', '_blank');
                if (w) {
                    w.document.write('<html><body style="margin:0;display:flex;align-items:center;justify-content:center;min-height:100vh;background:#f4f1fc;"><img src="' + dataUrl + '" alt="QR Code" style="padding:16px;background:#fff;border-radius:12px;box-shadow:0 6px 24px rgba(0,0,0,0.12);" /></body></html>');
                    w.document.close();
                }
            });
        }
    } catch (err) {
        console.error("Welcome QR generation error:", err);
    } finally {
        if (tempDiv.parentNode) {
            tempDiv.parentNode.removeChild(tempDiv);
        }
    }
})();
</script>
<?php } ?>