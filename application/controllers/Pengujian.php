<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller Pengujian Laboratorium
 * 
 * Menangani Antrean Pengujian (Queue), Self-Assignment, Pemilihan Metode, Dynamic Form Rendering,
 * Penyimpanan Hasil Uji, Transisi Status ("Menunggu Verifikasi"), & Pembentukan Laporan Hasil Uji PDF.
 */
class Pengujian extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Model_Pengujian');
        $this->load->model('Model_Sampel');
        $this->load->model('Model_Metode');
        $this->load->model('Model_Template');
        $this->load->model('Model_Pengguna');
        $this->load->model('Model_Alat');
        $this->load->model('Model_Reagen');
        $this->load->library('Laporan_PDF');
    }

    /**
     * Halaman Antrean Pengujian (Queue)
     * Status sampel: "Menunggu Pengujian"
     */
    public function index()
    {
        $this->antrean();
    }

    public function antrean()
    {
        $this->cek_hak_akses('pengujian_view');

        $this->data['halaman_aktif'] = 'pengujian_antrean';
        $this->data['judul_halaman'] = 'Antrean Pengujian Laboratorium';

        $komoditi_akses = $this->session->userdata('komoditi_akses') ?: array('obat');
        $user_id = $this->session->userdata('user_id');

        $this->data['antrean_sampel'] = $this->Model_Pengujian->ambil_antrean($komoditi_akses);
        $this->data['sedang_diuji']   = $this->Model_Pengujian->ambil_dalam_pengujian($user_id);
        $this->data['sesi_ditolak']   = $this->Model_Pengujian->ambil_sesi_ditolak_penguji($user_id);

        $this->muat_tampilan('pengujian/antrean');
    }

    /**
     * Klaim Sampel Mandiri (Self-Assignment)
     * Redirects to Pemilihan Jenis Pengujian (Step 4)
     * 
     * @param int $sample_id
     */
    public function klaim($sample_id = NULL)
    {
        $this->cek_hak_akses('pengujian_assign');

        $penguji_id = $this->session->userdata('user_id');
        $jenis_pengujian = $this->input->get('jenis', TRUE);
        if ($jenis_pengujian && !in_array($jenis_pengujian, array('Kimia', 'Mikrobiologi'), TRUE)) {
            $jenis_pengujian = NULL;
        }

        // Jika penguji ini sudah memiliki sesi aktif pada sampel ini, arahkan langsung
        $this->db->where('sample_id', $sample_id);
        $this->db->where('penguji_id', $penguji_id);
        $this->db->where('status', 'Sedang Diuji');
        if ($jenis_pengujian) {
            $this->db->where('jenis_pengujian', $jenis_pengujian);
        }
        $sesi_aktif = $this->db->get('testing_sessions')->row_array();
        if ($sesi_aktif) {
            redirect('pengujian/proses_sesi/' . $sesi_aktif['id']);
        }

        if ($this->Model_Pengujian->klaim_sampel($sample_id, $penguji_id, $jenis_pengujian)) {
            $this->catat_audit('ASSIGN', 'Pengujian', array(
                'sample_id'       => $sample_id,
                'penguji_id'      => $penguji_id,
                'jenis_pengujian' => $jenis_pengujian,
                'status'          => 'Sedang Diuji'
            ));

            $this->session->set_flashdata('pesan_sukses', 'Sampel berhasil diambil. Silakan tentukan parameter pengujian.');
            if ($jenis_pengujian) {
                redirect('pengujian/pilih_form/' . $sample_id . '?jenis=' . urlencode($jenis_pengujian));
            } else {
                redirect('pengujian/pilih_jenis/' . $sample_id);
            }
        } else {
            $this->session->set_flashdata('pesan_gagal', 'Gagal mengklaim sampel (slot pengujian untuk bidang ini mungkin sudah diambil atau sampel berstatus tidak aktif).');
            redirect('pengujian/antrean');
        }
    }

    /**
     * STEP 4 — Pemilihan Jenis Pengujian (Kimia / Mikrobiologi)
     * 
     * @param int $sample_id
     */
    public function pilih_jenis($sample_id = NULL)
    {
        $this->cek_hak_akses('pengujian_input');

        $sampel = $this->Model_Sampel->ambil_by_id($sample_id);
        if (!$sampel) {
            show_404();
        }

        if (in_array($sampel['status'], array('Approved / Final', 'Ditolak'))) {
            $this->session->set_flashdata('pesan_gagal', 'Sampel tidak dalam status aktif pengujian.');
            redirect('pengujian/antrean');
        }

        // Ambil sesi yang sudah ada untuk sampel ini agar opsi yang sudah diambil ter-disable
        $this->db->where('sample_id', $sample_id);
        $sesi_list = $this->db->get('testing_sessions')->result_array();
        $sesi_kimia_ada = FALSE;
        $sesi_mikro_ada = FALSE;
        foreach ($sesi_list as $ses) {
            if ($ses['jenis_pengujian'] === 'Kimia' && in_array($ses['status'], array('Sedang Diuji', 'Menunggu Verifikasi', 'Menunggu Approval', 'Approved / Final'))) {
                $sesi_kimia_ada = TRUE;
            }
            if ($ses['jenis_pengujian'] === 'Mikrobiologi' && in_array($ses['status'], array('Sedang Diuji', 'Menunggu Verifikasi', 'Menunggu Approval', 'Approved / Final'))) {
                $sesi_mikro_ada = TRUE;
            }
        }

        if ($this->input->method() === 'post') {
            $jenis_pengujian = $this->input->post('jenis_pengujian', TRUE);
            if (!in_array($jenis_pengujian, array('Kimia', 'Mikrobiologi'), TRUE)) {
                $this->session->set_flashdata('pesan_gagal', 'Jenis pengujian wajib dipilih (Kimia atau Mikrobiologi).');
                redirect('pengujian/pilih_jenis/' . $sample_id);
            }

            if ($jenis_pengujian === 'Kimia' && $sesi_kimia_ada) {
                $this->session->set_flashdata('pesan_gagal', 'Pengujian Kimia untuk sampel ini sudah dibuat atau sedang berjalan.');
                redirect('pengujian/pilih_jenis/' . $sample_id);
            }
            if ($jenis_pengujian === 'Mikrobiologi' && $sesi_mikro_ada) {
                $this->session->set_flashdata('pesan_gagal', 'Pengujian Mikrobiologi untuk sampel ini sudah dibuat atau sedang berjalan.');
                redirect('pengujian/pilih_jenis/' . $sample_id);
            }

            redirect('pengujian/pilih_form/' . $sample_id . '?jenis=' . urlencode($jenis_pengujian));
        }

        $this->data['halaman_aktif']  = 'pengujian_antrean';
        $this->data['judul_halaman']  = 'Pilih Jenis Pengujian';
    
        $this->data['sampel']         = $sampel;
        $this->data['sesi_kimia_ada'] = $sesi_kimia_ada;
        $this->data['sesi_mikro_ada'] = $sesi_mikro_ada;

        $this->muat_tampilan('pengujian/pilih_jenis');
    }

    /**
     * STEP 5 — Pemilihan Multiple Form Template Sesuai Kategori
     * 
     * @param int $sample_id
     */
    /**
     * STEP 5 — Pemilihan Zat Aktif Monografi & Parameter Uji Kritis Sesuai Monografi
     * Workflow: Sampel -> Bidang (Kimia/Mikro) -> Tepat Satu Zat Aktif -> Pilih Parameter Valid Ber-LCP
     *
     * @param int $sample_id
     */
    public function pilih_form($sample_id = NULL)
    {
        $this->cek_hak_akses('pengujian_input');

        $sampel = $this->Model_Sampel->ambil_by_id($sample_id);
        if (!$sampel) {
            show_404();
        }

        $jenis_pengujian = $this->input->get('jenis', TRUE);
        if (!in_array($jenis_pengujian, array('Kimia', 'Mikrobiologi'), TRUE)) {
            $this->session->set_flashdata('pesan_gagal', 'Jenis pengujian tidak valid.');
            redirect('pengujian/pilih_jenis/' . $sample_id);
        }

        $komoditi_sampel = strtolower(trim((string)($sampel['komoditi'] ?? 'obat')));
        $is_pangan   = ($komoditi_sampel === 'pangan');
        $is_kosmetik = ($komoditi_sampel === 'kosmetik');

        // Ambil daftar unik Zat Aktif / Subkategori Indeks Katpang Pangan / Kategori Kosmetik untuk bidang ini
        $pangan_suggested_katpang = '';
        if ($is_pangan) {
            $daftar_zat_aktif = $this->Model_Metode->ambil_daftar_kategori_pangan($jenis_pengujian);

            // Deteksi otomatis saran Indeks Katpang dari atribut kategori sampel yang didaftarkan
            $raw_kat_sampel = trim((string)($sampel['kategori_sampel'] ?? ''));
            if ($raw_kat_sampel === '' && !empty($sampel['atribut_spesifik'])) {
                $sp_attr = json_decode($sampel['atribut_spesifik'], TRUE);
                if (is_array($sp_attr) && !empty($sp_attr['kategori_pangan'])) {
                    $raw_kat_sampel = trim((string)$sp_attr['kategori_pangan']);
                }
            }
            if ($raw_kat_sampel !== '' && !empty($daftar_zat_aktif)) {
                $kat_norm = strtolower(preg_replace('/\s+/', ' ', $raw_kat_sampel));
                if (preg_match('/^\s*(\d+(?:\.\d+)+)/', $kat_norm, $km)) {
                    $tok = ltrim($km[1], '0');
                    $tok_parts = array_map(function ($seg) { return (string)intval($seg); }, explode('.', $km[1]));
                    $tok_canon = implode('.', $tok_parts);
                    foreach ($daftar_zat_aktif as $za_item) {
                        $idx_raw = strtolower(trim((string)($za_item['indeks_katpang'] ?? '')));
                        if ($idx_raw === '' || $idx_raw === '-') continue;
                        foreach (explode('/', $idx_raw) as $sub_idx) {
                            $sub_idx = trim($sub_idx);
                            if (preg_match('/(\d+(?:\.\d+)*)/', $sub_idx, $im)) {
                                $ip = implode('.', array_map(function ($seg) { return (string)intval($seg); }, explode('.', $im[1])));
                                if ($ip === $tok_canon || $ip === $tok) {
                                    $pangan_suggested_katpang = $za_item['nama_zat_aktif'];
                                    break 2;
                                }
                            }
                        }
                    }
                }
            }
        } elseif ($is_kosmetik) {
            $daftar_zat_aktif = $this->Model_Metode->ambil_daftar_kategori_kosmetik($jenis_pengujian);
        } else {
            $daftar_zat_aktif = $this->Model_Metode->ambil_daftar_zat_aktif($jenis_pengujian);
        }

        // Ambil zat aktif terpilih dari query string jika ada
        $zat_aktif_terpilih = $this->input->get('zat_aktif', TRUE);
        $parameter_monografi = array();

        $bentuk_sediaan_hint = !empty($sampel['bentuk_sediaan']) ? $sampel['bentuk_sediaan'] : (!empty($sampel['kemasan']) ? $sampel['kemasan'] : ($sampel['nama_sampel'] ?? ''));

        if (!empty($zat_aktif_terpilih)) {
            if ($is_pangan) {
                $parameter_monografi = $this->Model_Metode->ambil_parameter_pangan_by_kategori($zat_aktif_terpilih, $jenis_pengujian);
            } elseif ($is_kosmetik) {
                $parameter_monografi = $this->Model_Metode->ambil_parameter_kosmetik_by_kategori($zat_aktif_terpilih, $jenis_pengujian);
            } else {
                $parameter_monografi = $this->Model_Metode->ambil_parameter_by_zat_aktif($zat_aktif_terpilih, $jenis_pengujian, $bentuk_sediaan_hint);
            }
        }

        $this->load->model('Model_Template');
        $filter_komoditi_tpl = $is_pangan ? 'pangan' : ($is_kosmetik ? 'kosmetik' : 'obat');
        $daftar_template_bidang = $this->Model_Template->ambil_semua($jenis_pengujian, 'Aktif', $filter_komoditi_tpl);

        // Evaluasi Rekomendasi Pintar (khusus Mikrobiologi: Oral Nonsteril ALT/AKK/E. coli vs Nistatin Potensi vs Antibiotik Lainnya)
        $rekomendasi_mikro = NULL;
        if ($jenis_pengujian === 'Mikrobiologi' && !empty($zat_aktif_terpilih)) {
            $rekomendasi_mikro = Model_Metode::evaluasi_rekomendasi_mikro($zat_aktif_terpilih, $bentuk_sediaan_hint, $sampel['nama_sampel'] ?? '');
        }

        // Mode Ganti Pilihan Sesi (jika diedit dari sesi yang sedang berjalan)
        $session_id = (int)$this->input->get('session_id', TRUE);
        $sesi_edit = NULL;
        $sesi_method_ids = array();
        $sesi_custom_templates = array();

        if ($session_id > 0) {
            $sesi_edit = $this->Model_Pengujian->ambil_sesi_by_id($session_id);
            if ($sesi_edit && $sesi_edit['penguji_id'] == $this->session->userdata('user_id') && $sesi_edit['status'] === 'Sedang Diuji') {
                $existing_items = $this->Model_Pengujian->ambil_hasil_by_session($session_id);
                foreach ($existing_items as $ei) {
                    if (!empty($ei['method_id'])) {
                        $sesi_method_ids[] = (int)$ei['method_id'];
                        if (!empty($ei['template_id'])) {
                            $sesi_custom_templates[(int)$ei['method_id']] = (int)$ei['template_id'];
                        }
                    }
                }
                // Jika belum ada zat aktif di URL, gunakan zat aktif dari sesi yang sedang berjalan
                if (empty($zat_aktif_terpilih) && !empty($existing_items[0])) {
                    if ($is_pangan && !empty($existing_items[0]['data_hasil'])) {
                        $dh0 = json_decode($existing_items[0]['data_hasil'], TRUE);
                        $pm_id0 = isset($dh0['_meta_pangan']['pangan_method_id']) ? (int)$dh0['_meta_pangan']['pangan_method_id'] : 0;
                        if ($pm_id0 > 0) {
                            $pm0 = $this->Model_Metode->ambil_pangan_by_id($pm_id0);
                            if ($pm0 && !empty($pm0['nama_zat_aktif'])) {
                                $zat_aktif_terpilih = $pm0['nama_zat_aktif'];
                                $parameter_monografi = $this->Model_Metode->ambil_parameter_pangan_by_kategori($zat_aktif_terpilih, $jenis_pengujian);
                            }
                        }
                    } elseif (!$is_pangan && !$is_kosmetik && !empty($existing_items[0]['nama_zat_aktif'])) {
                        $zat_aktif_terpilih = $existing_items[0]['nama_zat_aktif'];
                        $parameter_monografi = $this->Model_Metode->ambil_parameter_by_zat_aktif($zat_aktif_terpilih, $jenis_pengujian, $bentuk_sediaan_hint);
                        if ($jenis_pengujian === 'Mikrobiologi') {
                            $rekomendasi_mikro = Model_Metode::evaluasi_rekomendasi_mikro($zat_aktif_terpilih, $bentuk_sediaan_hint, $sampel['nama_sampel'] ?? '');
                        }
                    }
                }
            } else {
                $session_id = 0;
            }
        }

        $this->data['halaman_aktif']          = 'pengujian_antrean';
        $this->data['judul_halaman']          = 'Pilih Zat Aktif & Parameter Monografi (' . $jenis_pengujian . ')';
        
        $this->data['sampel']                   = $sampel;
        $this->data['jenis_pengujian']          = $jenis_pengujian;
        $this->data['daftar_zat_aktif']         = $daftar_zat_aktif;
        $this->data['zat_aktif_terpilih']       = $zat_aktif_terpilih;
        $this->data['pangan_suggested_katpang'] = $pangan_suggested_katpang;
        $this->data['parameter_monografi']    = $parameter_monografi;
        $this->data['daftar_template_bidang'] = $daftar_template_bidang;
        $this->data['rekomendasi_mikro']      = $rekomendasi_mikro;
        $this->data['session_id_edit']        = $session_id;
        $this->data['sesi_edit']              = $sesi_edit;
        $this->data['sesi_method_ids']        = $sesi_method_ids;
        $this->data['sesi_custom_templates']  = $sesi_custom_templates;
        $this->data['daftar_master_bidang']   = $this->Model_Metode->ambil_master_parameter_untuk_picker($jenis_pengujian, NULL, 300);

        $this->muat_tampilan('pengujian/pilih_form');
    }

    /**
     * STEP 6 & 7 — Inisialisasi Sesi Pengujian Berdasarkan Parameter Monografi Terpilih
     * Memastikan 1 sesi = 1 Zat Aktif utama, dan setiap parameter terpilih memiliki template LCP yang valid.
     * 
     * @param int $sample_id
     */
    public function mulai_sesi($sample_id = NULL)
    {
        $this->cek_hak_akses('pengujian_input');

        if ($this->input->method() !== 'post') {
            redirect('pengujian/antrean');
        }

        $sampel = $this->Model_Sampel->ambil_by_id($sample_id);
        if (!$sampel) {
            show_404();
        }

        $jenis_pengujian   = $this->input->post('jenis_pengujian', TRUE);
        $nama_zat_aktif    = $this->input->post('nama_zat_aktif', TRUE);
        $selected_methods  = $this->input->post('method_ids', TRUE);

        // 1. Validasi Bidang Pengujian
        if (empty($jenis_pengujian) || !in_array($jenis_pengujian, array('Kimia', 'Mikrobiologi'), TRUE)) {
            $this->session->set_flashdata('pesan_gagal', 'Jenis pengujian wajib dipilih secara valid.');
            redirect('pengujian/pilih_jenis/' . $sample_id);
        }

        // 2. Validasi Tepat Satu Zat Aktif Per Sesi
        if (empty($nama_zat_aktif)) {
            $this->session->set_flashdata('pesan_gagal', 'Satu sampel wajib memilih tepat satu zat aktif utama per sesi pengujian.');
            redirect('pengujian/pilih_form/' . $sample_id . '?jenis=' . urlencode($jenis_pengujian));
        }

        // 3. Validasi Minimal 1 Parameter Dipilih
        if (empty($selected_methods) || !is_array($selected_methods)) {
            $this->session->set_flashdata('pesan_gagal', 'Anda wajib memilih minimal 1 parameter uji kritis monografi.');
            redirect('pengujian/pilih_form/' . $sample_id . '?jenis=' . urlencode($jenis_pengujian) . '&zat_aktif=' . urlencode($nama_zat_aktif));
        }

        $custom_template_ids = $this->input->post('custom_template_ids', TRUE);
        if (!is_array($custom_template_ids)) {
            $custom_template_ids = array();
        }

        // 4. Validasi Eksplisit: Setiap parameter wajib cocok dengan Zat Aktif, Bidang, dan memiliki mapping LCP valid
        $valid_items_to_create = array();

        $komoditi_sampel = strtolower(trim((string)($sampel['komoditi'] ?? 'obat')));
        $is_pangan   = ($komoditi_sampel === 'pangan');
        $is_kosmetik = ($komoditi_sampel === 'kosmetik');

        foreach ($selected_methods as $m_id) {
            if ($is_pangan) {
                $metode_item = $this->Model_Metode->ambil_pangan_by_id($m_id);
            } elseif ($is_kosmetik) {
                $metode_item = $this->Model_Metode->ambil_kosmetik_by_id($m_id);
            } else {
                $metode_item = $this->Model_Metode->ambil_by_id($m_id);
            }

            if (!$metode_item) {
                $this->session->set_flashdata('pesan_gagal', 'Metode tidak ditemukan dalam database.');
                redirect('pengujian/pilih_form/' . $sample_id . '?jenis=' . urlencode($jenis_pengujian) . '&zat_aktif=' . urlencode($nama_zat_aktif));
            }

            // Validasi konsistensi Zat Aktif (izinkan parameter lintas zat aktif seperti EG/DEG: MET-OB-EG-01, MET-OB-DEG-01)
            $kode_metode_item = strtoupper(trim((string)($metode_item['kode_metode'] ?? '')));
            $is_cross_param   = in_array($kode_metode_item, array('MET-OB-EG-01', 'MET-OB-DEG-01'), true);
            if ($jenis_pengujian !== 'Mikrobiologi' && !$is_cross_param && trim(preg_replace('/\s+/', ' ', (string)$metode_item['nama_zat_aktif'])) !== trim(preg_replace('/\s+/', ' ', (string)$nama_zat_aktif))) {
                $this->session->set_flashdata('pesan_gagal', 'Seluruh parameter dalam 1 sesi harus berasal dari zat aktif yang sama (' . html_escape($nama_zat_aktif) . ').');
                redirect('pengujian/pilih_form/' . $sample_id . '?jenis=' . urlencode($jenis_pengujian) . '&zat_aktif=' . urlencode($nama_zat_aktif));
            }

            // Validasi kecocokan bidang
            if ($metode_item['bidang_pengujian'] !== $jenis_pengujian) {
                $this->session->set_flashdata('pesan_gagal', 'Parameter bertentangan dengan bidang pengujian sesi (' . html_escape($jenis_pengujian) . ').');
                redirect('pengujian/pilih_form/' . $sample_id . '?jenis=' . urlencode($jenis_pengujian) . '&zat_aktif=' . urlencode($nama_zat_aktif));
            }

            // Dapatkan template_id: Prioritaskan template yang dipilih/di-override oleh Analis, jika tidak ada fallback ke template default metode
            $custom_val = isset($custom_template_ids[$m_id]) ? (int)$custom_template_ids[$m_id] : 0;
            $chosen_template_id = ($custom_val > 0) ? $custom_val : (!empty($metode_item['template_id']) ? (int)$metode_item['template_id'] : NULL);

            if (empty($chosen_template_id)) {
                $this->session->set_flashdata('pesan_gagal', 'Parameter "' . html_escape($metode_item['parameter_uji']) . '" belum memiliki form LCP. Silakan pilih form LCP yang sesuai.');
                redirect('pengujian/pilih_form/' . $sample_id . '?jenis=' . urlencode($jenis_pengujian) . '&zat_aktif=' . urlencode($nama_zat_aktif));
            }

            // Validasi keamanan: pastikan template valid, aktif, dan cocok dengan kategori bidang
            $this->load->model('Model_Template');
            $tpl_check = $this->Model_Template->ambil_by_id($chosen_template_id);
            if (!$tpl_check || $tpl_check['status'] !== 'Aktif' || $tpl_check['kategori'] !== $jenis_pengujian) {
                $this->session->set_flashdata('pesan_gagal', 'Template LCP yang dipilih untuk parameter "' . html_escape($metode_item['parameter_uji']) . '" tidak valid atau tidak cocok dengan bidang ' . html_escape($jenis_pengujian) . '.');
                redirect('pengujian/pilih_form/' . $sample_id . '?jenis=' . urlencode($jenis_pengujian) . '&zat_aktif=' . urlencode($nama_zat_aktif));
            }

            $item_payload = array(
                'method_id'   => ($is_pangan || $is_kosmetik) ? NULL : $metode_item['id'],
                'template_id' => $chosen_template_id
            );
            if ($is_pangan) {
                $item_payload['initial_data'] = json_encode(array(
                    '_meta_pangan' => array(
                        'pangan_method_id'   => (int)$metode_item['id'],
                        'indeks_katpang'     => $metode_item['indeks_katpang'] ?? '',
                        'kategori_pangan'    => $metode_item['kategori_pangan'] ?? '',
                        'jenis_pangan'       => $metode_item['jenis_pangan'] ?? '',
                        'parameter_uji'      => $metode_item['parameter_uji'] ?? '',
                        'metode_analisa'     => $metode_item['metode_analisa'] ?? '',
                        'syarat_batas'       => $metode_item['syarat_batas'] ?? '',
                        'referensi_regulasi' => $metode_item['referensi_regulasi'] ?? ''
                    )
                ), JSON_UNESCAPED_UNICODE);
            } elseif ($is_kosmetik) {
                $item_payload['initial_data'] = json_encode(array(
                    '_meta_pangan' => array(
                        'kosmetik_method_id' => (int)$metode_item['id'],
                        'parameter_uji'      => $metode_item['parameter_uji'] ?? '',
                        'metode_analisa'     => $metode_item['kelompok_uji'] ?? '',
                        'syarat_batas'       => '',
                        'referensi_regulasi' => $metode_item['jenis_pengawasan'] ?? ''
                    )
                ), JSON_UNESCAPED_UNICODE);
            }
            $valid_items_to_create[] = $item_payload;
        }

        $penguji_id = $this->session->userdata('user_id');
        $session_id_edit = (int)$this->input->post('session_id', TRUE);

        // Jika mode UPDATE/GANTI pada sesi yang sudah berjalan
        if ($session_id_edit > 0) {
            $sesi_check = $this->Model_Pengujian->ambil_sesi_by_id($session_id_edit);
            if ($sesi_check && $sesi_check['penguji_id'] == $penguji_id && $sesi_check['status'] === 'Sedang Diuji') {
                if ($this->Model_Pengujian->perbarui_sesi_pengujian($session_id_edit, $valid_items_to_create)) {
                    $this->catat_audit('UPDATE_TESTING_SESSION_CONFIG', 'Pengujian', array(
                        'testing_session_id' => $session_id_edit,
                        'sample_id'          => $sample_id,
                        'jenis_pengujian'    => $jenis_pengujian,
                        'nama_zat_aktif'     => $nama_zat_aktif,
                        'parameter_count'    => count($valid_items_to_create),
                        'penguji_id'         => $penguji_id
                    ));

                    $this->session->set_flashdata('pesan_sukses', 'Pilihan zat aktif & form LCP parameter berhasil diperbarui. Seluruh data hasil pengujian yang relevan tetap tersimpan dan tidak hilang.');
                    redirect('pengujian/proses_sesi/' . $session_id_edit);
                    return;
                } else {
                    $this->session->set_flashdata('pesan_gagal', 'Gagal memperbarui konfigurasi sesi pengujian.');
                    redirect('pengujian/proses_sesi/' . $session_id_edit);
                    return;
                }
            }
        }

        // Mode INSERT SESI BARU
        $session_id = $this->Model_Pengujian->buat_sesi_pengujian($sample_id, $penguji_id, $jenis_pengujian, $valid_items_to_create);

        if ($session_id) {
            $this->catat_audit('START_TESTING_SESSION', 'Pengujian', array(
                'testing_session_id' => $session_id,
                'sample_id'          => $sample_id,
                'jenis_pengujian'    => $jenis_pengujian,
                'nama_zat_aktif'     => $nama_zat_aktif,
                'parameter_count'    => count($valid_items_to_create),
                'penguji_id'         => $penguji_id
            ));

            $this->session->set_flashdata('pesan_sukses', 'Sesi pengujian (' . $jenis_pengujian . ' - ' . html_escape($nama_zat_aktif) . ') berhasil dimulai dengan ' . count($valid_items_to_create) . ' parameter monografi.');
            redirect('pengujian/proses_sesi/' . $session_id);
        } else {
            $this->session->set_flashdata('pesan_gagal', 'Gagal membuat sesi pengujian.');
            redirect('pengujian/antrean');
        }
    }

    /**
     * Halaman Pengisian Hasil Multiple Form Sesi Pengujian (LCP)
     * Terintegrasi dengan Master Alat Laboratorium & Master Reagen
     * 
     * @param int $session_id
     */
    public function proses_sesi($session_id = NULL)
    {
        $this->cek_hak_akses('pengujian_input');

        $sesi = $this->Model_Pengujian->ambil_sesi_by_id($session_id);
        if (!$sesi) {
            show_404();
        }

        // Ownership & authorization check
        if ($sesi['penguji_id'] != $this->session->userdata('user_id')) {
            $this->session->set_flashdata('pesan_gagal', 'Anda tidak berhak mengakses sesi pengujian ini (ownership mismatch).');
            redirect('pengujian/antrean');
        }

        $forms = $this->Model_Pengujian->ambil_hasil_by_session($session_id);

        if ($this->input->method() === 'post') {
            $forms_input = $this->input->post('forms', TRUE);
            if (!is_array($forms_input)) {
                $forms_input = array();
            }

            $uploaded_lampiran = $this->_process_uploaded_form_files($session_id, $forms_input);

            $aksi_simpan = $this->input->post('aksi_simpan', TRUE);
            $is_draft = ($aksi_simpan === 'draft');
            $is_ajax = $this->input->is_ajax_request();

            // Wajib pilih minimal 1 alat laboratorium untuk seluruh komoditi Kimia (Mikrobiologi tidak wajib)
            $is_kimia_sesi = (stripos((string)($sesi['jenis_pengujian'] ?? ''), 'mikro') === FALSE);
            if (!$is_draft && $is_kimia_sesi) {
                $missing_alat_forms = array();
                foreach ($forms as $fm_idx => $fm_row) {
                    $fm_id = $fm_row['id'];
                    $alat_sel = isset($forms_input[$fm_id]['alat_ids']) && is_array($forms_input[$fm_id]['alat_ids'])
                        ? array_filter($forms_input[$fm_id]['alat_ids'], function($v) { return trim((string)$v) !== ''; })
                        : array();
                    if (empty($alat_sel)) {
                        $missing_alat_forms[] = 'Form #' . ($fm_idx + 1) . (!empty($fm_row['parameter_uji']) ? ' (' . $fm_row['parameter_uji'] . ')' : '');
                    }
                }
                if (!empty($missing_alat_forms)) {
                    $err_msg = 'Alat laboratorium wajib dipilih minimal 1 alat untuk pengujian Kimia sebelum dikirim ke verifikasi (' . implode(', ', $missing_alat_forms) . ').';
                    if ($is_ajax) {
                        return $this->output
                            ->set_status_header(422)
                            ->set_content_type('application/json')
                            ->set_output(json_encode(array(
                                'status'    => 'error',
                                'message'   => $err_msg,
                                'csrf_hash' => $this->security->get_csrf_hash()
                            )));
                    }
                    $this->session->set_flashdata('pesan_gagal', $err_msg);
                    redirect('pengujian/proses_sesi/' . $session_id);
                    return;
                }
            }

            if ($this->Model_Pengujian->simpan_hasil_sesi($session_id, $forms_input, $is_draft)) {
                if ($is_draft) {
                    $this->catat_audit('DRAFT_SESSION_RESULTS', 'Pengujian', array(
                        'testing_session_id' => $session_id,
                        'sample_id'          => $sesi['sample_id'],
                        'status'             => 'Sedang Diuji (Tersimpan Sementara)'
                    ));

                    if ($is_ajax) {
                        return $this->output
                            ->set_content_type('application/json')
                            ->set_output(json_encode(array(
                                'status'         => 'success',
                                'message'        => 'Progres pengujian berhasil disimpan sementara pada ' . date('H:i:s') . ' WIB.',
                                'waktu'          => date('d/m/Y H:i:s'),
                                'csrf_hash'      => $this->security->get_csrf_hash(),
                                'lampiran_files' => $uploaded_lampiran
                            )));
                    }

                    $this->session->set_flashdata('pesan_sukses', 'Progres pengujian berhasil disimpan sementara. Anda dapat melanjutkan pengisian kapan saja tanpa khawatir data hilang.');
                    redirect('pengujian/proses_sesi/' . $session_id);
                } else {
                    $this->catat_audit('SAVE_SESSION_RESULTS', 'Pengujian', array(
                        'testing_session_id' => $session_id,
                        'sample_id'          => $sesi['sample_id'],
                        'status'             => 'Menunggu Verifikasi'
                    ));

                    if ($is_ajax) {
                        return $this->output
                            ->set_content_type('application/json')
                            ->set_output(json_encode(array(
                                'status'       => 'success',
                                'message'      => 'Seluruh lembar LCP berhasil disimpan dan diteruskan ke Penyelia.',
                                'redirect_url' => site_url('pengujian/detail_sesi/' . $session_id)
                            )));
                    }

                    $this->session->set_flashdata('pesan_sukses', 'Seluruh lembar LCP parameter monografi berhasil disimpan beserta pencatatan alat & reagen, dan diteruskan ke Penyelia (Menunggu Verifikasi).');
                    redirect('pengujian/detail_sesi/' . $session_id);
                }
            } else {
                if ($is_ajax) {
                    return $this->output
                        ->set_status_header(500)
                        ->set_content_type('application/json')
                        ->set_output(json_encode(array(
                            'status'  => 'error',
                            'message' => 'Gagal menyimpan hasil pengujian sesi.'
                        )));
                }
                $this->session->set_flashdata('pesan_gagal', 'Gagal menyimpan hasil pengujian sesi.');
            }
        }

        // Master Alat, Reagen, dan Baku aktif untuk dipilih pada LCP
        $daftar_alat   = $this->Model_Alat->ambil_semua();
        $daftar_reagen = $this->Model_Reagen->ambil_aktif();
        $this->load->model('Model_Template');
        $this->load->model('Model_Baku');
        $this->load->model('Model_Metode');
        $daftar_template_bidang = $this->Model_Template->ambil_aktif($sesi['jenis_pengujian']);
        $daftar_baku   = $this->Model_Baku->ambil_semua();
        $daftar_master_bidang = $this->Model_Metode->ambil_master_parameter_untuk_picker($sesi['jenis_pengujian'], NULL, 300);

        $this->data['halaman_aktif']          = 'pengujian_antrean';
        $this->data['judul_halaman']          = 'Pelaksanaan Sesi Pengujian (' . $sesi['jenis_pengujian'] . ')';
        $this->data['sesi']                   = $sesi;
        $this->data['forms']                  = $forms;
        $this->data['hasil_forms']            = $forms;
        $this->data['daftar_alat']            = $daftar_alat;
        $this->data['daftar_reagen']          = $daftar_reagen;
        $this->data['daftar_baku']            = $daftar_baku;
        $this->data['daftar_template_bidang']    = $daftar_template_bidang;
        $this->data['daftar_master_bidang']      = $daftar_master_bidang;
        $this->data['opsi_kromatografi_pangan']  = $this->Model_Metode->ambil_opsi_kromatografi_pangan();

        $this->muat_tampilan($this->_resolve_proses_sesi_view($sesi));
    }

    /**
     * Pilih view proses_sesi terpisah per komoditi & bidang (Kimia / Mikrobiologi)
     */
    private function _resolve_proses_sesi_view($sesi) {
        $jenis = strtolower((string)($sesi['jenis_pengujian'] ?? ''));
        $kom   = strtolower((string)($sesi['komoditi'] ?? ''));
        $is_mikro = (strpos($jenis, 'mikro') !== false);

        if (strpos($kom, 'kosmetik') !== false) {
            $slug = $is_mikro ? 'mikro_kosmetik' : 'kosmetik';
        } elseif (strpos($kom, 'pangan') !== false) {
            $slug = $is_mikro ? 'mikro_pangan' : 'pangan';
        } elseif (strpos($kom, 'tradisional') !== false || strpos($kom, 'suplemen') !== false || strpos($kom, 'jamu') !== false || strpos($kom, 'ot') !== false) {
            $slug = $is_mikro ? 'mikro_ot_suplemen' : 'ot_suplemen';
        } elseif (strpos($kom, 'obat') !== false) {
            $slug = $is_mikro ? 'mikro_obat' : 'obat';
        } else {
            $slug = $is_mikro ? 'mikro' : '';
        }

        if ($slug !== '' && file_exists(APPPATH . 'views/pengujian/proses_sesi_' . $slug . '.php')) {
            return 'pengujian/proses_sesi_' . $slug;
        }
        return 'pengujian/proses_sesi';
    }

    /**
     * AJAX Pencarian Master Data Parameter Pengujian (Poin 11)
     */
    public function ajax_cari_master_parameter()
    {
        $this->cek_hak_akses('pengujian_input');
        $bidang = $this->input->get('bidang', TRUE) ?: 'Mikrobiologi';
        $q = $this->input->get('q', TRUE);
        $this->load->model('Model_Metode');
        $items = $this->Model_Metode->ambil_master_parameter_untuk_picker($bidang, $q, 150);
        header('Content-Type: application/json');
        echo json_encode(array('status' => 'success', 'data' => $items));
        exit;
    }

    /**
     * Menambahkan Parameter Pengujian dari Master Data ke Sesi Aktif (Poin 11)
     *
     * @param int $session_id
     */
    public function tambah_parameter_sesi($session_id = NULL)
    {
        $this->cek_hak_akses('pengujian_input');
        $session_id = (int)$session_id;
        $sesi = $this->Model_Pengujian->ambil_sesi_by_id($session_id);
        if (!$sesi || !in_array($sesi['status'], array('Sedang Diuji', 'Ditolak'), TRUE)) {
            $this->session->set_flashdata('pesan_gagal', 'Sesi pengujian tidak ditemukan atau tidak aktif.');
            redirect('pengujian/antrean');
        }

        if ($sesi['penguji_id'] != $this->session->userdata('user_id')) {
            $this->session->set_flashdata('pesan_gagal', 'Anda tidak memiliki hak akses mengubah sesi penguji lain.');
            redirect('pengujian/proses_sesi/' . $session_id);
        }

        $method_id   = (int)$this->input->post('method_id', TRUE);
        $template_id = (int)$this->input->post('template_id', TRUE);

        if ($method_id <= 0) {
            $this->session->set_flashdata('pesan_gagal', 'Parameter pengujian belum dipilih.');
            redirect('pengujian/proses_sesi/' . $session_id);
        }

        $res_id = $this->Model_Pengujian->tambah_parameter_ke_sesi($session_id, $method_id, $template_id > 0 ? $template_id : NULL);
        if ($res_id) {
            $this->load->model('Model_Metode');
            $metode = $this->Model_Metode->ambil_by_id($method_id);
            $param_nama = $metode ? $metode['parameter_uji'] : 'Baru';
            $this->catat_audit('ADD_PARAMETER_TO_SESSION', 'Pengujian', array(
                'testing_session_id' => $session_id,
                'method_id'          => $method_id,
                'test_result_id'     => $res_id
            ));
            $this->session->set_flashdata('pesan_sukses', 'Parameter \"' . html_escape($param_nama) . '\" berhasil ditambahkan ke sesi pengujian ini.');
        } else {
            $this->session->set_flashdata('pesan_gagal', 'Gagal menambahkan parameter ke sesi pengujian.');
        }

        redirect('pengujian/proses_sesi/' . $session_id);
    }

    /**
     * Halaman Detail Sesi Pengujian
     * 
     * @param int $session_id
     */
    public function detail_sesi($session_id = NULL)
    {
        $this->cek_hak_akses('laporan_view');

        $session_id = (int)$session_id;
        if ($session_id <= 0) {
            show_404();
        }

        $sesi = $this->Model_Pengujian->ambil_sesi_by_id($session_id);
        if (!$sesi) {
            // Cek apakah parameter yang diberikan adalah ID sampel (bukan ID sesi)
            $sampel = $this->Model_Sampel->ambil_by_id($session_id);
            if ($sampel) {
                // Sampel ditemukan, alihkan ke halaman Tinjauan LHU Sampel (yang memuat seluruh sesi dan CP)
                redirect('pengujian/tinjauan_lhu/' . $session_id);
                return;
            }
            show_404();
        }

        $forms = $this->Model_Pengujian->ambil_hasil_by_session($session_id);

        $this->data['halaman_aktif'] = 'pengujian_riwayat';
        $this->data['judul_halaman'] = 'Detail Sesi Pengujian: ' . html_escape($sesi['nama_sampel']);
        $this->data['sesi']          = $sesi;
        $this->data['forms']         = $forms;
        $this->data['daftar_alat']   = $this->Model_Alat->ambil_semua();
        $this->data['daftar_reagen'] = $this->Model_Reagen->ambil_semua();

        $this->muat_tampilan('pengujian/detail_sesi');
    }

    /**
     * Halaman Pengisian Form Pengujian Dinamis (Legacy compatibility wrapper)
     * 
     * @param int $sample_id
     */
    public function proses($sample_id = NULL)
    {
        $sesi = $this->Model_Pengujian->ambil_sesi_by_sample($sample_id);
        if ($sesi) {
            redirect('pengujian/proses_sesi/' . $sesi['id']);
        }

        $this->pilih_jenis($sample_id);
    }

    /**
     * Halaman Riwayat Hasil Pengujian / Laporan
     * Dapat diakses oleh semua role dengan permission laporan_view.
     * Penguji (pengujian_input) hanya melihat riwayat miliknya sendiri.
     * Role lain dengan laporan_view melihat seluruh data.
     */
    public function riwayat()
    {
        $this->cek_hak_akses('laporan_view');

        $komoditi_session   = $this->session->userdata('komoditi_aktif') ?: 'obat';
        $is_admin_workspace = ($komoditi_session === 'admin');

        if ($is_admin_workspace) {
            $komoditi = $this->input->get('komoditi', TRUE) ?: 'semua';
        } else {
            $komoditi = $this->input->get('komoditi', TRUE) ?: $komoditi_session;
        }

        $this->data['halaman_aktif']      = 'pengujian_riwayat';
        $this->data['judul_halaman']      = 'Riwayat Hasil Uji';
        $this->data['komoditi_aktif']     = $komoditi;
        $this->data['is_admin_workspace'] = $is_admin_workspace;

        // Filter: Penguji (permission pengujian_input) hanya melihat riwayat miliknya.
        // Role dengan laporan_view tapi bukan penguji operasional melihat semua data.
        $penguji_id = NULL;
        $role_id    = $this->session->userdata('role_id');
        $is_penguji = $this->Model_Hak_Akses->memiliki_akses($role_id, 'pengujian_input')
                   && !$this->Model_Hak_Akses->memiliki_akses($role_id, 'pengujian_verify')
                   && !$this->Model_Hak_Akses->memiliki_akses($role_id, 'pengujian_approve');
        if ($is_penguji) {
            $penguji_id = $this->session->userdata('user_id');
        }

        $this->data['daftar_hasil'] = $this->Model_Pengujian->ambil_semua_hasil($penguji_id, 1000, 0, $komoditi);

        $this->muat_tampilan('pengujian/riwayat');
    }

    /**
     * Detail Hasil Pengujian & Dokumen Laporan
     * 
     * @param int $test_id
     */
    public function detail($test_id = NULL)
    {
        $this->cek_hak_akses('laporan_view');

        $hasil = $this->Model_Pengujian->ambil_hasil_by_id($test_id);
        if (!$hasil) {
            show_404();
        }

        $this->data['halaman_aktif'] = 'pengujian_riwayat';
        $this->data['judul_halaman'] = 'Detail Hasil Pengujian: ' . html_escape($hasil['nama_sampel']);
        
        $this->data['hasil']         = $hasil;

        $this->muat_tampilan('pengujian/detail');
    }

    /**
     * Unduh / Tampilkan File Laporan Hasil Uji PDF
     * 
     * @param int $test_id
     */
    public function download_pdf($test_id = NULL)
    {
        $this->cek_hak_akses('laporan_view');

        $hasil = $this->Model_Pengujian->ambil_hasil_by_id($test_id);
        if (!$hasil) {
            show_404();
        }

        // Strict Status Audit: PDF final hanya dapat di-download jika status sudah Approved / Final
        if ($hasil['status'] !== 'Approved / Final') {
            $this->session->set_flashdata('pesan_gagal', 'Laporan PDF final hanya dapat diunduh untuk pengujian yang berstatus "Approved / Final".');
            redirect('pengujian/riwayat');
        }

        if (empty($hasil['file_laporan'])) {
            $this->session->set_flashdata('pesan_gagal', 'File laporan PDF belum terbentuk atau tidak ditemukan.');
            redirect('pengujian/riwayat');
        }

        $full_path = FCPATH . $hasil['file_laporan'];
        if (!file_exists($full_path)) {
            $this->session->set_flashdata('pesan_gagal', 'File PDF tidak ditemukan di server.');
            redirect('pengujian/riwayat');
        }

        $this->catat_audit('DOWNLOAD_REPORT', 'Pengujian', array(
            'test_id'   => $test_id,
            'file_name' => basename($full_path)
        ));

        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . basename($full_path) . '"');
        header('Content-Length: ' . filesize($full_path));
        readfile($full_path);
        exit;
    }

    /**
     * Unduh / Tampilkan File Laporan Hasil Uji PDF untuk Sesi Pengujian
     * 
     * @param int $session_id
     */
    public function download_pdf_sesi($session_id = NULL)
    {
        $this->cek_hak_akses('laporan_view');

        $sesi = $this->Model_Pengujian->ambil_sesi_by_id($session_id);
        if (!$sesi) {
            show_404();
        }

        if ($sesi['status'] !== 'Approved / Final') {
            $this->session->set_flashdata('pesan_gagal', 'Laporan PDF final hanya dapat diunduh untuk sesi pengujian yang berstatus "Approved / Final".');
            redirect('pengujian/riwayat');
        }

        $forms = $this->Model_Pengujian->ambil_hasil_by_session($session_id);
        $file_laporan = NULL;
        foreach ($forms as $f) {
            if (!empty($f['file_laporan'])) {
                $file_laporan = $f['file_laporan'];
                break;
            }
        }

        if (empty($file_laporan) || !file_exists(FCPATH . $file_laporan)) {
            $sampel_info   = $this->Model_Sampel->ambil_by_id($sesi['sample_id']);
            $penguji_info  = $this->Model_Pengguna->ambil_by_id($sesi['penguji_id']);
            $verifier_info = $this->Model_Pengguna->ambil_by_id($sesi['verifier_id']);
            $approver_info = $this->Model_Pengguna->ambil_by_id($sesi['approver_id']);

            $pdf_dir  = FCPATH . 'uploads/laporan/';
            $pdf_name = 'LHU_FINAL_' . $sesi['sample_id'] . '_SESI' . $session_id . '_' . time() . '.pdf';
            $pdf_path = $pdf_dir . $pdf_name;

            try {
                $pdf_gen = new Laporan_PDF();
                $pdf_gen->buat_laporan_sesi($sampel_info, $sesi, $forms, $penguji_info, $verifier_info, $approver_info, $pdf_path);
                $file_laporan = 'uploads/laporan/' . $pdf_name;
                $this->Model_Pengujian->update_file_laporan_sesi($session_id, $file_laporan);
            } catch (Exception $e) {
                log_message('error', 'Gagal membuat PDF sesi: ' . $e->getMessage());
            }
        }

        $full_path = FCPATH . $file_laporan;
        if (!file_exists($full_path)) {
            $this->session->set_flashdata('pesan_gagal', 'File PDF tidak ditemukan di server.');
            redirect('pengujian/riwayat');
        }

        $this->catat_audit('DOWNLOAD_REPORT_SESSION', 'Pengujian', array(
            'session_id' => $session_id,
            'file_name'  => basename($full_path)
        ));

        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . basename($full_path) . '"');
        header('Content-Length: ' . filesize($full_path));
        readfile($full_path);
        exit;
    }

    /**
     * FASE 4 — Unduh / Tampilkan File Laporan Hasil Uji (LHU) PDF Final Gabungan Tingkat Sampel
     *
     * @param int $sample_id
     * @param string $mode 'inline' (preview) atau 'download' (unduh file)
     */
    public function download_pdf_sampel($sample_id = NULL, $mode = 'inline')
    {
        $this->cek_hak_akses('laporan_view');

        $sample_id = (int)$sample_id;
        if ($sample_id <= 0) {
            show_404();
        }

        $allowed_modes = array('inline', 'download');
        if (!in_array($mode, $allowed_modes, TRUE)) {
            $mode = 'inline';
        }

        $sampel = $this->Model_Sampel->ambil_by_id($sample_id);
        if (!$sampel) {
            show_404();
        }

        if ($sampel['status'] !== 'Approved / Final') {
            $this->session->set_flashdata('pesan_gagal', 'LHU PDF Final hanya dapat diakses setelah sampel disetujui Manajer Teknis (status "Approved / Final").');
            redirect('pengujian/tinjauan_lhu/' . $sample_id);
        }

        $serumpun_ids = $this->Model_Pengujian->ambil_sample_ids_serumpun($sample_id);

        // Cari file LHU dari test_results milik sampel atau sampel serumpun
        $this->db->select('file_laporan');
        $this->db->from('test_results');
        $this->db->where_in('sample_id', $serumpun_ids);
        $this->db->where('file_laporan IS NOT NULL', NULL, FALSE);
        $this->db->order_by('id', 'DESC');
        $row_laporan = $this->db->get()->row_array();

        $file_laporan = !empty($row_laporan['file_laporan']) ? $row_laporan['file_laporan'] : NULL;
        $full_path = !empty($file_laporan) ? FCPATH . $file_laporan : NULL;

        if (!$full_path || !file_exists($full_path) || filesize($full_path) === 0) {
            // Auto-generate LHU PDF final jika file belum tersedia
            require_once APPPATH . 'libraries/Laporan_PDF.php';
            $pdf_gen = new Laporan_PDF();

            $this->db->select('ts.*, u.nama_lengkap as nama_penguji, u.nip as nip_penguji, uv.nama_lengkap as nama_verifier, uv.nip as nip_verifier');
            $this->db->from('testing_sessions ts');
            $this->db->join('users u', 'u.id = ts.penguji_id', 'left');
            $this->db->join('users uv', 'uv.id = ts.verifier_id', 'left');
            $this->db->where_in('ts.sample_id', $serumpun_ids);
            $sesi_rows = $this->db->get()->result_array();

            if (!empty($sesi_rows)) {
                foreach ($sesi_rows as &$sr) {
                    $sr['forms'] = $this->Model_Pengujian->ambil_hasil_by_session($sr['id']);
                }
                unset($sr);

                $approver_id = !empty($sampel['updated_by']) ? $sampel['updated_by'] : 5;
                $approver_user = $this->db->get_where('users', ['id' => $approver_id])->row_array();

                $kd_clean = preg_replace('/[^A-Za-z0-9_\-]/', '_', (!empty($sampel['kode_sampel_manual']) ? $sampel['kode_sampel_manual'] : 'SMP_' . $sample_id));
                $pdf_name = 'LHU_FINAL_' . $kd_clean . '_SMP' . $sample_id . '_' . time() . '.pdf';
                $pdf_rel_path = 'uploads/laporan/' . $pdf_name;
                $full_path = FCPATH . $pdf_rel_path;

                try {
                    $pdf_gen->buat_laporan_sampel($sampel, $sesi_rows, $approver_user, $full_path, 'F');
                    $this->db->where_in('sample_id', $serumpun_ids)->update('test_results', ['file_laporan' => $pdf_rel_path]);
                } catch (Exception $e) {
                    $this->session->set_flashdata('pesan_gagal', 'Gagal membuat berkas PDF LHU: ' . $e->getMessage());
                    redirect('pengujian/tinjauan_lhu/' . $sample_id);
                }
            } else {
                $this->session->set_flashdata('pesan_gagal', 'Berkas LHU PDF final belum tersedia di server. Silakan hubungi Administrator.');
                redirect('pengujian/tinjauan_lhu/' . $sample_id);
            }
        }

        $this->catat_audit('DOWNLOAD_LHU_FINAL_SAMPEL', 'Pengujian', array(
            'sample_id' => $sample_id,
            'file_name' => basename($full_path),
            'mode'      => $mode
        ));

        $disposition = ($mode === 'download') ? 'attachment' : 'inline';
        header('Content-Type: application/pdf');
        header('Content-Disposition: ' . $disposition . '; filename="' . basename($full_path) . '"');
        header('Content-Length: ' . filesize($full_path));
        readfile($full_path);
        exit;
    }

    /**
     * Preview / Cetak Laporan Hasil Uji (LHU) Final Gabungan Tingkat Sampel (Kimia & Mikro)
     * Format Resmi BBPOM Bandar Lampung
     *
     * @param int $sample_id
     */
    public function lhu($sample_id = NULL)
    {
        $this->cek_hak_akses('laporan_view');

        $sample_id = (int)$sample_id;
        if ($sample_id <= 0) {
            show_404();
        }

        $sampel = $this->Model_Sampel->ambil_by_id($sample_id);
        if (!$sampel) {
            show_404();
        }

        // Gate Ketat Laporan Hasil Uji (LHU):
        // LHU Final hanya dapat diakses / diunduh jika sampel telah disetujui secara final (Approved) oleh Manajer Teknis.
        if (empty($sampel['status']) || $sampel['status'] !== 'Approved / Final') {
            $this->session->set_flashdata('pesan_gagal', 'Laporan Hasil Uji (LHU) belum tersedia. LHU hanya dapat diakses setelah disetujui (Approved) oleh Manajer Teknis.');
            redirect('pengujian/riwayat');
            return;
        }

        $view_data = $this->_prepare_lhu_view_data($sample_id, $sampel);
        if (!$view_data) {
            $this->session->set_flashdata('pesan_gagal', 'Belum ada sesi pengujian yang tercatat untuk sampel ini.');
            redirect('pengujian/riwayat');
            return;
        }

        $this->catat_audit('VIEW_LHU_FINAL', 'Pengujian', array(
            'sample_id' => $sample_id
        ));

        $this->load->view('pengujian/cetak_lhu', $view_data);
    }

    /**
     * Menyiapkan data lengkap untuk view cetak LHU resmi (digunakan oleh lhu() & gabungan laporan final).
     */
    private function _prepare_lhu_view_data($sample_id, $sampel = NULL)
    {
        if (!$sampel) {
            $sampel = $this->Model_Sampel->ambil_by_id($sample_id);
        }
        if (!$sampel) {
            return NULL;
        }

        $serumpun_ids = $this->Model_Pengujian->ambil_sample_ids_serumpun($sample_id);

        $this->db->select('ts.*, u.nama_lengkap as nama_penguji, u.nip as nip_penguji, uv.nama_lengkap as nama_verifier, uv.nip as nip_verifier, ua.nama_lengkap as nama_approver, ua.nip as nip_approver');
        $this->db->from('testing_sessions ts');
        $this->db->join('users u', 'u.id = ts.penguji_id', 'left');
        $this->db->join('users uv', 'uv.id = ts.verifier_id', 'left');
        $this->db->join('users ua', 'ua.id = ts.approver_id', 'left');
        $this->db->where_in('ts.sample_id', $serumpun_ids);
        $this->db->order_by('ts.id', 'ASC');
        $sesi_list = $this->db->get()->result_array();

        if (empty($sesi_list)) {
            return NULL;
        }

        foreach ($sesi_list as &$s) {
            $s['forms'] = $this->Model_Pengujian->ambil_hasil_by_session($s['id']);
        }
        unset($s);

        $this->load->model('Model_User_Signature');

        $penguji_id   = !empty($sesi_list[0]['penguji_id']) ? $sesi_list[0]['penguji_id'] : NULL;
        $penguji_info = $penguji_id ? $this->Model_Pengguna->ambil_by_id($penguji_id) : $this->db->get_where('users', ['role_id' => 3, 'status' => 'Aktif'])->row_array();
        $sig_p        = !empty($penguji_info['id']) ? $this->Model_User_Signature->ambil_by_user_id($penguji_info['id']) : NULL;

        $verifier_id   = !empty($sesi_list[0]['verifier_id']) ? $sesi_list[0]['verifier_id'] : NULL;
        $verifier_info = $verifier_id ? $this->Model_Pengguna->ambil_by_id($verifier_id) : $this->db->get_where('users', ['role_id' => 4, 'status' => 'Aktif'])->row_array();
        $sig_v         = !empty($verifier_info['id']) ? $this->Model_User_Signature->ambil_by_user_id($verifier_info['id']) : NULL;

        $approver_id   = !empty($sesi_list[0]['approver_id']) ? $sesi_list[0]['approver_id'] : (!empty($sampel['updated_by']) ? $sampel['updated_by'] : NULL);
        $approver_info = $approver_id ? $this->Model_Pengguna->ambil_by_id($approver_id) : $this->db->get_where('users', ['role_id' => 5, 'status' => 'Aktif'])->row_array();
        $sig_a         = !empty($approver_info['id']) ? $this->Model_User_Signature->ambil_by_user_id($approver_info['id']) : NULL;

        return array(
            'sampel'             => $sampel,
            'sesi_list'          => $sesi_list,
            'penguji'            => $penguji_info,
            'verifier'           => $verifier_info,
            'approver'           => $approver_info,
            'signature_penguji'  => $sig_p,
            'signature_verifier' => $sig_v,
            'signature_approver' => $sig_a
        );
    }

    /**
     * Preview / Unduh Catatan Pengujian (CP) Kimia (Form 5.10/F01)
     *
     * @param int $session_id
     */
    public function cp_kimia($session_id = NULL)
    {
        $this->cek_hak_akses('laporan_view');

        $session_id = (int)$session_id;
        if ($session_id <= 0) {
            show_404();
        }

        $sesi = $this->Model_Pengujian->ambil_sesi_by_id($session_id);
        if (!$sesi) {
            $serumpun_ids = $this->Model_Pengujian->ambil_sample_ids_serumpun($session_id);
            $sesi_kimia = $this->db->where_in('sample_id', $serumpun_ids)->where('jenis_pengujian', 'Kimia')->order_by('id', 'DESC')->get('testing_sessions')->row_array();
            if ($sesi_kimia) {
                redirect('pengujian/cp_kimia/' . $sesi_kimia['id']);
                return;
            }
            show_404();
        }

        $is_penyelia = $this->Model_Hak_Akses->memiliki_akses($this->session->userdata('role_id'), 'pengujian_verify');
        $allowed_statuses = array('Menunggu Approval', 'Approved / Final');
        if ($is_penyelia) {
            $allowed_statuses[] = 'Menunggu Verifikasi';
        }
        if (!in_array($sesi['status'], $allowed_statuses, TRUE)) {
            $this->session->set_flashdata('pesan_gagal', 'Catatan Pengujian (CP) hanya dapat diakses setelah hasil pengujian selesai diisi atau siap diverifikasi.');
            redirect('pengujian/riwayat');
        }

        $sampel_info = $this->Model_Sampel->ambil_by_id($sesi['sample_id']);
        if (!$sampel_info) {
            $this->session->set_flashdata('pesan_gagal', 'Data sampel terkait tidak ditemukan.');
            redirect('pengujian/riwayat');
        }

        $forms         = $this->Model_Pengujian->ambil_hasil_by_session($session_id);

        // Evaluasi Kesimpulan Otomatis Seluruh Parameter Pengujian (Sesuai Regulasi BPOM)
        $eval_kes           = $this->Model_Pengujian->evaluasi_kesimpulan_sesi($forms);
        $sesi['kesimpulan'] = $eval_kes['kesimpulan'];

        $this->load->model('Model_User_Signature');

        // Resolusi Pengguna & Tanda Tangan Sesuai Role
        // 1. Role Penguji (role_id = 3)
        $penguji_id = !empty($sesi['penguji_id']) ? $sesi['penguji_id'] : null;
        $penguji_info = $penguji_id ? $this->Model_Pengguna->ambil_by_id($penguji_id) : $this->db->get_where('users', ['role_id' => 3, 'status' => 'Aktif'])->row_array();
        $signature_penguji = !empty($penguji_info['id']) ? $this->Model_User_Signature->ambil_by_user_id($penguji_info['id']) : null;

        // 2. Role Penyelia (role_id = 4)
        $verifier_id = !empty($sesi['verifier_id']) ? $sesi['verifier_id'] : null;
        $verifier_info = $verifier_id ? $this->Model_Pengguna->ambil_by_id($verifier_id) : $this->db->get_where('users', ['role_id' => 4, 'status' => 'Aktif'])->row_array();
        $signature_verifier = !empty($verifier_info['id']) ? $this->Model_User_Signature->ambil_by_user_id($verifier_info['id']) : null;

        // 3. Role Manajer Teknis (role_id = 5)
        $approver_id = !empty($sesi['approver_id']) ? $sesi['approver_id'] : (!empty($sampel_info['updated_by']) && $sampel_info['status'] === 'Approved / Final' ? $sampel_info['updated_by'] : null);
        $approver_info = $approver_id ? $this->Model_Pengguna->ambil_by_id($approver_id) : $this->db->get_where('users', ['role_id' => 5, 'status' => 'Aktif'])->row_array();
        $signature_approver = !empty($approver_info['id']) ? $this->Model_User_Signature->ambil_by_user_id($approver_info['id']) : null;

        $this->catat_audit('VIEW_CP_KIMIA', 'Pengujian', array(
            'session_id' => $session_id,
            'sample_id'  => $sesi['sample_id']
        ));

        $view_data = array(
            'sesi'               => $sesi,
            'sampel'             => $sampel_info,
            'forms'              => $forms,
            'penguji'            => $penguji_info,
            'verifier'           => $verifier_info,
            'approver'           => $approver_info,
            'signature_penguji'  => $signature_penguji,
            'signature_verifier' => $signature_verifier,
            'signature_approver' => $signature_approver
        );

        $this->load->view('pengujian/cetak_cp_kimia', $view_data);
    }

    /**
     * Preview / Unduh Catatan Pengujian (CP) Kimia PDF
     * Sesuai struktur resmi CP BBPOM di Bandar Lampung (seragam dengan CP Mikro)
     *
     * @param int $session_id
     * @param string $mode 'inline' (preview) atau 'download' (unduh)
     */
    public function cp_kimia_pdf($session_id = NULL, $mode = 'inline')
    {
        $this->cek_hak_akses('laporan_view');

        $session_id = (int)$session_id;
        if ($session_id <= 0) {
            show_404();
        }

        $allowed_modes = array('inline', 'download');
        if (!in_array($mode, $allowed_modes, TRUE)) {
            $mode = 'inline';
        }

        $sesi = $this->Model_Pengujian->ambil_sesi_by_id($session_id);
        if (!$sesi) {
            $serumpun_ids = $this->Model_Pengujian->ambil_sample_ids_serumpun($session_id);
            $sesi_kimia = $this->db->where_in('sample_id', $serumpun_ids)->where('jenis_pengujian', 'Kimia')->order_by('id', 'DESC')->get('testing_sessions')->row_array();
            if ($sesi_kimia) {
                redirect('pengujian/cp_kimia_pdf/' . $sesi_kimia['id'] . '/' . $mode);
                return;
            }
            show_404();
        }

        $allowed_statuses = array('Menunggu Approval', 'Approved / Final');
        if (!in_array($sesi['status'], $allowed_statuses, TRUE)) {
            $this->session->set_flashdata('pesan_gagal', 'Catatan Pengujian (CP) hanya dapat diakses setelah hasil pengujian selesai diverifikasi oleh Penyelia.');
            redirect('pengujian/riwayat');
        }

        $sampel_info = $this->Model_Sampel->ambil_by_id($sesi['sample_id']);
        if (!$sampel_info) {
            $this->session->set_flashdata('pesan_gagal', 'Data sampel terkait tidak ditemukan.');
            redirect('pengujian/riwayat');
        }

        $forms = $this->Model_Pengujian->ambil_hasil_by_session($session_id);

        // Evaluasi Kesimpulan Otomatis Seluruh Parameter Pengujian (Sesuai Regulasi BPOM)
        $eval_kes           = $this->Model_Pengujian->evaluasi_kesimpulan_sesi($forms);
        $sesi['kesimpulan'] = $eval_kes['kesimpulan'];

        $penguji_id = !empty($sesi['penguji_id']) ? $sesi['penguji_id'] : null;
        $penguji_info = $penguji_id ? $this->Model_Pengguna->ambil_by_id($penguji_id) : $this->db->get_where('users', ['role_id' => 3, 'status' => 'Aktif'])->row_array();
        if ($penguji_info && empty($penguji_id)) {
            $penguji_id = $penguji_info['id'];
        }

        $verifier_id = !empty($sesi['verifier_id']) ? $sesi['verifier_id'] : null;
        $verifier_info = $verifier_id ? $this->Model_Pengguna->ambil_by_id($verifier_id) : $this->db->get_where('users', ['role_id' => 4, 'status' => 'Aktif'])->row_array();
        if ($verifier_info && empty($verifier_id)) {
            $verifier_id = $verifier_info['id'];
        }

        require_once APPPATH . 'libraries/CP_Kimia_PDF.php';
        $cp_gen = new CP_Kimia_PDF();

        $val_penguji  = $cp_gen->validateUserSignature($penguji_id);
        $val_penyelia = $cp_gen->validateUserSignature($verifier_id);

        $err_penguji  = !$val_penguji[0];
        $err_penyelia = !$val_penyelia[0];

        if ($err_penguji || $err_penyelia) {
            if ($err_penguji && $err_penyelia) {
                $pesan_ttd = 'CP final belum dapat diterbitkan karena Tanda Tangan Digital Penguji dan Penyelia belum tersedia atau tidak valid di profil akun masing-masing.';
            } elseif ($err_penguji) {
                $pesan_ttd = 'CP final belum dapat diterbitkan karena Tanda Tangan Digital Penguji belum tersedia atau tidak valid di profil akun.';
            } else {
                $pesan_ttd = 'CP final belum dapat diterbitkan karena Tanda Tangan Digital Penyelia belum tersedia atau tidak valid di profil akun.';
            }

            $this->catat_audit('CP_SIGNATURE_GATE_BLOCKED', 'Pengujian', array(
                'session_id'   => $session_id,
                'penguji_id'   => $sesi['penguji_id'],
                'verifier_id'  => $sesi['verifier_id'],
                'err_penguji'  => $err_penguji,
                'err_penyelia' => $err_penyelia
            ));

            $this->session->set_flashdata('pesan_gagal', $pesan_ttd);
            redirect('pengujian/riwayat');
        }

        // Sanitasi kode sampel untuk nama file
        $kd_clean = preg_replace('/[^A-Za-z0-9_\-]/', '_', (!empty($sampel_info['kode_sampel_manual']) ? $sampel_info['kode_sampel_manual'] : 'SMP_' . $sesi['sample_id']));
        $pdf_name = 'CP_Kimia_' . $kd_clean . '_SESI' . $session_id . '.pdf';
        $pdf_dir  = FCPATH . 'uploads/laporan/';
        $pdf_path = $pdf_dir . $pdf_name;

        // Generate / Update file CP PDF
        try {
            $cp_gen->buat_cp($sampel_info, $sesi, $forms, $penguji_info, $verifier_info, $pdf_path);
        } catch (Exception $e) {
            log_message('error', 'Gagal membuat CP Kimia PDF: ' . $e->getMessage());
            $this->session->set_flashdata('pesan_gagal', 'Terjadi kesalahan saat memproses Catatan Pengujian (CP).');
            redirect('pengujian/riwayat');
        }

        if (!file_exists($pdf_path)) {
            $this->session->set_flashdata('pesan_gagal', 'File CP PDF gagal dibuat di server.');
            redirect('pengujian/riwayat');
        }

        $this->catat_audit('DOWNLOAD_CP_KIMIA', 'Pengujian', array(
            'session_id' => $session_id,
            'file_name'  => $pdf_name,
            'mode'       => $mode
        ));

        $disposition = ($mode === 'download') ? 'attachment' : 'inline';
        header('Content-Type: application/pdf');
        header('Content-Disposition: ' . $disposition . '; filename="' . $pdf_name . '"');
        header('Content-Length: ' . filesize($pdf_path));
        readfile($pdf_path);
        exit;
    }

    /**
     * Preview / Unduh Catatan Pengujian (CP) Mikrobiologi PDF
     * Sesuai format workbook resmi "CP mikro.xlsx" BBPOM di Bandar Lampung
     *
     * @param int $session_id
     * @param string $mode 'inline' (preview) atau 'attachment' (unduh)
     */
    public function cp_mikro($session_id = NULL, $mode = 'inline')
    {
        $this->cek_hak_akses('laporan_view');

        $session_id = (int)$session_id;
        if ($session_id <= 0) {
            show_404();
        }

        // Whitelist mode parameter: hanya 'inline' atau 'download'
        $allowed_modes = array('inline', 'download');
        if (!in_array($mode, $allowed_modes, TRUE)) {
            $mode = 'inline';
        }

        $sesi = $this->Model_Pengujian->ambil_sesi_by_id($session_id);
        if (!$sesi) {
            $serumpun_ids = $this->Model_Pengujian->ambil_sample_ids_serumpun($session_id);
            $sesi_mikro = $this->db->where_in('sample_id', $serumpun_ids)->where('jenis_pengujian', 'Mikrobiologi')->order_by('id', 'DESC')->get('testing_sessions')->row_array();
            if ($sesi_mikro) {
                redirect('pengujian/cp_mikro/' . $sesi_mikro['id'] . '/' . $mode);
                return;
            }
            show_404();
        }

        // Validasi jenis pengujian harus Mikrobiologi
        if (isset($sesi['jenis_pengujian']) && $sesi['jenis_pengujian'] !== 'Mikrobiologi') {
            $this->session->set_flashdata('pesan_gagal', 'Catatan Pengujian (CP) khusus hanya tersedia untuk jenis pengujian Mikrobiologi.');
            redirect('pengujian/riwayat');
        }

        // Syarat CP Mikrobiologi: harus telah diverifikasi oleh Penyelia (status 'Menunggu Approval' atau 'Approved / Final')
        $is_penyelia = $this->Model_Hak_Akses->memiliki_akses($this->session->userdata('role_id'), 'pengujian_verify');
        $allowed_statuses = array('Menunggu Approval', 'Approved / Final');
        if ($is_penyelia) {
            $allowed_statuses[] = 'Menunggu Verifikasi';
        }
        if (!in_array($sesi['status'], $allowed_statuses, TRUE)) {
            $this->session->set_flashdata('pesan_gagal', 'Catatan Pengujian (CP) hanya dapat diakses setelah hasil pengujian selesai diisi atau siap diverifikasi.');
            redirect('pengujian/riwayat');
        }

        // Ambil data terkait dari database
        $sampel_info   = $this->Model_Sampel->ambil_by_id($sesi['sample_id']);
        if (!$sampel_info) {
            $this->session->set_flashdata('pesan_gagal', 'Data sampel terkait tidak ditemukan.');
            redirect('pengujian/riwayat');
        }

        $forms         = $this->Model_Pengujian->ambil_hasil_by_session($session_id);

        // Evaluasi Kesimpulan Otomatis Seluruh Parameter Pengujian (Sesuai Regulasi BPOM)
        $eval_kes           = $this->Model_Pengujian->evaluasi_kesimpulan_sesi($forms);
        $sesi['kesimpulan'] = $eval_kes['kesimpulan'];

        // Resolusi Pengguna Sesuai Role
        $penguji_id = !empty($sesi['penguji_id']) ? $sesi['penguji_id'] : null;
        $penguji_info = $penguji_id ? $this->Model_Pengguna->ambil_by_id($penguji_id) : $this->db->get_where('users', ['role_id' => 3, 'status' => 'Aktif'])->row_array();
        if ($penguji_info && empty($penguji_id)) {
            $penguji_id = $penguji_info['id'];
        }

        $verifier_id = !empty($sesi['verifier_id']) ? $sesi['verifier_id'] : null;
        if (empty($verifier_id) && $is_penyelia) {
            $verifier_id = $this->session->userdata('user_id');
        }
        $verifier_info = $verifier_id ? $this->Model_Pengguna->ambil_by_id($verifier_id) : $this->db->get_where('users', ['role_id' => 4, 'status' => 'Aktif'])->row_array();
        if ($verifier_info && empty($verifier_id)) {
            $verifier_id = $verifier_info['id'];
        }

        $this->load->model('Model_User_Signature');
        $signature_penguji  = !empty($penguji_info['id']) ? $this->Model_User_Signature->ambil_by_user_id($penguji_info['id']) : null;
        $signature_verifier = !empty($verifier_info['id']) ? $this->Model_User_Signature->ambil_by_user_id($verifier_info['id']) : null;

        // Jika dipanggil dari web browser langsung tanpa parameter download, tampilkan view cetak presisi (sama persis seperti CP Kimia)
        if ($mode === 'inline' && (!isset($_GET['format']) || $_GET['format'] !== 'pdf')) {
            $view_data = array(
                'sesi'               => $sesi,
                'sampel'             => $sampel_info,
                'forms'              => $forms,
                'penguji'            => $penguji_info,
                'verifier'           => $verifier_info,
                'signature_penguji'  => $signature_penguji,
                'signature_verifier' => $signature_verifier
            );
            $this->load->view('pengujian/cetak_cp_mikro', $view_data);
            return;
        }

        // GATE KETAT TANDA TANGAN DIGITAL:
        // Validasi keberadaan file, keterbacaan, format gambar, dan path yang diizinkan.
        // Jika sedang ditinjau sebelum verifikasi oleh Penyelia, bypass pembatasan error verifier agar bisa dipratinjau
        require_once APPPATH . 'libraries/CP_Mikrobiologi_PDF.php';
        $cp_gen = new CP_Mikrobiologi_PDF();

        $val_penguji  = $cp_gen->validateUserSignature($penguji_id);
        $val_penyelia = $cp_gen->validateUserSignature($verifier_id);

        $err_penguji  = !$val_penguji[0];
        $err_penyelia = !$val_penyelia[0];

        // Jika status sudah diverifikasi / approved, signature penguji & penyelia wajib valid
        if ($sesi['status'] !== 'Menunggu Verifikasi') {
            if ($err_penguji || $err_penyelia) {
                if ($err_penguji && $err_penyelia) {
                    $pesan_ttd = 'CP final belum dapat diterbitkan karena Tanda Tangan Digital Penguji dan Penyelia belum tersedia atau tidak valid di profil akun masing-masing.';
                } elseif ($err_penguji) {
                    $pesan_ttd = 'CP final belum dapat diterbitkan karena Tanda Tangan Digital Penguji belum tersedia atau tidak valid di profil akun.';
                } else {
                    $pesan_ttd = 'CP final belum dapat diterbitkan karena Tanda Tangan Digital Penyelia belum tersedia atau tidak valid di profil akun.';
                }

                $this->catat_audit('CP_SIGNATURE_GATE_BLOCKED', 'Pengujian', array(
                    'session_id'   => $session_id,
                    'penguji_id'   => $sesi['penguji_id'],
                    'verifier_id'  => $sesi['verifier_id'],
                    'err_penguji'  => $err_penguji,
                    'err_penyelia' => $err_penyelia
                ));

                $this->session->set_flashdata('pesan_gagal', $pesan_ttd);
                redirect('pengujian/riwayat');
            }
        }

        // Sanitasi kode sampel untuk nama file
        $kd_clean = preg_replace('/[^A-Za-z0-9_\-]/', '_', (!empty($sampel_info['kode_sampel_manual']) ? $sampel_info['kode_sampel_manual'] : 'SMP_' . $sesi['sample_id']));
        $pdf_name = 'CP_Mikrobiologi_' . $kd_clean . '_SESI' . $session_id . '.pdf';
        $pdf_dir  = FCPATH . 'uploads/laporan/';
        $pdf_path = $pdf_dir . $pdf_name;

        // Generate / Update file CP PDF
        try {
            $cp_gen->buat_cp($sampel_info, $sesi, $forms, $penguji_info, $verifier_info, $pdf_path);
        } catch (Exception $e) {
            log_message('error', 'Gagal membuat CP Mikrobiologi PDF: ' . $e->getMessage());
            $this->session->set_flashdata('pesan_gagal', 'Terjadi kesalahan saat memproses Catatan Pengujian (CP).');
            redirect('pengujian/riwayat');
        }

        if (!file_exists($pdf_path)) {
            $this->session->set_flashdata('pesan_gagal', 'File CP PDF gagal dibuat di server.');
            redirect('pengujian/riwayat');
        }

        $this->catat_audit('DOWNLOAD_CP_MIKRO', 'Pengujian', array(
            'session_id' => $session_id,
            'file_name'  => $pdf_name,
            'mode'       => $mode
        ));

        $disposition = ($mode === 'download') ? 'attachment' : 'inline';
        header('Content-Type: application/pdf');
        header('Content-Disposition: ' . $disposition . '; filename="' . $pdf_name . '"');
        header('Content-Length: ' . filesize($pdf_path));
        readfile($pdf_path);
        exit;
    }

    /**
     * Unduh / Preview file PDF CP Mikrobiologi secara langsung
     */
    public function cp_mikro_pdf($session_id = NULL, $mode = 'inline')
    {
        $_GET['format'] = 'pdf';
        $this->cp_mikro($session_id, $mode);
    }

    /**
     * Preview LCP Sesi Pengujian Langsung
     * Mengarahkan langsung ke LCP form pertama dari sesi pengujian tersebut.
     *
     * @param int $session_id
     * @param string $mode 'inline' atau 'download'
     */
    public function lcp_sesi($session_id = NULL, $mode = 'inline')
    {
        $this->cek_hak_akses('laporan_view');

        $session_id = (int)$session_id;
        if ($session_id <= 0) {
            show_404();
        }

        $forms = $this->Model_Pengujian->ambil_hasil_by_session($session_id);
        if (empty($forms)) {
            $this->session->set_flashdata('pesan_gagal', 'Belum ada form LCP yang terdaftar pada sesi pengujian ini.');
            redirect('pengujian/detail_sesi/' . $session_id);
            return;
        }

        // Ambil form pertama (atau form yang sudah diisi/memiliki data)
        $target_form = $forms[0];
        foreach ($forms as $f) {
            if (!empty($f['data_hasil'])) {
                $target_form = $f;
                break;
            }
        }

        redirect('pengujian/lcp_pdf/' . $target_form['id'] . '/' . $mode);
    }

    /**
     * Preview / Unduh Lembar Catatan Pengujian (LCP) Form Spesifik PDF
     *
     * @param int $test_id
     * @param string $mode 'inline' atau 'download'
     */
    public function lcp_pdf($test_id = NULL, $mode = 'inline')
    {
        $this->cek_hak_akses('laporan_view');

        $test_id = (int)$test_id;
        if ($test_id <= 0) {
            show_404();
        }

        $allowed_modes = array('inline', 'download');
        if (!in_array($mode, $allowed_modes, TRUE)) {
            $mode = 'inline';
        }

        $hasil = $this->Model_Pengujian->ambil_hasil_by_id($test_id);
        if (!$hasil) {
            show_404();
        }

        $session_id = !empty($hasil['session_id']) ? (int)$hasil['session_id'] : 0;
        $sesi = $session_id > 0 ? $this->Model_Pengujian->ambil_sesi_by_id($session_id) : array();

        $is_penyelia = $this->Model_Hak_Akses->memiliki_akses($this->session->userdata('role_id'), 'pengujian_verify');
        $is_penguji  = $this->Model_Hak_Akses->memiliki_akses($this->session->userdata('role_id'), 'pengujian_input');
        $is_admin    = ($this->session->userdata('role_id') == 1);
        $status_uji  = !empty($sesi['status']) ? $sesi['status'] : $hasil['status'];
        
        // Penguji, Penyelia, dan Admin diperbolehkan melihat LCP saat status 'Menunggu Verifikasi' atau 'Sedang Diuji'
        $allowed_statuses = array('Menunggu Approval', 'Approved / Final', 'Menunggu Verifikasi');
        if ($is_penguji || $is_penyelia || $is_admin) {
            $allowed_statuses[] = 'Sedang Diuji';
        }
        if (!in_array($status_uji, $allowed_statuses, TRUE)) {
            $this->session->set_flashdata('pesan_gagal', 'Lembar Catatan Pengujian (LCP) hanya dapat diakses setelah hasil pengujian selesai diisi atau siap diverifikasi.');
            redirect('pengujian/riwayat');
        }

        $sampel_info   = $this->Model_Sampel->ambil_by_id($hasil['sample_id']);
        if (!$sampel_info) {
            $this->session->set_flashdata('pesan_gagal', 'Data sampel terkait tidak ditemukan.');
            redirect('pengujian/riwayat');
        }

        $actors = $this->_resolve_session_actors_and_signatures($sesi, $sampel_info, $hasil, $is_penyelia);
        $penguji_id         = $actors['penguji_id'];
        $penguji_info       = $actors['penguji'];
        $verifier_id        = $actors['verifier_id'];
        $verifier_info      = $actors['verifier'];
        $approver_info      = $actors['approver'];
        $signature_penguji  = $actors['signature_penguji'];
        $signature_verifier = $actors['signature_verifier'];
        $signature_approver = $actors['signature_approver'];

        require_once APPPATH . 'libraries/LCP_Mikrobiologi_PDF.php';
        $lcp_gen = new LCP_Mikrobiologi_PDF();

        // Validasi Tanda Tangan Digital Penguji & Penyelia
        $val_penguji  = $lcp_gen->validateUserSignature($penguji_id);
        $val_penyelia = $verifier_id ? $lcp_gen->validateUserSignature($verifier_id) : [false, null, 'Penyelia belum ditentukan'];

        $err_penguji  = !$val_penguji[0];
        // Saat status masih Menunggu Verifikasi (Penyelia sedang meninjau LCP), ketiadaan TTD penyelia belum memblokir preview
        $err_penyelia = ($status_uji === 'Menunggu Verifikasi') ? false : !$val_penyelia[0];

        // Khusus status selain Menunggu Verifikasi, lakukan validasi ketat TTD
        if ($status_uji !== 'Menunggu Verifikasi') {
            if ($err_penguji || $err_penyelia) {
                if ($err_penguji && $err_penyelia) {
                    $pesan_ttd = 'LCP final belum dapat diterbitkan karena Tanda Tangan Digital Penguji dan Penyelia belum tersedia atau tidak valid di profil akun masing-masing.';
                } elseif ($err_penguji) {
                    $pesan_ttd = 'LCP final belum dapat diterbitkan karena Tanda Tangan Digital Penguji belum tersedia atau tidak valid di profil akun.';
                } else {
                    $pesan_ttd = 'LCP final belum dapat diterbitkan karena Tanda Tangan Digital Penyelia belum tersedia atau tidak valid di profil akun.';
                }

                $this->catat_audit('LCP_SIGNATURE_GATE_BLOCKED', 'Pengujian', array(
                    'test_id'      => $test_id,
                    'session_id'   => $session_id,
                    'penguji_id'   => $penguji_id,
                    'verifier_id'  => $verifier_id,
                    'err_penguji'  => $err_penguji,
                    'err_penyelia' => $err_penyelia
                ));

                $this->session->set_flashdata('pesan_gagal', $pesan_ttd);
                redirect('pengujian/riwayat');
            }
        }

        $resolved_lcp = $this->_resolve_lcp_view($hasil);
        if ($resolved_lcp !== NULL) {
            if (!empty($resolved_lcp['audit'])) {
                $this->catat_audit($resolved_lcp['audit'], 'Pengujian', array(
                    'test_id'    => $test_id,
                    'session_id' => $session_id,
                    'template'   => $resolved_lcp['template']
                ));
            }

            $view_data = array(
                'hasil'              => $hasil,
                'sampel'             => $sampel_info,
                'sesi'               => $sesi,
                'penguji'            => $penguji_info,
                'verifier'           => $verifier_info,
                'approver'           => $approver_info,
                'signature_penguji'  => $signature_penguji,
                'signature_verifier' => $signature_verifier,
                'signature_approver' => $signature_approver,
                'metode'             => $hasil
            );

            $this->load->view($resolved_lcp['view'], $view_data);
            return;
        }

        $daftar_alat   = $this->Model_Alat->ambil_semua();
        $daftar_reagen = $this->Model_Reagen->ambil_semua();

        $kd_clean = preg_replace('/[^A-Za-z0-9_\-]/', '_', (!empty($sampel_info['kode_sampel_manual']) ? $sampel_info['kode_sampel_manual'] : 'SMP_' . $hasil['sample_id']));
        $tpl_clean = preg_replace('/[^A-Za-z0-9_\-]/', '_', (!empty($hasil['kode_template']) ? $hasil['kode_template'] : 'LCP'));
        $pdf_name = 'LCP_' . $tpl_clean . '_' . $kd_clean . '_T' . $test_id . '.pdf';
        $pdf_dir  = FCPATH . 'uploads/laporan/';
        $pdf_path = $pdf_dir . $pdf_name;

        try {
            $lcp_gen->buat_lcp($hasil, $sampel_info, $sesi, $penguji_info, $verifier_info, $daftar_alat, $daftar_reagen, $pdf_path);
        } catch (Exception $e) {
            log_message('error', 'Gagal membuat LCP Mikrobiologi PDF: ' . $e->getMessage());
            $this->session->set_flashdata('pesan_gagal', 'Terjadi kesalahan saat memproses Lembar Catatan Pengujian (LCP).');
            redirect('pengujian/riwayat');
        }

        if (!file_exists($pdf_path)) {
            $this->session->set_flashdata('pesan_gagal', 'File LCP PDF gagal dibuat di server.');
            redirect('pengujian/riwayat');
        }

        $this->catat_audit('DOWNLOAD_LCP_MIKRO', 'Pengujian', array(
            'test_id'    => $test_id,
            'session_id' => $session_id,
            'file_name'  => $pdf_name,
            'mode'       => $mode
        ));

        $disposition = ($mode === 'download') ? 'attachment' : 'inline';
        header('Content-Type: application/pdf');
        header('Content-Disposition: ' . $disposition . '; filename="' . $pdf_name . '"');
        header('Content-Length: ' . filesize($pdf_path));
        readfile($pdf_path);
        exit;
    }

    /**
     * Tinjau Laporan Gabungan per Sesi Pengujian
     * - Sebelum ACC Penyelia: gabungan seluruh LCP parameter uji pada sesi (urut tr.id ASC).
     * - Setelah ACC Penyelia (Menunggu Approval / Approved / Final): CP sesi + seluruh LCP parameter uji.
     *
     * @param int $session_id
     */
    public function tinjau_laporan_sesi($session_id = NULL)
    {
        $this->cek_hak_akses('laporan_view');

        $session_id = (int)$session_id;
        if ($session_id <= 0) {
            show_404();
        }

        $sesi = $this->Model_Pengujian->ambil_sesi_by_id($session_id);
        if (!$sesi) {
            show_404();
        }

        $is_penyelia = $this->Model_Hak_Akses->memiliki_akses($this->session->userdata('role_id'), 'pengujian_verify');
        $is_penguji  = $this->Model_Hak_Akses->memiliki_akses($this->session->userdata('role_id'), 'pengujian_input');
        $is_admin    = ($this->session->userdata('role_id') == 1);

        $allowed_statuses = array('Menunggu Approval', 'Approved / Final', 'Menunggu Verifikasi');
        if ($is_penguji || $is_penyelia || $is_admin) {
            $allowed_statuses = array_merge($allowed_statuses, array('Sedang Diuji', 'Ditolak', 'Ditolak Penyelia', 'Ditolak MT'));
        }
        if (!in_array($sesi['status'], $allowed_statuses, TRUE)) {
            $this->session->set_flashdata('pesan_gagal', 'Laporan gabungan belum dapat diakses untuk status sesi saat ini.');
            redirect('pengujian/detail_sesi/' . $session_id);
        }

        $sampel_info = $this->Model_Sampel->ambil_by_id($sesi['sample_id']);
        if (!$sampel_info) {
            $this->session->set_flashdata('pesan_gagal', 'Data sampel terkait tidak ditemukan.');
            redirect('pengujian/riwayat');
        }

        $forms = $this->Model_Pengujian->ambil_hasil_by_session($session_id);
        $this->load->library('Report_Merger');

        $dokumen_list = array();
        $slot_counter = 0;

        // Jika sudah disahkan MT (Approved / Final), LHU diletakkan paling pertama sebelum CP & LCP
        $is_approved_mt = (($sampel_info['status'] ?? '') === 'Approved / Final' || ($sesi['status'] ?? '') === 'Approved / Final');
        if ($is_approved_mt) {
            $this->_append_lhu_merged_doc($sesi['sample_id'], $sampel_info, $dokumen_list, $slot_counter);
        }

        $this->_append_session_merged_docs($sesi, $sampel_info, $forms, $dokumen_list, $slot_counter, $is_penyelia);

        if (empty($dokumen_list)) {
            $this->session->set_flashdata('pesan_gagal', 'Belum ada dokumen LCP yang terisi untuk digabungkan pada sesi ini.');
            redirect('pengujian/detail_sesi/' . $session_id);
        }

        $is_acc = in_array($sesi['status'], array('Menunggu Approval', 'Approved / Final'), TRUE);
        if ($is_approved_mt) {
            $keterangan_urutan = 'Laporan Final (Disahkan MT): Laporan Hasil Uji (LHU), Catatan Pengujian (CP), diikuti seluruh Lembar Catatan Pengujian (LCP).';
        } elseif ($is_acc) {
            $keterangan_urutan = 'Sesi telah diverifikasi Penyelia: Catatan Pengujian (CP) diikuti seluruh Lembar Catatan Pengujian (LCP).';
        } else {
            $keterangan_urutan = 'Gabungan seluruh Lembar Catatan Pengujian (LCP) sesuai urutan parameter (CP ditambahkan otomatis setelah ACC Penyelia).';
        }

        $this->catat_audit('VIEW_TINJAU_LAPORAN_SESI', 'Pengujian', array(
            'session_id'   => $session_id,
            'sample_id'    => $sesi['sample_id'],
            'jumlah_doc'   => count($dokumen_list),
            'termasuk_lhu' => $is_approved_mt,
            'termasuk_cp'  => $is_acc
        ));

        $this->load->view('pengujian/cetak_laporan_gabungan', array(
            'sampel'            => $sampel_info,
            'dokumen_list'      => $dokumen_list,
            'keterangan_urutan' => $keterangan_urutan
        ));
    }

    /**
     * Tinjau Laporan Gabungan Tingkat Sampel (Lintas Sesi Kimia & Mikrobiologi)
     * Digunakan pada Antrean/Tinjauan MT maupun Riwayat Gabungan Sampel.
     *
     * @param int $sample_id
     */
    public function tinjau_laporan_sampel($sample_id = NULL)
    {
        $this->cek_hak_akses('laporan_view');

        $sample_id = (int)$sample_id;
        if ($sample_id <= 0) {
            show_404();
        }

        $tinjauan = $this->Model_Pengujian->ambil_tinjauan_lhu_sampel($sample_id);
        if (!$tinjauan || empty($tinjauan['sampel'])) {
            show_404();
        }

        $sampel_info = $tinjauan['sampel'];
        $sesi_list   = !empty($tinjauan['sesi_list']) ? $tinjauan['sesi_list'] : array();

        if (empty($sesi_list)) {
            $this->session->set_flashdata('pesan_gagal', 'Belum ada sesi pengujian yang tercatat untuk sampel ini.');
            redirect('pengujian/tinjauan_lhu/' . $sample_id);
        }

        $is_penyelia = $this->Model_Hak_Akses->memiliki_akses($this->session->userdata('role_id'), 'pengujian_verify');
        $is_penguji  = $this->Model_Hak_Akses->memiliki_akses($this->session->userdata('role_id'), 'pengujian_input');
        $is_admin    = ($this->session->userdata('role_id') == 1);

        $allowed_statuses = array('Menunggu Approval', 'Approved / Final', 'Menunggu Verifikasi');
        if ($is_penguji || $is_penyelia || $is_admin) {
            $allowed_statuses = array_merge($allowed_statuses, array('Sedang Diuji', 'Ditolak', 'Ditolak Penyelia', 'Ditolak MT'));
        }

        // Urutkan sesi: Kimia lebih dahulu, lalu Mikrobiologi, lalu sisanya (id ASC)
        usort($sesi_list, function($a, $b) {
            $rank = function($s) {
                $j = strtolower(trim((string)($s['jenis_pengujian'] ?? '')));
                if ($j === 'kimia') return 1;
                if ($j === 'mikrobiologi') return 2;
                return 3;
            };
            $ra = $rank($a);
            $rb = $rank($b);
            if ($ra !== $rb) return $ra - $rb;
            return ((int)($a['id'] ?? 0)) - ((int)($b['id'] ?? 0));
        });

        $this->load->library('Report_Merger');
        $dokumen_list   = array();
        $slot_counter   = 0;
        $ada_cp         = FALSE;
        $is_approved_mt = (($sampel_info['status'] ?? '') === 'Approved / Final');

        // Jika sudah disahkan MT (Approved / Final), LHU diletakkan paling pertama sebelum CP & LCP
        if ($is_approved_mt) {
            $this->_append_lhu_merged_doc($sample_id, $sampel_info, $dokumen_list, $slot_counter);
        }

        foreach ($sesi_list as $s_item) {
            if (!in_array($s_item['status'], $allowed_statuses, TRUE)) {
                continue;
            }
            $s_forms = !empty($s_item['forms']) ? $s_item['forms'] : $this->Model_Pengujian->ambil_hasil_by_session($s_item['id']);
            if (in_array($s_item['status'], array('Menunggu Approval', 'Approved / Final'), TRUE)) {
                $ada_cp = TRUE;
            }
            $this->_append_session_merged_docs($s_item, $sampel_info, $s_forms, $dokumen_list, $slot_counter, $is_penyelia);
        }

        if (empty($dokumen_list)) {
            $this->session->set_flashdata('pesan_gagal', 'Belum ada dokumen CP/LCP yang tersedia untuk digabungkan pada sampel ini.');
            redirect('pengujian/tinjauan_lhu/' . $sample_id);
        }

        if ($is_approved_mt) {
            $keterangan_urutan = 'Urutan laporan final: Laporan Hasil Uji (LHU), Catatan Pengujian (CP), diikuti seluruh Lembar Catatan Pengujian (LCP) sesuai sesi.';
        } elseif ($ada_cp) {
            $keterangan_urutan = 'Urutan laporan gabungan: Catatan Pengujian (CP) diikuti seluruh Lembar Catatan Pengujian (LCP) sesuai sesi.';
        } else {
            $keterangan_urutan = 'Gabungan seluruh Lembar Catatan Pengujian (LCP) sesuai urutan parameter (CP ditambahkan otomatis setelah ACC Penyelia).';
        }

        $this->catat_audit('VIEW_TINJAU_LAPORAN_SAMPEL', 'Pengujian', array(
            'sample_id'    => $sample_id,
            'jumlah_doc'   => count($dokumen_list),
            'termasuk_lhu' => $is_approved_mt,
            'termasuk_cp'  => $ada_cp
        ));

        $this->load->view('pengujian/cetak_laporan_gabungan', array(
            'sampel'            => $sampel_info,
            'dokumen_list'      => $dokumen_list,
            'keterangan_urutan' => $keterangan_urutan
        ));
    }

    /**
     * Merender & menambahkan LHU Final (posisi pertama saat status Approved / Final) ke daftar dokumen gabungan.
     */
    private function _append_lhu_merged_doc($sample_id, $sampel_info, &$dokumen_list, &$slot_counter)
    {
        $lhu_data = $this->_prepare_lhu_view_data($sample_id, $sampel_info);
        if (!$lhu_data) {
            return;
        }
        $raw_lhu = $this->load->view('pengujian/cetak_lhu', $lhu_data, TRUE);
        $slot_id = 'doc-slot-' . (++$slot_counter);
        $scoped  = $this->report_merger->scope_document($raw_lhu, $slot_id);
        $scoped['slot_id']       = $slot_id;
        $scoped['jenis_doc']     = 'LHU';
        $scoped['judul']         = 'Laporan Hasil Uji (LHU) Resmi';
        $scoped['label_singkat'] = 'LHU Final';
        $dokumen_list[]          = $scoped;
    }

    /**
     * Merender & menambahkan CP (jika sudah ACC Penyelia) + seluruh LCP satu sesi ke daftar dokumen gabungan.
     */
    private function _append_session_merged_docs($sesi, $sampel_info, $forms, &$dokumen_list, &$slot_counter, $is_penyelia = FALSE)
    {
        if (empty($forms) || !is_array($forms)) {
            return;
        }

        $status_sesi = trim((string)($sesi['status'] ?? ''));
        $jenis_sesi  = !empty($sesi['jenis_pengujian']) ? trim($sesi['jenis_pengujian']) : 'Kimia';

        // Filter LCP yang layak tampil: di draft (Sedang Diuji), hanya sertakan form yang sudah memiliki data_hasil
        $include_forms = array();
        foreach ($forms as $f) {
            if (!empty($f['data_hasil']) || in_array($status_sesi, array('Menunggu Verifikasi', 'Menunggu Approval', 'Approved / Final'), TRUE)) {
                $include_forms[] = $f;
            }
        }
        if (empty($include_forms)) {
            return;
        }

        $eval_kes           = $this->Model_Pengujian->evaluasi_kesimpulan_sesi($forms);
        $sesi['kesimpulan'] = $eval_kes['kesimpulan'];

        $actors = $this->_resolve_session_actors_and_signatures($sesi, $sampel_info, $include_forms[0], $is_penyelia);

        // 1. Jika sudah di-ACC Penyelia (Menunggu Approval / Approved / Final), sertakan CP paling depan
        if (in_array($status_sesi, array('Menunggu Approval', 'Approved / Final'), TRUE)) {
            $cp_view = ($jenis_sesi === 'Kimia') ? 'pengujian/cetak_cp_kimia' : 'pengujian/cetak_cp_mikro';
            $cp_data = array(
                'sesi'               => $sesi,
                'sampel'             => $sampel_info,
                'forms'              => $forms,
                'penguji'            => $actors['penguji'],
                'verifier'           => $actors['verifier'],
                'approver'           => $actors['approver'],
                'signature_penguji'  => $actors['signature_penguji'],
                'signature_verifier' => $actors['signature_verifier'],
                'signature_approver' => $actors['signature_approver'],
            );
            $raw_cp = $this->load->view($cp_view, $cp_data, TRUE);
            $slot_id = 'doc-slot-' . (++$slot_counter);
            $scoped  = $this->report_merger->scope_document($raw_cp, $slot_id);
            $scoped['slot_id']       = $slot_id;
            $scoped['jenis_doc']     = 'CP';
            $scoped['judul']         = 'Catatan Pengujian (CP) ' . $jenis_sesi . ' — Sesi #' . $sesi['id'];
            $scoped['label_singkat'] = 'CP ' . $jenis_sesi;
            $dokumen_list[]          = $scoped;
        }

        // 2. Tambahkan seluruh LCP parameter uji sesi sesuai urutan
        foreach ($include_forms as $idx => $f) {
            $resolved_lcp = $this->_resolve_lcp_view($f);
            $lcp_view     = $resolved_lcp ? $resolved_lcp['view'] : 'pengujian/cetak_lcp_generic';
            $lcp_data     = array(
                'hasil'              => $f,
                'sampel'             => $sampel_info,
                'sesi'               => $sesi,
                'penguji'            => $actors['penguji'],
                'verifier'           => $actors['verifier'],
                'approver'           => $actors['approver'],
                'signature_penguji'  => $actors['signature_penguji'],
                'signature_verifier' => $actors['signature_verifier'],
                'signature_approver' => $actors['signature_approver'],
                'metode'             => $f
            );
            $raw_lcp = $this->load->view($lcp_view, $lcp_data, TRUE);
            $slot_id = 'doc-slot-' . (++$slot_counter);
            $scoped  = $this->report_merger->scope_document($raw_lcp, $slot_id);
            $param_nama = !empty($f['parameter_uji'])
                ? $f['parameter_uji']
                : (!empty($f['nama_template']) ? $f['nama_template'] : 'Parameter ' . ($idx + 1));
            $short_param = (mb_strlen($param_nama) > 32) ? (mb_substr($param_nama, 0, 29) . '...') : $param_nama;
            $scoped['slot_id']       = $slot_id;
            $scoped['jenis_doc']     = 'LCP';
            $scoped['judul']         = 'LCP ' . $param_nama . ' (' . $jenis_sesi . ')';
            $scoped['label_singkat'] = 'LCP: ' . $short_param;
            $dokumen_list[]          = $scoped;
        }
    }

    /**
     * Resolusi aktor (Penguji, Penyelia, MT) beserta tanda tangan digitalnya untuk sesi/form.
     */
    private function _resolve_session_actors_and_signatures($sesi, $sampel_info, $hasil = NULL, $is_penyelia = FALSE)
    {
        $penguji_id   = !empty($sesi['penguji_id']) ? $sesi['penguji_id'] : (!empty($hasil['penguji_id']) ? $hasil['penguji_id'] : NULL);
        $penguji_info = $penguji_id ? $this->Model_Pengguna->ambil_by_id($penguji_id) : $this->db->get_where('users', ['role_id' => 3, 'status' => 'Aktif'])->row_array();
        if ($penguji_info && empty($penguji_id)) {
            $penguji_id = $penguji_info['id'];
        }

        $verifier_id = !empty($sesi['verifier_id']) ? $sesi['verifier_id'] : (!empty($hasil['verifier_id']) ? $hasil['verifier_id'] : NULL);
        if (empty($verifier_id) && $is_penyelia) {
            $verifier_id = $this->session->userdata('user_id');
        }
        $verifier_info = $verifier_id ? $this->Model_Pengguna->ambil_by_id($verifier_id) : $this->db->get_where('users', ['role_id' => 4, 'status' => 'Aktif'])->row_array();
        if ($verifier_info && empty($verifier_id)) {
            $verifier_id = $verifier_info['id'];
        }

        $approver_id   = !empty($sesi['approver_id']) ? $sesi['approver_id'] : (!empty($hasil['approver_id']) ? $hasil['approver_id'] : (!empty($sampel_info['updated_by']) && ($sampel_info['status'] ?? '') === 'Approved / Final' ? $sampel_info['updated_by'] : NULL));
        $approver_info = $approver_id ? $this->Model_Pengguna->ambil_by_id($approver_id) : $this->db->get_where('users', ['role_id' => 5, 'status' => 'Aktif'])->row_array();
        if ($approver_info && empty($approver_id)) {
            $approver_id = $approver_info['id'];
        }

        $this->load->model('Model_User_Signature');
        return array(
            'penguji_id'         => $penguji_id,
            'penguji'            => $penguji_info,
            'verifier_id'        => $verifier_id,
            'verifier'           => $verifier_info,
            'approver_id'        => $approver_id,
            'approver'           => $approver_info,
            'signature_penguji'  => !empty($penguji_info['id']) ? $this->Model_User_Signature->ambil_by_user_id($penguji_info['id']) : NULL,
            'signature_verifier' => !empty($verifier_info['id']) ? $this->Model_User_Signature->ambil_by_user_id($verifier_info['id']) : NULL,
            'signature_approver' => !empty($approver_info['id']) ? $this->Model_User_Signature->ambil_by_user_id($approver_info['id']) : NULL,
        );
    }

    /**
     * Memetakan row hasil uji ke nama view cetak LCP HTML & metadata auditnya (NULL jika memakai fallback FPDF).
     */
    private function _resolve_lcp_view($hasil)
    {
        $kode = strtoupper(trim((string)($hasil['kode_template'] ?? '')));
        $nama_tpl = (string)($hasil['nama_template'] ?? '');
        $nama_uji = (string)($hasil['nama_pengujian'] ?? '');
        $sop      = (string)($hasil['sop_number'] ?? '');

        if ($kode === 'PANG-MIK-01' || stripos($sop, 'F.01B.05') !== FALSE) {
            return array('view' => 'pengujian/cetak_lcp_angka_mikroba_pangan', 'audit' => 'VIEW_LCP_PANG_MIK_01', 'template' => $kode ?: 'PANG-MIK-01');
        }
        if ($kode === 'PANG-MIK-02' || stripos($sop, 'F.01B.06') !== FALSE) {
            return array('view' => 'pengujian/cetak_lcp_penyaringan_pangan', 'audit' => 'VIEW_LCP_PANG_MIK_02', 'template' => $kode ?: 'PANG-MIK-02');
        }
        if ($kode === 'PANG-MIK-03' || stripos($sop, 'F.01B.07') !== FALSE) {
            return array('view' => 'pengujian/cetak_lcp_apm_3_5_pangan', 'audit' => 'VIEW_LCP_PANG_MIK_03', 'template' => $kode ?: 'PANG-MIK-03');
        }
        if ($kode === 'PANG-MIK-04' || stripos($sop, 'F.01B.08') !== FALSE) {
            return array('view' => 'pengujian/cetak_lcp_apm_10_pangan', 'audit' => 'VIEW_LCP_PANG_MIK_04', 'template' => $kode ?: 'PANG-MIK-04');
        }
        if ($kode === 'PANG-MIK-05' || stripos($sop, 'F.01B.10') !== FALSE) {
            return array('view' => 'pengujian/cetak_lcp_kualitatif_n5_pangan', 'audit' => 'VIEW_LCP_PANG_MIK_05', 'template' => $kode ?: 'PANG-MIK-05');
        }
        if ($kode === 'PANG-MIK-06' || stripos($sop, 'F.01B.11') !== FALSE) {
            return array('view' => 'pengujian/cetak_lcp_kualitatif_n10_pangan', 'audit' => 'VIEW_LCP_PANG_MIK_06', 'template' => $kode ?: 'PANG-MIK-06');
        }
        if ($kode === 'PANG-MIK-07' || stripos($sop, 'F.01B.12') !== FALSE) {
            return array('view' => 'pengujian/cetak_lcp_kualitatif_n30_pangan', 'audit' => 'VIEW_LCP_PANG_MIK_07', 'template' => $kode ?: 'PANG-MIK-07');
        }

        if (in_array($kode, array('OB-MIK-04', 'MIK-04'), TRUE) || (!empty($hasil['template_id']) && (int)$hasil['template_id'] === 19) || stripos($nama_tpl, 'Kualitatif') !== FALSE) {
            return array('view' => 'pengujian/cetak_lcp_kualitatif', 'audit' => 'VIEW_LCP_KUALITATIF', 'template' => $kode ?: 'OB-MIK-04');
        }
        if (in_array($kode, array('OB-MIK-01', 'MIK-01'), TRUE) || stripos($nama_tpl, 'Angka Lempeng Total') !== FALSE || stripos($nama_tpl, 'ALT') !== FALSE || (stripos($nama_tpl, 'Lempeng') !== FALSE && stripos($nama_tpl, 'Potensi') === FALSE)) {
            return array('view' => 'pengujian/cetak_lcp_alt_farmasi', 'audit' => 'VIEW_LCP_ALT', 'template' => $kode ?: 'OB-MIK-01');
        }
        if (in_array($kode, array('OB-MIK-02', 'MIK-02'), TRUE) || stripos($nama_tpl, 'Kapang') !== FALSE || stripos($nama_tpl, 'AKK') !== FALSE) {
            return array('view' => 'pengujian/cetak_lcp_akk_farmasi', 'audit' => 'VIEW_LCP_AKK', 'template' => $kode ?: 'OB-MIK-02');
        }
        if (in_array($kode, array('OB-MIK-03', 'MIK-03'), TRUE) || stripos($nama_tpl, 'Potensi Antibiotik') !== FALSE) {
            return array('view' => 'pengujian/cetak_lcp_potensi_antibiotik', 'audit' => 'VIEW_LCP_POTENSI_ANTIBIOTIK', 'template' => $kode ?: 'OB-MIK-03');
        }
        if (in_array($kode, array('OB-MIK-05', 'MIK-05'), TRUE) || stripos($nama_tpl, 'Endotoksin') !== FALSE) {
            return array('view' => 'pengujian/cetak_lcp_endotoksin_semi_kuantitatif', 'audit' => 'VIEW_LCP_ENDOTOKSIN', 'template' => $kode ?: 'OB-MIK-05');
        }
        if (in_array($kode, array('OB-MIK-06', 'MIK-06'), TRUE) || stripos($nama_tpl, 'Kepekaan LAL') !== FALSE || stripos($nama_tpl, 'Konfirmasi Kepekaan') !== FALSE) {
            return array('view' => 'pengujian/cetak_lcp_konfirmasi_kepekaan_lal', 'audit' => 'VIEW_LCP_KEPEKAAN_LAL', 'template' => $kode ?: 'OB-MIK-06');
        }
        if (in_array($kode, array('OB-KIM-01', 'KIM-01'), TRUE) || (!empty($hasil['template_id']) && (int)$hasil['template_id'] === 20) || stripos($nama_tpl, 'Reaksi Warna') !== FALSE) {
            return array('view' => 'pengujian/cetak_lcp_reaksi_warna', 'audit' => 'VIEW_LCP_REAKSI_WARNA', 'template' => $kode ?: 'OB-KIM-01');
        }

        // --- KHUSUS FORM LCP KOSMETIK ICP-MS: KOS-KIM-10 ---
        if (!empty($hasil['kode_template']) && strtoupper($hasil['kode_template']) === 'KOS-KIM-10') {
            $this->load->view('pengujian/cetak_lcp_icpms_kosmetik', $pangan_view_data);
            return;
        }

        // --- KHUSUS FORM LCP PANGAN ICP-MS (As & Pb): PANG-KIM-07 & PANG-KIM-08 ---
        if (!empty($hasil['kode_template']) && in_array(strtoupper($hasil['kode_template']), array('PANG-KIM-07', 'PANG-KIM-08'), TRUE)) {
            $this->load->view('pengujian/cetak_lcp_icpms_pangan', $pangan_view_data);
            return;
        }
        if (in_array($kode, array('OB-KIM-03', 'KIM-03'), TRUE) || stripos($nama_tpl, 'Keseragaman Kandungan') !== FALSE) {
            return array('view' => 'pengujian/cetak_lcp_keseragaman_kandungan', 'audit' => 'VIEW_LCP_KESERAGAMAN_KANDUNGAN', 'template' => $kode ?: 'OB-KIM-03');
        }
        if (in_array($kode, array('OB-KIM-04', 'KIM-04'), TRUE) || stripos($nama_tpl, 'Waktu Hancur') !== FALSE) {
            return array('view' => 'pengujian/cetak_lcp_waktu_hancur', 'audit' => 'VIEW_LCP_WAKTU_HANCUR', 'template' => $kode ?: 'OB-KIM-04');
        }
        if (in_array($kode, array('OB-KIM-05', 'KIM-05'), TRUE) || stripos($nama_tpl, 'Spektrofotometri') !== FALSE) {
            return array('view' => 'pengujian/cetak_lcp_spektrofotometri', 'audit' => 'VIEW_LCP_SPEKTROFOTOMETRI', 'template' => $kode ?: 'OB-KIM-05');
        }
        if (in_array($kode, array('OB-KIM-06', 'KIM-06', 'OB-KIM-14', 'KIM-14'), TRUE) || stripos($nama_tpl, 'Disolusi') !== FALSE) {
            $is_kckt_disolusi = ($kode === 'OB-KIM-14' || $kode === 'KIM-14' || stripos($nama_tpl, 'kckt') !== FALSE || stripos($nama_tpl, 'hplc') !== FALSE);
            return array('view' => 'pengujian/cetak_lcp_disolusi', 'audit' => $is_kckt_disolusi ? 'VIEW_LCP_DISOLUSI_KCKT' : 'VIEW_LCP_DISOLUSI', 'template' => $kode ?: 'OB-KIM-06');
        }
        if (in_array($kode, array('OB-KIM-07', 'KIM-07'), TRUE) || stripos($nama_tpl, 'kromatografi lapis tipis') !== FALSE || stripos($nama_uji, 'kromatografi lapis tipis') !== FALSE || stripos($nama_uji, 'klt') !== FALSE || stripos($sop, 'F.01A.10') !== FALSE) {
            return array('view' => 'pengujian/cetak_lcp_klt', 'audit' => 'VIEW_LCP_KLT', 'template' => $kode ?: 'OB-KIM-07');
        }
        if (in_array($kode, array('KOS-KIM-01', 'KOS-KIM-02'), TRUE)) {
            return array('view' => 'pengujian/cetak_lcp_kckt_kosmetik', 'audit' => 'VIEW_LCP_KCKT_KOSMETIK', 'template' => $kode);
        }
        if ($kode === 'KOS-KIM-03') {
            return array('view' => 'pengujian/cetak_lcp_reaksi_warna_kosmetik', 'audit' => '', 'template' => $kode);
        }
        if ($kode === 'KOS-KIM-04') {
            return array('view' => 'pengujian/cetak_lcp_titrimetri_kosmetik', 'audit' => '', 'template' => $kode);
        }
        if ($kode === 'KOS-KIM-05') {
            return array('view' => 'pengujian/cetak_lcp_klt_kosmetik', 'audit' => '', 'template' => $kode);
        }
        if (in_array($kode, array('KOS-KIM-06', 'KOS-KIM-07'), TRUE)) {
            return array('view' => 'pengujian/cetak_lcp_gcms_kosmetik', 'audit' => '', 'template' => $kode);
        }
        if ($kode === 'KOS-KIM-08') {
            return array('view' => 'pengujian/cetak_lcp_aas_kosmetik', 'audit' => '', 'template' => $kode);
        }
        if ($kode === 'KOS-KIM-09') {
            return array('view' => 'pengujian/cetak_lcp_gc_kosmetik', 'audit' => '', 'template' => $kode);
        }
        if ($kode === 'OT-MIK-01') {
            return array('view' => 'pengujian/cetak_lcp_alt_farmasi', 'audit' => 'VIEW_LCP_ALT_OT', 'template' => $kode);
        }
        if ($kode === 'OT-MIK-02') {
            return array('view' => 'pengujian/cetak_lcp_akk_farmasi', 'audit' => 'VIEW_LCP_AKK_OT', 'template' => $kode);
        }
        if ($kode === 'OT-MIK-03') {
            return array('view' => 'pengujian/cetak_lcp_semi_kuantitatif_ot', 'audit' => 'VIEW_LCP_SEMI_KUANTITATIF_OT', 'template' => $kode);
        }
        if ($kode === 'OT-MIK-04') {
            return array('view' => 'pengujian/cetak_lcp_kualitatif', 'audit' => 'VIEW_LCP_KUALITATIF_OT', 'template' => $kode);
        }
        if ($kode === 'OT-MIK-05') {
            return array('view' => 'pengujian/cetak_lcp_clostridia_ot', 'audit' => 'VIEW_LCP_CLOSTRIDIA_OT', 'template' => $kode);
        }
        if (in_array($kode, array('PANG-KIM-07', 'PANG-KIM-08', 'KOS-KIM-10'), TRUE)) {
            return array('view' => 'pengujian/cetak_lcp_icpms_pangan', 'audit' => '', 'template' => $kode);
        }
        if (stripos($kode, 'KOS-KIM-') === 0) {
            return array('view' => 'pengujian/cetak_lcp_kosmetik_lainnya', 'audit' => 'VIEW_LCP_KOSMETIK', 'template' => $kode);
        }
        if ($kode === 'PANG-KIM-05') {
            return array('view' => 'pengujian/cetak_lcp_kckt_pangan_kafein', 'audit' => '', 'template' => $kode);
        }
        if ($kode === 'PANG-KIM-06') {
            return array('view' => 'pengujian/cetak_lcp_kckt_pangan_pewarna', 'audit' => '', 'template' => $kode);
        }
        if ($kode === 'PANG-KIM-04') {
            return array('view' => 'pengujian/cetak_lcp_aas_pangan', 'audit' => 'VIEW_LCP_AAS_PANGAN', 'template' => $kode);
        }
        if (stripos($kode, 'PANG-KIM-') === 0) {
            return array('view' => 'pengujian/cetak_lcp_kckt_pangan', 'audit' => 'VIEW_LCP_KCKT_PANGAN', 'template' => $kode);
        }
        if (in_array($kode, array('OB-KIM-08', 'KIM-08'), TRUE) || stripos($nama_tpl, 'kromatografi cair kinerja tinggi') !== FALSE || stripos($nama_tpl, 'hplc') !== FALSE || stripos($nama_uji, 'kckt') !== FALSE || stripos($nama_uji, 'hplc') !== FALSE || stripos($sop, 'F.01A.12') !== FALSE) {
            return array('view' => 'pengujian/cetak_lcp_kckt', 'audit' => 'VIEW_LCP_KCKT', 'template' => $kode ?: 'OB-KIM-08');
        }
        if (in_array($kode, array('OB-KIM-09', 'KIM-09'), TRUE) || stripos($nama_tpl, 'kromatografi gas') !== FALSE || stripos($nama_tpl, 'gc-ms') !== FALSE || stripos($nama_tpl, 'gcms') !== FALSE || stripos($nama_uji, 'gc-ms') !== FALSE || stripos($nama_uji, 'gcms') !== FALSE || stripos($sop, 'F.01A.17') !== FALSE) {
            return array('view' => 'pengujian/cetak_lcp_gcms', 'audit' => 'VIEW_LCP_GCMS', 'template' => $kode ?: 'OB-KIM-09');
        }
        if (in_array($kode, array('OB-KIM-10', 'KIM-10'), TRUE) || stripos($nama_tpl, 'pemerian') !== FALSE || stripos($nama_uji, 'pemerian') !== FALSE || stripos($nama_uji, 'organoleptis') !== FALSE || stripos($sop, 'F.01A.25') !== FALSE) {
            return array('view' => 'pengujian/cetak_lcp_pemerian', 'audit' => 'VIEW_LCP_PEMERIAN', 'template' => $kode ?: 'OB-KIM-10');
        }
        if (in_array($kode, array('OB-KIM-11', 'KIM-11'), TRUE) || stripos($nama_tpl, 'ph') !== FALSE || stripos($nama_uji, 'penetapan ph') !== FALSE || strtolower(trim($nama_uji)) === 'ph' || stripos($sop, 'F.01A.27') !== FALSE) {
            return array('view' => 'pengujian/cetak_lcp_ph', 'audit' => 'VIEW_LCP_PH', 'template' => $kode ?: 'OB-KIM-11');
        }
        if (in_array($kode, array('OB-KIM-12', 'KIM-12'), TRUE) || stripos($nama_tpl, 'bobot jenis') !== FALSE || stripos($nama_uji, 'bobot jenis') !== FALSE || stripos($nama_uji, 'bj') !== FALSE || stripos($sop, 'F.01A.28') !== FALSE) {
            return array('view' => 'pengujian/cetak_lcp_bobot_jenis', 'audit' => 'VIEW_LCP_BOBOT_JENIS', 'template' => $kode ?: 'OB-KIM-12');
        }
        if (in_array($kode, array('OB-KIM-13', 'KIM-13'), TRUE) || stripos($nama_tpl, 'titrimetri') !== FALSE || stripos($nama_uji, 'titrimetri') !== FALSE || stripos($nama_uji, 'titrasi') !== FALSE || stripos($sop, 'F.01A.07') !== FALSE) {
            return array('view' => 'pengujian/cetak_lcp_titrimetri', 'audit' => 'VIEW_LCP_TITRIMETRI', 'template' => $kode ?: 'OB-KIM-13');
        }

        // Deteksi otomatis dari struktur key payload data_hasil (ketika template_id = 0 / NULL di test_results)
        if (!empty($hasil['data_hasil'])) {
            $dh = is_array($hasil['data_hasil']) ? $hasil['data_hasil'] : json_decode($hasil['data_hasil'], TRUE);
            $pv = (is_array($dh) && isset($dh['parameter_values']) && is_array($dh['parameter_values']))
                ? array_merge($dh, $dh['parameter_values'])
                : (is_array($dh) ? $dh : array());

            if (!empty($pv)) {
                if (isset($pv['hasil_akk_angka']) || isset($pv['perhitungan_akk_rumus_atas']) || isset($pv['spike_candida_jumlah']) || isset($pv['mikroba_candida']) || isset($pv['mikroba_aspergillus'])) {
                    return array('view' => 'pengujian/cetak_lcp_akk_farmasi', 'audit' => 'VIEW_LCP_AKK', 'template' => 'OB-MIK-02');
                }
                if (isset($pv['hasil_alt_angka']) || isset($pv['perhitungan_alt_rumus_atas']) || isset($pv['spike_staphylococcus_jumlah']) || isset($pv['mikroba_bacillus']) || isset($pv['tabel_koloni'])) {
                    return array('view' => 'pengujian/cetak_lcp_alt_farmasi', 'audit' => 'VIEW_LCP_ALT', 'template' => 'OB-MIK-01');
                }
                if (isset($pv['tabel_tahapan']) || isset($pv['baku_staphylococcus']) || isset($pv['target_staphylococcus'])) {
                    return array('view' => 'pengujian/cetak_lcp_kualitatif', 'audit' => 'VIEW_LCP_KUALITATIF', 'template' => 'OB-MIK-04');
                }
                if (isset($pv['tabel_s1']) || isset($pv['rata_rata_s1']) || isset($pv['toleransi_q'])) {
                    return array('view' => 'pengujian/cetak_lcp_disolusi', 'audit' => 'VIEW_LCP_DISOLUSI', 'template' => 'OB-KIM-06');
                }
                if (isset($pv['nilai_keberterimaan_np']) || isset($pv['tabel_bobot'])) {
                    return array('view' => 'pengujian/cetak_lcp_keragaman_bobot', 'audit' => 'VIEW_LCP_KERAGAMAN_BOBOT', 'template' => 'OB-KIM-02');
                }
                if (isset($pv['tabel_tahap1']) && isset($pv['satuan_sediaan'])) {
                    return array('view' => 'pengujian/cetak_lcp_keseragaman_kandungan', 'audit' => 'VIEW_LCP_KESERAGAMAN_KANDUNGAN', 'template' => 'OB-KIM-03');
                }
                if (isset($pv['rasio_ion_1']) || isset($pv['tabel_ion'])) {
                    return array('view' => 'pengujian/cetak_lcp_gcms', 'audit' => 'VIEW_LCP_GCMS', 'template' => 'OB-KIM-09');
                }
                if (isset($pv['tabel_baku_kurva']) || isset($pv['regresi_r'])) {
                    return array('view' => 'pengujian/cetak_lcp_kckt', 'audit' => 'VIEW_LCP_KCKT', 'template' => 'OB-KIM-08');
                }
                if (isset($pv['tabel_rf']) || isset($pv['jarak_elusi'])) {
                    return array('view' => 'pengujian/cetak_lcp_klt', 'audit' => 'VIEW_LCP_KLT', 'template' => 'OB-KIM-07');
                }
            }
        }

        return NULL;
    }


    /**
     * FASE 4 — Halaman Workspace Penyelia (Verifikasi Laporan)
     */
    public function verifikasi()
    {
        $this->cek_hak_akses('pengujian_verify');

        $this->data['halaman_aktif'] = 'pengujian_verifikasi';
        $this->data['judul_halaman'] = 'Verifikasi Laporan';
        $komoditi_akses = $this->session->userdata('komoditi_akses') ?: array('obat');
        $antrean = $this->Model_Pengujian->ambil_antrean_verifikasi($komoditi_akses);
        
        $session_id_selected = $this->input->get('session_id', TRUE);
        $selected_item = NULL;
        $selected_forms = array();

        if (!empty($antrean)) {
            if ($session_id_selected) {
                foreach ($antrean as $item) {
                    if ($item['id'] == $session_id_selected) {
                        $selected_item = $item;
                        break;
                    }
                }
            }
            if (!$selected_item) {
                $selected_item = $antrean[0];
            }

            if ($selected_item) {
                $selected_forms = $this->Model_Pengujian->ambil_hasil_by_session($selected_item['id']);
            }
        }

        $this->data['antrean_verifikasi']  = $antrean;
        $this->data['selected_item']       = $selected_item;
        $this->data['selected_forms']      = $selected_forms;
        $this->data['daftar_alat']         = $this->Model_Alat->ambil_semua();
        $this->data['daftar_reagen']       = $this->Model_Reagen->ambil_semua();

        $this->muat_tampilan('pengujian/verifikasi');
    }

    /**
     * FASE 4 — Proses Setujui Verifikasi Laporan Uji
     * Transisi: "Menunggu Verifikasi" -> "Menunggu Approval"
     * 
     * @param int $test_id
     */
    public function proses_verifikasi($test_id = NULL)
    {
        $this->cek_hak_akses('pengujian_verify');

        if ($this->input->method() !== 'post') {
            redirect('pengujian/verifikasi');
        }

        $hasil = $this->Model_Pengujian->ambil_hasil_by_id($test_id);
        if (!$hasil) {
            show_404();
        }

        if (!in_array($hasil['status'], array('Menunggu Verifikasi', 'Ditolak MT'), TRUE)) {
            $this->session->set_flashdata('pesan_gagal', 'Laporan ini tidak dalam status verifikasi.');
            redirect('pengujian/detail/' . $test_id);
        }

        $verifier_id = $this->session->userdata('user_id');

        if ($this->Model_Pengujian->verifikasi_hasil($test_id, $verifier_id)) {
            $this->catat_audit('VERIFIKASI', 'Pengujian', array(
                'test_id'          => $test_id,
                'sample_id'        => $hasil['sample_id'],
                'verifier_id'      => $verifier_id,
                'status_sebelum'   => $hasil['status'],
                'status_sesudah'   => 'Menunggu Approval',
                'waktu_verifikasi' => date('Y-m-d H:i:s')
            ));

            $this->session->set_flashdata('pesan_sukses', 'Laporan hasil pengujian berhasil diverifikasi dan diteruskan ke alur Approval (Menunggu Approval).');
            redirect('pengujian/detail/' . $test_id);
        } else {
            $this->session->set_flashdata('pesan_gagal', 'Gagal memproses verifikasi laporan.');
            redirect('pengujian/detail/' . $test_id);
        }
    }

    /**
     * FASE 4 — Proses Penolakan Hasil Uji oleh Penyelia
     * Transisi: "Menunggu Verifikasi" / "Ditolak MT" -> "Ditolak"
     * Requirement: Alasan penolakan WAJIB diisi.
     * 
     * @param int $test_id
     */
    public function proses_penolakan($test_id = NULL)
    {
        $this->cek_hak_akses('pengujian_verify');

        if ($this->input->method() !== 'post') {
            redirect('pengujian/verifikasi');
        }

        $hasil = $this->Model_Pengujian->ambil_hasil_by_id($test_id);
        if (!$hasil) {
            show_404();
        }

        if (!in_array($hasil['status'], array('Menunggu Verifikasi', 'Ditolak MT'), TRUE)) {
            $this->session->set_flashdata('pesan_gagal', 'Laporan ini tidak dalam status verifikasi.');
            redirect('pengujian/detail/' . $test_id);
        }

        $alasan_penolakan = trim($this->input->post('alasan_penolakan', TRUE));

        // Validasi Mandatory Rejection Reason
        if (empty($alasan_penolakan)) {
            $this->session->set_flashdata('pesan_gagal', 'Alasan penolakan WAJIB diisi saat menolak hasil pengujian.');
            redirect('pengujian/detail/' . $test_id);
        }

        $verifier_id = $this->session->userdata('user_id');

        if ($this->Model_Pengujian->tolak_hasil($test_id, $verifier_id, $alasan_penolakan)) {
            $this->catat_audit('PENOLAKAN_VERIFIKASI', 'Pengujian', array(
                'test_id'          => $test_id,
                'sample_id'        => $hasil['sample_id'],
                'verifier_id'      => $verifier_id,
                'alasan_penolakan' => $alasan_penolakan,
                'status_sebelum'   => $hasil['status'],
                'status_sesudah'   => 'Ditolak',
                'waktu_verifikasi' => date('Y-m-d H:i:s')
            ));

            $this->session->set_flashdata('pesan_sukses', 'Hasil pengujian berhasil ditolak dan dikembalikan ke Penguji untuk revisi.');
            redirect('pengujian/detail/' . $test_id);
        } else {
            $this->session->set_flashdata('pesan_gagal', 'Gagal memproses penolakan laporan.');
            redirect('pengujian/detail/' . $test_id);
        }
    }

    /**
     * FASE 4 — Memproses Verifikasi Sesi Pengujian oleh Penyelia
     */
    public function verifikasi_sesi($session_id = NULL)
    {
        $this->cek_hak_akses('pengujian_verify');

        if ($this->input->method() !== 'post') {
            redirect('pengujian/verifikasi');
        }

        $sesi = $this->Model_Pengujian->ambil_sesi_by_id($session_id);
        if (!$sesi) {
            show_404();
        }

        if (!in_array($sesi['status'], array('Menunggu Verifikasi', 'Ditolak MT'), TRUE)) {
            $this->session->set_flashdata('pesan_gagal', 'Sesi ini tidak dalam status yang dapat diverifikasi.');
            redirect('pengujian/detail_sesi/' . $session_id);
        }

        $verifier_id = $this->session->userdata('user_id');

        if ($this->Model_Pengujian->verifikasi_sesi($session_id, $verifier_id)) {
            $this->catat_audit('VERIFIKASI_SESI', 'Pengujian', array(
                'testing_session_id' => $session_id,
                'sample_id'          => $sesi['sample_id'],
                'verifier_id'        => $verifier_id,
                'status_sebelum'     => $sesi['status'],
                'status_sesudah'     => 'Menunggu Approval'
            ));

            $this->session->set_flashdata('pesan_sukses', 'Sesi pengujian berhasil diverifikasi dan diteruskan ke Manajer Teknis (Menunggu Approval).');
            redirect('pengujian/detail_sesi/' . $session_id);
        } else {
            $this->session->set_flashdata('pesan_gagal', 'Gagal memproses verifikasi sesi.');
            redirect('pengujian/detail_sesi/' . $session_id);
        }
    }

    /**
     * FASE 4 — Memproses Penolakan Sesi Pengujian oleh Penyelia
     */
    public function tolak_sesi($session_id = NULL)
    {
        $this->cek_hak_akses('pengujian_verify');

        if ($this->input->method() !== 'post') {
            redirect('pengujian/verifikasi');
        }

        $sesi = $this->Model_Pengujian->ambil_sesi_by_id($session_id);
        if (!$sesi) {
            show_404();
        }

        if (!in_array($sesi['status'], array('Menunggu Verifikasi', 'Ditolak MT'), TRUE)) {
            $this->session->set_flashdata('pesan_gagal', 'Sesi ini tidak dalam status yang dapat ditolak oleh penyelia.');
            redirect('pengujian/detail_sesi/' . $session_id);
        }

        $alasan_penolakan = trim($this->input->post('alasan_penolakan', TRUE));
        if (empty($alasan_penolakan)) {
            $this->session->set_flashdata('pesan_gagal', 'Alasan penolakan WAJIB diisi.');
            redirect('pengujian/detail_sesi/' . $session_id);
        }

        $verifier_id = $this->session->userdata('user_id');

        if ($this->Model_Pengujian->tolak_sesi($session_id, $verifier_id, $alasan_penolakan)) {
            $this->catat_audit('PENOLAKAN_VERIFIKASI_SESI', 'Pengujian', array(
                'testing_session_id' => $session_id,
                'sample_id'          => $sesi['sample_id'],
                'verifier_id'        => $verifier_id,
                'alasan_penolakan'   => $alasan_penolakan,
                'status_sebelum'     => $sesi['status'],
                'status_sesudah'     => 'Ditolak'
            ));

            $this->session->set_flashdata('pesan_sukses', 'Sesi pengujian berhasil ditolak dan dikembalikan ke Penguji untuk revisi.');
            redirect('pengujian/detail_sesi/' . $session_id);
        } else {
            $this->session->set_flashdata('pesan_gagal', 'Gagal memproses penolakan sesi.');
            redirect('pengujian/detail_sesi/' . $session_id);
        }
    }

    /**
     * FASE 5 — Memproses Approval Sesi Pengujian oleh Manajer Teknis
     */
    public function approve_sesi($session_id = NULL)
    {
        $this->cek_hak_akses('pengujian_approve');

        $sesi = $this->Model_Pengujian->ambil_sesi_by_id($session_id);
        if (!$sesi) {
            show_404();
        }

        // Pencegahan Bypass: Keputusan persetujuan akhir MT diproses di tingkat sampel
        // agar seluruh sesi wajib (Kimia & Mikrobiologi) dievaluasi kelengkapannya secara komprehensif.
        $this->session->set_flashdata('pesan_gagal', 'Persetujuan Manajer Teknis harus dilakukan di tingkat sampel untuk memastikan kelengkapan seluruh sesi pengujian wajib.');
        redirect('pengujian/tinjauan_lhu/' . $sesi['sample_id']);
    }

    /**
     * FASE 4 — Form & Proses Revisi Sesi Pengujian oleh Penguji
     * Transisi: "Ditolak" -> "Menunggu Verifikasi"
     * 
     * @param int $session_id
     */
    public function revisi_sesi($session_id = NULL)
    {
        $this->cek_hak_akses('pengujian_input');

        $sesi = $this->Model_Pengujian->ambil_sesi_by_id($session_id);
        if (!$sesi) {
            show_404();
        }

        // Ownership validation: Penguji hanya boleh merevisi session miliknya
        if ($sesi['penguji_id'] != $this->session->userdata('user_id')) {
            $this->session->set_flashdata('pesan_gagal', 'Anda tidak berhak merevisi sesi pengujian ini (ownership mismatch).');
            redirect('pengujian/riwayat');
        }

        // Status validation: Hanya session berstatus Ditolak yang dapat direvisi
        if ($sesi['status'] !== 'Ditolak') {
            $this->session->set_flashdata('pesan_gagal', 'Sesi pengujian ini tidak dalam status "Ditolak" sehingga tidak dapat direvisi.');
            redirect('pengujian/detail_sesi/' . $session_id);
        }

        $forms = $this->Model_Pengujian->ambil_hasil_by_session($session_id);

        if ($this->input->method() === 'post') {
            $forms_input = $this->input->post('forms', TRUE);
            if (!is_array($forms_input)) {
                $forms_input = array();
            }

            $this->_process_uploaded_form_files($session_id, $forms_input);

            if ($this->Model_Pengujian->revisi_sesi($session_id, $forms_input)) {
                $this->catat_audit('REVISI_SESI', 'Pengujian', array(
                    'testing_session_id' => $session_id,
                    'sample_id'          => $sesi['sample_id'],
                    'status_sebelum'     => 'Ditolak',
                    'status_sesudah'     => 'Menunggu Verifikasi'
                ));

                $this->session->set_flashdata('pesan_sukses', 'Revisi hasil pengujian sesi berhasil disimpan dan dikirim kembali ke Penyelia (Menunggu Verifikasi).');
                redirect('pengujian/detail_sesi/' . $session_id);
            } else {
                $this->session->set_flashdata('pesan_gagal', 'Gagal menyimpan revisi sesi pengujian.');
            }
        }

        $this->data['halaman_aktif'] = 'pengujian_riwayat';
        $this->data['judul_halaman'] = 'Revisi Hasil Pengujian Sesi: ' . html_escape($sesi['nama_sampel']);
        $this->data['sesi']          = $sesi;
        $this->data['forms']         = $forms;
        $this->data['hasil_forms']   = $forms;
        $this->data['daftar_alat']              = $this->Model_Alat->ambil_semua();
        $this->data['daftar_reagen']            = $this->Model_Reagen->ambil_semua();
        $this->load->model('Model_Metode');
        $this->data['opsi_kromatografi_pangan'] = $this->Model_Metode->ambil_opsi_kromatografi_pangan();

        $this->muat_tampilan($this->_resolve_proses_sesi_view($sesi));
    }

    /**
     * Menangani upload berkas lampiran form (file_{form_id}_{field_id}) pada proses & revisi sesi.
     */
    private function _process_uploaded_form_files($session_id, &$forms_input)
    {
        $uploaded_lampiran = array();
        if (empty($_FILES)) {
            return $uploaded_lampiran;
        }

        $upload_dir = FCPATH . 'uploads/pengujian/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, TRUE);
        }

        $allowed_exts = array('jpg', 'jpeg', 'png', 'gif', 'pdf');
        foreach ($_FILES as $file_field => $file_info) {
            if (!empty($file_info['name']) && isset($file_info['error']) && $file_info['error'] === UPLOAD_ERR_OK) {
                if (preg_match('/^file_(\d+)_(.+)$/', $file_field, $matches)) {
                    $f_id   = (int)$matches[1];
                    $fld_id = $matches[2];
                    $ext    = strtolower(pathinfo($file_info['name'], PATHINFO_EXTENSION));
                    if (in_array($ext, $allowed_exts, TRUE)) {
                        $new_filename = 'PENGUJIAN_' . $session_id . '_' . $f_id . '_' . $fld_id . '_' . time() . '.' . $ext;
                        $dest = $upload_dir . $new_filename;
                        if (move_uploaded_file($file_info['tmp_name'], $dest)) {
                            $rel_path = 'uploads/pengujian/' . $new_filename;
                            if (!isset($forms_input[$f_id]) || !is_array($forms_input[$f_id])) {
                                $forms_input[$f_id] = array();
                            }
                            if (!isset($forms_input[$f_id]['hasil']) || !is_array($forms_input[$f_id]['hasil'])) {
                                $forms_input[$f_id]['hasil'] = array();
                            }
                            $forms_input[$f_id]['hasil'][$fld_id] = $rel_path;
                            if ($fld_id === 'lampiran_alat') {
                                $uploaded_lampiran[$f_id] = $rel_path;
                            }
                        }
                    }
                }
            }
        }
        return $uploaded_lampiran;
    }

    /**
     * FASE 4 — Form & Proses Revisi Hasil Pengujian oleh Penguji (Legacy Single Form)
     * Transisi: "Ditolak" -> "Menunggu Verifikasi"
     * 
     * @param int $test_id
     */
    public function revisi($test_id = NULL)
    {
        $this->cek_hak_akses('pengujian_input');

        $hasil = $this->Model_Pengujian->ambil_hasil_by_id($test_id);
        if (!$hasil) {
            show_404();
        }

        if ($hasil['status'] !== 'Ditolak') {
            $this->session->set_flashdata('pesan_gagal', 'Hasil pengujian ini tidak dalam status "Ditolak" sehingga tidak dapat direvisi.');
            redirect('pengujian/detail/' . $test_id);
        }

        if ($hasil['penguji_id'] != $this->session->userdata('user_id')) {
            $this->session->set_flashdata('pesan_gagal', 'Anda tidak berhak merevisi hasil pengujian ini karena bukan milik Anda.');
            redirect('pengujian/detail/' . $test_id);
        }

        $sampel = $this->Model_Sampel->ambil_by_id($hasil['sample_id']);

        if ($this->input->method() === 'post') {
            $template_id = $this->input->post('template_id', TRUE) ?: $hasil['template_id'];
            $method_id   = $this->input->post('method_id', TRUE) ?: $hasil['method_id'];
            $kesimpulan  = $this->input->post('kesimpulan', TRUE);
            $catatan     = $this->input->post('catatan', TRUE);
            $hasil_input = $this->input->post('hasil', TRUE);

            if (!is_array($hasil_input)) {
                $hasil_input = array();
            }

            $data_revisi = array(
                'method_id'   => $method_id ?: NULL,
                'template_id' => $template_id ?: NULL,
                'data_hasil'  => json_encode($hasil_input, JSON_UNESCAPED_UNICODE),
                'kesimpulan'  => $kesimpulan ?: 'Belum Disimpulkan',
                'catatan'     => $catatan ?: NULL
            );

            if ($this->Model_Pengujian->revisi_hasil($test_id, $data_revisi)) {
                // Regenerate LHU PDF
                $template_info = $this->Model_Template->ambil_by_id($template_id);
                $hasil_info    = $this->Model_Pengujian->ambil_hasil_by_id($test_id);
                $penguji_info  = $this->Model_Pengguna->ambil_by_id($hasil['penguji_id']);

                if ($template_info && !empty($template_info['skema_form'])) {
                    $template_info['fields_map'] = json_decode($template_info['skema_form'], true);
                }

                $pdf_dir  = FCPATH . 'uploads/laporan/';
                $pdf_name = 'LHU_REV_' . $hasil['sample_id'] . '_' . $test_id . '_' . time() . '.pdf';
                $pdf_path = $pdf_dir . $pdf_name;

                try {
                    $pdf_gen = new Laporan_PDF();
                    $pdf_gen->buat_laporan($sampel, $hasil_info, $template_info, $penguji_info, $pdf_path);
                    
                    $rel_path = 'uploads/laporan/' . $pdf_name;
                    $this->Model_Pengujian->update_file_laporan($test_id, $rel_path);
                } catch (Exception $e) {
                    // Log warning
                }

                $this->catat_audit('REVISI_HASIL', 'Pengujian', array(
                    'test_id'        => $test_id,
                    'sample_id'      => $hasil['sample_id'],
                    'status_sebelum' => 'Ditolak',
                    'status_sesudah' => 'Menunggu Verifikasi'
                ));

                $this->session->set_flashdata('pesan_sukses', 'Hasil pengujian telah berhasil direvisi dan dikirimkan kembali ke Penyelia (Menunggu Verifikasi).');
                redirect('pengujian/detail/' . $test_id);
            } else {
                $this->session->set_flashdata('pesan_gagal', 'Gagal menyimpan revisi pengujian.');
            }
        }

        $template_selected = NULL;
        if (!empty($hasil['template_id'])) {
            $template_selected = $this->Model_Template->ambil_by_id($hasil['template_id']);
        }

        $this->data['halaman_aktif']     = 'pengujian_riwayat';
        $this->data['judul_halaman']     = 'Revisi Hasil Pengujian: ' . html_escape($sampel['nama_sampel']);
        
        $this->data['sampel']            = $sampel;
        $this->data['hasil']             = $hasil;
        $this->data['daftar_template']   = $this->Model_Template->ambil_aktif();
        $this->data['daftar_metode']     = $this->Model_Metode->ambil_aktif();
        $this->data['template_selected'] = $template_selected;

        $this->muat_tampilan('pengujian/revisi');
    }

    /**
     * FASE 5 — Menampilkan daftar laporan yang menunggu approval Manajer Teknis (Berbasis Sampel)
     */
    public function approval()
    {
        $this->cek_hak_akses('pengujian_approve');

        $this->data['halaman_aktif'] = 'pengujian_approval';
        $this->data['judul_halaman'] = 'Antrean Approval Laporan';

        $komoditi_akses = $this->session->userdata('komoditi_akses') ?: array('obat');
        $this->data['antrean'] = $this->Model_Pengujian->ambil_antrean_approval_sampel($komoditi_akses);

        $this->muat_tampilan('pengujian/approval');
    }

    /**
     * FASE 5 — Halaman Tinjauan LHU Komprehensif Lintas Sesi untuk Manajer Teknis (MT)
     *
     * Menampilkan seluruh hasil pengujian per sampel (Kimia, Mikrobiologi, atau keduanya)
     * secara transparan beserta evaluasi kelengkapan sesi wajib sebelum persetujuan final.
     *
     * @param int $sample_id
     */
    public function tinjauan_lhu($sample_id = NULL)
    {
        $this->cek_hak_akses('laporan_view');

        if (empty($sample_id)) {
            show_404();
        }

        $tinjauan = $this->Model_Pengujian->ambil_tinjauan_lhu_sampel($sample_id);
        if (!$tinjauan) {
            show_404();
        }

        $is_mt = $this->Model_Hak_Akses->memiliki_akses($this->session->userdata('role_id'), 'pengujian_approve');
        $this->data['is_mt']         = $is_mt;
        $this->data['halaman_aktif'] = $is_mt ? 'pengujian_approval' : 'pengujian_riwayat';
        $this->data['judul_halaman'] = 'Tinjauan Detail Laporan Pengujian: ' . html_escape($tinjauan['sampel']['nama_sampel']);
        $this->data['sampel']        = $tinjauan['sampel'];
        $this->data['kelengkapan']   = $tinjauan['kelengkapan'];
        $this->data['sesi_list']     = $tinjauan['sesi_list'];

        $this->muat_tampilan('pengujian/tinjauan_lhu');
    }

    /**
     * FASE 5 (Tahap 3) — Memproses Approval MT untuk Seluruh Sesi Wajib Sampel
     *
     * @param int $sample_id
     */
    public function proses_approval_sampel($sample_id = NULL)
    {
        $this->cek_hak_akses('pengujian_approve');

        if ($this->input->method() !== 'post') {
            redirect('pengujian/tinjauan_lhu/' . $sample_id);
        }

        $approver_id = (int)$this->session->userdata('user_id');
        $username    = (string)$this->session->userdata('username');

        $hasil = $this->Model_Pengujian->approve_sampel_mt($sample_id, $approver_id, $username);

        if ($hasil['sukses']) {
            $this->session->set_flashdata('pesan_sukses', $hasil['pesan'] . ' Laporan kini dapat dilihat di Riwayat Approval.');
            redirect('pengujian/tinjauan_lhu/' . $sample_id);
        } else {
            $this->session->set_flashdata('pesan_gagal', $hasil['pesan']);
            redirect('pengujian/tinjauan_lhu/' . $sample_id);
        }
    }

    /**
     * FASE 5 (Tahap 3) — Memproses Penolakan Pengujian Sampel oleh MT dengan Alasan Wajib
     *
     * @param int $sample_id
     */
    public function proses_penolakan_sampel($sample_id = NULL)
    {
        $this->cek_hak_akses('pengujian_approve');

        if ($this->input->method() !== 'post') {
            redirect('pengujian/tinjauan_lhu/' . $sample_id);
        }

        $sample_id   = (int)$sample_id;
        $alasan      = $this->input->post('alasan_penolakan', TRUE);
        $target_sesi = $this->input->post('target_sesi', TRUE);
        $approver_id = (int)$this->session->userdata('user_id');
        $username    = (string)$this->session->userdata('username');

        // Dukungan Penolakan Parsial: Tolak sesi spesifik (Kimia saja / Mikrobiologi saja) atau Tolak Semua Sesi
        if (!empty($target_sesi) && $target_sesi !== 'semua' && is_numeric($target_sesi)) {
            $hasil = $this->Model_Pengujian->tolak_sesi_mt((int)$target_sesi, $approver_id, $alasan, $username);
        } else {
            $hasil = $this->Model_Pengujian->tolak_sampel_mt($sample_id, $approver_id, $alasan, $username);
        }

        if ($hasil['sukses']) {
            $this->session->set_flashdata('pesan_sukses', $hasil['pesan']);
            redirect('pengujian/tinjauan_lhu/' . $sample_id);
        } else {
            $this->session->set_flashdata('pesan_gagal', $hasil['pesan']);
            redirect('pengujian/tinjauan_lhu/' . $sample_id);
        }
    }

    /**
     * Historical Laporan yang Telah Diverifikasi oleh Penyelia
     */
    public function riwayat_verifikasi()
    {
        $this->cek_hak_akses('pengujian_verify');

        $this->data['halaman_aktif'] = 'pengujian_riwayat_verifikasi';
        $this->data['judul_halaman'] = 'Riwayat Verifikasi Laporan (Penyelia)';

        $komoditi_session = $this->session->userdata('komoditi_aktif') ?: 'obat';
        $komoditi = $this->input->get('komoditi', TRUE) ?: $komoditi_session;
        $this->data['komoditi_aktif'] = $komoditi;

        $user_id = $this->session->userdata('user_id');
        $this->data['daftar_hasil'] = $this->Model_Pengujian->ambil_riwayat_verifikasi_by_user($user_id, $komoditi);

        $this->muat_tampilan('pengujian/riwayat');
    }

    /**
     * Historical Laporan yang Telah Diapprove oleh Manajer Teknis
     */
    public function riwayat_approval()
    {
        $this->cek_hak_akses('pengujian_approve');

        $this->data['halaman_aktif'] = 'pengujian_riwayat_approval';
        $this->data['judul_halaman'] = 'Riwayat Approval Laporan (Manajer Teknis)';

        $komoditi_session = $this->session->userdata('komoditi_aktif') ?: 'obat';
        $komoditi = $this->input->get('komoditi', TRUE) ?: $komoditi_session;
        $this->data['komoditi_aktif'] = $komoditi;

        $user_id = $this->session->userdata('user_id');
        $this->data['daftar_hasil'] = $this->Model_Pengujian->ambil_riwayat_approval_by_user($user_id, $komoditi);

        $this->muat_tampilan('pengujian/riwayat');
    }

    /**
     * Historical Riwayat Pengujian Khusus Role Penguji (Personal Log)
     * Hanya menampilkan data sesi pengujian yang dilakukan oleh Penguji yang sedang login:
     * - Penguji: sesi pengujian di mana ts.penguji_id = user_id
     */
    public function riwayat_saya()
    {
        $role_id = (int)$this->session->userdata('role_id');
        $user_id = (int)$this->session->userdata('user_id');

        // Validasi hak akses: Khusus Penguji (role_id 3 atau permission pengujian_input murni)
        $is_penguji  = ($role_id === 3) || ($this->Model_Hak_Akses->memiliki_akses($role_id, 'pengujian_input') && !$this->Model_Hak_Akses->memiliki_akses($role_id, 'pengujian_verify') && !$this->Model_Hak_Akses->memiliki_akses($role_id, 'pengujian_approve'));

        if (!$is_penguji) {
            $this->session->set_flashdata('pesan_gagal', 'Historical Pengujian Saya khusus hanya untuk akun Penguji.');
            redirect('dasbor');
            return;
        }

        $komoditi_session = $this->session->userdata('komoditi_aktif') ?: 'obat';
        $komoditi = $this->input->get('komoditi', TRUE) ?: $komoditi_session;

        $this->data['halaman_aktif']      = 'pengujian_riwayat_saya';
        $this->data['judul_halaman']      = 'Historical Riwayat Pengujian Saya';
        $this->data['komoditi_aktif']     = $komoditi;
        $this->data['daftar_hasil']       = $this->Model_Pengujian->ambil_riwayat_penguji_by_user($user_id, $komoditi);
        $this->data['tipe_riwayat_saya']  = 'penguji';

        $this->muat_tampilan('pengujian/riwayat');
    }

    /**
     * FASE 5 — Memproses Approval oleh Manajer Teknis
     * 
     * @param int $test_id
     */
    public function proses_approval($test_id = NULL)
    {
        $this->cek_hak_akses('pengujian_approve');

        if ($this->input->method() !== 'post') {
            show_404();
        }

        $hasil = $this->Model_Pengujian->ambil_hasil_by_id($test_id);
        if (!$hasil) {
            $this->session->set_flashdata('pesan_gagal', 'Data pengujian tidak ditemukan.');
            redirect('pengujian/approval');
        }

        if ($hasil['status'] !== 'Menunggu Approval') {
            $this->session->set_flashdata('pesan_gagal', 'Laporan ini tidak dalam status "Menunggu Approval".');
            redirect('pengujian/detail/' . $test_id);
        }

        $approver_id = $this->session->userdata('user_id');

        if ($this->Model_Pengujian->approve_hasil($test_id, $approver_id)) {
            $this->catat_audit('APPROVAL', 'Pengujian', array(
                'test_id'        => $test_id,
                'sample_id'      => $hasil['sample_id'],
                'status_sebelum' => 'Menunggu Approval',
                'status_sesudah' => 'Approved / Final'
            ));

            $this->session->set_flashdata('pesan_sukses', 'Laporan hasil pengujian berhasil di-approve (Approved / Final).');
            redirect('pengujian/detail/' . $test_id);
        } else {
            $this->session->set_flashdata('pesan_gagal', 'Terjadi kesalahan saat menyimpan approval.');
            redirect('pengujian/detail/' . $test_id);
        }
    }


    /**
     * Endpoint AJAX untuk mengambil riwayat preparasi dari sesi/sampel sebelumnya
     * berdasarkan template_id formulir pengujian yang sedang dibuka.
     */
    public function ajax_riwayat_preparasi()
    {
        $this->cek_hak_akses('pengujian_input');

        $template_id = (int)$this->input->get('template_id');
        $current_session_id = (int)$this->input->get('session_id');

        if ($template_id <= 0) {
            return $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Template ID tidak valid.')));
        }

        $user_id = $this->session->userdata('user_id');
        $raw_list = $this->Model_Pengujian->ambil_riwayat_preparasi_by_template($template_id, $current_session_id, NULL);

        // Blacklist key yang TIDAK BOLEH disalin (identitas sampel, hasil pengujian, tabel hitung hasil, lampiran)
        $blacklist_keys = array(
            'csrf_token',
            'lampiran_alat',
            'file_lampiran_alat',
            'kesimpulan_status',
            'kesimpulan_lcp',
            'kesimpulan',
            'catatan',
            'tabel_koloni',
            'total_koloni',
            'cawan_a',
            'cawan_b',
            'hasil_alt_angka',
            'hasil_akk_angka',
            'hasil_uji',
            'tabel_s1',
            'tabel_s2',
            'tabel_s3',
            'rata_rata_s1',
            'nilai_minimum_s1',
            'rata_rata_s2',
            'nilai_minimum_s2',
            'rata_rata_s3',
            'nilai_minimum_s3',
            'lakukan_tahap_s2',
            'lakukan_tahap_s3',
            'tabel_hplc',
            'kadar_replikasi_1',
            'kadar_replikasi_2',
            'kadar_rata_persen',
            'kadar_rata_mg',
            'tabel_penimbangan',
            'tabel_pengukuran',
            'ksp_f1_neat',
            'smp_f1_neat',
            'smp_f2_neat',
            'ksp_f2_neat',
            'bobot_sampel',
            'bobot_contoh_sampel',
            'bobot_contoh_uji'
        );

        $results = array();
        foreach ($raw_list as $row) {
            $dh = !empty($row['data_hasil']) ? json_decode($row['data_hasil'], true) : array();
            if (!is_array($dh)) continue;

            $p_vals = isset($dh['parameter_values']) && is_array($dh['parameter_values']) ? $dh['parameter_values'] : $dh;
            
            // Filter nilai yang aman untuk disalin (hanya preparasi, baku, pelarut, instrumen)
            $preparasi_clean = array();
            foreach ($p_vals as $k => $val) {
                if (in_array($k, $blacklist_keys, true)) continue;
                // Jangan salin jika key mengandung kata hasil atau replikasi
                if (stripos($k, 'hasil_') === 0 && stripos($k, 'hasil_ukur_baku') === false) continue;
                if (stripos($k, 'replikasi_') !== false) continue;
                if (stripos($k, 'tabel_pengamatan') !== false) continue;
                $preparasi_clean[$k] = $val;
            }

            // Identifikasi info ringkas baku atau preparasi
            $baku_info = '-';
            if (!empty($preparasi_clean['baku_pembanding'])) {
                $baku_info = $preparasi_clean['baku_pembanding'];
            } elseif (!empty($preparasi_clean['baku_nama'])) {
                $baku_info = $preparasi_clean['baku_nama'];
            } elseif (!empty($preparasi_clean['nama_baku'])) {
                $baku_info = $preparasi_clean['nama_baku'];
            } elseif (!empty($preparasi_clean['pelarut'])) {
                $baku_info = 'Pelarut: ' . $preparasi_clean['pelarut'];
            } elseif (!empty($preparasi_clean['media_agar'])) {
                $baku_info = 'Media: ' . $preparasi_clean['media_agar'];
            }

            $tgl_display = !empty($row['waktu_selesai']) 
                ? date('d M Y, H:i', strtotime($row['waktu_selesai']))
                : (!empty($row['updated_at']) ? date('d M Y, H:i', strtotime($row['updated_at'])) : date('d M Y', strtotime($row['created_at'])));

            $results[] = array(
                'test_result_id'    => (int)$row['test_result_id'],
                'session_id'        => (int)$row['session_id'],
                'nama_sampel'       => $row['nama_sampel'],
                'kode_sampel'       => !empty($row['kode_sampel_manual']) ? $row['kode_sampel_manual'] : (!empty($row['no_sampel']) ? 'NO-' . $row['no_sampel'] : 'SMP-' . $row['sample_id']),
                'tanggal_display'   => $tgl_display,
                'nama_penguji'      => $row['nama_penguji'] ?: 'Penguji',
                'info_baku'         => $baku_info,
                'alat_ids'          => isset($dh['alat_ids']) && is_array($dh['alat_ids']) ? array_values(array_map('intval', $dh['alat_ids'])) : array(),
                'reagen_ids'        => isset($dh['reagen_ids']) && is_array($dh['reagen_ids']) ? array_values(array_map('intval', $dh['reagen_ids'])) : array(),
                'preparasi_data'    => $preparasi_clean
            );
        }

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array(
                'status' => 'success',
                'count'  => count($results),
                'data'   => $results
            )));
    }

    /**
     * AJAX Ambil Data PK KCKT (Penetapan Kadar KCKT) untuk disalin ke Identifikasi KCKT pada sampel yang sama
     */
    public function ajax_ambil_pk_kckt($sample_id = NULL)
    {
        $this->cek_hak_akses('pengujian_input');
        $sample_id = (int)$sample_id;
        if ($sample_id <= 0) {
            return $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'ID sampel tidak valid.')));
        }

        $this->db->select('tr.id as test_result_id, tr.session_id, tr.data_hasil, ft.kode_template, ft.nama_template, mm.parameter_uji');
        $this->db->from('test_results tr');
        $this->db->join('testing_sessions ts', 'ts.id = tr.session_id', 'inner');
        $this->db->join('form_templates ft', 'ft.id = tr.template_id', 'left');
        $this->db->join('master_metode mm', 'mm.id = tr.method_id', 'left');
        $this->db->where('ts.sample_id', $sample_id);
        $this->db->where("tr.data_hasil IS NOT NULL AND tr.data_hasil != '' AND tr.data_hasil != '[]'", NULL, FALSE);
        $this->db->group_start();
            $this->db->where_in('ft.kode_template', array('OB-KIM-08', 'KIM-08'));
            $this->db->or_like('ft.nama_template', 'Kromatografi Cair', 'both');
            $this->db->or_like('ft.nama_template', 'KCKT', 'both');
        $this->db->group_end();
        $this->db->order_by('tr.updated_at', 'DESC');
        $this->db->order_by('tr.id', 'DESC');
        $rows = $this->db->get()->result_array();

        $found = NULL;
        foreach ($rows as $r) {
            $param_str = strtolower((string)($r['parameter_uji'] ?? '') . ' ' . (string)($r['nama_template'] ?? ''));
            if (strpos($param_str, 'identifikasi') !== FALSE) {
                continue;
            }
            $dh = json_decode($r['data_hasil'], TRUE);
            if (!is_array($dh)) continue;
            $pv = (isset($dh['parameter_values']) && is_array($dh['parameter_values'])) ? $dh['parameter_values'] : $dh;
            $found = array(
                'test_result_id'   => (int)$r['test_result_id'],
                'session_id'       => (int)$r['session_id'],
                'alat_ids'         => isset($dh['alat_ids']) && is_array($dh['alat_ids']) ? array_values(array_map('intval', $dh['alat_ids'])) : array(),
                'reagen_ids'       => isset($dh['reagen_ids']) && is_array($dh['reagen_ids']) ? array_values(array_map('intval', $dh['reagen_ids'])) : array(),
                'parameter_values' => $pv
            );
            break;
        }

        if (!$found) {
            return $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'not_found', 'message' => 'Belum ditemukan data PK KCKT yang sudah terisi untuk sampel ini.')));
        }

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array('status' => 'success', 'data' => $found)));
    }
}
