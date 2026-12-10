<div class="content-wrapper" style="min-height: 946px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa fa-calendar-check-o"></i> <small> </small>        </h1>
    </section>
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-info" id="attendencelist">
                    <div class="box-header with-border" >
                        <div class="row" style="width: 100%; display: flex; align-items: center; justify-content: space-between; margin: 0;">
                            <div class="col-md-6 col-sm-6" style="padding-left: 0;">
                                <h3 class="box-title"><?php echo $this->lang->line('audit_trail_report_list'); ?></h3>
                            </div>
                            <div class="col-md-6 col-sm-6" style="padding-right: 0; text-align: right;">
                                <div class="">							
									<a class="btn btn-primary btn-sm checkbox-toggle clear_audit_trail" ><?php echo $this->lang->line('clear_audit_trail_record'); ?></a>						
                                </div>
                            </div>
                        </div></div>
                    <div class="box-body table-responsive">
                        <div class="mailbox-controls">
                            <div class="pull-right">
                            </div>
                        </div>
                        <div class="download_label"><?php echo $this->lang->line('audit_trail_report_list'); ?></div>
                        <table class="table table-striped table-bordered table-hover all-list" data-export-title="<?php echo $this->lang->line('audit_trail_report_list'); ?>">
                            <thead>
                                <tr>
                                    <th><?php echo $this->lang->line('message'); ?></th>
                                    <th><?php echo $this->lang->line('users'); ?></th>
                                    <th><?php echo $this->lang->line('ip_address'); ?></th>
                                    <th><?php echo $this->lang->line('action'); ?></th>
                                    <th><?php echo $this->lang->line('platform'); ?></th>
                                    <th><?php echo $this->lang->line('agent'); ?></th>
                                    <th><?php echo $this->lang->line('date_time'); ?></th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
                </section>
            </div>
        </div>
</div>
<script>
	$(function () {
		$('.clear_audit_trail').on('click', function () {			
			if (confirm("<?php echo $this->lang->line('audit_trail_delete') ?>")) {				
				$.ajax({
					url: '<?php echo base_url(); ?>admin/audit/delete/',
					success: function (data) {
						if (data.status == "fail") {                        
							errorMsg(message);
						} else {
							successMsg(data.message);
							window.location.reload(true);
						}
					}
				});
			}
		});
	});
</script>
<script type="text/javascript">
    (function ($) {
        'use strict';
        $(document).ready(function () {
            initDatatable('all-list', 'admin/audit/getDatatable', [],[], 50);
        });
    }(jQuery))
</script>