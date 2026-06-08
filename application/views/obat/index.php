    <!-- Begin Page Content -->
    <div class="container-fluid">

        <!-- Page Heading -->
        <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>

        <?= $this->session->flashdata('message'); ?>

        <a href="<?= base_url('obat/create') ?>" class="btn btn-primary mb-3">Tambah Obat</a>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Foto</th>
                        <th scope="col">Nama</th>
                        <th scope="col">Harga</th>
                        <th scope="col">Stok</th>
                        <th scope="col">Satuan</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; ?>
                    <?php if (!empty($obats)) : ?>
                        <?php foreach ($obats as $o) : ?>
                            <tr>
                                <td><?= $i++; ?></td>
                                <td>
                                    <?php if (!empty($o['gambar'])) : ?>
                                        <img src="<?= base_url('assets/img/obat/' . $o['gambar']) ?>" alt="foto" style="max-width:80px; height:auto;" />
                                    <?php else : ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($o['nama']); ?></td>
                                <td><?= htmlspecialchars($o['harga']); ?></td>
                                <td><?= htmlspecialchars($o['stok']); ?></td>
                                <td><?= htmlspecialchars($o['satuan']); ?></td>
                                <td>
                                    <a href="<?= base_url('obat/edit/' . $o['id']) ?>" class="badge badge-success">Edit</a>
                                    <a href="<?= base_url('obat/delete/' . $o['id']) ?>" class="badge badge-danger" onclick="return confirm('Hapus data?')">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="7">Belum ada data obat.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
    <!-- /.container-fluid -->

    </div>