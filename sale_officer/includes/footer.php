<style>
  .custom-modal {
    border-radius: 16px;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    transition: all 0.3s ease-in-out;
  }

  .custom-modal .modal-title {
    font-size: 1.25rem;
    color: #333;
  }

  .custom-modal .modal-body input.form-control {
    font-weight: 500;
    font-family: 'Segoe UI', sans-serif;
  }

  .custom-modal .btn-outline-primary {
    border-color: #007bff;
    color: #007bff;
  }

  .custom-modal .btn-outline-primary:hover {
    background-color: #007bff;
    color: #fff;
  }

  .modal.fade .modal-dialog {
    transform: translateY(-20px);
    transition: transform 0.3s ease-out;
  }

  .modal.show .modal-dialog {
    transform: translateY(0);
  }
</style>

<!-- Credentials Modal -->
<!-- Modern Admin Credentials Modal -->
<div class="modal fade" id="credentialsModal" tabindex="-1" role="dialog" aria-labelledby="credentialsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content custom-modal shadow-lg">
      <div class="modal-header border-0">
        <h5 class="modal-title font-weight-bold" id="credentialsModalLabel">
          <i class="fas fa-user-shield mr-2 text-primary"></i>Admin Credentials
        </h5>
        <button type="button" class="close text-dark" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true" style="font-size: 1.4rem;">&times;</span>
        </button>
      </div>
      <div class="modal-body text-center">
        <p class="text-muted mb-3">Use these credentials to login in Careers Dashboard:</p>

        <div class="input-group mb-3 shadow-sm">
          <div class="input-group-prepend">
            <span class="input-group-text bg-light border-0"><i class="fas fa-user"></i></span>
          </div>
          <input type="text" readonly class="form-control bg-white border-0" value="admin" id="adminUsername">
          <div class="input-group-append">
            <button class="btn btn-outline-primary" onclick="copyToClipboard('adminUsername')">Copy</button>
          </div>
        </div>

        <div class="input-group mb-4 shadow-sm">
          <div class="input-group-prepend">
            <span class="input-group-text bg-light border-0"><i class="fas fa-lock"></i></span>
          </div>
          <input type="text" readonly class="form-control bg-white border-0" value="admin123" id="adminPassword">
          <div class="input-group-append">
            <button class="btn btn-outline-primary" onclick="copyToClipboard('adminPassword')">Copy</button>
          </div>
        </div>

        <small class="text-muted">Keep this information confidential.</small>
      </div>
      <div class="modal-footer border-0 justify-content-center">
        <button type="button" class="btn btn-secondary px-4" data-dismiss="modal">Close</button>
        <a href="https://ankurropvatika.com/careers/index.php" class="btn btn-primary">Link</a>
      </div>
    </div>
  </div>
<



<footer class="main-footer">
    <strong>&copy;<?php echo date("Y"); ?> <a class="text-dark" href="<?= !empty(FOOTER_LABLE_LINKS) ? FOOTER_LABLE_LINKS : "https://andwemedia.com/" ?>"><?= !empty(FOOTER_LABLE) ? FOOTER_LABLE : "Andwemedia" ?></a>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
        <b>Version</b> 1.0.2    
    </div>
</footer>

<!-- Control Sidebar -->
<aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
</aside>
<!-- /.control-sidebar -->

</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="<?= BASE_URL ?>assets/plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="<?= BASE_URL ?>assets/plugins/jquery-ui/jquery-ui.min.js"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
    $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="<?= BASE_URL ?>assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- ChartJS -->
<!-- <script src="<?= BASE_URL ?>assets/plugins/chart.js/Chart.min.js"></script> -->
<!-- Sparkline -->
<!-- <script src="<?= BASE_URL ?>assets/plugins/sparklines/sparkline.js"></script> -->
<!-- JQVMap -->
<!-- <script src="<?= BASE_URL ?>assets/plugins/jqvmap/jquery.vmap.min.js"></script> -->
<!-- <script src="<?= BASE_URL ?>assets/plugins/jqvmap/maps/jquery.vmap.usa.js"></script> -->
<!-- jQuery Knob Chart -->
<!-- <script src="<?= BASE_URL ?>assets/plugins/jquery-knob/jquery.knob.min.js"></script> -->



<!-- daterangepicker -->
<script src="<?= BASE_URL ?>assets/plugins/moment/moment.min.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/daterangepicker/daterangepicker.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="<?= BASE_URL ?>assets/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Summernote -->
<script src="<?= BASE_URL ?>assets/plugins/summernote/summernote-bs4.min.js"></script>
<!-- overlayScrollbars -->
<script src="<?= BASE_URL ?>assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="<?= BASE_URL ?>assets/dist/js/adminlte.js"></script>
<!-- AdminLTE for demo purposes -->
<!-- <script src="<?= BASE_URL ?>assets/dist/js/demo.js"></script> -->
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="<?= BASE_URL ?>assets/dist/js/pages/dashboard.js"></script>

<!-- jquery-validation -->
<script src="<?= BASE_URL ?>assets/plugins/jquery-validation/jquery.validate.min.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/jquery-validation/additional-methods.min.js"></script>

<!-- <script src="<?= BASE_URL ?>/admin/includes/js/validation.js"></script> -->

<!-- dropzonejs -->
<!-- <script src="<?= BASE_URL ?>assets/plugins/dropzone/min/dropzone.min.js"></script> -->
<script src="<?= BASE_URL ?>assets/plugins/File_Pond_uploader/filepond-plugin-file-encode.min.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/File_Pond_uploader/filepond-plugin-file-validate-size.min.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/File_Pond_uploader/filepond-plugin-image-exif-orientation.min.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/File_Pond_uploader/filepond-plugin-image-preview.min.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/File_Pond_uploader/filepond-plugin-file-validate-type.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/File_Pond_uploader/filepond.min.js"></script>

<!-- DataTables & Plugins -->
<script src="<?= BASE_URL ?>assets/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/jszip/jszip.min.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/pdfmake/pdfmake.min.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/pdfmake/vfs_fonts.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>

<!-- Select2 -->
<script src="<?= BASE_URL ?>assets/plugins/select2/js/select2.full.min.js"></script>
<!-- Bootstrap Switch -->
<script src="<?= BASE_URL ?>assets/plugins/bootstrap-switch/js/bootstrap-switch.min.js"></script>

<script src="<?= BASE_URL ?>assets/plugins/sweetalert2/sweetalert2.min.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/toastr/toastr.min.js"></script>

<script src="<?= BASE_URL ?>assets/plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>

<!-- Page specific script -->
<script>
    $(function() {
        //Initialize Select2 Elements
        $('.select2').select2();
        // Custom sorting for Order ID
        $.fn.dataTable.ext.order['order-id'] = function(settings, col) {
            return this.api().column(col, {
                order: 'index'
            }).nodes().map(function(td, i) {
                return parseInt($(td).text().replace('ARV', ''), 10);
            });
        };

        $("#example1").DataTable({
            "responsive": false,
            "lengthChange": false,
            "autoWidth": false,
            "ordering": true,
            "order": [
                [0, "desc"]
            ],
            "pageLength": 100, // Set default page length to 100
        }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');


        $('#example2').DataTable({
            "paging": false,
            "lengthChange": false,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": false,
            "order": [
                [0, "desc"]
            ],
            "pageLength": 100, // Set default page length to 100
        });
      $('#example3').DataTable({
            "paging": false,
            "lengthChange": false,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": false,
            "order": [
                [0, "desc"]
            ],
            "pageLength": 100, // Set default page length to 100
        });



    });

    $(function() {
        bsCustomFileInput.init();
    });




    // $('#jobTable').DataTable({
    //     "paging": false,
    //     "lengthChange": false,
    //     "searching": true,
    //     "ordering": true,
    //     "info": true,
    //     "autoWidth": false,
    //     "responsive": false
    // });


    $('#jobTable').DataTable({
        "paging": false,
        "lengthChange": false,
        "searching": true,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": false,
        "order": [
            [1, "desc"]
        ]
    });
</script>
<script>
  function copyToClipboard(inputId) {
    const input = document.getElementById(inputId);
    input.select();
    input.setSelectionRange(0, 99999); // For mobile
    document.execCommand("copy");

    // Optional: show tooltip or alert
    alert("Copied: " + input.value);
  }
</script>



<?php
if (isset($current_page) && $current_page == 'Admin Dashboard') : ?>

    <script src="<?= BASE_URL ?>assets/plugins/jquery-mousewheel/jquery.mousewheel.js"></script>

    <script src="<?= BASE_URL ?>assets/plugins/raphael/raphael.min.js"></script>

    <script src="<?= BASE_URL ?>assets/plugins/jquery-mapael/jquery.mapael.min.js"></script>
    <script src="<?= BASE_URL ?>assets/plugins/jquery-mapael/maps/usa_states.min.js"></script>

    <script src="<?= BASE_URL ?>assets/plugins/chart.js/Chart.min.js"></script>

    <script src="<?= BASE_URL ?>assets/dist/js/pages/dashboard2.js"></script>
    <script src="<?= BASE_URL ?>assets/dist/js/pages/dashboard2.js"></script>


<?php endif; ?>

 

</body>

</html>