<aside class="main-sidebar" id="alert2">
    <div class="sidebar-mobile-close">
        <button type="button" class="sidebar-close-btn" onclick="event.stopPropagation(); document.body.classList.remove('sidebar-open');" aria-label="Close Sidebar">
            <i class="fa fa-times"></i>
        </button>
    </div>
    <section class="sidebar" id="sibe-box">
        <ul class="sidebar-menu verttop">
            <li class="home-menu-item <?php echo ($this->router->fetch_class() == 'admin' && $this->router->fetch_method() == 'dashboard') ? 'active' : ''; ?>">
                <a href="<?php echo base_url(); ?>admin/admin/dashboard" title="<?php echo $this->lang->line('dashboard') ?: 'Dashboard'; ?>">
                    <i class="fa fa-home"></i>
                    <span><?php echo $this->lang->line('dashboard') ?: 'Dashboard'; ?></span>
                </a>
            </li>

            <!-- //==================sidebar dynamic======================= -->

            <?php
            $side_list = side_menu_list(1);

            if (!empty($side_list)) {
                foreach ($side_list as $side_list_key => $side_list_value) {

                    $module_permission = access_permission_sidebar_remove_pipe($side_list_value->access_permissions);
                    $module_access = false;
                    if (!empty($module_permission)) {
                        foreach ($module_permission as $m_permission_key => $m_permission_value) {
                            $cat_permission = access_permission_remove_comma($m_permission_value);

                            if ($this->rbac->hasPrivilege($cat_permission[0], $cat_permission[1])) {
                                $module_access = true;
                                break;
                            }
                        }
                    }
                    if ($module_access) {
                        if ($this->module_lib->hasModule($side_list_value->short_code) && $this->module_lib->hasActive($side_list_value->short_code)) {

                            ?>

                            <li class="treeview <?php echo activate_main_menu($side_list_value->activate_menu); ?>">

                                <a href="#">
                                    <i class="<?php echo $side_list_value->icon; ?>"></i>
                                    <span><?php echo $this->lang->line($side_list_value->lang_key); ?></span> <i
                                        class="icon-chevron-left pull-right"></i>
                                </a>

                                <?php
                                if (!empty($side_list_value->submenus)) {
                                    ?>
                                    <ul class="treeview-menu">
                                        <?php
                                        foreach ($side_list_value->submenus as $submenu_key => $submenu_value) {

                                            $sidebar_permission = access_permission_sidebar_remove_pipe($submenu_value->access_permissions);
                                            $sidebar_access = false;

                                            if (!empty($sidebar_permission)) {
                                                foreach ($sidebar_permission as $sidebar_permission_key => $sidebar_permission_value) {
                                                    $sidebar_cat_permission = access_permission_remove_comma($sidebar_permission_value);

                                                    if ($submenu_value->addon_permission != "") {
                                                        if (
                                                            $this->rbac->hasPrivilege($sidebar_cat_permission[0], $sidebar_cat_permission[1])
                                                            && $this->auth->addonchk($submenu_value->addon_permission, false)
                                                        ) {
                                                            $sidebar_access = true;
                                                            break;
                                                        }
                                                    } else {
                                                        if ($this->rbac->hasPrivilege($sidebar_cat_permission[0], $sidebar_cat_permission[1])) {
                                                            $sidebar_access = true;
                                                            break;
                                                        }
                                                    }
                                                }
                                            }

                                            if ($sidebar_access) {
                                                if (!empty($submenu_value->permission_group_id)) {
                                                    if (!$this->module_lib->hasActive($submenu_value->short_code)) {
                                                        continue;
                                                    }
                                                }

                                                ?>

                                                <li
                                                    class="<?php echo activate_submenu($submenu_value->activate_controller, explode(',', $submenu_value->activate_methods)); ?>">
                                                    <a href="<?php echo site_url($submenu_value->url); ?>"><i
                                                            class="icon-circle-small"></i><?php echo $this->lang->line($submenu_value->lang_key); ?></a>
                                                </li>

                                                <?php
                                            }

                                        }

                                        ?>
                                    </ul>
                                    <?php

                                }
                                ?>
                            </li>
                            <?php
                        }
                    }
                }
            }
            ?>
            <!-- //==================sidebar dynamic======================= -->

        </ul>
    </section>
</aside>