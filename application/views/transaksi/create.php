    <div class="container-fluid">

        <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>

        <?= $this->session->flashdata('message'); ?>

        <div class="col-lg-8">
            <form action="<?= base_url('transaksi/add_multiple_to_cart') ?>" method="post" id="multiForm">
                <div class="mb-3">
                    <button type="button" id="addRow" class="btn btn-sm btn-outline-primary">Tambah Baris Obat</button>
                </div>

                <div class="mb-3">
                    <label>Pelanggan</label>
                    <div>
                        <label class="me-3"><input type="radio" name="user_type" value="member" checked> Member</label>
                        <label><input type="radio" name="user_type" value="guest"> Guest</label>
                    </div>
                </div>

                <div class="form-group" id="member_select">
                    <label>Pilih Member</label>
                    <select name="member_id" class="form-control">
                        <option value="">-- Pilih --</option>
                        <?php foreach ($members as $m): ?>
                            <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['name']) ?> (<?= $m['email'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div id="guest_fields" style="display:none">
                    <div class="form-group">
                        <label>Nama Guest</label>
                        <input type="text" name="guest_name" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Telepon</label>
                        <input type="text" name="guest_phone" class="form-control">
                    </div>
                </div>

                <table class="table table-bordered" id="itemsTable">
                    <thead>
                        <tr>
                            <th>Obat</th>
                            <th>Jumlah</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <select name="obat_id[]" class="form-control obat-select">
                                    <option value="">-- Pilih Obat --</option>
                                    <?php foreach ($obats as $o): ?>
                                        <option value="<?= $o['id'] ?>" data-harga="<?= $o['harga'] ?>"><?= htmlspecialchars($o['nama']) ?> - Rp <?= number_format($o['harga'], 0, ',', '.') ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td><input type="number" name="qty[]" class="form-control" value="1" min="1"></td>
                            <td><button type="button" class="btn btn-sm btn-danger removeRow">Hapus</button></td>
                        </tr>
                    </tbody>
                </table>

                <a href="<?= base_url('transaksi') ?>" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Tambahkan ke Keranjang</button>
            </form>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const radios = document.getElementsByName('user_type');
            const memberSelect = document.getElementById('member_select');
            const guestFields = document.getElementById('guest_fields');

            function updateUserFields() {
                const val = Array.from(radios).find(r => r.checked).value;
                if (val === 'member') {
                    memberSelect.style.display = 'block';
                    guestFields.style.display = 'none';
                } else {
                    memberSelect.style.display = 'none';
                    guestFields.style.display = 'block';
                }
            }

            radios.forEach(r => r.addEventListener('change', updateUserFields));
            updateUserFields();
        });
    </script>

    <script>
        // dynamic rows for multiple items
        document.addEventListener('DOMContentLoaded', function() {
            const addRowBtn = document.getElementById('addRow');
            const table = document.getElementById('itemsTable').getElementsByTagName('tbody')[0];

            addRowBtn.addEventListener('click', function() {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>
                        <select name="obat_id[]" class="form-control obat-select">
                            <option value="">-- Pilih Obat --</option>
                            <?php foreach ($obats as $o): ?>
                                <option value="<?= $o['id'] ?>"><?= htmlspecialchars($o['nama']) ?> - Rp <?= number_format($o['harga'], 0, ',', '.') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td><input type="number" name="qty[]" class="form-control" value="1" min="1"></td>
                    <td><button type="button" class="btn btn-sm btn-danger removeRow">Hapus</button></td>
                `;
                table.appendChild(tr);
            });

            document.addEventListener('click', function(e) {
                if (e.target && e.target.classList.contains('removeRow')) {
                    const row = e.target.closest('tr');
                    if (row) row.remove();
                }
            });
        });
    </script>