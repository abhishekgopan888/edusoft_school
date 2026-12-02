<ul class="sessionul fixedmenu">
    <li class="removehover home-menu-item <?php echo ($this->router->fetch_class() == 'admin' && $this->router->fetch_method() == 'dashboard') ? 'active' : ''; ?>">
        <a href="<?php echo base_url(); ?>admin/admin/dashboard" title="<?php echo $this->lang->line('dashboard') ?: 'Dashboard'; ?>">
            <i class="fa fa-home ftlayer"></i>
            <span><?php echo $this->lang->line('dashboard') ?: 'Dashboard'; ?></span>
        </a>
    </li>
</ul>