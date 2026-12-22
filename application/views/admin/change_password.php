<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-key"></i> <?php echo $this->lang->line('change_password'); ?><small><?php //echo $this->lang->line('setting1'); ?></small>
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <br/>
                    <form action="<?php echo site_url('admin/admin/changepass') ?>"  id="passwordform" name="passwordform" method="post" data-parsley-validate="" class="form-horizontal form-label-left" novalidate="">
                        <?php 
                            if ($this->session->flashdata('msg')) {
                                echo $this->session->flashdata('msg');
                                $this->session->unset_userdata('msg'); 
                            } 
                        ?>                      
                        <?php
                        if (isset($error_message)) {
                            echo $error_message;
                        }
                        ?>
                        <?php echo $this->customlib->getCSRF(); ?>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="current_pass"><?php echo $this->lang->line('current_password'); ?><span class="required"></span>
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <div class="password-toggle-wrapper">
                                    <input id="current_pass" name="current_pass" required="required" class="form-control password-toggle-input" type="password" value="<?php echo set_value('currentr_password'); ?>">
                                    <button type="button" class="password-toggle-btn" aria-label="Show password" title="Show password">
                                        <i class="fa fa-eye" aria-hidden="true"></i>
                                    </button>
                                </div>
                                <span class="text-danger"><?php echo form_error('current_pass'); ?></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="new_pass"><?php echo $this->lang->line('new_password'); ?><span class="required"></span>
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <div class="password-toggle-wrapper">
                                    <input id="new_pass" required="required" class="form-control password-toggle-input" name="new_pass" placeholder="" type="password" value="<?php echo set_value('new_password'); ?>">
                                    <button type="button" class="password-toggle-btn" aria-label="Show password" title="Show password">
                                        <i class="fa fa-eye" aria-hidden="true"></i>
                                    </button>
                                </div>
                                <span class="text-danger"><?php echo form_error('new_pass'); ?></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="confirm_pass"><?php echo $this->lang->line('confirm_password'); ?><span class="required"></span>
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <div class="password-toggle-wrapper">
                                    <input id="confirm_pass" name="confirm_pass" placeholder="" type="password" value="<?php echo set_value('confirm_password'); ?>" class="form-control password-toggle-input">
                                    <button type="button" class="password-toggle-btn" aria-label="Show password" title="Show password">
                                        <i class="fa fa-eye" aria-hidden="true"></i>
                                    </button>
                                </div>
                                <span class="text-danger"><?php echo form_error('confirm_pass'); ?></span>
                            </div>
                        </div>
                        <div class="box-footer">
                            <div class="form-group">
                                <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                    <button type="submit" class="btn btn-info"><?php echo $this->lang->line('change_password'); ?></button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
<style>
    .password-toggle-wrapper {
        position: relative;
        width: 100%;
    }
    .password-toggle-input {
        padding-right: 40px;
    }
    .password-toggle-btn {
        position: absolute;
        top: 50%;
        right: 10px;
        transform: translateY(-50%);
        background: transparent;
        border: none;
        padding: 4px 6px;
        color: #94a3b8;
        cursor: pointer;
        line-height: 1;
        font-size: 15px;
    }
    .password-toggle-btn:hover,
    .password-toggle-btn:focus {
        color: #8b5cf6;
        outline: none;
    }
</style>
<script>
    (function () {
        var buttons = document.querySelectorAll('#passwordform .password-toggle-btn');
        for (var i = 0; i < buttons.length; i++) {
            buttons[i].addEventListener('click', function () {
                var wrapper = this.parentNode;
                var input = wrapper.querySelector('.password-toggle-input');
                var icon = this.querySelector('i');
                if (!input || !icon) {
                    return;
                }
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                    this.setAttribute('aria-label', 'Hide password');
                    this.setAttribute('title', 'Hide password');
                } else {
                    input.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                    this.setAttribute('aria-label', 'Show password');
                    this.setAttribute('title', 'Show password');
                }
            });
        }
    })();
</script>