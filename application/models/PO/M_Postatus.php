<?php
defined('BASEPATH') or exit('No direct script access allowed');
/**
 *
 */
class M_PoStatus extends CI_Model
{
    function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->db->reconnect();
    }

    public function getAll()
    {
        $this->db->select('*');
        $this->db->from('tb_po a');
        $this->db->join('tb_suplier b', 'b.kd_suplier = a.kd_suplier');
        $this->db->order_by('a.id_po', 'DESC');
        return $this->db->get()->result();
    }
    public function ntformat()
    {
        return $this->db->get('tb_notetemplate')->result();
    }
    public function getpotoday()
    {
        return $this->db->query("SELECT *,
        a.status
        FROM tb_po a
        JOIN tb_suplier b ON b.kd_suplier = a.kd_suplier
        WHERE SUBSTR(a.tgl_transaksi,1,10)=DATE(NOW())
        ORDER BY a.id_po DESC
            ");
    }

    public function getOnProgress()
    {
        $this->db->select('*');
        $this->db->from('tb_po a');
        $this->db->join('tb_suplier b', 'b.kd_suplier = a.kd_suplier');
        $this->db->where('a.status', 'ON PROGRESS');
        $this->db->or_where('a.status', 'NOTE KEUANGAN');
        $this->db->or_where('a.status', 'NOTE DIREKTUR');
        $this->db->or_where('a.status', 'PO REVISI');
        $this->db->order_by('a.id_po', 'DESC');
        return $this->db->get()->result();
    }
    public function getDoneToday()
    {
        return $this->db->query("SELECT *,
        a.status
        FROM tb_po a
        JOIN tb_suplier b ON b.kd_suplier = a.kd_suplier
        WHERE SUBSTR(a.tgl_transaksi,1,10)=DATE(NOW()) AND a.status = 'DONE'
        ORDER BY a.id_po DESC
            ");
    }
    public function getOnProgressToday()
    {
        return $this->db->query("SELECT *,
        a.status
        FROM tb_po a
        JOIN tb_suplier b ON b.kd_suplier = a.kd_suplier
        WHERE SUBSTR(a.tgl_transaksi,1,10)=DATE(NOW()) AND a.status = 'ON PROGRESS' OR a.status = 'PO REVISI'
        ORDER BY a.id_po DESC
            ");
    }
    public function getRejectToday()
    {
        return $this->db->query("SELECT *,
        a.status
        FROM tb_po a
        JOIN tb_suplier b ON b.kd_suplier = a.kd_suplier
        WHERE SUBSTR(a.tgl_transaksi,1,10)=DATE(NOW()) AND a.status = 'REJECT'
        ORDER BY a.id_po DESC
            ");
    }
    public function getdone()
    {
        $this->db->select('*');
        $this->db->from('tb_po a');
        $this->db->join('tb_suplier b', 'b.kd_suplier = a.kd_suplier');
        $this->db->where('a.status', 'DONE');
        $this->db->order_by('a.id_po', 'DESC');
        return $this->db->get()->result();
    }

    public function getReject()
    {
        $this->db->select('*');
        $this->db->from('tb_po a');
        $this->db->join('tb_suplier b', 'b.kd_suplier = a.kd_suplier');
        $this->db->where('a.status', 'REJECT');
        $this->db->order_by('a.id_po', 'DESC');
        return $this->db->get()->result();
    }

    public function getDetail($kdpo)
    {
        $this->db->select('a.*, b.*');
        if ($this->db->field_exists('merk_barang', 'tb_barang')) {
            $this->db->select('c.merk_barang');
        }
        $this->db->from('tb_detail_po a');
        $this->db->join('tb_suplier b', 'b.kd_suplier = a.kd_suplier');
        if ($this->db->field_exists('merk_barang', 'tb_barang')) {
            $this->db->join('tb_barang c', 'c.kode_barang = a.kd_barang AND c.kd_suplier = a.kd_suplier', 'left');
        }
        $this->db->where('kd_po', $kdpo);
        if ($this->db->field_exists('no_urut', 'tb_detail_po')) {
            $this->db->order_by('CASE WHEN COALESCE(a.no_urut, 0) > 0 THEN 0 ELSE 1 END', 'ASC', false);
            $this->db->order_by('a.no_urut', 'ASC');
        }
        if ($this->db->field_exists('is_bonus', 'tb_detail_po')) {
            $this->db->order_by('COALESCE(a.is_bonus, 0)', 'ASC', false);
        }
        $this->db->order_by('a.id_det_po', 'ASC');
        return $this->db->get()->result();
    }

    public function getMerkBarangPo($kdpo)
    {
        if (!$this->db->field_exists('merk_barang', 'tb_barang')) {
            return array();
        }

        $this->db->select('c.merk_barang');
        $this->db->from('tb_detail_po a');
        $this->db->join('tb_barang c', 'c.kode_barang = a.kd_barang AND c.kd_suplier = a.kd_suplier', 'left');
        $this->db->where('a.kd_po', $kdpo);
        $this->db->where('c.merk_barang IS NOT NULL', null, false);
        $this->db->where("TRIM(c.merk_barang) <> ''", null, false);
        $this->db->group_by('c.merk_barang');
        $this->db->order_by('c.merk_barang', 'ASC');
        return $this->db->get()->result();
    }

    function sumTransaksiPenjualan($kdpo)
    {
        $this->db->select("SUM(hrg_total) as total_harga");
        $this->db->select("COUNT(id_det_po) as total_item");
        $this->db->from('tb_detail_po');
        $this->db->where('kd_po', $kdpo);
        return $this->db->get()->result();
    }

    function sumTransaksiPenjualanAll($kdpo)
    {
        $this->db->select("SUM(hrg_total) as total_harga");
        $this->db->from('tb_detail_po');
        $this->db->where('kd_po', $kdpo);
        return $this->db->get()->result();
    }
    function totalDiskon($kdpo)
    {
        $this->db->select("SUM(nominal) as total_diskon");
        $this->db->select("count(id_diskon) as total_item");
        $this->db->from('tb_diskon');
        $this->db->where('kd_po', $kdpo);
        return $this->db->get()->result();
    }
    function counhrgnyata($kdpo)
    {
        $this->db->select("SUM(hrg_nyata) as total_hrg");
        $this->db->from('tb_detail_po_nk');
        $this->db->where('kd_po_nk', $kdpo);
        return $this->db->get()->result();
    }
    function totalnote($kdpo)
    {
        $this->db->select("SUM(id_nt_barang) as total_note");
        $this->db->select("count(id_nt_barang) as total_nt_item");
        $this->db->from('tb_note_barang');
        $this->db->where('kd_po', $kdpo);
        return $this->db->get()->result();
    }

    function getdataStatus($kdpo)
    {
        $this->db->select('*');
        $this->db->from('tb_po a');
        $this->db->join('tb_suplier b', 'b.kd_suplier = a.kd_suplier');
        $this->db->where('kd_po', $kdpo);
        return $this->db->get()->result();
    }
    function getDataStatuss($kdpo)
    {
        $this->db->select('*');
        $this->db->from('tb_po a');
        $this->db->join('tb_suplier b', 'b.kd_suplier = a.kd_suplier');
        $this->db->join('tb_user c', 'c.kode_user = a.acc_with');
        $this->db->join('tb_notetemplate d', 'd.kd_nt_template = a.kd_printout_note');
        $this->db->where('kd_po', $kdpo);
        return $this->db->get()->result();
    }
    function getDataStatusPrint($kdpo)
    {
        $this->db->select('*');
        $this->db->from('tb_po a');
        $this->db->join('tb_suplier b', 'b.kd_suplier = a.kd_suplier');
        $this->db->join('tb_user c', 'c.kode_user = a.acc_with', 'left');
        $this->db->join('tb_notetemplate d', 'd.kd_nt_template = a.kd_printout_note', 'left');
        $this->db->where('kd_po', $kdpo);
        return $this->db->get()->result();
    }
    function getDataStatussnk($kdpo)
    {
        return $this->db->query("SELECT a.* , b.nama_user AS nm_karyawan , c.nama_user AS nm_kadep , d.nama_user AS nm_direktur
        FROM tb_po_nk a 
        JOIN tb_user b ON b.kode_user = a.kd_user
        JOIN tb_user c ON c.kode_user = a.acc_with_kadep
        JOIN tb_user d ON d.kode_user = a.acc_with
        WHERE a.kd_po_nk = '$kdpo' 
        ");
    }
    function CountItem($kdpo)
    {
        return $this->db->query("SELECT 
        COUNT(a.id_det_po) AS total_item
        FROM tb_detail_po a
        WHERE kd_po = '$kdpo'
        ");
    }
    function CountItemnk($kdpo)
    {
        return $this->db->query("SELECT 
        COUNT(a.id_det_po_nk) AS total_item
        FROM tb_detail_po_nk a
        WHERE kd_po_nk = '$kdpo'
        ");
    }

    function konfirmPo($kdpo, $data)
    {
        $this->db->where('kd_po', $kdpo);
        return $this->db->update('tb_po', $data);
    }

    function tolakPo($kdpo, $data)
    {
        $this->db->where('kd_po', $kdpo);
        return $this->db->update('tb_po', $data);
    }
    function konfirmPonk($kdpo, $data)
    {
        $this->db->where('kd_po_nk', $kdpo);
        return $this->db->update('tb_po_nk', $data);
    }

    function tolakPonk($kdpo, $data)
    {
        $this->db->where('kd_po_nk', $kdpo);
        return $this->db->update('tb_po_nk', $data);
    }
    function pendingordernk($kdpo, $data)
    {
        $this->db->where('kd_po_nk', $kdpo);
        return $this->db->update('tb_po_nk', $data);
    }

    function addNote($data)
    {
        $this->db->insert('tb_note_direktur', $data);
    }
    function addnotesuplier($data)
    {
        $this->db->insert('tb_note_barang', $data);
    }
    function insertDiskon($data)
    {
        $this->db->insert('tb_diskon', $data);
        return $this->db->insert_id();
    }

    function insert_diskon_merk($data)
    {
        $this->db->insert('tbpo_diskon_merk', $data);
        return $this->db->insert_id();
    }

    function update_diskon_merk($id_diskon, $data)
    {
        if (!$this->db->table_exists('tbpo_diskon_merk')) {
            return false;
        }

        $this->db->where('id_diskon', $id_diskon);
        return $this->db->update('tbpo_diskon_merk', $data);
    }

    function get_items_po_by_merk($kdpo, $merkBarang)
    {
        if (!$this->db->field_exists('merk_barang', 'tb_barang')) {
            return array();
        }

        $this->db->select('a.*, c.merk_barang');
        $this->db->from('tb_detail_po a');
        $this->db->join('tb_barang c', 'c.kode_barang = a.kd_barang AND c.kd_suplier = a.kd_suplier', 'left');
        $this->db->where('a.kd_po', $kdpo);
        $this->db->where('c.merk_barang', $merkBarang);
        if ($this->db->field_exists('is_bonus', 'tb_detail_po')) {
            $this->db->where('COALESCE(a.is_bonus, 0) = 0', null, false);
        }
        $this->db->order_by('a.id_det_po', 'ASC');
        return $this->db->get()->result();
    }

    function update_diskon_item($id_detail, $data)
    {
        $filteredData = array();
        foreach ($data as $field => $value) {
            if ($this->db->field_exists($field, 'tb_detail_po')) {
                $filteredData[$field] = $value;
            }
        }

        if (empty($filteredData)) {
            return false;
        }

        $this->db->where('id_det_po', $id_detail);
        return $this->db->update('tb_detail_po', $filteredData);
    }
    function editDiskon($id_diskon, $data)
    {
        $this->db->where('id_diskon', $id_diskon);
        return $this->db->update('tb_diskon', $data);
    }
    function updateStatus($kdpo, $status)
    {
        $this->db->where('kd_po', $kdpo);
        return $this->db->update('tb_po', $status);
    }
    function updateStatusnk($kdpo, $status)
    {
        $this->db->where('kd_po_nk', $kdpo);
        return $this->db->update('tb_po_nk', $status);
    }
    function updateTax($kdpo, $updateTax)
    {
        $this->db->where('kd_po', $kdpo);
        return $this->db->update('tb_po', $updateTax);
    }

    function updateDetailPO($id, $data)
    {
        $this->db->where('id_det_po', $id);
        return $this->db->update('tb_detail_po', $data);
    }

    function getDiskon($kdpo)
    {
        $this->db->select('*');
        $this->db->from('tb_diskon');
        $this->db->where('kd_po', $kdpo);
        $this->db->order_by('id_diskon', 'ASC');
        return $this->db->get()->result();
    }

    function getNextNomorDiskon($kdpo)
    {
        $this->db->select('keterangan');
        $this->db->from('tb_diskon');
        $this->db->where('kd_po', $kdpo);
        $rows = $this->db->get()->result();

        $maxNomor = 0;
        foreach ($rows as $row) {
            if (preg_match('/^Diskon\s+(\d+)\s*-/i', (string) $row->keterangan, $match)) {
                $maxNomor = max($maxNomor, (int) $match[1]);
            }
        }

        return max($maxNomor, count($rows)) + 1;
    }

    function getHistoriDiskonPo($kdpo)
    {
        $this->db->select('
            a.id_diskon,
            a.kd_po,
            b.no_po,
            b.tgl_transaksi,
            c.nama_suplier,
            a.keterangan,
            a.nominal
        ');
        $this->db->from('tb_diskon a');
        $this->db->join('tb_po b', 'b.kd_po = a.kd_po', 'left');
        $this->db->join('tb_suplier c', 'c.kd_suplier = b.kd_suplier', 'left');
        $this->db->where('a.kd_po', $kdpo);
        $this->db->order_by('a.id_diskon', 'ASC');
        return $this->db->get()->result();
    }
    function getDiskonnk($kdpo)
    {
        $this->db->select('*');
        $this->db->from('tb_diskon');
        $this->db->where('kd_po', $kdpo);
        return $this->db->get()->result();
    }

    function hapusDiskon($id)
    {
        $this->db->where('id_diskon', $id);
        return $this->db->delete('tb_diskon');
    }

    function hapusDiskonNK($id)
    {
        $this->db->where('id_diskon', $id);
        return $this->db->delete('tb_diskon');
    }

    function getNoted($kdpo)
    {
        $this->db->select('*');
        $this->db->from('tb_note_direktur');
        $this->db->where('kd_po', $kdpo);
        return $this->db->get()->result();
    }

    public function getTax()
    {
        return $this->db->get('tb_set_tax')->result();
    }
    public function getSatuan()
    {
        return $this->db->get('tb_satuan')->result();
    }
    public function addRevisiChart($data)
    {
        $filteredData = array();
        foreach ($data as $field => $value) {
            if ($this->db->field_exists($field, 'tb_detail_po')) {
                $filteredData[$field] = $value;
            }
        }

        if ($this->db->field_exists('no_urut', 'tb_detail_po') && !empty($filteredData['kd_po'])) {
            if (!isset($filteredData['no_urut']) || (int) $filteredData['no_urut'] <= 0) {
                $filteredData['no_urut'] = $this->getNextNoUrutDetailPo($filteredData['kd_po']);
            }
        }

        $this->db->insert('tb_detail_po', $filteredData);
    }

    public function getNextNoUrutDetailPo($kdpo)
    {
        if (!$this->db->field_exists('no_urut', 'tb_detail_po')) {
            return 1;
        }

        $row = $this->db->select(' COALESCE(MAX(no_urut), 0) AS max_urut, COUNT(id_det_po) AS total_item ', false)
            ->from('tb_detail_po')
            ->where('kd_po', $kdpo)
            ->get()
            ->row();

        if (!$row) {
            return 1;
        }

        return max((int) $row->max_urut, (int) $row->total_item) + 1;
    }

    public function reorderDetailPo($kdpo, $id_det_po, $target_urut)
    {
        if (!$this->db->field_exists('no_urut', 'tb_detail_po')) {
            return false;
        }

        $this->db->trans_begin();

        $this->db->select('id_det_po, no_urut');
        $this->db->from('tb_detail_po');
        $this->db->where('kd_po', $kdpo);
        $this->db->order_by('CASE WHEN COALESCE(no_urut, 0) > 0 THEN 0 ELSE 1 END', 'ASC', false);
        $this->db->order_by('no_urut', 'ASC');
        if ($this->db->field_exists('is_bonus', 'tb_detail_po')) {
            $this->db->order_by('COALESCE(is_bonus, 0)', 'ASC', false);
        }
        $this->db->order_by('id_det_po', 'ASC');
        $items = $this->db->get()->result();

        if (empty($items)) {
            $this->db->trans_rollback();
            return false;
        }

        $orderedIds = array();
        $currentIndex = -1;
        foreach ($items as $idx => $item) {
            $id = (int) $item->id_det_po;
            $orderedIds[] = $id;
            if ($id === (int) $id_det_po) {
                $currentIndex = $idx;
            }
        }

        if ($currentIndex === -1) {
            $this->db->trans_rollback();
            return false;
        }

        $totalItems = count($orderedIds);
        $targetPos = max(1, min($totalItems, (int) $target_urut));
        $targetIndex = $targetPos - 1;

        // Pindahkan item ke posisi target dan geser item lain
        array_splice($orderedIds, $currentIndex, 1);
        array_splice($orderedIds, $targetIndex, 0, array((int) $id_det_po));

        foreach ($orderedIds as $index => $itemId) {
            $this->db->where('id_det_po', $itemId)
                ->where('kd_po', $kdpo)
                ->update('tb_detail_po', array('no_urut' => $index + 1));
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return false;
        }

        return $this->db->trans_commit();
    }

    function revisiPO($id, $data)
    {
        $filteredData = array();
        foreach ($data as $field => $value) {
            if ($this->db->field_exists($field, 'tb_detail_po')) {
                $filteredData[$field] = $value;
            }
        }

        $this->db->where('id_det_po', $id);
        return $this->db->update('tb_detail_po', $filteredData);
    }
    function updateLog($data)
    {
        $filteredData = array();
        foreach ($data as $field => $value) {
            if ($this->db->field_exists($field, 'tb_tracking_po')) {
                $filteredData[$field] = $value;
            }
        }

        if (empty($filteredData)) {
            return false;
        }

        return $this->db->insert('tb_tracking_po', $filteredData);
    }
    function getDetailItemById($id)
    {
        $this->db->select('a.*');
        if ($this->db->field_exists('merk_barang', 'tb_barang')) {
            $this->db->select('c.merk_barang');
        }
        $this->db->from('tb_detail_po a');
        if ($this->db->field_exists('merk_barang', 'tb_barang')) {
            $this->db->join('tb_barang c', 'c.kode_barang = a.kd_barang AND c.kd_suplier = a.kd_suplier', 'left');
        }
        $this->db->where('a.id_det_po', $id);
        return $this->db->get()->row();
    }
    function getLog($kdpo)
    {
        $this->db->select('*');
        $this->db->from('tb_tracking_po');
        $this->db->where('kd_po', $kdpo);
        $this->db->order_by('createat', 'DESC');
        return $this->db->get()->result();
    }
    function hapusBarang($id)
    {
        $this->db->where('id_det_po', $id);
        return $this->db->delete('tb_detail_po');
    }
    function deletepodet($kdpo)
    {
        $this->db->where('kd_po', $kdpo);
        return $this->db->delete('tb_detail_po');
    }
    function deletepo($kdpo)
    {
        $this->db->where('kd_po', $kdpo);
        return $this->db->delete('tb_po');
    }

    public function getAllNk()
    {
        return $this->db->query("SELECT *,
        a.status
        FROM tb_po_nk a
        JOIN tb_user b ON b.kode_user = a.kd_user");
    }

    public function getAllNK_keu()
    {
        return $this->db->query("SELECT *,
        a.status
        FROM tb_po_nk a
        JOIN tb_user b ON b.kode_user = a.kd_user
        WHERE a.status != 'DONE' AND a.status != 'ACC-KADEP' AND a.departemen = 'KEUANGAN'
            ");
    }
    public function getAllNK_keu_purchasing()
    {
        return $this->db->query("SELECT *,
        a.status
        FROM tb_po_nk a
        JOIN tb_user b ON b.kode_user = a.kd_user
        WHERE a.status != 'DONE' AND a.status != 'REJECT' AND a.departemen = 'PURCHASING'
            ");
    }

    public function ponkgetAllNK_keu_purchasing($kd)
    {
        return $this->db->query("SELECT *,
            a.status
            FROM tb_po_nk a
            JOIN tb_user b ON b.kode_user = a.kd_user
            WHERE a.status != 'DONE'
            AND a.status != 'REJECT'
                ");
    }

    public function getAllNK_kar($kduser)
    {
        return $this->db->query("SELECT *,
        a.status
        FROM tb_po_nk a
        JOIN tb_user b ON b.kode_user = a.kd_user
        WHERE a.kd_user = '$kduser'
        AND a.status != 'DONE'
        AND a.status != 'REJECT'
            ");
    }

    public function getuserdone($kd, $sts)
    {
        if ($sts == '1') {
            return $this->db->query("SELECT *,
            a.status
            FROM tb_po_nk a
            JOIN tb_user b ON b.kode_user = a.kd_user
            WHERE a.kd_user = '$kd'
            AND a.status = 'DONE'
                ");
        } else {
            return $this->db->query("SELECT *,
            a.status
            FROM tb_po_nk a
            JOIN tb_user b ON b.kode_user = a.kd_user
            WHERE a.kd_user = '$kd'
            AND a.status = 'REJECT'
                ");
        }
    }

    public function getAllNK_kadep($kddep)
    {
        return $this->db->query("SELECT 
        a.kd_po_nk, a.kd_po_req, a.nopo, a.status, a.tgl_transaksi, b.nama_user, a.departemen, a.tj_pembelian
        FROM tb_po_nk a
        JOIN tb_user b ON b.kode_user = a.kd_user
        WHERE a.departemen = '$kddep'
        AND a.status NOT IN ('DONE','ON PROGRESS')
            ");
    }

    public function getall_nk_kadep_keu_sales()
    {
        return $this->db->query("SELECT 
            a.kd_po_nk,
            a.kd_po_req,
            a.nopo,
            a.status,
            a.tgl_transaksi,
            b.nama_user,
            a.departemen,
            a.tj_pembelian
        FROM tb_po_nk a
        JOIN tb_user b 
            ON b.kode_user = a.kd_user
        WHERE a.status NOT IN ('DONE','ON PROGRESS')
        AND a.departemen IN ('KEUANGAN','SALES');");
    }

    public function getall_nk_promosi_seed()
    {
        return $this->db->query("SELECT 
            a.kd_po_nk,
            a.kd_po_req,
            a.nopo,
            a.status,
            a.tgl_transaksi,
            b.nama_user,
            a.departemen,
            a.tj_pembelian
        FROM tb_po_nk a
        JOIN tb_user b 
            ON b.kode_user = a.kd_user
        WHERE a.status NOT IN ('DONE','ON PROGRESS')
        AND a.departemen = 'PROMOSI SEED'
        ");
    }
    public function getall_nk_promosi_cp()
    {
        return $this->db->query("SELECT 
            a.kd_po_nk,
            a.kd_po_req,
            a.nopo,
            a.status,
            a.tgl_transaksi,
            b.nama_user,
            a.departemen,
            a.tj_pembelian
        FROM tb_po_nk a
        JOIN tb_user b 
            ON b.kode_user = a.kd_user
        WHERE a.status NOT IN ('DONE','ON PROGRESS')
        AND a.departemen = 'PROMOSI CP'
        ");
    }

    public function getAllNK_direktur()
    {
        return $this->db->query("SELECT *,
        a.status
        FROM tb_po_nk a
        JOIN tb_user b ON b.kode_user = a.kd_user
        WHERE a.status != 'ACC-KADEP' AND a.status != 'DONE' AND a.status != 'ON PROGRESS'
        AND a.status != 'ON PROGRESS - KADEP' AND a.status != 'PENDING' AND a.status != 'ACC DIREKTUR' 
        AND a.status != 'PROSES PEMBELIAN'AND a.status != 'REJECT' AND a.status != 'PO REVISI'");
    }

    public function getNKpch($sts)
    {
        $this->db->select('*');
        $this->db->from('tb_po_nk a');
        $this->db->join('tb_user b', 'b.kode_user = a.kd_user');
        $this->db->where('a.status', $sts);
        return $this->db->get()->result();
    }
    public function getstatusRevisi($kdpo)
    {
        $this->db->select('*');
        $this->db->from('tb_po_nk a');
        $this->db->where('a.kd_po_nk', $kdpo);
        return $this->db->get()->result();
    }
    public function getNKdep($dep)
    {
        $this->db->select('*');
        $this->db->from('tb_po_nk a');
        $this->db->join('tb_user b', 'b.kode_user = a.kd_user');
        $this->db->where('a.departemen', $dep);
        return $this->db->get()->result();
    }
    public function getNKdirektur($sts)
    {
        $this->db->select('*');
        $this->db->from('tb_po_nk a');
        $this->db->join('tb_user b', 'b.kode_user = a.kd_user');
        $this->db->where('a.departemen', $sts);
        return $this->db->get()->result();
    }
    public function getDetailnk($kd)
    {
        $this->db->select('*');
        $this->db->from('tb_detail_po_nk a');
        $this->db->join('tb_user b', 'b.kode_user = a.kd_user');
        $this->db->join('tb_barang_nk c', 'c.kd_barang = a.kd_barang');
        $this->db->where('kd_po_nk', $kd);
        return $this->db->get()->result();
    }
    public function getDetailnktgl($kd)
    {
        $this->db->select('*');
        $this->db->from('tb_po_nk a');
        $this->db->join('tb_user b', 'b.kode_user = a.kd_user');
        $this->db->where('kd_po_nk', $kd);
        return $this->db->get()->result();
    }
    function getdataStatusnk($kdpo)
    {
        $this->db->select('a.*');
        $this->db->from('tb_po_nk a');
        $this->db->join('tb_user b', 'b.kode_user = a.kd_user');
        $this->db->where('kd_po_nk', $kdpo);
        return $this->db->get()->result();
    }

    function get_ponk_by_req($kd_po_req)
    {
        $this->db->select('*');
        $this->db->from('tb_po_nk');
        $this->db->where('kd_po_req', $kd_po_req);
        $this->db->order_by('id_po_nk', 'DESC');
        return $this->db->get()->row();
    }

    function cancel_pengajuan_ponk($kd_po_req)
    {
        $this->db->trans_start();
        $this->db->where('kd_po_req', $kd_po_req);
        $this->db->where_not_in('status', array('DONE', 'REJECT', 'PENGAJUAN DIBATALKAN'));
        $this->db->update('tb_po_nk', array(
            'status' => 'PENGAJUAN DIBATALKAN'
        ));
        $this->db->trans_complete();

        return $this->db->trans_status();
    }

    function update_tujuan_pembelian_ponk($kd_po_req, $tujuan_pembelian)
    {
        $this->db->trans_start();
        $this->db->where('kd_po_req', $kd_po_req);
        $this->db->where_not_in('status', array('DONE', 'REJECT', 'PENGAJUAN DIBATALKAN'));
        $this->db->update('tb_po_nk', array(
            'tj_pembelian' => $tujuan_pembelian
        ));

        $this->db->where('kd_po_nk', $kd_po_req);
        $this->db->update('tb_req_nk', array(
            'tj_pembelian' => $tujuan_pembelian
        ));
        $this->db->trans_complete();

        return $this->db->trans_status();
    }

    function flupload($kdpo)
    {
        return $this->db->query("SELECT 
        a.*,
        RIGHT(a.file_uploaded,3) AS kdfile 
        FROM tb_file_nk a
        JOIN tb_user b ON b.kode_user = a.user_upload
        WHERE a.kd_po_nk = '$kdpo'");
    }
    function fluploadbukti($kdpo)
    {
        return $this->db->query("SELECT 
        a.*,
        RIGHT(a.file_uploaded,3) AS kdfile 
        FROM tb_file_bukti_beli a
        JOIN tb_user b ON b.kode_user = a.user_upload
        WHERE a.kd_po_nk = '$kdpo'");
    }

    // function fluploads($kdpo)
    // {
    //     $this->db->select('*');
    //     $this->db->select('RIGHT');
    //     $this->db->from('tb_file_nk a');
    //     $this->db->join('tb_user b', 'b.kode_user = a.user_upload');
    //     $this->db->where('kd_po_nk', $kdpo);
    //     return $this->db->get()->result();
    // }
    // function fluploadbuktis($kdpo)
    // {
    //     $this->db->select('*');
    //     $this->db->from('tb_file_bukti_beli a');
    //     $this->db->join('tb_user b', 'b.kode_user = a.user_upload');
    //     $this->db->where('kd_po_nk', $kdpo);
    //     return $this->db->get()->result();
    // }

    function upbuktibeli($data)
    {
        $this->db->insert('tb_file_bukti_beli', $data);
    }

    function editflupload($id, $data)
    {
        $this->db->where('id_file_nk', $id);
        return $this->db->update('tb_file_nk', $data);
    }

    function updateshipment($kd, $data)
    {
        $this->db->where('kd_po', $kd);
        return $this->db->update('tb_po', $data);
    }

    function deletegbrfilependukung($id)
    {
        $this->db->where('id_file_nk', $id);
        return $this->db->delete('tb_file_nk');
    }
    function gtflnmfilependukung($id)
    {
        $this->db->select("*");
        $this->db->from('tb_file_nk');
        $this->db->where('id_file_nk', $id);
        return $this->db->get()->result();
    }
    function sumTransaksiPenjualannk($kdpo)
    {
        $this->db->select("SUM(total_harga) as total_harga");
        $this->db->select("COUNT(id_det_po_nk) as total_item");
        $this->db->from('tb_detail_po_nk');
        $this->db->where('kd_po_nk', $kdpo);
        return $this->db->get()->result();
    }
    function sumharganyata($kdpo)
    {
        $this->db->select("SUM(total_nyata) as total_nyata");
        $this->db->select("COUNT(id_det_po_nk) as total_item");
        $this->db->from('tb_detail_po_nk');
        $this->db->where('kd_po_nk', $kdpo);
        return $this->db->get()->result();
    }
    function edit_faktur_item_nk($id, $kdpo)
    {
        $this->db->where('id_det_po_nk', $id);
        return $this->db->update('tb_detail_po_nk', $kdpo);
    }
    function hapus_faktur_item_nk($id)
    {
        $this->db->where('id_det_po_nk', $id);
        return $this->db->delete('tb_detail_po_nk');
    }
    public function get_note_barang($kdpo)
    {
        $this->db->select('*');
        $this->db->from('tb_note_barang');
        $this->db->where('kd_po', $kdpo);
        return $this->db->get()->result();
    }

    function editnotesuplier($id, $data)
    {
        $this->db->where('id_nt_barang', $id);
        return $this->db->update('tb_note_barang', $data);
    }
    function hapusnotesuplier($id)
    {
        return $this->db->delete('tb_note_barang', array('id_nt_barang' => $id));
    }
    function srcdatepo($dt1, $dt2)
    {
        $this->db->select("*");
        $this->db->where("a.tgl_transaksi >='$dt1'");
        $this->db->where("a.tgl_transaksi <='$dt2'");
        $this->db->from('tb_po a');
        $this->db->join('tb_suplier b', 'b.kd_suplier = a.kd_suplier');
        $query = $this->db->get();
        return $query->result();
    }

    function kdpo($kdpo)
    {
        $cd = $this->db->query("SELECT MAX(RIGHT(kd_po,4)) AS kd_max FROM tb_po WHERE DATE(create_at)=CURDATE() ");
        $kd = "";
        if ($cd->num_rows() > 0) {
            foreach ($cd->result() as $k) {
                $tmp = ((int)$k->kd_max) + 1;
                $kd = sprintf("%04s", $tmp);
            }
        } else {
            $kd = "0001";
        }
        date_default_timezone_set('Asia/Jakarta');
        return 'KPO' . 'REV' . date('dmy') . $kd;
    }

    public function get_ori_po($id_tmp)
    {
        $this->db->select('a.*');
        $this->db->from('tb_detail_po a');
        $this->db->join('tb_suplier b', 'b.kd_suplier = a.kd_suplier');
        if ($this->db->field_exists('merk_barang', 'tb_barang')) {
            $this->db->join('tb_barang c', 'c.kode_barang = a.kd_barang AND c.kd_suplier = a.kd_suplier', 'left');
        }
        $this->db->where('a.kd_po', $id_tmp);
        if ($this->db->field_exists('no_urut', 'tb_detail_po')) {
            $this->db->order_by('CASE WHEN COALESCE(a.no_urut, 0) > 0 THEN 0 ELSE 1 END', 'ASC', false);
            $this->db->order_by('a.no_urut', 'ASC');
        }
        if ($this->db->field_exists('is_bonus', 'tb_detail_po')) {
            $this->db->order_by('COALESCE(a.is_bonus, 0)', 'ASC', false);
        }
        $this->db->order_by('a.id_det_po', 'ASC');
        return $this->db->get()->result();
    }
    public function get_ori_nk($id_tmp)
    {
        $this->db->from('tb_detail_po_nk');
        $this->db->where('kd_po_nk', $id_tmp);
        return $this->db->get()->result();
    }
    public function get_note_pembelian($kd)
    {
        $this->db->from('tb_note_pembelian');
        $this->db->where('kd_po', $kd);
        return $this->db->get()->result();
    }
    public function inputRevisi($data)
    {
        $this->db->insert('tb_po', $data);
    }
    public function inputDetailPO($data)
    {
        $filteredData = array();
        foreach ($data as $field => $value) {
            if ($this->db->field_exists($field, 'tb_detail_po')) {
                $filteredData[$field] = $value;
            }
        }

        $this->db->insert('tb_detail_po', $filteredData);
    }
    public function input_diskon($data)
    {
        $this->db->insert('tb_diskon', $data);
    }
    public function input_note($data)
    {
        $this->db->insert('tb_note_barang', $data);
    }
    public function update_tanggal_transaksi_revisi($kdpo, $tanggal)
    {
        $this->db->trans_begin();
        // Lock the header so a concurrent approval cannot bypass the revision check.
        $query = $this->db->query('SELECT status FROM tb_po WHERE kd_po = ? FOR UPDATE', array($kdpo));
        if (!$query || !$query->num_rows() || $query->row()->status !== 'PO REVISI') {
            $this->db->trans_rollback();
            return FALSE;
        }

        $data = array('tgl_transaksi' => $tanggal);
        $this->db->where('kd_po', $kdpo)->update('tb_po', $data);
        $this->db->where('kd_po', $kdpo)->update('tb_detail_po', $data);
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        }
        return $this->db->trans_commit();
    }

    function editnopo($id, $kdpo)
    {
        $this->db->where('id_po', $id);
        return $this->db->update('tb_po', $kdpo);
    }
    function editnopodet($id, $kdpo)
    {
        $this->db->where('kd_po', $id);
        return $this->db->update('tb_detail_po', $kdpo);
    }
    function editharganyatadetail($id, $data)
    {
        $this->db->where('id_det_po_nk', $id);
        return $this->db->update('tb_detail_po_nk', $data);
    }
    function editharganyata($id, $data)
    {
        $this->db->where('kd_po_nk', $id);
        return $this->db->update('tb_po_nk', $data);
    }
    function generatekd()
    {
        $cd1 = $this->db->query("SELECT MAX(RIGHT(kd_barang,4)) AS kd_max FROM tb_generate_kd WHERE DATE(create_at)=CURDATE()");
        $kd1 = "";
        if ($cd1->num_rows() > 0) {
            foreach ($cd1->result() as $k) {
                $tmp = ((int)$k->kd_max) + 1;
                $kd1 = sprintf("%04s", $tmp);
            }
        } else {
            $kd1 = "0001";
        }

        date_default_timezone_set('Asia/Jakarta');
        $kdnk1 = 'PONK' . date('dmy') . $kd1;
        return $kdnk1;
    }

    function insertkd($data)
    {
        $this->db->insert('tb_generate_kd', $data);
    }
    function add_faktur_nk($data)
    {
        $this->db->insert('tb_detail_po_nk', $data);
    }
    function add_note_pembelian_nk($data)
    {
        $this->db->insert('tb_note_pembelian', $data);
    }
    function add_file_po_nk($data)
    {
        $this->db->insert('tb_file_nk', $data);
    }
    function add_tax_nk($id, $data)
    {
        $this->db->where('kd_po_nk', $id);
        return $this->db->update('tb_po_nk', $data);
    }
    function edit_note_pembelian_nk($id, $data)
    {
        $this->db->where('id_nt_pembelian', $id);
        return $this->db->update('tb_note_pembelian', $data);
    }
    function editedponk($id, $data)
    {
        $this->db->where('kd_po_nk', $id);
        return $this->db->update('tb_po_nk', $data);
    }
    function addnopo($id, $data)
    {
        $this->db->where('kd_po_nk', $id);
        return $this->db->update('tb_po_nk', $data);
    }
    function hapus_note_pembelian_nk($kdpo)
    {
        $this->db->where('id_nt_pembelian', $kdpo);
        return $this->db->delete('tb_note_pembelian');
    }
    function deletepodetnk($kdpo)
    {
        $this->db->where('kd_po_nk', $kdpo);
        return $this->db->delete('tb_detail_po_nk');
    }
    function deleteponk($kdpo)
    {
        $this->db->where('kd_po_nk', $kdpo);
        return $this->db->delete('tb_po_nk');
    }
    function deletediskonk($kdpo)
    {
        $this->db->where('kd_po', $kdpo);
        return $this->db->delete('tb_diskon');
    }
    function deletenotenk($kdpo)
    {
        $this->db->where('kd_po', $kdpo);
        return $this->db->delete('tb_note_direktur');
    }
    function insert_setting_note($id, $data)
    {
        $this->db->where('kd_po', $id);
        return $this->db->update('tb_po', $data);
    }
    function update_pr_po($id, $data)
    {
        $this->db->where('kd_po', $id);
        return $this->db->update('tb_po', $data);
    }
    function get_total($kdpo)
    {
        return $this->db->query("SELECT *,
        a.status
        FROM tb_po_nk a
        JOIN tb_user b ON b.kode_user = a.kd_user
        WHERE a.status != 'ACC-KADEP' AND a.status != 'DONE' AND a.status != 'ON PROGRESS' AND a.status != 'ON PROGRESS - KADEP' AND a.status != 'PENDING' AND a.status != 'ACC DIREKTUR' AND a.status != 'PROSES PEMBELIAN'
            ");
    }

    function uploadgbr_edited($kdpo, $data)
    {
        $this->db->where('id_det_po_nk', $kdpo);
        return $this->db->update('tb_detail_po_nk', $data);
    }
    function changestatusnyata($kdponk, $data)
    {
        $this->db->where('kd_po_nk', $kdponk);
        return $this->db->update('tb_po_nk', $data);
    }
    function getdaterangelap($tgl1, $tgl2)
    {
        $this->db->select('*');
        $this->db->from('tb_po_nk a');
        $this->db->join('tb_user b', 'b.kode_user = a.kd_user');
        $this->db->where('a.tgl_transaksi >=', $tgl1);
        $this->db->where('a.tgl_transaksi <=', $tgl2);
        $query = $this->db->get();
        return $query;
    }

    function getdatapodone($lv, $kd)
    {
        if ($lv == '3') {
            return $this->db->query("SELECT *
        FROM tb_po_nk a
        JOIN tb_user b ON b.kode_user = a.kd_user
        WHERE a.status = 'DONE'
        ORDER BY a.tgl_transaksi ASC
            ");
        } elseif ($lv == '5') {
            if ($kd == 'KADEP05') {
                return $this->db->query("SELECT *
                FROM tb_po_nk a
                JOIN tb_user b ON b.kode_user = a.kd_user
                WHERE a.status = 'DONE' 
                AND a.departemen = 'GA'
                ORDER BY a.tgl_transaksi ASC
                    ");
            } elseif ($kd == 'KADEP01') {
                return $this->db->query("SELECT *
                FROM tb_po_nk a
                JOIN tb_user b ON b.kode_user = a.kd_user
                WHERE a.status = 'DONE'
                AND a.departemen = 'KEAUANGAN'
                OR a.departemen = 'HRD'
                ORDER BY a.tgl_transaksi ASC
                    ");
            } elseif ($kd == 'KADEP02') {
                return $this->db->query("SELECT *
                FROM tb_po_nk a
                JOIN tb_user b ON b.kode_user = a.kd_user
                WHERE a.status = 'DONE'
                AND a.departemen = 'SALES'
                ORDER BY a.tgl_transaksi ASC
                    ");
            } elseif ($kd == 'KADEP03') {
                return $this->db->query("SELECT *
                FROM tb_po_nk a
                JOIN tb_user b ON b.kode_user = a.kd_user
                WHERE a.status = 'DONE'
                AND a.departemen = 'LOGISTIK'
                ORDER BY a.tgl_transaksi ASC
                    ");
            }
        } elseif ($lv == '2') {
            return $this->db->query("SELECT *
                FROM tb_po_nk a
                JOIN tb_user b ON b.kode_user = a.kd_user
                WHERE a.status = 'DONE'
                ORDER BY a.tgl_transaksi ASC
            ");
        }
    }
    function srcgetdateponk($dep, $vartgl1, $vartgl2)
    {
        $this->db->select('a.tgl_transaksi AS tgl , a.departemen AS dep , a.tj_pembelian as ket , a.status AS sts , a.kd_po_nk as kdponk');
        $this->db->from('tb_po_nk a');
        $this->db->join('tb_user b', 'b.kode_user = a.kd_user');
        $this->db->where('a.tgl_transaksi >=', $vartgl1);
        $this->db->where('a.tgl_transaksi <=', $vartgl2);
        $this->db->where('a.departemen', $dep);
        $this->db->where('a.status', 'DONE');
        $query = $this->db->get();
        return $query->result();
    }

    function srchistoriadmpurchasing($vartgl1, $vartgl2)
    {
        $this->db->select('a.tgl_transaksi AS tgl , a.departemen AS dep , a.tj_pembelian as ket , a.status AS sts , a.kd_po_nk as kdponk');
        $this->db->from('tb_po_nk a');
        $this->db->join('tb_user b', 'b.kode_user = a.kd_user');
        $this->db->where('a.tgl_transaksi >=', $vartgl1);
        $this->db->where('a.tgl_transaksi <=', $vartgl2);
        $this->db->where('a.status', 'DONE');
        $query = $this->db->get();
        return $query->result();
    }

    function get_br_nk_det($kd)
    {
        $this->db->select('a.* , b.kat_barang , b.satuan , c.nm_satuan');
        $this->db->from('tb_detail_po_nk a');
        $this->db->join('tb_barang_nk b', 'b.kd_br_adm = a.kd_bsys');
        $this->db->join('tb_satuan c', 'c.id_satuan = b.satuan');
        $this->db->where('kd_po_nk', $kd);
        $query = $this->db->get()->result();
        return $query;
    }
    function input_transaksi($data)
    {
        $this->db->insert('tb_transaksi', $data);
    }
    function updatereqnk_stsbr($kd, $data)
    {
        $this->db->where('kd_po_nk', $kd);
        $this->db->where('status', '4');
        return $this->db->update('tb_detail_req', $data);
    }
    function getitemreq($kdpo)
    {
        return $this->db->query("SELECT
        a.kd_po AS kdpo,
        a.kd_barang AS kdbarang,
        a.qty AS qty,
        a.satuan AS satuan,
        a.tgl_transaksi AS tgltr
        FROM tb_detail_po a
        WHERE a.kd_po = '$kdpo' 
        ");
    }

    function input_tr($data)
    {
        $this->db->insert('tb_transaksi', $data);
    }

    // BRACKET END MODEL
}
