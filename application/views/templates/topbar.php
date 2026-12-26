  <main class="main-content position-relative border-radius-lg">
    <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl no-print" id="navbarBlur">
      <div class="container-fluid py-1 px-3">
        <div class="d-flex align-items-center">
          <h6 class="font-weight-bolder text-white mb-0"><?= isset($title) ? $title : 'Dashboard'; ?></h6>
        </div>
        <div class="d-flex align-items-center">
          <div class="text-end me-3 d-none d-sm-block">
            <span class="text-white text-sm font-weight-bold d-block"><?= htmlspecialchars($this->session->userdata('name')); ?></span>
            <span class="text-white text-xs opacity-8"><?= htmlspecialchars($this->session->userdata('role_name')); ?></span>
          </div>
          <a href="<?= base_url('auth/logout'); ?>" class="btn btn-sm bg-gradient-danger mb-0" onclick="return confirm('Keluar dari sistem?')">Logout</a>
          <a href="javascript:;" class="nav-link text-white p-0 ms-3 d-xl-none" id="iconNavbarSidenav">
            <div class="sidenav-toggler-inner">
              <i class="sidenav-toggler-line bg-white"></i>
              <i class="sidenav-toggler-line bg-white"></i>
              <i class="sidenav-toggler-line bg-white"></i>
            </div>
          </a>
        </div>
      </div>
    </nav>
    <div class="container-fluid py-4">
