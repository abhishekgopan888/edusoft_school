<style type="text/css">
   
    .table .pull-right {
    width: auto;
    text-align: initial;
    float: right !important;
}
</style>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-gears"></i> <?php //echo $this->lang->line('system_settings'); ?>
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><?php echo $this->lang->line('captcha_setting'); ?></h3>
                    </div>
                    <div class="box-body">
                    <div class="download_label"><?php echo $this->lang->line('captcha_setting'); ?></div>
                        <table class="table table-striped table-bordered table-hover example"  data-export-title="<?php echo $this->lang->line('captcha_setting'); ?>" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th width="50%"><?php echo $this->lang->line('name'); ?></th>
                                    <th width="50%" class="text-center noExport"><?php echo $this->lang->line('action'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php

if (!empty($inserted_fields)) {
    foreach ($inserted_fields as $fields_key => $fields_value) {
        ?>
 <tr>
                                        <td class="text-rtl-right"><?php echo $this->lang->line($fields_value->name); ?></td>
                                        <td class="text-center relative">
                                            <div class="material-switch" style="display: inline-block;">
                            <input id="field_<?php echo $fields_key ?>" name="<?php echo $fields_value->name; ?>" type="checkbox" data-role="field_<?php $fields_key?>" class="chk"  value="" <?php if($fields_value->status == 1){ echo "checked";} ?> />
                                                <label for="field_<?php echo $fields_key ?>" class="label-info-success"></label>
                                            </div>
                                        </td>
                                    </tr>
  <?php
}
}
?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script type="text/javascript">
    $(document).ready(function () {

        $(document).on('click', '.chk', function(event) {
            var name=$(this).attr('name');
            var status=1;
            if(this.checked) {
             status=1;
            } else {
             status=0;
            }
             if(confirm("<?php echo $this->lang->line('confirm_status'); ?>")){
              
                changeStatus(name, status);
            }
            else{
                     event.preventDefault();
            }
        });
    });

    function changeStatus(name, status) {

        var base_url = '<?php echo base_url() ?>';

        $.ajax({
            type: "POST",
            url: base_url + "admin/captcha/changeStatus",
            data: {'name': name, 'status': status},
            dataType: "json",
            success: function (data) {
                successMsg(data.msg);
                location.reload();
            }
        });
    }
</script>