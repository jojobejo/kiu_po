<?php foreach ($status as $po) : ?>
    <?php if ($this->session->userdata('lv') == '2' && $po->status == 'PO REVISI') : ?>
        <div class="modal fade" id="modalEditTanggalPO<?= (int) $po->id_po ?>" tabindex="-1" role="dialog" aria-labelledby="judulEditTanggalPO<?= (int) $po->id_po ?>" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <?= form_open('edit_tanggal_transaksi_po') ?>
                        <div class="modal-header">
                            <h5 class="modal-title" id="judulEditTanggalPO<?= (int) $po->id_po ?>">Edit Tanggal Transaksi</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="kdpo" value="<?= html_escape($po->kd_po) ?>">
                            <div class="form-group">
                                <label for="tanggalTransaksiPO<?= (int) $po->id_po ?>">Tanggal Transaksi</label>
                                <input type="date" class="form-control" id="tanggalTransaksiPO<?= (int) $po->id_po ?>" name="tgl_transaksi" value="<?= html_escape($po->tgl_transaksi) ?>" min="0001-01-01" max="9999-12-31" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-warning"><i class="fas fa-save" aria-hidden="true"></i> Simpan</button>
                        </div>
                    <?= form_close() ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
<?php endforeach; ?>
