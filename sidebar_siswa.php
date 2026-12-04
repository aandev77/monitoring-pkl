
    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      
      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
           <li class="nav-item">
            <a href="../siswa_dashboard" class="nav-link <?php if($halaman=="siswa_dashboard"){echo 'active';}?>">
              <i class="nav-icon fas fa-home"></i>
              <p>Dashboard</p>
            </a>
          </li>
         
          <li class="nav-item">
            <a href="../siswa_presensiabsen" class="nav-link <?php if($halaman=="siswa_presensiabsen"){echo 'active';}?>">
              <i class="nav-icon fas fa-file"></i>
              <p>Presensi (Absen)</p>
            </a>
          </li>
           <li class="nav-item">
            <a href="../siswa_kegiatan" class="nav-link <?php if($halaman=="siswa_kegiatan"){echo 'active';}?>">
              <i class="nav-icon fas fa-calendar-alt"></i>
              <p>Kegiatan Siswa</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../siswa_kunjunganguru" class="nav-link <?php if($halaman=="siswa_kunjunganguru"){echo 'active';}?>">
              <i class="nav-icon fas fa-hiking"></i>
              <p>Kunjungan Guru</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../siswa_aduandudi" class="nav-link <?php if($halaman=="siswa_aduandudi"){echo 'active';}?>">
              <i class="nav-icon fas fa-bullhorn"></i>
              <p>Aduan DUDI</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../siswa_gantipw" class="nav-link <?php if($halaman=="siswa_gantipw"){echo 'active';}?>">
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