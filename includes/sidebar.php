<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="../index.php" class="brand-link">
        <span class="brand-text font-weight-light">TPQ Masjid</span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="../assets/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block"><?php echo $_SESSION['username']; ?></a>
                <small><?php echo $_SESSION['role']; ?></small>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
                    <a href="dashboard_admin.php" class="nav-link">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <?php if (is_admin() || is_guru()): ?>
                    <li class="nav-item">
                        <a href="data_murid.php" class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Data Murid</p>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (is_admin()): ?>
                    <li class="nav-item">
                        <a href="data_guru.php" class="nav-link">
                            <i class="nav-icon fas fa-chalkboard-teacher"></i>
                            <p>Data Guru</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="data_masjid.php" class="nav-link">
                            <i class="nav-icon fas fa-mosque"></i>
                            <p>Data Masjid</p>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (is_admin() || is_guru()): ?>
                    <li class="nav-item">
                        <a href="setoran_hafalan.php" class="nav-link">
                            <i class="nav-icon fas fa-book-quran"></i>
                            <p>Setoran Hafalan</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="progres_bacaan.php" class="nav-link">
                            <i class="nav-icon fas fa-book-reader"></i>
                            <p>Progres Bacaan</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="logbook.php" class="nav-link">
                            <i class="nav-icon fas fa-clipboard-list"></i>
                            <p>Logbook</p>
                        </a>
                    </li>
                <?php endif; ?>

                <li class="nav-item">
                    <a href="leaderboard.php" class="nav-link">
                        <i class="nav-icon fas fa-trophy"></i>
                        <p>Leaderboard</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="jadwal_mingguan.php" class="nav-link">
                        <i class="nav-icon fas fa-calendar-alt"></i>
                        <p>Jadwal Mingguan</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="media_pembelajaran.php" class="nav-link">
                        <i class="nav-icon fas fa-video"></i>
                        <p>Media Pembelajaran</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="kontak.php" class="nav-link">
                        <i class="nav-icon fas fa-address-book"></i>
                        <p>Kontak</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
