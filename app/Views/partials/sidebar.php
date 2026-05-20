<?php
    $uri = service('uri');
    $segment = $uri->getSegment(1);
?>

<aside class="sidebar">
    <div class="sidebar-brand">
        Finance System
    </div>

    <hr class="sidebar-divider">

    <nav class="sidebar-menu">
        <a 
            href="<?= base_url('/dashboard') ?>" 
            class="<?= $segment === 'dashboard' ? 'active' : '' ?>"
        >
            Dashboard
        </a>

        <?php if (session()->get('role_name') === 'Admin') : ?>
            <a 
                href="<?= base_url('/categories') ?>" 
                class="<?= $segment === 'categories' ? 'active' : '' ?>"
            >
                Kategori
            </a>

            <a 
                href="<?= base_url('/transactions') ?>" 
                class="<?= $segment === 'transactions' ? 'active' : '' ?>"
            >
                Transaksi
            </a>

            <a 
                href="<?= base_url('/users') ?>" 
                class="<?= $segment === 'users' ? 'active' : '' ?>"
            >
                User
            </a>
        <?php endif; ?>

        <a 
            href="<?= base_url('/reports') ?>" 
            class="<?= $segment === 'reports' ? 'active' : '' ?>"
        >
            Laporan
        </a>

        <a href="<?= base_url('/logout') ?>" class="logout-link">
            Logout
        </a>
    </nav>
</aside>