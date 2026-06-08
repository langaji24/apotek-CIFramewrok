    <div class="container-fluid">

        <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>

        <?= $this->session->flashdata('message'); ?>

        <a href="<?= base_url('transaksi/create') ?>" class="btn btn-primary mb-3">Buat Transaksi</a>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Waktu</th>
                        <th>Jumlah Item</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($transaksis)): $i = 1;
                        foreach ($transaksis as $t): ?>
                            <tr>
                                <td><?= $i++; ?></td>
                                <td><?= date('d-m-Y H:i', $t['created_at']); ?></td>
                                <td><?= htmlspecialchars($t['qty_total'] ?? 0); ?></td>
                                <td>
                                    <?= $t['user_id'] ? '<strong>Member:</strong> ' . htmlspecialchars($t['member_name']) : '<strong>Guest</strong>'; ?>
                                </td>
                                <td>Rp <?= number_format($t['total'], 0, ',', '.'); ?></td>
                                <td>
                                    <a href="<?= base_url('transaksi/export_pdf/' . $t['id']) ?>" class="btn btn-sm btn-secondary" target="_blank">Struk (PDF)</a>
                                </td>
                            </tr>
                        <?php endforeach;
                    else: ?>
                        <tr>
                            <td colspan="6">Belum ada transaksi.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>