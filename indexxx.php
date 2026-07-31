<?php
include ('app/config.php');
include('layout/panel.admin.php');



if (isset($_SESSION['sesion_nombres'])) {
?>
<script>
  Swal.fire({
    icon : 'success',
    title: 'Bienvenido',
    text: '<?php echo $_SESSION['sesion_nombres']; ?>',
    showConfirmButton: false,
    timer: 3000
  });
</script>
<?php
}
?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-12">
            <h1 class="m-0">BIENVENIDO A LA TIENDA  ESENCIA DIVINA</h1>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        ENTRADA PRINCIPAL
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
    <div class="p-3">
      <h5>Title</h5>
      <p>Sidebar content</p>
    </div>
  </aside>
  <!-- /.control-sidebar -->
<?php
include('layout/footer.php');
?>



