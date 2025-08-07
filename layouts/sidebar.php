<nav class="sidebar bg-dark" id="sidebar">
    <div class="d-flex flex-column p-2 text-white" style="width: 200px; height: 100vh;">
        <!-- Sidebar Menu -->
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link text-white active" href="../page/dashboard.php">
                    Home
                </a>
            </li>
            <li class="nav-item">
                <?php if ($user['role'] === 'user'): ?>
                    <a class="nav-link text-white" href="../page/datapengguna.php">
                        Profile Kontraktor
                    </a>
                <?php endif; ?>
            </li>
            <li class="nav-item">
                <?php if ($user['role'] === 'user'): ?>
                    <a class="nav-link text-white" href="../page/kuisoner.php">
                        Kuesioner
                    </a>
                <?php endif; ?>
            </li>
            <li class="nav-item">
                <?php if ($user['role'] === 'user'): ?>
                    <a class="nav-link text-white" href="../page/sertifikat.php">
                        Sertifikat
                    </a>
                <?php endif; ?>
            </li>
            <li class="nav-item">
                <?php if ($user['role'] === 'admin'): ?>
                    <a class="nav-link text-white" href="../page/manage_users.php">
                        Daftar Pengguna
                    </a>
                <?php endif; ?>
            </li>
            <li class="nav-item">
                <?php if ($user['role'] === 'admin'): ?>
                    <a class="nav-link text-white" href="../page/respon_kuisoner.php">
                        Respon Kuesioner
                    </a>
                <?php endif; ?>
            </li>
        </ul>
    </div>
</nav>
