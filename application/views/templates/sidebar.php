<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= base_url('admin') ?>">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-solid fa-briefcase-medical"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Apotek </div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Quick Links -->
    <li class="nav-item<?php if (isset($title) && $title == 'Dashboard') echo ' active'; ?>">
        <a class="nav-link" href="<?= base_url('admin') ?>">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <li class="nav-item<?php if (isset($title) && $title == 'My Profile') echo ' active'; ?>">
        <a class="nav-link" href="<?= base_url('user') ?>">
            <i class="fas fa-fw fa-user"></i>
            <span>My Profile</span>
        </a>
    </li>

    <li class="nav-item<?php if (isset($title) && $title == 'Edit User') echo ' active'; ?>">
        <a class="nav-link" href="<?= base_url('user/edit') ?>">
            <i class="fas fa-fw fa-user-edit"></i>
            <span>Edit User</span>
        </a>
    </li>

    <!-- Static menu (user_access_menu removed) -->

    <!-- Logout -->
    <li class="nav-item<?php if (isset($title) && $title == 'Data Obat') echo ' active'; ?>">
        <a class="nav-link" href="<?= base_url('obat') ?>">
            <i class="fas fa-fw fa-pills"></i>
            <span>Obat</span>
        </a>
    </li>

    <li class="nav-item<?php if (isset($title) && $title == 'Transaksi') echo ' active'; ?>">
        <a class="nav-link" href="<?= base_url('transaksi') ?>">
            <i class="fas fa-fw fa-shopping-cart"></i>
            <span>Transaksi</span>
        </a>
    </li>

    <li class="nav-item<?php if (isset($title) && $title == 'Daftar User & Admin') echo ' active'; ?>">
        <a class="nav-link" href="<?= base_url('admin/daftar_user') ?>">
            <i class="fas fa-fw fa-users"></i>
            <span>Daftar User</span>
        </a>
    </li>

    <!-- Logout -->
    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('auth/logout') ?>">
            <i class="fas fa-fw fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
<!-- End of Sidebar -->