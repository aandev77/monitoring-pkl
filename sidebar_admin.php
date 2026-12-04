
    <div class="sidebar">

      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
           <li class="nav-item">
            <a href="../admin_dashboard" class="nav-link <?php if($halaman=='admin_dashboard') { echo 'active';} ?>">
              <i class="nav-icon fas fa-home"></i>
              <p>Dashboard</p>
            </a>
          </li>
          <li class="nav-item <?php if($halaman=="admin_datasiswa"||$halaman=='admin_datadudi'||$halaman=='datagurupembingbing'){ echo 'menu-open';}?>">
            <a href="#" class="nav-link <?php if($halaman=="admin_datasiswa"||$halaman=='admin_datadudi'||$halaman=="datagurupembingbing"){ echo 'active';}?>">
              <i class="nav-icon fas fa-database"></i>
              <p>
               Master Data
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="../admin_datasiswa" class="nav-link <?php if($halaman=="admin_datasiswa"){ echo 'active';}?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Data Siswa</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../admin_datagurupembingbing" class="nav-link <?php if($halaman=="datagurupembingbing"){ echo 'active';}?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Data Guru Pembimbing</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../admin_datadudi" class="nav-link <?php if($halaman=="admin_datadudi"){ echo 'active';}?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Data DUDI</p>
                </a>
              </li>
            </ul>
          </li>

           <li class="nav-item <?php if($halaman=="admin_penempatansiswa"||$halaman=="admin_pembingbing"||$halaman=="admin_kunjunganguru"){echo 'menu-open';}?>">
            <a href="#" class="nav-link <?php if($halaman=="admin_penempatansiswa"||$halaman=="admin_pembingbing"||$halaman=="admin_kunjunganguru"){echo 'active';}?>">
              <i class="nav-icon fas fa-school"></i>
              <p>
               Pelaksanaan
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="../admin_penempatansiswa" class="nav-link <?php if($halaman=="admin_penempatansiswa"){ echo 'active';}?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Penempatan Siswa</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../admin_pembingbing" class="nav-link <?php if($halaman=="admin_pembingbing"){ echo 'active';}?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Pembimbing Lapangan</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../admin_kunjunganguru" class="nav-link <?php if($halaman=="admin_kunjunganguru"){echo 'active';}?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Kunjungan Guru</p>
                </a>
              </li>
            </ul>
          </li>

           <li class="nav-item <?php if($halaman=="admin_presensiabsen"||$halaman=="admin_kegiatan"||$halaman=="admin_aduandudi") {echo 'menu-open';}?>">
            <a href="#" class="nav-link <?php if($halaman=="admin_presensiabsen"||$halaman=="admin_kegiatan"||$halaman=="admin_aduandudi") {echo 'active';}?>">
              <i class="nav-icon fas fa-file"></i>
              <p>
               Laporan
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="../admin_presensiabsen" class="nav-link <?php if($halaman=="admin_presensiabsen"){echo 'active';}?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Presensi (Absen)</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../admin_kegiatan" class="nav-link <?php if($halaman=="admin_kegiatan"){echo 'active';}?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Kegiatan</p>
                </a>
              </li>
              
              <li class="nav-item">
                <a href="../admin_aduandudi" class="nav-link <?php if($halaman=="admin_aduandudi"){echo 'active';}?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Aduan DUDI</p>
                </a>
              </li>
            </ul>
          </li>
         
          <li class="nav-item">
            <a href="../admin_gantipw" class="nav-link <?php if($halaman=='admin_gantipw'){echo 'active';} ?>">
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