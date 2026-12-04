
    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      
      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
           <li class="nav-item">
            <a href="../guru_dashboard" class="nav-link <?php if($halaman=='guru_dashboard'){echo 'active';} ?>">
              <i class="nav-icon fas fa-home"></i>
              <p>Dasboard</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../guru_penempatansiswa" class="nav-link <?php if($halaman=='guru_penempatansiswa'){echo 'active';} ?>">
              <i class="nav-icon fas fa-school"></i>
              <p>Penempatan Siswa</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../guru_presensiabsen" class="nav-link <?php if($halaman=='guru_presensiabsen'){echo 'active';} ?>">
              <i class="nav-icon fas fa-file"></i>
              <p>Presensi (Absen)</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../guru_kegiatansiswa" class="nav-link <?php if($halaman=='guru_kegiatansiswa'){echo 'active';} ?>">
              <i class="nav-icon fas fa-calendar-alt"></i>
              <p>Kegiatan Siswa</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../guru_kunjungan" class="nav-link <?php if($halaman=='guru_kunjungan'){echo 'active';} ?>">
              <i class="nav-icon fas fa-hiking"></i>
              <p>Kunjungan Guru</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../guru_aduandudi" class="nav-link <?php if($halaman=='guru_aduandudi'){echo 'active';} ?>">
              <i class="nav-icon fas fa-bullhorn"></i>
              <p>Aduan DUDI</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../guru_gantipw" class="nav-link <?php if($halaman=='guru_gantipw'){echo 'active';} ?>">
              <i class="nav-icon fas fa-lock"></i>
              <p>Ganti Password</p>
            </a>
          </li>
           <li class="nav-item">
            <a href="../auth/logout.php" class="nav-link">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p>Keluar</p>
            </a>
          </li>
         
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->