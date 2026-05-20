<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>

<h3 class="fw-bold mb-4">Edit User</h3>

<div class="card custom-card">
    <div class="card-body">
        <form action="<?= base_url('/users/update/' . $user['id']) ?>" method="POST">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">Nama User</label>
                <input 
                    type="text" 
                    name="name" 
                    class="form-control <?= session('errors.name') ? 'is-invalid' : '' ?>"
                    value="<?= old('name', $user['name']) ?>"
                    placeholder="Masukkan nama user"
                >
                <div class="invalid-feedback">
                    <?= session('errors.name') ?>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input 
                    type="email" 
                    name="email" 
                    class="form-control <?= session('errors.email') ? 'is-invalid' : '' ?>"
                    value="<?= old('email', $user['email']) ?>"
                    placeholder="Masukkan email"
                >
                <div class="invalid-feedback">
                    <?= session('errors.email') ?>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Password Baru</label>
                <input 
                    type="password" 
                    name="password" 
                    class="form-control <?= session('errors.password') ? 'is-invalid' : '' ?>"
                    placeholder="Kosongkan jika tidak ingin mengubah password"
                >
                <div class="invalid-feedback">
                    <?= session('errors.password') ?>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Role</label>
                <select 
                    name="role_id" 
                    class="form-select <?= session('errors.role_id') ? 'is-invalid' : '' ?>"
                >
                    <option value="">-- Pilih Role --</option>
                    <?php foreach ($roles as $role) : ?>
                        <option 
                            value="<?= $role['id'] ?>"
                            <?= old('role_id', $user['role_id']) == $role['id'] ? 'selected' : '' ?>
                        >
                            <?= esc($role['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="invalid-feedback">
                    <?= session('errors.role_id') ?>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="<?= base_url('/users') ?>" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

<?= $this->endSection() ?>