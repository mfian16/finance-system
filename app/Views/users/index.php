<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Data User</h3>

    <a href="<?= base_url('/users/create') ?>" class="btn btn-primary">
        Tambah User
    </a>
</div>

<form action="<?= base_url('/users') ?>" method="GET" class="mb-4">
    <div class="d-flex gap-2">
        <input 
            type="text" 
            name="search" 
            class="form-control search-input" 
            placeholder="Cari user..."
            value="<?= esc($search ?? '') ?>"
        >

        <button class="btn btn-primary" type="submit">Cari</button>

        <a href="<?= base_url('/users') ?>" class="btn btn-secondary">
            Reset
        </a>
    </div>
</form>

<div class="card custom-card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered align-middle custom-table mb-0">
                <thead>
                    <tr>
                        <th class="text-center" width="5%">No</th>
                        <th class="text-center">Nama</th>
                        <th class="text-center">Email</th>
                        <th class="text-center">Role</th>
                        <th class="text-center" width="16%">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($users)) : ?>
                        <?php $no = 1 + (10 * (($pager->getCurrentPage() ?? 1) - 1)); ?>

                        <?php foreach ($users as $user) : ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>

                                <td><?= esc($user['name']) ?></td>

                                <td><?= esc($user['email']) ?></td>

                                <td class="text-center">
                                    <?php if ($user['role_name'] === 'Admin') : ?>
                                        <span class="badge bg-primary">Admin</span>
                                    <?php else : ?>
                                        <span class="badge bg-success">Owner</span>
                                    <?php endif; ?>
                                </td>

                                <td class="text-center">
                                    <a 
                                        href="<?= base_url('/users/edit/' . $user['id']) ?>" 
                                        class="btn btn-warning btn-sm"
                                    >
                                        Edit
                                    </a>

                                    <a 
                                        href="<?= base_url('/users/delete/' . $user['id']) ?>" 
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus user ini?')"
                                    >
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                Data user belum tersedia.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            <?= $pager->links('default', 'bootstrap_pagination') ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>