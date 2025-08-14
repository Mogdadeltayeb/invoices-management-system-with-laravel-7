
<?php $__env->startSection('css'); ?>
    <link href="<?php echo e(URL::asset('assets/plugins/prism/prism.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(URL::asset('assets/plugins/inputtags/inputtags.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(URL::asset('assets/plugins/custom-scroll/jquery.mCustomScrollbar.css')); ?>" rel="stylesheet">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('title'); ?>
    تفاصيل فاتورة
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-header'); ?>
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">قائمة الفواتير</h4>
                <span class="text-muted mt-1 tx-13 mr-2 mb-0">/ تفاصيل الفاتورة</span>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if(session()->has('Add')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong><?php echo e(session()->get('Add')); ?></strong>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <?php if(session()->has('delete')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong><?php echo e(session()->get('delete')); ?></strong>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <!-- row opened -->
    <div class="row row-sm">
        <div class="col-xl-12">
            <div class="card mg-b-20" id="tabs-style2">
                <div class="card-body">
                    <div class="text-wrap">
                        <div class="example">
                            <div class="panel panel-primary tabs-style-2">
                                <div class="tab-menu-heading">
                                    <div class="tabs-menu1">
                                        <ul class="nav panel-tabs main-nav-line">
                                            <li><a href="#tab4" class="nav-link active" data-toggle="tab">معلومات الفاتورة</a></li>
                                            <li><a href="#tab5" class="nav-link" data-toggle="tab">حالات الدفع</a></li>
                                            <li><a href="#tab6" class="nav-link" data-toggle="tab">المرفقات</a></li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="panel-body tabs-menu-body main-content-body-right border">
                                    <div class="tab-content">

                                        <!-- Tab 1: معلومات الفاتورة -->
                                        <div class="tab-pane active" id="tab4">
                                            <div class="table-responsive mt-15">
                                                <table class="table table-striped" style="text-align:center">
                                                    <tbody>
                                                        <tr>
                                                            <th>رقم الفاتورة</th>
                                                           
                                                            <th>تاريخ الاصدار</th>
                                                            
                                                            <th>تاريخ الاستحقاق</th>
                                                           
                                                            <th>القسم</th>
                                                             <th>المنتج</th>
                                                             <th>مبلغ التحصيل</th>
                                                             <th>مبلغ العمولة</th>
                                                               <th>الخصم</th>
                                                                 <th>نسبة الضريبة</th>
                                                                 <th>قيمة الضريبة</th>
                                                                  <th>الاجمالي مع الضريبة</th>
                                                                  <th>الحالة الحالية</th>
                                                               <th>ملاحظات</th>
                                                            
                                                        </tr>
                                                        <tr>
                                                             <td><?php echo e($invoices->invoice_number); ?></td>
                                                             <td><?php echo e($invoices->invoice_Date); ?></td>
                                                              <td><?php echo e($invoices->Due_date); ?></td>
                                                              <td><?php echo e($invoices->Section->section_name); ?></td>
                                                           
                                                            <td><?php echo e($invoices->product); ?></td>
                                                            
                                                            <td><?php echo e($invoices->Amount_collection); ?></td>
                                                            
                                                            <td><?php echo e($invoices->Amount_Commission); ?></td>
                                                          
                                                            <td><?php echo e($invoices->Discount); ?></td>
                                                        
                                                        
                                                          
                                                            <td><?php echo e($invoices->Rate_VAT); ?></td>
                                                          
                                                            <td><?php echo e($invoices->Value_VAT); ?></td>
                                                           
                                                            <td><?php echo e($invoices->Total); ?></td>
                                                            
                                                            <td>
                                                                <?php if($invoices->Value_Status == 1): ?>
                                                                    <span class="badge badge-pill badge-success"><?php echo e($invoices->Status); ?></span>
                                                                <?php elseif($invoices->Value_Status == 2): ?>
                                                                    <span class="badge badge-pill badge-danger"><?php echo e($invoices->Status); ?></span>
                                                                <?php else: ?>
                                                                    <span class="badge badge-pill badge-warning"><?php echo e($invoices->Status); ?></span>
                                                                <?php endif; ?>
                                                            </td>
                                                        
                                                        
                                                             
                                                            <td><?php echo e($invoices->note); ?></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        <!-- Tab 2: حالات الدفع -->
                                        <div class="tab-pane" id="tab5">
                                            <div class="table-responsive mt-15">
                                                <table class="table center-aligned-table mb-0 table-hover" style="text-align:center">
                                                    <thead>
                                                        <tr class="text-dark">
                                                            <th>#</th>
                                                            <th>رقم الفاتورة</th>
                                                            <th>نوع المنتج</th>
                                                            <th>القسم</th>
                                                            <th>حالة الدفع</th>
                                                            <th>تاريخ الدفع</th>
                                                            <th>ملاحظات</th>
                                                            <th>تاريخ الاضافة</th>
                                                            <th>المستخدم</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $__currentLoopData = $details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <tr>
                                                                <td><?php echo e($index + 1); ?></td>
                                                                <td><?php echo e($x->invoice_number); ?></td>
                                                                <td><?php echo e($x->product); ?></td>
                                                                <td><?php echo e($invoices->Section->section_name); ?></td>
                                                                <td>
                                                                    <?php if($x->Value_Status == 1): ?>
                                                                        <span class="badge badge-pill badge-success"><?php echo e($x->Status); ?></span>
                                                                    <?php elseif($x->Value_Status == 2): ?>
                                                                        <span class="badge badge-pill badge-danger"><?php echo e($x->Status); ?></span>
                                                                    <?php else: ?>
                                                                        <span class="badge badge-pill badge-warning"><?php echo e($x->Status); ?></span>
                                                                    <?php endif; ?>
                                                                </td>
                                                                <td><?php echo e($x->Payment_Date); ?></td>
                                                                <td><?php echo e($x->note); ?></td>
                                                                <td><?php echo e($x->created_at); ?></td>
                                                                <td><?php echo e($x->user); ?></td>
                                                            </tr>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        <!-- Tab 3: المرفقات -->
                                        <div class="tab-pane" id="tab6">
                                            <div class="card card-statistics">
                                               
                                                    <div class="card-body">
                                                        <p class="text-danger">* صيغة المرفق pdf, jpeg, .jpg, .png</p>
                                                        <h5 class="card-title">اضافة مرفقات</h5>
                                                        <form method="post" action="<?php echo e(url('/InvoicesAttachments')); ?>" enctype="multipart/form-data">
                                                            <?php echo e(csrf_field()); ?>

                                                            <div class="custom-file">
                                                                <input type="file" class="custom-file-input" id="customFile" name="file_name" required>
                                                                <input type="hidden" name="invoice_number" value="<?php echo e($invoices->invoice_number); ?>">
                                                                <input type="hidden" name="invoice_id" value="<?php echo e($invoices->id); ?>">
                                                                <label class="custom-file-label" for="customFile">حدد المرفق</label>
                                                            </div><br><br>
                                                            <button type="submit" class="btn btn-primary btn-sm">تأكيد</button>
                                                        </form>
                                                    </div>
                                              
                                                <br>

                                                <div class="table-responsive mt-15">
                                                    <table class="table center-aligned-table mb-0 table-hover" style="text-align:center">
                                                        <thead>
                                                            <tr class="text-dark">
                                                                <th>م</th>
                                                                <th>اسم الملف</th>
                                                                <th>قام بالإضافة</th>
                                                                <th>تاريخ الإضافة</th>
                                                                <th>العمليات</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php $__currentLoopData = $attachments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $attachment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <tr>
                                                                    <td><?php echo e($index + 1); ?></td>
                                                                    <td><?php echo e($attachment->file_name); ?></td>
                                                                    <td><?php echo e($attachment->Created_by); ?></td>
                                                                    <td><?php echo e($attachment->created_at); ?></td>
                                                                    <td>
                                                                        <a class="btn btn-outline-success btn-sm"
                                                                           href="<?php echo e(url('View_file')); ?>/<?php echo e($invoices->invoice_number); ?>/<?php echo e($attachment->file_name); ?>">
                                                                            <i class="fas fa-eye"></i>&nbsp;عرض
                                                                        </a>
                                                                        <a class="btn btn-outline-info btn-sm"
                                                                           href="<?php echo e(url('download')); ?>/<?php echo e($invoices->invoice_number); ?>/<?php echo e($attachment->file_name); ?>">
                                                                            <i class="fas fa-download"></i>&nbsp;تحميل
                                                                        </a>

                                                                        
                                                                       
                                                                            <button class="btn btn-outline-danger btn-sm"
                                                                                data-toggle="modal"
                                                                                data-file_name="<?php echo e($attachment->file_name); ?>"
                                                                                data-invoice_number="<?php echo e($attachment->invoice_number); ?>"
                                                                                data-id_file="<?php echo e($attachment->id); ?>"
                                                                                data-target="#delete_file">حذف</button>
                                                                    

                                                                    </td>
                                                                </tr>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- نهاية التبويبات -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


     <div class="modal fade" id="delete_file" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">حذف المرفق</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?php echo e(route('delete_file')); ?>" method="post">

                    <?php echo e(csrf_field()); ?>

                    <div class="modal-body">
                        <p class="text-center">
                        <h6 style="color:red"> هل انت متاكد من عملية حذف المرفق ؟</h6>
                        </p>

                        <input type="hidden" name="id_file" id="id_file" value="">
                        <input type="hidden" name="file_name" id="file_name" value="">
                        <input type="hidden" name="invoice_number" id="invoice_number" value="">

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">الغاء</button>
                        <button type="submit" class="btn btn-danger">تاكيد</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
    <script src="<?php echo e(URL::asset('assets/plugins/jquery-ui/ui/widgets/datepicker.js')); ?>"></script>
    <script src="<?php echo e(URL::asset('assets/plugins/select2/js/select2.min.js')); ?>"></script>
    <script src="<?php echo e(URL::asset('assets/plugins/custom-scroll/jquery.mCustomScrollbar.concat.min.js')); ?>"></script>
    <script src="<?php echo e(URL::asset('assets/plugins/inputtags/inputtags.js')); ?>"></script>
    <script src="<?php echo e(URL::asset('assets/plugins/tabs/jquery.multipurpose_tabcontent.js')); ?>"></script>
    <script src="<?php echo e(URL::asset('assets/js/tabs.js')); ?>"></script>
    <script src="<?php echo e(URL::asset('assets/plugins/clipboard/clipboard.min.js')); ?>"></script>
    <script src="<?php echo e(URL::asset('assets/plugins/clipboard/clipboard.js')); ?>"></script>
    <script src="<?php echo e(URL::asset('assets/plugins/prism/prism.js')); ?>"></script>


    <script>
        $('#delete_file').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget)
            var id_file = button.data('id_file')
            var file_name = button.data('file_name')
            var invoice_number = button.data('invoice_number')
            var modal = $(this)

            modal.find('.modal-body #id_file').val(id_file);
            modal.find('.modal-body #file_name').val(file_name);
            modal.find('.modal-body #invoice_number').val(invoice_number);
        })

    </script>
    <script>
        $(".custom-file-input").on("change", function () {
            var fileName = $(this).val().split("\\").pop();
            $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\invoice-management-system\resources\views/invoices/details_invoice.blade.php ENDPATH**/ ?>