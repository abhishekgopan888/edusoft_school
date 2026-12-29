<!DOCTYPE html>
<html <?php echo $this->customlib->getRTL(); ?>>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title><?php echo $this->customlib->getAppName(); ?></title>
        <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
        <meta http-equiv="Cache-control" content="no-cache">
        <meta name="theme-color" content="#424242" />
		<link rel="stylesheet" href="<?php echo base_url('theme.css'); ?>">
		 <script>
        // === Load PHP theme settings safely ===
        const rawThemeSettings = <?php echo json_encode($this->customlib->getCurrentThemeSetting() ?? new stdClass()); ?>;
        const themeSettings = rawThemeSettings || {};
        (function() {																																		   
																													 

            // === Extract settings with fallback defaults ===
            const themeBackground = themeSettings.theme_background || 'light-mode';
            const savedLayout = themeSettings.theme_content || 'container-fluid';
            const themeShadow = themeSettings.theme_shadow || '';
            const themeColor = themeSettings.theme_color || '#7367f0';
            const themeNavigation = themeSettings.theme_navigation || "expanded";

            const themeClass = themeBackground === 'dark' ? 'dark' : 'light-mode';
            const themeClassNavigation = themeNavigation === 'collapsed' ? 'sidebar-collapse' : '';

            // === Apply theme, shadow, and navigation classes to <body> ===
            function applyBodyClasses() {
                if (!document.body) return;
                const classList = document.body.classList;
                // Remove existing theme and shadow classes
                classList.remove('light-mode', 'dark', 'sidebar-collapse');
                [...classList].forEach(cls => {
                    if (cls.startsWith('shadow')) classList.remove(cls);
                });

                classList.add(themeClass);
                if (themeShadow) {
                    classList.add(themeShadow);
                }

                if (themeClassNavigation) {
                    console.log(themeClassNavigation);
                    classList.add(themeClassNavigation);
                }
            }

            // === Apply layout and update icons ===
            function applyLayoutAndIcons() {
                const content = document.querySelector("section.content");
                const layoutIcon = document.getElementById('content-icon');
                const shadowIcon = document.getElementById('iconskins');
                const navigationIcon = document.getElementById('icon_theme_navigation');

                if (content && !content.classList.contains(savedLayout)) {
                    content.classList.add(savedLayout);
                }

                if (navigationIcon) {
                    const isCollapsed = themeClassNavigation === 'sidebar-collapse';

                    navigationIcon.classList.toggle('fa-bars', isCollapsed);
                    navigationIcon.classList.toggle('fa-brands', !isCollapsed);
                    navigationIcon.classList.toggle('fa-elementor', !isCollapsed);
                }

                if (layoutIcon) {
                    layoutIcon.classList.toggle('fa-compress', savedLayout === 'container-fluid');
                    layoutIcon.classList.toggle('fa-expand', savedLayout !== 'container-fluid');
                }

                if (shadowIcon) {
                    shadowIcon.classList.toggle('fa-border-none', themeShadow === 'shadow-applied');
                    shadowIcon.classList.toggle('fa-border-all', themeShadow !== 'shadow-applied');
                }

                // Stop observing once applied
                if (content || layoutIcon || shadowIcon) {
                    layoutObserver.disconnect();
                }
            }

            // === Watch for body and content appearance if not yet in DOM ===
            if (document.body) {
                applyBodyClasses();
            } else {
                new MutationObserver((mutations, observer) => {
                    if (document.body) {
                        applyBodyClasses();
                        observer.disconnect();
                    }
                }).observe(document.documentElement, {
                    childList: true
                });
            }

            const layoutObserver = new MutationObserver(applyLayoutAndIcons);

            layoutObserver.observe(document.documentElement, {
                childList: true,
                subtree: true,
            });

            // Try applying immediately in case elements are already in DOM
            applyLayoutAndIcons();

        })();
    </script>
    <?php
    $this->load->view('layout/theme-color');
    ?>	 
		
        <link href="<?php echo $this->customlib->getBaseUrl(); ?>uploads/school_content/admin_small_logo/<?php echo $this->setting_model->getAdminsmalllogo();?>" rel="shortcut icon" type="image/x-icon">
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/bootstrap/css/bootstrap.min.css">
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/jquery.mCustomScrollbar.min.css">
       <?php
    $this->load->view('layout/theme');
    ?>
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/ss-print.css">
		<link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/all.min.css">
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/font-awesome.min.css">
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/ionicons.min.css">
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/plugins/iCheck/flat/blue.css">
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/plugins/morris/morris.css">
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/plugins/jvectormap/jquery-jvectormap-1.2.2.css">
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/plugins/datepicker/datepicker3.css">
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/plugins/colorpicker/bootstrap-colorpicker.css">
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/plugins/daterangepicker/daterangepicker-bs3.css">
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css">
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/custom_style.css">
        <!--file dropify-->
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/dropify.min.css">
        <!--file nprogress-->
        <link href="<?php echo base_url(); ?>backend/dist/css/nprogress.css" rel="stylesheet">
        <!--print table-->
        <!--language css-->
        <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/flag-icon-css/0.8.2/css/flag-icon.min.css">
        <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>backend/dist/css/bootstrap-select.min.css">
		 <link rel="stylesheet" href="https://icons.getbootstrap.com/assets/font/bootstrap-icons.min.css" />
        <script src="<?php echo base_url(); ?>backend/custom/jquery.min.js"></script>
        <script language="javascript" src="<?php echo base_url(); ?>backend/custom/jquery-2.2.4.js"></script>
        <script src="<?php echo base_url(); ?>backend/dist/js/moment.min.js"></script>

        <script src="<?php echo base_url(); ?>backend/datepicker/js/bootstrap-datetimepicker.js"></script>
         <link rel="stylesheet" href="<?php echo base_url(); ?>backend/datepicker/css/bootstrap-datetimepicker.css">
        <script src="<?php echo base_url(); ?>backend/plugins/colorpicker/bootstrap-colorpicker.js"></script>

        <script src="<?php echo base_url(); ?>backend/dist/js/jquery-ui.min.js"></script>
        <script src="<?php echo base_url(); ?>backend/js/school-custom.js"></script>
        <script src="<?php echo base_url(); ?>backend/js/school-admin-custom.js"></script>
        <script src="<?php echo base_url(); ?>backend/js/sstoast.js"></script>
        <script src="<?php echo base_url(); ?>backend/js/export_lib.js"></script>
        
        <!-- fullCalendar -->
        <link rel="stylesheet" href="<?php echo base_url() ?>backend/fullcalendar/dist/fullcalendar.min.css">
        <link rel="stylesheet" href="<?php echo base_url() ?>backend/fullcalendar/dist/fullcalendar.print.min.css" media="print">
        <link rel="stylesheet" href="<?php echo base_url() ?>backend/dist/css/lucide-static@0.543.0/lucide.css">
        <script type="text/javascript">
            var baseurl = "<?php echo base_url(); ?>";
            var start_week=<?php echo $this->customlib->getStartWeek(); ?>;
            var chk_validate="<?php echo $this->config->item('SSLK') ?>";
        </script>

  <style type="text/css">
		
		span.flag-icon.flag-icon-us{
			text-orientation: mixed;
		}
  </style>
    </head>
	
    <body class="hold-transition skin-blue sidebar-mini">		
	
 <?php
if ($this->config->item('SSLK') == "") {
    ?>
 <div class="topaleart">
    <div class="slidealert">
    <div class="alert alert-dismissible topaleart-inside">
   <p class="palert"><strong>Alert!</strong> You are using unregistered version of Smart School. Please <a  href="#" class="purchasemodal">click here</a> to register your purchase code for Smart School.</p>
</div></div>
</div>
                    <?php
}

?>

       <div class="wrapper">
			 <?php $result = $this->customlib->getLoggedInUserData(); 
			  ?>
            <header class="main-header" id="alert">
                <a href="<?php echo base_url(); ?>admin/admin/dashboard" class="logo">
                    <span class="logo-mini"><img src="<?php echo $this->customlib->getBaseUrl(); ?>uploads/school_content/admin_small_logo/eduronex_ai_logo.png?v=2" alt="EDURONEX AI" style="max-width:44px; max-height:36px; height:auto; object-fit:contain;" /></span>
                    <span class="logo-lg"><img src="<?php echo $this->customlib->getBaseUrl(); ?>uploads/school_content/admin_logo/eduronex_ai_logo.png?v=2" alt="EDURONEX AI - The NextGen Robotic ERP" style="width:100%; max-width:215px; max-height:50px; height:auto; object-fit:contain;" /></span>
                </a>
                <nav class="navbar navbar-static-top" role="navigation">
                    <a onclick="collapseSidebar()"  class="sidebar-toggle" data-toggle="offcanvas" role="button">
                        <span class="sr-only"><?php echo $this->lang->line('toggle_navigation'); ?></span>
                        <i class="fa fa-angle-left"></i>
                    </a>				
					
                    <div class="col-lg-4 col-md-3 col-sm-2 col-xs-4">
                        <span href="#"  class="sidebar-session">
                            <?php echo $this->setting_model->getCurrentSchoolName(); ?>
                        </span>
                    </div>
                    <div class="col-lg-8 col-md-9 col-sm-10 col-xs-8">
                        <div class="pull-right">
                            <div class="navbar-custom-menu">
                                <?php if ($this->rbac->hasPrivilege('currency_switcher', 'can_view')) {
                                    $currency_count    = $this->customlib->get_active_currency_count();
                                    if ($currency_count > 1) { ?>
                                    <div class="currency-icon-list" data-placement="bottom" data-toggle="tooltip" title="<?php echo $this->lang->line('currency') ?>">
                                        <select class="languageselectpicker" type="text" id="currencySwitcher" >
                                           <?php $this->load->view('admin/currency/currencySwitcher')?>
                                        </select>
                                    </div>
                                    <?php
                                }
} ?>

                                <?php if ($this->rbac->hasPrivilege('language_switcher', 'can_view')) {
                                     $language_count    = $this->customlib->get_active_language_count();
                                    if ($language_count > 1) { 
    ?>
                                    <div class="langdiv" data-placement="bottom" data-toggle="tooltip" title="<?php echo $this->lang->line('language') ?>"><select class="languageselectpicker" onchange="set_languages(this.value)"  type="text" id="languageSwitcher" >

                                           <?php $this->load->view('admin/language/languageSwitcher')?>

                                        </select></div>
                                    <?php
                                     }
}?>

                                <ul class="nav navbar-nav headertopmenu">
                                    <?php if ($this->rbac->hasPrivilege('quick_session_change', 'can_view')) { ?>
                                        <li class="header-session-item" data-placement="bottom" data-toggle="tooltip" title="<?php echo $this->lang->line('current_session') . ': ' . $this->setting_model->getCurrentSessionName(); ?>">
                                            <a href="#" data-toggle="modal" data-target="#sessionModal">
                                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <rect x="3" y="4" width="18" height="17" rx="4" fill="#EDE9FE" stroke="#603CD8" stroke-width="1.8"/>
                                                    <path d="M3 9.5H21" stroke="#603CD8" stroke-width="1.8"/>
                                                    <path d="M8 2.5V5.5M16 2.5V5.5" stroke="#603CD8" stroke-width="1.8" stroke-linecap="round"/>
                                                    <path d="M9 14.5L11.2 16.7L15.5 12.5" stroke="#8B5CF6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </a>
                                        </li>
                                    <?php } ?>

                                    <li class="dropdown mega-dropdown header-quicklinks-item" data-placement="bottom" data-toggle="tooltip" title="<?php echo $this->lang->line('quick_links'); ?>">
                                        <a class="dropdown-toggle drop5" data-toggle="dropdown" href="#" aria-expanded="false">
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect x="3" y="3" width="8" height="8" rx="2.5" fill="#DBEAFE" stroke="#2563EB" stroke-width="1.8"/>
                                                <rect x="13" y="3" width="8" height="8" rx="2.5" fill="#EDE9FE" stroke="#7C3AED" stroke-width="1.8"/>
                                                <rect x="3" y="13" width="8" height="8" rx="2.5" fill="#FCE7F3" stroke="#DB2777" stroke-width="1.8"/>
                                                <rect x="13" y="13" width="8" height="8" rx="2.5" fill="#D1FAE5" stroke="#059669" stroke-width="1.8"/>
                                            </svg>
                                        </a>
                                        <div class="dropdown-menu verticalmenu side-navbar-vertical header-quicklinks-menu">
                                            <div class="side-navbar-width mCustomScrollbar-1">
                                                <div class="card-columns-sidebar" style="color: black;">
                                                    <?php
                                                    $quick_side_list = side_menu_list('-1');
                                                    if (!empty($quick_side_list)) {
                                                        foreach ($quick_side_list as $side_list_key => $side_list_value) {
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
                                                            if ($module_access && $this->module_lib->hasModule($side_list_value->short_code) && $this->module_lib->hasActive($side_list_value->short_code)) {
                                                    ?>
                                                                <div class="card-sidebar">
                                                                    <h4><i class="<?php echo $side_list_value->icon; ?>"></i> <?php echo $this->lang->line($side_list_value->lang_key); ?></h4>
                                                                    <?php if (!empty($side_list_value->submenus)) { ?>
                                                                        <ul>
                                                                            <?php
                                                                            foreach ($side_list_value->submenus as $submenu_key => $submenu_value) {
                                                                                $sidebar_permission = access_permission_sidebar_remove_pipe($submenu_value->access_permissions);
                                                                                $sidebar_access = false;
                                                                                if (!empty($sidebar_permission)) {
                                                                                    foreach ($sidebar_permission as $sidebar_permission_key => $sidebar_permission_value) {
                                                                                        $sidebar_cat_permission = access_permission_remove_comma($sidebar_permission_value);
                                                                                        if ($submenu_value->addon_permission != "") {
                                                                                            if ($this->rbac->hasPrivilege($sidebar_cat_permission[0], $sidebar_cat_permission[1]) && $this->auth->addonchk($submenu_value->addon_permission, false)) {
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
                                                                                    if (!empty($submenu_value->permission_group_id) && !$this->module_lib->hasActive($submenu_value->short_code)) {
                                                                                        continue;
                                                                                    }
                                                                            ?>
                                                                                    <li>
                                                                                        <a href="<?php echo site_url($submenu_value->url); ?>"><?php echo $this->lang->line($submenu_value->lang_key); ?></a>
                                                                                    </li>
                                                                            <?php
                                                                                }
                                                                            }
                                                                            ?>
                                                                        </ul>
                                                                    <?php } ?>
                                                                </div>
                                                    <?php
                                                            }
                                                        }
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
 <!-- Dark/Light Mode Toggle Button -->                             
	
                                    <?php                                      
									if ($this->rbac->hasPrivilege('multi_branch_switch_branch', 'can_view')) {								
                                        if (($this->module_lib->hasModule('multi_branch') && $this->module_lib->hasActive('multi_branch')) || $this->db->multi_branch) { ?>
                                    
                                            <li class="cal15" data-placement="bottom" data-toggle="tooltip" title="<?php echo $this->lang->line('switch_branch'); ?>">
                                                <a href="#" data-toggle="modal" data-target="#multiBranchSwitchModal">
                                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="6" cy="6" r="3" fill="#CFFAFE" stroke="#0891B2" stroke-width="1.8"/>
                                                        <circle cx="18" cy="18" r="3" fill="#CFFAFE" stroke="#0891B2" stroke-width="1.8"/>
                                                        <circle cx="18" cy="6" r="3" fill="#E0E7FF" stroke="#4F46E5" stroke-width="1.8"/>
                                                        <path d="M6 9V15C6 16.6569 7.34315 18 9 18H15" stroke="#0891B2" stroke-width="1.8" stroke-linecap="round"/>
                                                        <path d="M9 6H15" stroke="#4F46E5" stroke-width="1.8" stroke-linecap="round"/>
                                                    </svg>
                                                </a>
                                            </li>
                                    
                                    <?php } 
                                    }?>
 
 
 <?php
if ($this->module_lib->hasActive('calendar_to_do_list')) {
    if ($this->rbac->hasPrivilege('calendar_to_do_list', 'can_view')) {
        ?>
                                            <li class="cal15 d-sm-none" data-placement="bottom" data-toggle="tooltip" title="<?php echo $this->lang->line('calendar') ?>">
                                                <a href="<?php echo base_url() ?>admin/calendar/events">
                                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <rect x="3" y="4" width="18" height="17" rx="4" fill="#D1FAE5" stroke="#059669" stroke-width="1.8"/>
                                                        <path d="M3 9.5H21" stroke="#059669" stroke-width="1.8"/>
                                                        <path d="M8 2.5V5.5M16 2.5V5.5" stroke="#059669" stroke-width="1.8" stroke-linecap="round"/>
                                                        <circle cx="8.5" cy="14" r="1.2" fill="#059669"/>
                                                        <circle cx="12" cy="14" r="1.2" fill="#059669"/>
                                                        <circle cx="15.5" cy="14" r="1.2" fill="#059669"/>
                                                    </svg>
                                                </a>
                                            </li>
                                            <?php
}
}
?>
                                    <?php
if ($this->module_lib->hasActive('calendar_to_do_list')) {
    if ($this->rbac->hasPrivilege('calendar_to_do_list', 'can_view')) {
        ?>
                                            <li class="dropdown" data-placement="bottom" data-toggle="tooltip" title="<?php echo $this->lang->line('task') ?>">
                                                <a href="#" class="dropdown-toggle todoicon" data-toggle="dropdown">
                                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <rect x="3" y="3" width="18" height="18" rx="4" fill="#FEF3C7" stroke="#D97706" stroke-width="1.8"/>
                                                        <path d="M8 12.2L10.8 15L16.5 9.2" stroke="#D97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </svg>
                                                    <?php
$userdata = $this->customlib->getUserData();
        $count    = $this->customlib->countincompleteTask($userdata["id"],$userdata["role_id"]);
        if ($count > 0) {
            ?>

                                                        <span class="todo-indicator"><?php echo $count ?></span>
                                                    <?php }?>
                                                </a>
                                                <ul class="dropdown-menu menuboxshadow">

                                                    <li class="todoview plr10 ssnoti"><?php echo $this->lang->line('today_you_have'); ?> <?php echo $count; ?> <?php echo $this->lang->line('pending_task'); ?><a href="<?php echo base_url() ?>admin/calendar/events" class="pull-right pt0"><?php echo $this->lang->line('view_all'); ?></a></li>
                                                    <li>
                                                        <ul class="todolist">
                                                            <?php
$tasklist = $this->customlib->getincompleteTask($userdata["id"],$userdata["role_id"]);
        if (empty($tasklist)) {
            ?>
                                                                <li class="todolist-empty" style="text-align:center; padding: 20px 16px; color: #7c7596; font-size: 12.5px;">
                                                                    <i class="fa fa-check-circle-o" style="display:block; font-size: 24px; color: #a78bfa; margin-bottom: 6px;"></i>
                                                                    All caught up! No pending tasks.
                                                                </li>
                                                            <?php
        } else {
        foreach ($tasklist as $key => $value) {
            ?>
                                                                <li><div class="checkbox">
                                                                        <label><input type="checkbox" id="newcheck<?php echo $value["id"] ?>" onclick="markc('<?php echo $value["id"] ?>')" name="eventcheck"  value="<?php echo $value["id"]; ?>"><?php echo $value["event_title"] ?></label>
                                                                    </div></li>
                                                            <?php } } ?>
                                                        </ul>
                                                    </li>
                                                </ul>
                                            </li>
                                        <li class="dropdown d-lg-none d-sm-block ellipsis-px-3">
                                        <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <circle cx="12" cy="5.5" r="2" fill="#EDE9FE" stroke="#603CD8" stroke-width="1.6"/>
                                                <circle cx="12" cy="12" r="2" fill="#DBEAFE" stroke="#2563EB" stroke-width="1.6"/>
                                                <circle cx="12" cy="18.5" r="2" fill="#FCE7F3" stroke="#DB2777" stroke-width="1.6"/>
                                            </svg>
                                        </a>
                                        <ul class="dropdown-menu min-w-full sm-drop-down">
                                          <li>
                                              <a href="<?php echo base_url() ?>admin/calendar/events">
                                                  <svg width="17" height="17" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                      <rect x="3" y="4" width="18" height="17" rx="4" fill="#D1FAE5" stroke="#059669" stroke-width="1.8"/>
                                                      <path d="M3 9.5H21" stroke="#059669" stroke-width="1.8"/>
                                                      <path d="M8 2.5V5.5M16 2.5V5.5" stroke="#059669" stroke-width="1.8" stroke-linecap="round"/>
                                                  </svg>
                                                  <span><?php echo $this->lang->line('calendar'); ?></span>
                                              </a>
                                          </li>
                                          <?php 
                                          if ($this->module_lib->hasActive('chat')) {
                                            if ($this->rbac->hasPrivilege('chat', 'can_view')) { ?>
                                          <li>
                                              <a href="<?php echo base_url() ?>admin/chat">
                                                  <svg width="17" height="17" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                      <path d="M4 6.5C4 4.84315 5.34315 3.5 7 3.5H17C18.6569 3.5 20 4.84315 20 6.5V14.5C20 16.1569 18.6569 17.5 17 17.5H9L4.8 20.5C4.4 20.8 4 20.5 4 20V6.5Z" fill="#FCE7F3" stroke="#DB2777" stroke-width="1.8" stroke-linejoin="round"/>
                                                  </svg>
                                                  <span><?php echo $this->lang->line('chat'); ?></span>
                                              </a>
                                          </li>
                                      <?php } } ?>
                                         

<?php  
	if($result['admin_panel_whatsapp']){ 
	$waurl = "https://wa.me/";
	$mobile = $result['admin_panel_whatsapp_mobile'];	 
	$url = $waurl.$mobile;
	$today = strtotime(date("H:i:s"));
	$show_hide = 1;
	
	if($result['admin_panel_whatsapp_from'] != '' && $result['admin_panel_whatsapp_to'] != ''){
		
		$admin_panel_whatsapp_from = strtotime($result['admin_panel_whatsapp_from']);
		$admin_panel_whatsapp_to = strtotime($result['admin_panel_whatsapp_to']);
	
		if($today>=$admin_panel_whatsapp_from && $today<=$admin_panel_whatsapp_to){
			$show_hide = 1;
		}else{
			$show_hide = 0;
		}
		
	}
	
	if($show_hide){
?>
<li class="cal15 whatsapp-icon-bg"><a href="<?php echo $url; ?>" target="_blank" data-placement="bottom" data-toggle="tooltip" title="<?php echo $this->lang->line('whatsapp_link') ?>">
<svg height="18px" width="18px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512" xml:space="preserve">
<path style="fill:#fff;" d="M0,512l35.31-128C12.359,344.276,0,300.138,0,254.234C0,114.759,114.759,0,255.117,0
    S512,114.759,512,254.234S395.476,512,255.117,512c-44.138,0-86.51-14.124-124.469-35.31L0,512z"></path>
<path style="fill:#55CD6C;" d="M137.71,430.786l7.945,4.414c32.662,20.303,70.621,32.662,110.345,32.662
    c115.641,0,211.862-96.221,211.862-213.628S371.641,44.138,255.117,44.138S44.138,137.71,44.138,254.234
    c0,40.607,11.476,80.331,32.662,113.876l5.297,7.945l-20.303,74.152L137.71,430.786z"></path>
<path style="fill:#fff;" d="M187.145,135.945l-16.772-0.883c-5.297,0-10.593,1.766-14.124,5.297
    c-7.945,7.062-21.186,20.303-24.717,37.959c-6.179,26.483,3.531,58.262,26.483,90.041s67.09,82.979,144.772,105.048
    c24.717,7.062,44.138,2.648,60.028-7.062c12.359-7.945,20.303-20.303,22.952-33.545l2.648-12.359
    c0.883-3.531-0.883-7.945-4.414-9.71l-55.614-25.6c-3.531-1.766-7.945-0.883-10.593,2.648l-22.069,28.248
    c-1.766,1.766-4.414,2.648-7.062,1.766c-15.007-5.297-65.324-26.483-92.69-79.448c-0.883-2.648-0.883-5.297,0.883-7.062
    l21.186-23.834c1.766-2.648,2.648-6.179,1.766-8.828l-25.6-57.379C193.324,138.593,190.676,135.945,187.145,135.945"></path>
</svg></a></li>
<?php } } ?>

                                        </ul>
                                      </li>
                                            <?php
}
}
if ($this->module_lib->hasActive('chat')) {
    if ($this->rbac->hasPrivilege('chat', 'can_view')) {
        ?>
    <li class="cal15 d-sm-none" data-placement="bottom" data-toggle="tooltip" title="<?php echo $this->lang->line('chat') ?>">

        <a href="<?php echo base_url() ?>admin/chat" class="todoicon header-chat-btn">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M4 6.5C4 4.84315 5.34315 3.5 7 3.5H17C18.6569 3.5 20 4.84315 20 6.5V14.5C20 16.1569 18.6569 17.5 17 17.5H9L4.8 20.5C4.4 20.8 4 20.5 4 20V6.5Z" fill="#FCE7F3" stroke="#DB2777" stroke-width="1.8" stroke-linejoin="round"/>
                <circle cx="9" cy="10.5" r="1.2" fill="#DB2777"/>
                <circle cx="12" cy="10.5" r="1.2" fill="#DB2777"/>
                <circle cx="15" cy="10.5" r="1.2" fill="#DB2777"/>
            </svg>
            <span class="total_chat_msg text-white badge bg-red topbadges"><?php
        $msg_count=$this->customlib->get_chat_msg_count();
        echo  count($msg_count);
    ?></span></a>

   
    </li>
<?php
}
?>

                                <?php }
$file   = "";
$role = $this->customlib->getStaffRole();
$image = $result["image"];
$role  = json_decode($role)->name;
$id    = $result["id"];
if (!empty($image)) {

    $file = "uploads/staff_images/" . $image . img_time();
} else {
    if ($result['gender'] == 'Female') {
        $file = "uploads/staff_images/default_female.jpg" . img_time();
    } else {
        $file = "uploads/staff_images/default_male.jpg" . img_time();
    }
}
?>                              

<?php  
	if($result['admin_panel_whatsapp']){ 
	$waurl = "https://wa.me/";
	$mobile = $result['admin_panel_whatsapp_mobile'];	 	
	$url = $waurl.$mobile;
	$today = strtotime(date("H:i:s")); 
	
	$show_hide = 1;
	if($result['admin_panel_whatsapp_from'] != '' && $result['admin_panel_whatsapp_to'] != ''){
		
		$admin_panel_whatsapp_from = strtotime($result['admin_panel_whatsapp_from']);
		$admin_panel_whatsapp_to = strtotime($result['admin_panel_whatsapp_to']);
		
		if($today>=$admin_panel_whatsapp_from && $today<=$admin_panel_whatsapp_to){
			$show_hide = 1;
		}else{
			$show_hide = 0;
		}		
	}
	
	if($show_hide){
?>


<li class="cal15 whatsapp-icon-bg d-sm-none"><a target="_blank" href="<?php echo $url; ?>" data-placement="bottom" data-toggle="tooltip" title="<?php echo $this->lang->line('whatsapp_link') ?>">
<svg height="18px" width="18px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" 
     viewBox="0 0 512 512" xml:space="preserve">
<path style="fill:#fff;" d="M0,512l35.31-128C12.359,344.276,0,300.138,0,254.234C0,114.759,114.759,0,255.117,0
    S512,114.759,512,254.234S395.476,512,255.117,512c-44.138,0-86.51-14.124-124.469-35.31L0,512z"/>
<path style="fill:#55CD6C;" d="M137.71,430.786l7.945,4.414c32.662,20.303,70.621,32.662,110.345,32.662
    c115.641,0,211.862-96.221,211.862-213.628S371.641,44.138,255.117,44.138S44.138,137.71,44.138,254.234
    c0,40.607,11.476,80.331,32.662,113.876l5.297,7.945l-20.303,74.152L137.71,430.786z"/>
<path style="fill:#fff;" d="M187.145,135.945l-16.772-0.883c-5.297,0-10.593,1.766-14.124,5.297
    c-7.945,7.062-21.186,20.303-24.717,37.959c-6.179,26.483,3.531,58.262,26.483,90.041s67.09,82.979,144.772,105.048
    c24.717,7.062,44.138,2.648,60.028-7.062c12.359-7.945,20.303-20.303,22.952-33.545l2.648-12.359
    c0.883-3.531-0.883-7.945-4.414-9.71l-55.614-25.6c-3.531-1.766-7.945-0.883-10.593,2.648l-22.069,28.248
    c-1.766,1.766-4.414,2.648-7.062,1.766c-15.007-5.297-65.324-26.483-92.69-79.448c-0.883-2.648-0.883-5.297,0.883-7.062
    l21.186-23.834c1.766-2.648,2.648-6.179,1.766-8.828l-25.6-57.379C193.324,138.593,190.676,135.945,187.145,135.945"/>
</svg></a></li> 

<?php } } ?>

                                    <li class="dropdown user-menu">
                                        <a class="dropdown-toggle header-profile-trigger" data-toggle="dropdown" href="#" aria-expanded="false">
                                            <img src="<?php echo base_url($file); ?>" class="topuser-image" alt="User Image">
                                            <div class="header-profile-info hidden-xs">
                                                <span class="header-profile-name"><?php echo $this->customlib->getAdminSessionUserName(); ?></span>
                                                <span class="header-profile-role"><?php echo $role; ?></span>
                                            </div>
                                            <i class="fa fa-angle-down header-profile-caret hidden-xs"></i>
                                        </a>
                                        <ul class="dropdown-menu dropdown-user menuboxshadow">
                                            <li>
                                                <div class="sstopuser">
                                                    <div class="ssuserleft">
                                                        <a href="<?php echo base_url() . "admin/staff/profile/" . $id ?>"><img src="<?php echo base_url($file); ?>" alt="User Image"></a>
                                                    </div>
                                                    <div class="sstopuser-test">
                                                        <h4 class="text-capitalize mb0"><a href="<?php echo base_url() . "admin/staff/profile/" . $id ?>"><?php echo $this->customlib->getAdminSessionUserName(); ?></a></h4>
                                                        <h5 class="mt0"><?php echo $role; ?></h5>
                                                        <a href="<?php echo base_url(); ?>admin/admin/changepass"><i class="fa fa-key"></i> <?php echo $this->lang->line('password'); ?></a>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="sspass">
                                                        <?php
                                                        $getfrontcmssetting =$this->customlib->getfrontcmssetting();
                                                        if($getfrontcmssetting->is_active_front_cms){  ?>
                                                        <a style="" href="<?php echo base_url(); ?>" target="_blank" class="forgot"> <i class="fa fa-empire"></i>
                                                        <?php echo $this->lang->line('front_site'); ?>
                                                        </a>

                                                        <?php } ?>
                                                    

                                                        <a href="<?php echo base_url(); ?>site/logout"><i class="fa fa-sign-out fa-fw"></i><?php echo $this->lang->line('logout'); ?></a>
                                                    </div>
                                                </div><!--./sstopuser--></li>
                                        </ul>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </nav>
            </header>

            <?php $this->load->view('layout/sidebar');?>
<script>
    function set_languages(lang_id){
        $.ajax({
        type: "POST",
        url: base_url + "admin/language/user_language/"+lang_id,
        data: {},
        success: function (data) {
            successMsg("<?php echo $this->lang->line('status_change_successfully'); ?>");
            window.location.reload('true');
        }
        });
    }
</script>