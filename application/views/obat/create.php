    <!-- Begin Page Content -->
    <div class="container-fluid">

        <!-- Page Heading -->
        <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>

        <div class="col-lg-6">
            <?= form_error('nama', '<div class="alert alert-danger" role="alert">', '</div>'); ?>

            <form action="<?= base_url('obat/create') ?>" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Nama Obat</label>
                    <input type="text" name="nama" class="form-control" value="<?= set_value('nama'); ?>">
                </div>
                <div class="form-group">
                    <label>Foto Obat</label>
                    <input type="file" name="gambar" class="form-control-file">
                </div>
                <div class="form-group">
                    <label>Harga</label>
                    <input type="number" name="harga" class="form-control" value="<?= set_value('harga'); ?>">
                </div>
                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" class="form-control" value="<?= set_value('stok'); ?>">
                </div>
                <div class="form-group">
                    <label>Satuan</label>
                    <input type="text" name="satuan" class="form-control" value="<?= set_value('satuan'); ?>">
                </div>
                <div class="form-group">
                    <label>Keterangan</label>
                    <textarea name="keterangan" class="form-control"><?= set_value('keterangan'); ?></textarea>
                </div>
                <a href="<?= base_url('obat') ?>" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>
        </div>

    </div>
    <!-- /.container-fluid -->

    </div>