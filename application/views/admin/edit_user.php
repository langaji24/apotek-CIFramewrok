<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="row mb-4">
        <div class="col-md-6">
            <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
        </div>
        <div class="col-md-6 text-end">
            <a href="<?= base_url('admin/daftar_user'); ?>" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Validation Errors -->
    <?php if (validation_errors()): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo validation_errors('<div class="mb-2">', '</div>'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Form Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit User/Admin</h6>
        </div>
        <div class="card-body">
            <form method="post" action="<?= base_url('admin/edit_user/' . $edit_user['id']); ?>" class="form-horizontal" enctype="multipart/form-data">

                <div class="mb-3">
                    <label for="image" class="form-label">Foto Profil</label>
                    <div class="mb-3">
                        <img src="<?= base_url('assets/img/profile/') . $edit_user['image']; ?>"
                            alt="Foto <?= $edit_user['name']; ?>"
                            class="img-thumbnail" width="110"
                            onerror="this.src='<?= base_url('assets/img/profile/default.jpg'); ?>'">
                    </div>
                    <input type="file" class="form-control" id="image" name="image" accept="image/*">
                    <small class="text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
                </div>

                <div class="mb-3">
                    <label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="name" name="name"
                        value="<?= set_value('name', $edit_user['name']); ?>"
                        placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" id="email" name="email"
                        value="<?= set_value('email', $edit_user['email']); ?>"
                        placeholder="Masukkan email" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password"
                        placeholder="Kosongkan jika tidak ingin mengubah password">
                    <small class="text-muted">Hanya isi jika ingin mengganti password</small>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="role_id" class="form-label">Role <span class="text-danger">*</span></label>
                            <select class="form-select" id="role_id" name="role_id" required>
                                <option value="">-- Pilih Role --</option>
                                <option value="1" <?= set_select('role_id', '1', $edit_user['role_id'] == 1); ?>>Admin</option>
                                <option value="2" <?= set_select('role_id', '2', $edit_user['role_id'] == 2); ?>>User</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="is_active" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select" id="is_active" name="is_active" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="1" <?= set_select('is_active', '1', $edit_user['is_active'] == 1); ?>>Aktif</option>
                                <option value="0" <?= set_select('is_active', '0', $edit_user['is_active'] == 0); ?>>Nonaktif</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="<?= base_url('admin/daftar_user'); ?>" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>

            </form>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->