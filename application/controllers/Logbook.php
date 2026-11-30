<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller Logbook Alat Laboratorium LIMSKU
 *
 * Menampilkan pencatatan otomatis penggunaan instrumen laboratorium,
 * pemantauan utilisasi alat per pengujian/sampel, serta pelaporan digital
 * buku log instrumen untuk seluruh role pengguna laboratorium.
 */
class Logbook extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        // Akses terbuka untuk SELURUH role yang telah terotentikasi di LIMSKU
        $this->cek_login();

        $this->load->model('Model_Logbook');
        $this->load->model('Model_Alat');
        $this->load->model('Model_Sampel');
        $this->load->model('Model_Pengguna');
    }

    /**
     * Halaman Utama Logbook Penggunaan Alat Laboratorium (Berbasis Masing-Masing Alat)
     * Default menampilkan alat yang sudah pernah digunakan terlebih dahulu (tab: 'terpakai'),
     * dan dapat beralih melihat 'semua' alat (238 alat) maupun yang 'belum_terpakai'.
     */
    public function index()
    {
        // Jalankan auto-sync dari pengujian lama jika diperlukan agar logbook terisi
        $this->Model_Logbook->sinkronisasi_historis();

        $tab     = $this->input->get('tab', TRUE);
        if (!in_array($tab, array('terpakai', 'semua', 'belum_terpakai'), TRUE)) {
            $tab = 'terpakai'; // Default menampilkan alat yang sudah pernah digunakan
        }

        $ruangan = $this->input->get('ruangan', TRUE);
        $q       = $this->input->get('q', TRUE);

        $komoditi_session   = $this->session->userdata('komoditi_aktif') ?: 'obat';
        $is_admin_workspace = ($komoditi_session === 'admin');

        // Jika ruang kerja Admin TI: data default 'semua' (terpusat)
        // Jika ruang kerja lab spesifik: default ke komoditi lab tersebut
        if ($is_admin_workspace) {
            $komoditi = $this->input->get('komoditi', TRUE) ?: 'semua';
        } else {
            $komoditi = $this->input->get('komoditi', TRUE) ?: $komoditi_session;
        }

        $filter = array(
            'status_penggunaan' => $tab,
            'ruangan'           => !empty($ruangan) ? trim($ruangan) : NULL,
            'komoditi'          => ($komoditi === 'semua') ? NULL : $komoditi,
            'q'                 => !empty($q) ? trim($q) : NULL
        );

        $daftar_alat_stat = $this->Model_Logbook->ambil_alat_dengan_stat($filter);
        $daftar_ruangan   = $this->Model_Logbook->ambil_daftar_ruangan();
        $statistik        = $this->Model_Logbook->ambil_statistik();

        $this->data['halaman_aktif']      = 'logbook_alat';
        $this->data['judul_halaman']      = 'Buku Log Penggunaan Alat Laboratorium';
        $this->data['komoditi_aktif']     = $komoditi;
        $this->data['is_admin_workspace'] = $is_admin_workspace;
        $this->data['tab_aktif']        = $tab;
        $this->data['daftar_alat_stat'] = $daftar_alat_stat;
        $this->data['daftar_ruangan']   = $daftar_ruangan;
        $this->data['statistik']        = $statistik;
        $this->data['filter']           = $filter;

        $this->catat_audit('VIEW_INSTRUMENT_LOGBOOK', 'Logbook', array(
            'tab'    => $tab,
            'filter' => $filter,
            'total'  => count($daftar_alat_stat)
        ));

        $this->muat_tampilan('logbook/index');
    }

    /**
     * Halaman Buku Log Khusus Satu Alat Tertentu
     *
     * @param int $instrument_id
     */
    public function alat($instrument_id = NULL)
    {
        $instrument_id = (int)$instrument_id;
        if ($instrument_id <= 0) {
            redirect('logbook');
        }

        $alat = $this->Model_Alat->ambil_by_id($instrument_id);
        if (!$alat) {
            $this->session->set_flashdata('pesan_gagal', 'Data alat laboratorium tidak ditemukan.');
            redirect('logbook');
        }

        $tanggal_mulai   = $this->input->get('tanggal_mulai', TRUE);
        $tanggal_selesai = $this->input->get('tanggal_selesai', TRUE);
        $q               = $this->input->get('q', TRUE);

        $filter = array(
            'instrument_id'   => $instrument_id,
            'tanggal_mulai'   => $tanggal_mulai,
            'tanggal_selesai' => $tanggal_selesai,
            'q'               => $q
        );

        $daftar_logbook = $this->Model_Logbook->ambil_by_instrument($instrument_id, $filter);

        $this->data['halaman_aktif']  = 'logbook_alat';
        $this->data['judul_halaman']  = 'Buku Log: ' . html_escape($alat['nama_barang']) . ' (' . html_escape($alat['kode_barang']) . ')';
        $this->data['alat']           = $alat;
        $this->data['daftar_logbook'] = $daftar_logbook;
        $this->data['filter']         = $filter;

        $this->muat_tampilan('logbook/detail_alat');
    }

    /**
     * Cetak Tampilan Resmi Buku Log Alat (Format Cetak GLP/ISO 17025)
     */
    public function cetak()
    {
        $instrument_id   = $this->input->get('instrument_id', TRUE);
        $tanggal_mulai   = $this->input->get('tanggal_mulai', TRUE);
        $tanggal_selesai = $this->input->get('tanggal_selesai', TRUE);
        $q               = $this->input->get('q', TRUE);

        $filter = array(
            'instrument_id'   => !empty($instrument_id) ? (int)$instrument_id : NULL,
            'tanggal_mulai'   => !empty($tanggal_mulai) ? $tanggal_mulai : NULL,
            'tanggal_selesai' => !empty($tanggal_selesai) ? $tanggal_selesai : NULL,
            'q'               => !empty($q) ? trim($q) : NULL
        );

        $daftar_logbook = $this->Model_Logbook->ambil_logbook($filter);
        $alat_terpilih  = !empty($filter['instrument_id']) ? $this->Model_Alat->ambil_by_id($filter['instrument_id']) : NULL;

        $this->data['daftar_logbook'] = $daftar_logbook;
        $this->data['alat_terpilih']  = $alat_terpilih;
        $this->data['filter']         = $filter;
        $this->data['waktu_cetak']    = date('d F Y H:i:s');
        $this->data['pencetak']       = $this->session->userdata('nama_lengkap') ?: 'Petugas Laboratorium';

        $this->load->view('logbook/cetak', $this->data);
    }

    /**
     * Ekspor Buku Log Penggunaan Alat ke Excel (.xlsx) Native
     */
    public function export_excel()
    {
        $instrument_id   = $this->input->get('instrument_id', TRUE);
        $tanggal_mulai   = $this->input->get('tanggal_mulai', TRUE);
        $tanggal_selesai = $this->input->get('tanggal_selesai', TRUE);
        $q               = $this->input->get('q', TRUE);

        $filter = array(
            'instrument_id'   => !empty($instrument_id) ? (int)$instrument_id : NULL,
            'tanggal_mulai'   => !empty($tanggal_mulai) ? $tanggal_mulai : NULL,
            'tanggal_selesai' => !empty($tanggal_selesai) ? $tanggal_selesai : NULL,
            'q'               => !empty($q) ? trim($q) : NULL
        );

        $daftar_logbook = $this->Model_Logbook->ambil_logbook($filter);
        $alat_terpilih  = !empty($filter['instrument_id']) ? $this->Model_Alat->ambil_by_id($filter['instrument_id']) : NULL;

        $this->catat_audit('EXPORT_EXCEL_LOGBOOK', 'Logbook', array(
            'instrument_id' => $filter['instrument_id'],
            'total'         => count($daftar_logbook)
        ));

        if (ob_get_length()) {
            ob_end_clean();
        }

        require_once APPPATH . 'libraries/SimpleXLSXGen.php';

        $rows = array();
        $pencetak = $this->session->userdata('nama_lengkap') ?: 'Petugas Laboratorium';
        $tahun = date('Y');

        if ($alat_terpilih) {
            $rows[] = array('BUKU LOG PENGGUNAAN ALAT LABORATORIUM TAHUN ' . $tahun);
            $rows[] = array('BALAI BESAR POM DI BANDAR LAMPUNG');
            $rows[] = array('Nama Alat', (string)$alat_terpilih['nama_barang'], 'Merk / Tipe', (string)($alat_terpilih['merk_tipe'] ?: '-'));
            $rows[] = array('Kode Inventaris / BMN', (string)$alat_terpilih['kode_barang'], 'No. Seri', (string)($alat_terpilih['nomor_seri'] ?: '-'));
            $rows[] = array('Lokasi Ruangan', (string)($alat_terpilih['nama_ruangan'] ?: '-'), 'Diekspor Oleh', (string)$pencetak . ' (' . date('d-m-Y H:i') . ')');
            $rows[] = array('');

            $header_row_idx = 6;
            $last_col = 'L';
            $rows[] = array(
                'NO',
                'TANGGAL PENGGUNAAN',
                'WAKTU',
                'KODE SAMPEL',
                'NO. URUT / SIPT',
                'NAMA SAMPEL',
                'PARAMETER / METODE UJI',
                'BIDANG PENGUJIAN',
                'PETUGAS / PENGUJI',
                'NIP PETUGAS',
                'KESIMPULAN / STATUS',
                'KETERANGAN'
            );

            $no = 1;
            foreach ($daftar_logbook as $row) {
                $kode_sampel = !empty($row['kode_sampel_manual']) ? $row['kode_sampel_manual'] : ('SMP-' . str_pad((int)$row['sample_id'], 5, '0', STR_PAD_LEFT));
                $no_sipt     = !empty($row['no_sipt']) ? (string)$row['no_sipt'] : (!empty($row['no_sampel']) ? '#' . $row['no_sampel'] : '-');
                $tgl         = !empty($row['tanggal_penggunaan']) ? date('d/m/Y', strtotime($row['tanggal_penggunaan'])) : '-';
                $jam         = !empty($row['waktu_penggunaan']) ? date('H:i:s', strtotime($row['waktu_penggunaan'])) : '-';

                $rows[] = array(
                    (int)$no++,
                    $tgl,
                    $jam,
                    (string)$kode_sampel,
                    $no_sipt,
                    (string)($row['nama_sampel'] ?: '-'),
                    (string)($row['parameter_uji'] ?: '-'),
                    (string)($row['jenis_pengujian'] ?: 'Kimia'),
                    (string)($row['nama_pengguna'] ?: '-'),
                    (string)($row['nip_pengguna'] ?: '-'),
                    (string)($row['kesimpulan'] ?: ($row['status_sesi'] ?: '-')),
                    (string)($row['keterangan'] ?: '-')
                );
            }

            $slug_kode = preg_replace('/[^A-Za-z0-9_-]/', '_', (string)$alat_terpilih['kode_barang']);
            $filename  = 'Logbook_Alat_' . $slug_kode . '_' . date('Ymd_His') . '.xlsx';
        } else {
            $rows[] = array('REKAPITULASI BUKU LOG PENGGUNAAN ALAT LABORATORIUM TAHUN ' . $tahun);
            $rows[] = array('BALAI BESAR POM DI BANDAR LAMPUNG');
            $rows[] = array('Periode Tanggal', ($filter['tanggal_mulai'] ?: 'Semua') . ' s/d ' . ($filter['tanggal_selesai'] ?: 'Semua'), 'Waktu Ekspor', date('d-m-Y H:i:s'));
            $rows[] = array('Diekspor Oleh', (string)$pencetak);
            $rows[] = array('');

            $header_row_idx = 5;
            $last_col = 'O';
            $rows[] = array(
                'NO',
                'TANGGAL PENGGUNAAN',
                'WAKTU',
                'KODE INVENTARIS / BMN',
                'NAMA ALAT',
                'TYPE / MERK',
                'NOMOR SERI',
                'RUANGAN',
                'KODE SAMPEL',
                'NAMA SAMPEL',
                'PARAMETER / METODE UJI',
                'BIDANG PENGUJIAN',
                'PETUGAS / PENGUJI',
                'KESIMPULAN / STATUS',
                'KETERANGAN'
            );

            $no = 1;
            foreach ($daftar_logbook as $row) {
                $kode_sampel = !empty($row['kode_sampel_manual']) ? $row['kode_sampel_manual'] : ('SMP-' . str_pad((int)$row['sample_id'], 5, '0', STR_PAD_LEFT));
                $tgl         = !empty($row['tanggal_penggunaan']) ? date('d/m/Y', strtotime($row['tanggal_penggunaan'])) : '-';
                $jam         = !empty($row['waktu_penggunaan']) ? date('H:i:s', strtotime($row['waktu_penggunaan'])) : '-';

                $rows[] = array(
                    (int)$no++,
                    $tgl,
                    $jam,
                    (string)($row['kode_barang'] ?: '-'),
                    (string)($row['nama_alat'] ?: '-'),
                    (string)($row['merk_tipe'] ?: '-'),
                    (string)($row['nomor_seri'] ?: '-'),
                    (string)($row['lokasi_alat'] ?: '-'),
                    (string)$kode_sampel,
                    (string)($row['nama_sampel'] ?: '-'),
                    (string)($row['parameter_uji'] ?: '-'),
                    (string)($row['jenis_pengujian'] ?: 'Kimia'),
                    (string)($row['nama_pengguna'] ?: '-'),
                    (string)($row['kesimpulan'] ?: ($row['status_sesi'] ?: '-')),
                    (string)($row['keterangan'] ?: '-')
                );
            }

            $filename = 'Rekap_Logbook_Alat_LIMSKU_' . date('Ymd_His') . '.xlsx';
        }

        $xlsx = SimpleXLSXGen::fromArray($rows, 'Logbook Alat');
        $xlsx->setFont('Times New Roman', 11)
             ->setHeaderTheme('yellow')
             ->setHeaderRow($header_row_idx)
             ->setCenterTitleRows(array(0, 1))
             ->addMergeCell('A1:' . $last_col . '1')
             ->addMergeCell('A2:' . $last_col . '2')
             ->addLogo(FCPATH . 'assets/img/bpom_logo_excel.png', 0, 0, 4, 2, 40)
             ->addLogo(FCPATH . 'assets/img/limsku-logo.png', 1, 0, 4, 2, 40);
        $xlsx->downloadAs($filename);
    }
}

