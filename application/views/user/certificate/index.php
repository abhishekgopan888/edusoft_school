<style type="text/css">
    .user-cert-page table.example {
        table-layout: fixed !important;
        width: 100% !important;
    }

    .user-cert-page table.example thead th,
    .user-cert-page table.example tbody td {
        width: 33.3333% !important;
        min-width: 0 !important;
        max-width: none !important;
    }

    .user-cert-page table.example thead th:first-child,
    .user-cert-page table.example tbody td:first-child {
        text-align: left !important;
    }

    .user-cert-page table.example thead th:nth-child(2),
    .user-cert-page table.example tbody td:nth-child(2) {
        text-align: center !important;
    }

    .user-cert-page table.example thead th:last-child,
    .user-cert-page table.example tbody td:last-child {
        text-align: center !important;
        white-space: nowrap !important;
    }

    .user-cert-page table.example tbody td {
        vertical-align: middle !important;
        padding: 14px 16px !important;
    }

    .cert-name-cell {
        display: inline-flex;
        align-items: center;
        gap: 12px;
    }

    .cert-name-icon {
        width: 38px;
        height: 38px;
        min-width: 38px;
        border-radius: 10px;
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        border: 1px solid rgba(245, 158, 11, 0.30);
        color: #b45309;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        box-shadow: 0 2px 8px rgba(245, 158, 11, 0.14);
    }

    .cert-name-title {
        display: block;
        font-size: 13.5px;
        font-weight: 700;
        color: #1e1b4b;
        line-height: 1.3;
    }

    .cert-name-sub {
        display: block;
        font-size: 11.5px;
        color: #64748b;
        font-weight: 500;
        margin-top: 2px;
    }

    .cert-bg-thumb-wrap {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px;
        border-radius: 11px;
        background: #ffffff;
        border: 1.5px solid rgba(96, 60, 216, 0.18);
        box-shadow: 0 3px 10px rgba(64, 9, 126, 0.08);
        cursor: pointer;
        transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .cert-bg-thumb-wrap:hover {
        transform: translateY(-1px) scale(1.03);
        border-color: rgba(96, 60, 216, 0.42);
        box-shadow: 0 6px 16px rgba(96, 60, 216, 0.16);
    }

    .cert-bg-thumb {
        width: 92px !important;
        height: 58px !important;
        max-width: 92px !important;
        max-height: 58px !important;
        object-fit: cover !important;
        border-radius: 7px !important;
        display: block !important;
    }

    .cert-none-pill {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 999px;
        background: #f1f5f9;
        color: #64748b;
        font-size: 11.5px;
        font-weight: 600;
    }

    html body:not(.dark) .user-cert-page table.example tbody td .cert-action-btn {
        background: linear-gradient(135deg, #603cd8 0%, #c44ecc 100%) !important;
        border: none !important;
        color: #ffffff !important;
        border-radius: 10px !important;
        padding: 7px 14px !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        box-shadow: 0 4px 12px rgba(96, 60, 216, 0.26) !important;
        transition: transform 0.18s ease, box-shadow 0.18s ease !important;
    }

    html body:not(.dark) .user-cert-page table.example tbody td .cert-action-btn:hover,
    html body:not(.dark) .user-cert-page table.example tbody td .cert-action-btn:focus {
        transform: translateY(-1px) !important;
        box-shadow: 0 6px 16px rgba(96, 60, 216, 0.36) !important;
        color: #ffffff !important;
    }

    /* Certificate Preview Modal: Keep Overlay Table Transparent & Aligned Inside Borders */
    #certificateModal .modal-dialog {
        max-width: 1020px !important;
        width: 94% !important;
        margin: 24px auto !important;
    }

    #certificateModal #certificate_detail {
        padding: 20px !important;
        background: #f1f5f9 !important;
        overflow-x: auto !important;
    }

    #certificateModal #certificate_detail > div {
        max-width: 960px !important;
        width: 100% !important;
        padding: 0 !important;
        margin: 0 auto !important;
        border-radius: 12px !important;
        background: #ffffff !important;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.12) !important;
        overflow: visible !important;
        position: relative !important;
    }

    #certificateModal #certificate_detail > div > img {
        width: 100% !important;
        height: auto !important;
        min-height: 660px !important;
        border-radius: 12px !important;
        display: block !important;
        position: relative !important;
        z-index: 1 !important;
    }

    #certificateModal #certificate_detail table {
        position: absolute !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        z-index: 10 !important;
        background: transparent !important;
        background-color: transparent !important;
        border: none !important;
        box-shadow: none !important;
        width: 78% !important;
        max-width: 78% !important;
        margin: 0 auto !important;
    }

    #certificateModal #certificate_detail table tr,
    #certificateModal #certificate_detail table tbody tr,
    #certificateModal #certificate_detail table tbody tr:nth-of-type(even),
    #certificateModal #certificate_detail table tbody tr:hover {
        background: transparent !important;
        background-color: transparent !important;
        border: none !important;
    }

    #certificateModal #certificate_detail table td,
    #certificateModal #certificate_detail table th {
        background: transparent !important;
        background-color: transparent !important;
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
        color: #1e293b !important;
    }

    #certificateModal #certificate_detail table p {
        margin: 0 !important;
        color: #1e293b !important;
    }
</style>
<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-newspaper-o"></i> <?php echo $this->lang->line('certificate'); ?>
        </h1>
    </section>
    <section class="content user-cert-page">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title titlefix"><?php echo $this->lang->line('certificate') . ' ' . $this->lang->line('list'); ?></h3>
                    </div>
                    <div class="box-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover example">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('certificate') . ' ' . $this->lang->line('name'); ?></th>
                                        <th class="text-center"><?php echo $this->lang->line('background_image'); ?></th>
                                        <th class="text-center"><?php echo $this->lang->line('action'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($certificateList)) { ?>
                                        <tr>
                                            <td colspan="3" class="text-danger text-center"><?php echo $this->lang->line('no_record_found'); ?></td>
                                        </tr>
                                    <?php } else {
                                        foreach ($certificateList as $certificate) { ?>
                                            <tr>
                                                <td class="mailbox-name">
                                                    <div class="cert-name-cell">
                                                        <span class="cert-name-icon"><i class="fa fa-certificate"></i></span>
                                                        <div>
                                                            <span class="cert-name-title"><?php echo $certificate->certificate_name; ?></span>
                                                            <span class="cert-name-sub"><?php echo $this->lang->line('certificate'); ?></span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="mailbox-name text-center">
                                                    <?php if (!empty($certificate->background_image)) { ?>
                                                        <span class="cert-bg-thumb-wrap print_certificate" data-certificate_id="<?php echo $certificate->id; ?>" data-toggle="tooltip" title="<?php echo $this->lang->line('view') . ' & ' . $this->lang->line('print'); ?>">
                                                            <img src="<?php echo $this->media_storage->getImageURL('uploads/certificate/' . $certificate->background_image); ?>" class="cert-bg-thumb" alt="<?php echo $certificate->certificate_name; ?>" />
                                                        </span>
                                                    <?php } else { ?>
                                                        <span class="cert-none-pill"><?php echo $this->lang->line('none'); ?></span>
                                                    <?php } ?>
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-primary btn-sm cert-action-btn print_certificate" data-toggle="tooltip" title="<?php echo $this->lang->line('print'); ?>" data-certificate_id="<?php echo $certificate->id; ?>">
                                                        <i class="fa fa-print"></i> <?php echo $this->lang->line('view') . ' & ' . $this->lang->line('print'); ?>
                                                    </button>
                                                </td>
                                            </tr>
                                    <?php }
                                    } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<div class="modal fade" id="certificateModal" role="dialog">
    <div class="modal-dialog modal-lg" style="width:90%;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><?php echo $this->lang->line('view') . ' ' . $this->lang->line('certificate'); ?></h4>
            </div>
            <div class="modal-body" id="certificate_detail">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo $this->lang->line('close'); ?></button>
                <button type="button" class="btn btn-primary" onclick="printCertContent()"><i class="fa fa-print"></i> <?php echo $this->lang->line('print'); ?></button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).on('click', '.print_certificate', function () {
        var certificate_id = $(this).data('certificate_id');
        $.ajax({
            url: '<?php echo base_url(); ?>user/certificate/printcertificate',
            type: 'POST',
            data: {certificate_id: certificate_id},
            success: function (data) {
                $('#certificate_detail').html(data);
                $('#certificateModal').modal('show');
            }
        });
    });

    function printCertContent() {
        var frame1 = $('<iframe />');
        frame1[0].name = "frame1";
        frame1.css({ "position": "absolute", "top": "-1000000px" });
        $("body").append(frame1);
        var frameDoc = frame1[0].contentWindow ? frame1[0].contentWindow : frame1[0].contentDocument.document ? frame1[0].contentDocument.document : frame1[0].contentDocument;
        frameDoc.document.open();
        frameDoc.document.write('<html><head><title></title>');
        frameDoc.document.write('</head><body>');
        frameDoc.document.write($('#certificate_detail').html());
        frameDoc.document.write('</body></html>');
        frameDoc.document.close();
        setTimeout(function () {
            window.frames["frame1"].focus();
            window.frames["frame1"].print();
            frame1.remove();
        }, 500);
    }
</script>
