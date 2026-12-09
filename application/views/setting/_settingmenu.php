<div class="col-lg-3 col-md-4 col-sm-4"> 
    <div class="box border0 setting-sidebar-card">
        <a href="<?php echo site_url('schsettings') ?>" class="setting-sidebar-header <?php echo set_SubSubmenu('schsettings/index'); ?>">
            <div class="setting-sidebar-header-text">
                <div class="setting-sidebar-title"><?php echo $this->lang->line('general_setting'); ?></div>
                <div class="setting-sidebar-subtitle">Manage your application preferences</div>
            </div>
            <i class="fa fa-cog setting-sidebar-icon"></i>
        </a>

        <ul class="tablists setting-sidebar-menu">
            <li class="setting-menu-group">APPEARANCE</li>
            <li class="<?php echo set_SubSubmenu('schsettings/logo'); ?>">
                <a class="<?php echo set_SubSubmenu('schsettings/logo'); ?>" href="<?php echo site_url('schsettings/logo') ?>">
                    <span><?php echo $this->lang->line('logo'); ?></span>
                    <i class="fa fa-angle-right"></i>
                </a>
            </li>
            <li class="<?php echo set_SubSubmenu('schsettings/login_page_background'); ?>">
                <a class="<?php echo set_SubSubmenu('schsettings/login_page_background'); ?>" href="<?php echo site_url('schsettings/login_page_background') ?>">
                    <span><?php echo $this->lang->line('login_page_background'); ?></span>
                    <i class="fa fa-angle-right"></i>
                </a>
            </li>
            <li class="<?php echo set_SubSubmenu('schsettings/backendtheme'); ?>">
                <a class="<?php echo set_SubSubmenu('schsettings/backendtheme'); ?>" href="<?php echo site_url('schsettings/backendtheme') ?>">
                    <span><?php echo $this->lang->line('backend_theme'); ?></span>
                    <i class="fa fa-angle-right"></i>
                </a>
            </li>

            <li class="setting-menu-group">STUDENT &amp; ACADEMIC</li>
            <li class="<?php echo set_SubSubmenu('schsettings/mobileapp'); ?>">
                <a class="<?php echo set_SubSubmenu('schsettings/mobileapp'); ?>" href="<?php echo site_url('schsettings/mobileapp') ?>">
                    <span><?php echo $this->lang->line('mobile_app'); ?></span>
                    <i class="fa fa-angle-right"></i>
                </a>
            </li>
            <li class="<?php echo set_SubSubmenu('schsettings/studentguardianpanel'); ?>">
                <a class="<?php echo set_SubSubmenu('schsettings/studentguardianpanel'); ?>" href="<?php echo site_url('schsettings/studentguardianpanel') ?>">
                    <span><?php echo $this->lang->line('student_guardian_panel'); ?></span>
                    <i class="fa fa-angle-right"></i>
                </a>
            </li>
            <li class="<?php echo set_SubSubmenu('schsettings/fees'); ?>">
                <a class="<?php echo set_SubSubmenu('schsettings/fees'); ?>" href="<?php echo site_url('schsettings/fees') ?>">
                    <span><?php echo $this->lang->line('fees'); ?></span>
                    <i class="fa fa-angle-right"></i>
                </a>
            </li>
            <li class="<?php echo set_SubSubmenu('schsettings/idautogeneration'); ?>">
                <a class="<?php echo set_SubSubmenu('schsettings/idautogeneration'); ?>" href="<?php echo site_url('schsettings/idautogeneration') ?>">
                    <span><?php echo $this->lang->line('id_auto_generation'); ?></span>
                    <i class="fa fa-angle-right"></i>
                </a>
            </li>
            <li class="<?php echo set_SubSubmenu('schsettings/attendancetype'); ?>">
                <a class="<?php echo set_SubSubmenu('schsettings/attendancetype'); ?>" href="<?php echo site_url('schsettings/attendancetype') ?>">
                    <span><?php echo $this->lang->line('attendance_type'); ?></span>
                    <i class="fa fa-angle-right"></i>
                </a>
            </li>

            <li class="setting-menu-group">INTEGRATIONS &amp; COMMUNICATION</li>
            <li class="<?php echo set_SubSubmenu('schsettings/googledrivesetting'); ?>">
                <a class="<?php echo set_SubSubmenu('schsettings/googledrivesetting'); ?>" href="<?php echo site_url('schsettings/googledrivesetting') ?>">
                    <span><?php echo $this->lang->line('google_drive_setting'); ?></span>
                    <i class="fa fa-angle-right"></i>
                </a>
            </li>
            <li class="<?php echo set_SubSubmenu('schsettings/whatsappsettings'); ?>">
                <a class="<?php echo set_SubSubmenu('schsettings/whatsappsettings'); ?>" href="<?php echo site_url('schsettings/whatsappsettings') ?>">
                    <span><?php echo $this->lang->line('whatsapp_settings'); ?></span>
                    <i class="fa fa-angle-right"></i>
                </a>
            </li>
            <?php if ($this->module_lib->hasActive('chat')) { ?>
            <li class="<?php echo set_SubSubmenu('schsettings/chatsetting'); ?>">
                <a class="<?php echo set_SubSubmenu('schsettings/chatsetting'); ?>" href="<?php echo site_url('schsettings/chatsetting') ?>">
                    <span><?php echo $this->lang->line('chat'); ?></span>
                    <i class="fa fa-angle-right"></i>
                </a>
            </li>
            <?php } ?>

            <li class="setting-menu-group">SYSTEM</li>
            <li class="<?php echo set_SubSubmenu('schsettings/maintenance'); ?>">
                <a class="<?php echo set_SubSubmenu('schsettings/maintenance'); ?>" href="<?php echo site_url('schsettings/maintenance') ?>">
                    <span><?php echo $this->lang->line('maintenance'); ?></span>
                    <i class="fa fa-angle-right"></i>
                </a>  
            </li>
            <li class="<?php echo set_SubSubmenu('schsettings/miscellaneous'); ?>">
                <a class="<?php echo set_SubSubmenu('schsettings/miscellaneous'); ?>" href="<?php echo site_url('schsettings/miscellaneous') ?>">
                    <span><?php echo $this->lang->line('miscellaneous'); ?></span>
                    <i class="fa fa-angle-right"></i>
                </a>
            </li>
        </ul>
    </div>
</div><!--./col-md-3--> 