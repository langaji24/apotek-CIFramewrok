<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="row mb-4">
        <div class="col-md-6">
            <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
        </div>
        <div class="col-md-6 text-end">
            <a href="<?= base_url('admin/tambah_user'); ?>" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Admin
            </a>
        </div>
    </div>

    <!-- Flash message -->
    <?php if ($this->session->flashdata('message')): ?>
        <?= $this->session->flashdata('message'); ?>
    <?php endif; ?>

    <!-- DataTable -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar User & Admin</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Terdaftar Sejak</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($users)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    <p class="my-3">Belum ada user terdaftar</p>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1;
                            foreach ($users as $user_item): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="<?= base_url('assets/img/profile/') . $user_item['image']; ?>"
                                                alt="<?= $user_item['name']; ?>"
                                                class="rounded-circle me-2"
                                                width="32" height="32"
                                                onerror="this.src='<?= base_url('assets/img/profile/default.jpg'); ?>'">
                                            <span><?= $user_item['name']; ?></span>
                                        </div>
                                    </td>
                                    <td><?= $user_item['email']; ?></td>
                                    <td>
                                        <?php if ($user_item['role_id'] == 1): ?>
                                            <span class="badge bg-danger">Admin</span>
                                        <?php else: ?>
                                            <span class="badge bg-info">User</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($user_item['is_active'] == 1): ?>
                                            <span class="badge bg-success">Aktif</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Nonaktif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= date('d F Y', $user_item['date_created']); ?></td>
                                    <td>
                                        <a href="<?= base_url('admin/edit_user/' . $user_item['id']); ?>"
                                            class="btn btn-warning btn-sm"
                                            title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button class="btn btn-danger btn-sm"
                                            data-user-id="<?= $user_item['id']; ?>"
                                            data-user-name="<?= htmlspecialchars($user_item['name'], ENT_QUOTES); ?>"
                                            onclick="confirmDelete(this)"
                                            title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->

<script>
    function confirmDelete(button) {
        const id = button.dataset.userId;
        const name = button.dataset.userName;
        if (confirm('Apakah Anda yakin ingin menghapus user: ' + name + '?')) {
            window.location.href = '<?= base_url('admin/hapus_user/'); ?>' + id;
        }
    }
</script>