<?php
  $seg2 = strtolower((string) $this->uri->segment(2));
  $seg3 = strtolower((string) $this->uri->segment(3));
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, viewport-fit=cover">
  <meta name="description" content="Sistema de Préstamos y Cobranzas Drop2Drop">

  <title>Sistema de Préstamos — Drop2Drop</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

  <link href="<?php echo base_url('assets/vendor/fontawesome-free/css/all.min.css'); ?>" rel="stylesheet" type="text/css">
  <link href="<?php echo base_url('assets/css/sb-admin-2.min.css'); ?>" rel="stylesheet">
  <link href="<?php echo base_url('assets/vendor/datatables/dataTables.bootstrap4.min.css'); ?>" rel="stylesheet">
  <link href="<?php echo base_url('assets/css/style.css'); ?>" rel="stylesheet">
</head>

<body id="page-top">

  <div class="d2d-sidebar-backdrop" id="d2dBackdrop" aria-hidden="true"></div>

  <!-- Page Wrapper -->
  <div id="wrapper">

    <!-- Sidebar -->
    <?php $this->load->view('admin/components/sidebar'); ?>
    <!-- End of Sidebar -->

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

      <!-- Main Content -->
      <div id="content">

        <!-- Topbar -->
        <?php $this->load->view('admin/components/navbar'); ?>
        <!-- End of Topbar -->

        <!-- Begin Page Content -->
        <main class="container-fluid">
          <?php $this->load->view($subview); ?>
        </main>
        <!-- /.container-fluid -->

      </div>
      <!-- End of Main Content -->

      <!-- Footer -->
      <footer class="sticky-footer">
        <div class="container my-auto">
          <div class="copyright text-center my-auto">
            <span>Sistema de Préstamos Drop2Drop &copy; <?php echo date('Y'); ?> — Developed by <b>AbelDM</b></span>
          </div>
        </div>
      </footer>
      <!-- End of Footer -->

    </div>
    <!-- End of Content Wrapper -->

  </div>
  <!-- End of Page Wrapper -->

  <!-- Mobile Sticky Bottom Navigation -->
  <nav class="mobile-bottom-nav" aria-label="Navegación móvil rápida">
    <a href="<?php echo site_url('admin/dashboard'); ?>" class="<?php echo ($seg2 === '' || $seg2 === 'dashboard') ? 'active' : ''; ?>">
      <i class="fas fa-home"></i>
      <span>Inicio</span>
    </a>
    <a href="<?php echo site_url('admin/routes'); ?>" class="<?php echo ($seg2 === 'routes') ? 'active' : ''; ?>">
      <i class="fas fa-motorcycle"></i>
      <span>Rutas</span>
    </a>
    <a href="<?php echo site_url('admin/payments/edit'); ?>" class="mobile-nav-cta <?php echo ($seg2 === 'payments' && $seg3 === 'edit') ? 'active' : ''; ?>">
      <span class="cta-circle"><i class="fas fa-hand-holding-usd"></i></span>
      <span>Cobrar</span>
    </a>
    <a href="<?php echo site_url('admin/customers'); ?>" class="<?php echo ($seg2 === 'customers') ? 'active' : ''; ?>">
      <i class="fas fa-users"></i>
      <span>Clientes</span>
    </a>
    <button type="button" id="d2dMobileMoreBtn" aria-label="Abrir menú completo">
      <i class="fas fa-bars"></i>
      <span>Menú</span>
    </button>
  </nav>

  <!-- Scroll to Top Button-->
  <a class="scroll-to-top rounded" href="#page-top" aria-label="Volver arriba">
    <i class="fas fa-angle-up"></i>
  </a>

  <!-- Bootstrap core JavaScript-->
  <script src="<?php echo base_url('assets/vendor/jquery/jquery.min.js'); ?>"></script>
  <script src="<?php echo base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>

  <!-- Core plugin JavaScript-->
  <script src="<?php echo base_url('assets/vendor/jquery-easing/jquery.easing.min.js'); ?>"></script>

  <!-- Custom scripts for all pages-->
  <script src="<?php echo base_url('assets/js/sb-admin-2.min.js'); ?>"></script>

  <script src="<?php echo base_url('assets/vendor/datatables/jquery.dataTables.min.js'); ?>"></script>
  <script src="<?php echo base_url('assets/vendor/datatables/dataTables.bootstrap4.min.js'); ?>"></script>

  <script>
    $(document).ready(function() {
      if ($('#dataTable').length) {
        $('#dataTable').DataTable({
          "order": [],
          "pageLength": 10,
          "language": {
            "search": "Buscar:",
            "lengthMenu": "Mostrar _MENU_",
            "info": "Mostrando _START_ a _END_ de _TOTAL_",
            "infoEmpty": "Sin registros disponibles",
            "infoFiltered": "(filtrado de _MAX_ registros)",
            "zeroRecords": "No se encontraron coincidencias",
            "paginate": {
              "first": "Primero",
              "last": "Último",
              "next": "Sig.",
              "previous": "Ant."
            }
          }
        });
      }

      // Off-canvas mobile drawer
      var $sidebar = $('#accordionSidebar');
      var $backdrop = $('#d2dBackdrop');

      function openMobileDrawer() {
        $sidebar.addClass('mobile-open');
        $backdrop.addClass('show');
        $('body').css('overflow', 'hidden');
      }

      function closeMobileDrawer() {
        $sidebar.removeClass('mobile-open');
        $backdrop.removeClass('show');
        $('body').css('overflow', '');
      }

      $('#d2dMenuToggle, #d2dMobileMoreBtn').on('click', function() {
        if ($(window).width() < 992) {
          if ($sidebar.hasClass('mobile-open')) {
            closeMobileDrawer();
          } else {
            openMobileDrawer();
          }
        } else {
          $sidebar.toggleClass('toggled');
        }
      });

      $('#d2dDrawerClose, #d2dBackdrop').on('click', closeMobileDrawer);

      $(document).on('keydown', function(e) {
        if (e.key === 'Escape' && $sidebar.hasClass('mobile-open')) {
          closeMobileDrawer();
        }
      });

      $(window).on('resize', function() {
        if ($(window).width() >= 992) {
          closeMobileDrawer();
        }
      });
    });
  </script>

  <script type="text/javascript">
    base_url = '<?= base_url(); ?>'
  </script>
  <script src="<?php echo base_url('assets/js/script.js'); ?>"></script>

</body>

</html>