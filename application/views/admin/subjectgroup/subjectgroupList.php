<?php $currency_symbol = $this->customlib->getSchoolCurrencyFormat();?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <?php
if ($this->rbac->hasPrivilege('subject_group', 'can_add')) {
    ?>
                <div class="col-md-4">
                    <!-- Horizontal Form -->
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title"><?php echo $this->lang->line('add_subject_group'); ?></h3>
                        </div><!-- /.box-header -->
                        <form id="form1" action="<?php echo site_url('admin/subjectgroup') ?>"  id="employeeform" name="employeeform" method="post" accept-charset="utf-8">
                            <div class="box-body">
                                <?php if ($this->session->flashdata('msg')) {
        ?>
                                    <?php echo $this->session->flashdata('msg');
        $this->session->unset_userdata('msg'); ?>
                                <?php }?>
                                <?php
if (isset($error_message)) {
        echo "<div class='alert alert-danger'>" . $error_message . "</div>";
    }
    ?>
                                <?php echo $this->customlib->getCSRF(); ?>
 
                                <div class="form-group">
                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('name'); ?></label> <small class="req">*</small>
                                    <input autofocus="" id="name" name="name" placeholder="" type="text" class="form-control"  value="<?php echo set_value('name'); ?>" />
                                    <span class="text-danger"><?php echo form_error('name'); ?></span>
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('class'); ?> </label><small class="req"> *</small>
                                    <select  id="class_id" name="class_id" class="form-control" >
                                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        <?php
foreach ($classlist as $class) {
        ?>
                                            <option value="<?php echo $class['id'] ?>" <?php
if (set_value('class_id') == $class['id']) {
            echo "selected=selected";
        }
        ?>>
                                                <?php echo $class['class'] ?></option>
                                            <?php
}
    ?>
                                    </select>
                                    <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                                </div>
                                <div class="form-group"> <!-- Radio group !-->
                                    <label class="control-label"><?php echo $this->lang->line('sections'); ?></label><small class="req"> *</small>
                                    <div class="section_checkbox">
                                        <?php echo $this->lang->line('no_section'); ?>
                                    </div>
                                    <span class="text-danger"><?php echo form_error('sections[]'); ?></span>
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('syllabus'); ?></label>
                                    <select id="syllabus" name="syllabus" class="form-control">
                                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        <option value="NCERT" <?php if (set_value('syllabus') == 'NCERT') { echo "selected=selected"; } ?>>NCERT</option>
                                        <option value="SCERT" <?php if (set_value('syllabus') == 'SCERT') { echo "selected=selected"; } ?>>SCERT</option>
                                    </select>
                                    <span class="text-danger"><?php echo form_error('syllabus'); ?></span>
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('text_book'); ?></label>
                                    <input id="text_book" name="text_book" placeholder="" type="text" class="form-control" value="<?php echo set_value('text_book'); ?>" />
                                    <span class="text-danger"><?php echo form_error('text_book'); ?></span>
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('subject') ?></label><small class="req"> *</small>

                                    <?php
foreach ($subjectlist as $subject) {
        ?>
                                        <div class="checkbox">
                                            <label>
                                                <input type="checkbox" name="subject[]" value="<?php echo $subject['id'] ?>" <?php echo set_checkbox('subject[]', $subject['id']); ?> >&nbsp;<?php echo $subject['name'] ?>
                                            </label>
                                        </div>
                                        <?php
}
    ?>
                                    <span class="text-danger"><?php echo form_error('subject[]'); ?></span>
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('description'); ?></label>
                                    <textarea class="form-control" id="description" name="description" placeholder="" rows="3" placeholder="Enter ..."><?php echo set_value('description'); ?></textarea>
                                    <span class="text-danger"></span>
                                </div>
                            </div><!-- /.box-body -->
                            <div class="box-footer">
                                <button type="submit" class="btn btn-info pull-right"><?php echo $this->lang->line('save'); ?></button>
                            </div>
                        </form>
                    </div>
                </div><!--/.col (right) -->
                <!-- left column -->
            <?php }?>
            <div class="col-md-<?php
if ($this->rbac->hasPrivilege('subject_group', 'can_add')) {
    echo "8";
} else {
    echo "12";
}
?>">
                <!-- general form elements -->
                <div class="box box-primary" id="subject_list">
                    <div class="box-header ptbnull">
                        <h3 class="box-title titlefix"><?php echo $this->lang->line('subject_group_list'); ?></h3>
                        <div class="box-tools pull-right">
                        </div><!-- /.box-tools -->
                    </div><!-- /.box-header -->
                    <div class="box-body">
                        <div class="table-responsive mailbox-messages"> 
                            <div class="download_label"><?php echo $this->lang->line('subject_group_list'); ?></div>
                            <style>
                                table.example {
                                    table-layout: fixed !important;
                                    width: 100% !important;
                                }
                                table.example colgroup col:nth-child(1),
                                table.example th:nth-child(1),
                                table.example td:nth-child(1) {
                                    width: 110px !important;
                                }
                                table.example colgroup col:nth-child(2),
                                table.example th:nth-child(2),
                                table.example td:nth-child(2) {
                                    width: 130px !important;
                                }
                                table.example colgroup col:nth-child(3),
                                table.example th:nth-child(3),
                                table.example td:nth-child(3) {
                                    width: auto !important;
                                }
                                table.example colgroup col:nth-child(4),
                                table.example th:nth-child(4),
                                table.example td:nth-child(4) {
                                    width: 90px !important;
                                }
                                table.example colgroup col:nth-child(5),
                                table.example th:nth-child(5),
                                table.example td:nth-child(5) {
                                    width: 95px !important;
                                }
                                table.example colgroup col:nth-child(6),
                                table.example th:nth-child(6),
                                table.example td:nth-child(6) {
                                    width: 110px !important;
                                }
                                table.example colgroup col:nth-child(7),
                                table.example th:nth-child(7),
                                table.example td:nth-child(7) {
                                    width: 95px !important;
                                }
                            </style>
                            <table class="table table-striped table-bordered table-hover example" data-export-title="<?php echo $this->lang->line('subject_group_list');?>">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('name'); ?></th>
                                        <th class="text-left"><?php echo $this->lang->line('class_section'); ?></th>
                                        <th><?php echo $this->lang->line('subject'); ?></th>
                                        <th><?php echo $this->lang->line('syllabus'); ?></th>
                                        <th><?php echo $this->lang->line('text_book'); ?></th>
                                        <th><?php echo $this->lang->line('description'); ?></th>
                                        <th class="text-right no-print noExport"><?php echo $this->lang->line('action'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
foreach ($subjectgroupList as $subjectgroup) {
    ?>
                                        <tr>
                                            <td class="mailbox-name">
                                                <a href="#" data-toggle="popover" class="detail_popover"><?php echo $subjectgroup->name; ?></a>
                                                <div class="fee_detail_popover" style="display: none">
                                                    <?php
if (!empty($subjectgroup->syllabus)) {
    ?>
                                                        <p class="text text-info"><strong><?php echo $this->lang->line('syllabus'); ?>:</strong> <?php echo $subjectgroup->syllabus; ?></p>
                                                        <?php
}
if (!empty($subjectgroup->text_book)) {
    ?>
                                                        <p class="text text-info"><strong><?php echo $this->lang->line('text_book'); ?>:</strong> <?php echo $subjectgroup->text_book; ?></p>
                                                        <?php
}
if ($subjectgroup->description == "") {
    if (empty($subjectgroup->syllabus) && empty($subjectgroup->text_book)) {
        ?>
                                                        <p class="text text-danger"><?php echo $this->lang->line('no_description'); ?></p>
                                                        <?php
    }
} else {
        ?>
                                                        <p class="text text-info"><?php echo $subjectgroup->description; ?></p>
                                                        <?php
}
    ?>
                                                </div>
                                            </td>
                                            <td class="text-left">
                                                <?php
if (!empty($subjectgroup->sections)) {
    foreach ($subjectgroup->sections as $group_section_value) {
        echo "<div>" . $group_section_value->class . " (" . $group_section_value->section . ")</div>";
    }
}
?>
                                            </td>
                                            <td>
                                                <?php
if (!empty($subjectgroup->group_subject)) {
    foreach ($subjectgroup->group_subject as $group_subject_value) {
        echo "<div>" . $group_subject_value->name . "</div>";
    }
}
?>
                                            </td>
                                            <td><?php echo !empty($subjectgroup->syllabus) ? $subjectgroup->syllabus : '-'; ?></td>
                                            <td><?php echo !empty($subjectgroup->text_book) ? $subjectgroup->text_book : '-'; ?></td>
                                            <td><?php echo !empty($subjectgroup->description) ? $subjectgroup->description : '-'; ?></td>
                                            <td class="mailbox-date text-right no-print noExport">
                                                <?php
if ($this->rbac->hasPrivilege('subject_group', 'can_edit')) {
        ?>
                                                    <a href="<?php echo base_url(); ?>admin/subjectgroup/edit/<?php echo $subjectgroup->id; ?>" class="btn btn-primary btn-xs no_print displayinline" data-toggle="tooltip" title="<?php echo $this->lang->line('edit'); ?>">
                                                        <i class="fa fa-pencil"></i>
                                                    </a>
                                                <?php }?>
                                                <?php
if ($this->rbac->hasPrivilege('subject_group', 'can_delete')) {
        ?>
                                                    <a href="<?php echo base_url(); ?>admin/subjectgroup/delete/<?php echo $subjectgroup->id; ?>" class="btn btn-primary btn-xs no_print displayinline" data-toggle="tooltip" title="<?php echo $this->lang->line('delete'); ?>" onclick="return confirm('<?php echo $this->lang->line('delete_confirm') ?>');">
                                                        <i class="fa fa-remove"></i>
                                                    </a>
                                                <?php }?>
                                            </td>
                                        </tr>
                                        <?php
}
?>
                                </tbody>
                            </table><!-- /.table -->
                        </div><!-- /.mail-box-messages -->
                    </div><!-- /.box-body -->
                </div>
            </div><!--/.col (left) -->
            <!-- right column -->
        </div>
        <div class="row">
            <!-- left column -->
            <!-- right column -->
            <div class="col-md-12">
            </div><!--/.col (right) -->
        </div>   <!-- /.row -->
    </section><!-- /.content -->
</div><!-- /.content-wrapper -->

<script>
    var post_section_array = <?php echo json_encode($section_array); ?>;
    $(document).ready(function () {
        var post_class_id = '<?php echo set_value('class_id', 0) ?>';
        if (post_section_array !== null && post_section_array.length > 1) {

            $.each(post_section_array, function (i, elem) {

            });
        }

        getSectionByClass(post_class_id, 0);
        $('.detail_popover').popover({
            placement: 'right',
            trigger: 'hover',
            container: 'body',
            html: true,
            content: function () {
                return $(this).closest('td').find('.fee_detail_popover').html();
            }
        });

        $(document).on('change', '#class_id', function (e) {
            var class_id = $(this).val();
            getSectionByClass(class_id, 0);
        });
    });

    function getSectionByClass(class_id, section_array) {
        $('.section_checkbox').html('');
        if (class_id !== "" && class_id !== 0) {
            var div_data = "";
            $.ajax({
                type: "GET",
                url: base_url + "sections/getByClass",
                data: {'class_id': class_id},
                dataType: "json",
                beforeSend: function () {

                },
                success: function (data) {
                    $.each(data, function (i, obj)
                    {
                        console.log(post_section_array);
                        console.log();
                        var check = "";
                        if (jQuery.inArray(obj.id, post_section_array) !== -1) {
                            check = "checked";
                        }

                        div_data += "<div class='checkbox'>";
                        div_data += "<label>";
                        div_data += "<input type='checkbox' class='content_available' name='sections[]' value='" + obj.id + "' " + check + ">" + obj.section;

                        div_data += "</label>";
                        div_data += "</div>";

                    });
                    $('.section_checkbox').html(div_data);
                },
                error: function (xhr) { // if error occured
                    alert("<?php echo $this->lang->line('error_occurred_please_try_again'); ?>");

                },
                complete: function () {

                }
            });
        }
    }
</script>