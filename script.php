<script src="../asset_web/plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="../asset_web/plugins/jquery-ui/jquery-ui.min.js"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="../asset_web/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- ChartJS -->
<script src="../asset_web/plugins/chart.js/Chart.min.js"></script>
<!-- Sparkline -->
<script src="../asset_web/plugins/sparklines/sparkline.js"></script>
<!-- JQVMap -->
<script src="../asset_web/plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="../asset_web/plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
<!-- jQuery Knob Chart -->
<script src="../asset_web/plugins/jquery-knob/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="../asset_web/plugins/moment/moment.min.js"></script>
<script src="../asset_web/plugins/daterangepicker/daterangepicker.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="../asset_web/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Summernote -->
<script src="../asset_web/plugins/summernote/summernote-bs4.min.js"></script>
<!-- overlayScrollbars -->
<script src="../asset_web/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="../asset_web/dist/js/adminlte.js"></script>
<!-- AdminLTE for demo purposes -->
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="../asset_web/dist/js/pages/dashboard.js"></script>

<script src="../asset_web/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="../asset_web/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="../asset_web/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="../asset_web/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="../asset_web/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="../asset_web/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="../asset_web/plugins/jszip/jszip.min.js"></script>
<script src="../asset_web/plugins/pdfmake/pdfmake.min.js"></script>
<script src="../asset_web/plugins/pdfmake/vfs_fonts.js"></script>
<script src="../asset_web/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="../asset_web/plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="../asset_web/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<!-- SweetAlert2 -->
<script src="../asset_web/plugins/sweetalert2/sweetalert2.min.js"></script>
<!-- Toastr -->
<script src="../asset_web/plugins/toastr/toastr.min.js"></script>
<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": []
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>




