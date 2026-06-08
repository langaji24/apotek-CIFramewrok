<div style="font-family: Arial, sans-serif; font-size:12px; padding:10px;">
    <h3 style="text-align:center;">APOTEK</h3>
    <p style="text-align:center;">Tanda Terima / Struk Pembelian</p>
    <hr />

    <p>No: <?= $trans['id']; ?> <br />
        Tanggal: <?= date('d-m-Y H:i', $trans['created_at']); ?></p>

    <table width="100%" style="border-collapse: collapse;">
        <?php foreach ($items as $it): ?>
            <tr>
                <td><?= htmlspecialchars($it['obat_nama']); ?></td>
                <td style="text-align:right;"><?= $it['qty']; ?> x <?= number_format($it['harga'], 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td></td>
                <td style="text-align:right;">Subtotal: <?= number_format($it['subtotal'], 0, ',', '.'); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <hr />
    <p style="text-align:right;"><strong>Total: Rp <?= number_format($trans['total'], 0, ',', '.'); ?></strong></p>

    <p>Terima kasih atas pembelian Anda.</p>
</div>