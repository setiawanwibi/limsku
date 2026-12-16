<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<nav class="navbar navbar-expand-lg lims-topbar bg-white border-bottom px-2 px-md-3 py-2">
    <div class="container-fluid p-0 d-flex align-items-center justify-content-between flex-nowrap">
        <div class="d-flex align-items-center overflow-hidden me-2">
            <button type="button" id="sidebar-toggle-open" class="sidebar-toggle-btn me-2 me-md-3 flex-shrink-0" title="Buka Sidebar" aria-label="Buka Sidebar">
                <i class="bi bi-list fs-4"></i>
            </button>

            <span class="navbar-text fw-semibold text-dark fs-6 text-truncate topbar-title ms-2 ms-md-3" title="<?php echo isset($judul_halaman) && !empty($judul_halaman) ? html_escape($judul_halaman) : 'Laboratory Information Management System'; ?>">
                <?php echo isset($judul_halaman) && !empty($judul_halaman) ? html_escape($judul_halaman) : 'Laboratory Information Management System'; ?>
            </span>
        </div>

        <div class="d-flex align-items-center ms-auto flex-shrink-0 gap-2">
            <!-- Tanggal & Jam Real-Time Server (Minimalis Modern) -->
            <style>
                #topbar-server-clock {
                    display: inline-flex;
                    align-items: center;
                    gap: 7px;
                    padding: 4px 10px;
                    border-radius: 999px;
                    background: rgba(248, 250, 252, 0.22);
                    border: 1px solid rgba(203, 213, 225, 0.25);
                    backdrop-filter: blur(6px);
                    font-variant-numeric: tabular-nums;
                    user-select: none;
                    opacity: 0.48;
                    transition: opacity 0.2s ease, border-color 0.2s ease, background-color 0.2s ease;
                }
                #topbar-server-clock:hover {
                    opacity: 0.88;
                    background: rgba(241, 245, 249, 0.55);
                    border-color: rgba(148, 163, 184, 0.45);
                }
                .topbar-clock-dot {
                    width: 6px;
                    height: 6px;
                    border-radius: 50%;
                    background: #10b981;
                    box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.18);
                    animation: topbarPulse 2.4s ease-in-out infinite;
                }
                @keyframes topbarPulse {
                    0%, 100% { opacity: 0.95; transform: scale(1); }
                    50% { opacity: 0.45; transform: scale(0.85); }
                }
                .topbar-clock-date {
                    font-size: 0.72rem;
                    font-weight: 500;
                    color: rgba(71, 85, 105, 0.78);
                    letter-spacing: 0.1px;
                }
                .topbar-clock-sep {
                    width: 1px;
                    height: 11px;
                    background: rgba(148, 163, 184, 0.4);
                }
                .topbar-clock-time {
                    font-size: 0.74rem;
                    font-weight: 600;
                    color: rgba(15, 23, 42, 0.76);
                    letter-spacing: 0.3px;
                }
                .topbar-clock-tz {
                    font-size: 0.63rem;
                    font-weight: 600;
                    color: rgba(100, 116, 139, 0.65);
                    letter-spacing: 0.4px;
                    margin-left: 2px;
                }
            </style>
            <div id="topbar-server-clock" class="d-none d-md-inline-flex" title="Waktu Server Real-Time">
                <span class="topbar-clock-dot"></span>
                <span id="topbar-clock-date" class="topbar-clock-date"><?php echo date('d M Y'); ?></span>
                <span class="topbar-clock-sep"></span>
                <span>
                    <span id="topbar-clock-time" class="topbar-clock-time"><?php echo date('H:i:s'); ?></span><span class="topbar-clock-tz">WIB</span>
                </span>
            </div>

            <?php if ($this->session->userdata('logged_in')): ?>
                <?php if ((int)$this->session->userdata('role_id') !== 2): ?>
                <!-- Tombol Portal Cepat (Desktop & Tablet) -->
                <a href="<?php echo site_url('portal'); ?>" class="topbar-portal-btn d-none d-md-inline-flex" title="Beralih Portal Modul Laboratorium">
                    <i class="bi bi-grid-fill"></i>
                    <span>Portal</span>
                </a>
                <?php endif; ?>

                <?php
                    $topbar_uid = (int)$this->session->userdata('user_id');
                    $topbar_user = array();
                    if ($topbar_uid > 0) {
                        $CI =& get_instance();
                        if (isset($CI->db)) {
                            $topbar_user = $CI->db->select('email, nip')
                                ->where('id', $topbar_uid)
                                ->get('users')
                                ->row_array() ?: array();
                        }
                    }
                    $tb_nama  = $this->session->userdata('nama_lengkap') ?: 'Pengguna';
                    $tb_role  = $this->session->userdata('role_name') ?: '-';
                    $tb_email = !empty($topbar_user['email']) ? $topbar_user['email'] : '-';
                    $tb_nip   = !empty($topbar_user['nip']) ? $topbar_user['nip'] : '-';
                ?>
                <!-- User Dropdown Menu (Minimalis: Avatar Lingkaran Saja) -->
                <div class="dropdown">
                    <button class="topbar-user-btn p-1 border-0 bg-transparent shadow-none"
                            type="button"
                            id="userMenuDropdown"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                            style="border-radius: 999px;"
                            title="<?php echo html_escape($tb_nama . ' (' . $tb_role . ')'); ?>">
                        <div class="topbar-user-avatar" style="width: 34px; height: 34px; font-size: 0.86rem;">
                            <?php echo strtoupper(substr($tb_nama, 0, 1)); ?>
                        </div>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end topbar-dropdown-menu" aria-labelledby="userMenuDropdown" style="min-width: 245px;">
                        <li class="px-3 py-2 border-bottom mb-1">
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <div class="fw-bold text-dark small text-truncate" style="max-width: 155px;">
                                    <?php echo html_escape($tb_nama); ?>
                                </div>
                                <span class="topbar-role-badge flex-shrink-0">
                                    <?php echo html_escape($tb_role); ?>
                                </span>
                            </div>
                            <div class="mt-2 d-flex flex-column gap-1" style="font-size: 0.74rem; color: #64748b;">
                                <div class="d-flex align-items-center gap-2 text-truncate">
                                    <i class="bi bi-envelope text-muted"></i>
                                    <span class="text-truncate"><?php echo html_escape($tb_email); ?></span>
                                </div>
                                <div class="d-flex align-items-center gap-2 text-truncate">
                                    <i class="bi bi-card-text text-muted"></i>
                                    <span class="text-truncate">NIP: <?php echo html_escape($tb_nip); ?></span>
                                </div>
                            </div>
                        </li>
                        <?php if ((int)$this->session->userdata('role_id') !== 2): ?>
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2 d-md-none" href="<?php echo site_url('portal'); ?>">
                                <i class="bi bi-grid-fill text-primary"></i> Beralih Portal Lab
                            </a>
                        </li>
                        <?php endif; ?>
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2" href="<?php echo site_url('akun'); ?>">
                                <i class="bi bi-person-badge text-secondary"></i> Profil &amp; TTD Digital
                            </a>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2 text-danger fw-semibold" href="<?php echo site_url('keluar'); ?>" onclick="return confirm('Apakah Anda yakin ingin keluar dari sistem?');">
                                <i class="bi bi-box-arrow-right text-danger"></i> Keluar
                            </a>
                        </li>
                    </ul>
                </div>
            <?php else: ?>
                <a href="<?php echo site_url('masuk'); ?>" class="btn btn-sm btn-primary fw-semibold">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                </a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<script>
(function() {
    var elDate = document.getElementById('topbar-clock-date');
    var elTime = document.getElementById('topbar-clock-time');
    if (!elDate || !elTime) return;
    var serverOffsetMs = (<?php echo (int)time(); ?> * 1000) - Date.now();
    var tzOffsetSec = <?php echo (int)date('Z'); ?>;
    var hari = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
    var bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    var pad = function(n) { return n < 10 ? '0' + n : '' + n; };

    function tick() {
        var now = new Date(Date.now() + serverOffsetMs + (tzOffsetSec * 1000));
        elDate.textContent = hari[now.getUTCDay()] + ', ' +
                             pad(now.getUTCDate()) + ' ' +
                             bulan[now.getUTCMonth()] + ' ' +
                             now.getUTCFullYear();
        elTime.textContent = pad(now.getUTCHours()) + ':' +
                             pad(now.getUTCMinutes()) + ':' +
                             pad(now.getUTCSeconds());
    }
    tick();
    setInterval(tick, 1000);
})();
</script>
