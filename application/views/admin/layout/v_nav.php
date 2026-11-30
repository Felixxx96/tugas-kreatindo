<style>
    @media (min-width: 768px) {
        .navbar-default.sidebar {
            min-height: calc(100vh - 51px);
        }

        .navbar-default.sidebar .sidebar-nav.navbar-collapse {
            max-height: calc(100vh - 51px);
            overflow-y: auto !important;
            overflow-x: hidden;
        }
    }

    /* Submenu Master terbuka ke bawah */
    #side-menu .nav-second-level {
        display: none;
        list-style: none;
        padding-left: 0;
        background: rgba(255, 255, 255, 0.04);
    }

    #side-menu li.master-open > .nav-second-level {
        display: block;
    }

    #side-menu .nav-second-level > li > a {
        padding-left: 38px;
        font-size: 13px;
    }

    #side-menu .master-toggle .master-arrow {
        float: right;
        margin-top: 2px;
        transition: transform 0.2s ease;
    }

    #side-menu li.master-open > a .master-arrow {
        transform: rotate(90deg);
    }
</style>

<!-- /.navbar-top-links -->
<?php
$is_super_admin = (
    $this->session->userdata('id_role') == '1' ||
    $this->session->userdata('nama_role') == 'Super Admin' ||
    $this->session->userdata('role') == 'Super Admin'
);

$seg1 = strtolower((string) $this->uri->segment(1));
$is_master_active = in_array($seg1, ['user', 'role', 'jabatan', 'kelas', 'tahun_akademik']);
?>

<div class="navbar-default sidebar" role="navigation">
    <div class="sidebar-brand-box">
        <a class="sidebar-brand-link" href="<?= base_url($is_super_admin ? 'admin' : 'siswa') ?>">
            <i class="fa fa-graduation-cap"></i>
            <span>SMK</span>
        </a>
    </div>
    <div class="sidebar-nav navbar-collapse">
        <ul class="nav" id="side-menu">
            <?php if ($is_super_admin) { ?>
                <li>
                    <a href="<?= base_url('admin') ?>"><i class="fa fa-dashboard fa-fw"></i> Dashboard</a>
                </li>

                <li class="<?= $is_master_active ? 'active master-open' : '' ?>">
                    <a href="javascript:void(0);" class="master-toggle">
                        <i class="fa fa-database fa-fw"></i> Master Data
                        <i class="fa fa-chevron-right master-arrow"></i>
                    </a>
                    <ul class="nav nav-second-level">
                        <li class="<?= $seg1 == 'user' ? 'active' : '' ?>">
                            <a href="<?= base_url('user'); ?>"><i class="fa fa-users fa-fw"></i> Master User</a>
                        </li>
                        <li class="<?= $seg1 == 'role' ? 'active' : '' ?>">
                            <a href="<?= base_url('role') ?>"><i class="fa fa-tag fa-fw"></i> Master Role</a>
                        </li>
                        <li class="<?= $seg1 == 'jabatan' ? 'active' : '' ?>">
                            <a href="<?= base_url('jabatan') ?>"><i class="fa fa-certificate fa-fw"></i> Master Jabatan</a>
                        </li>
                        <li class="<?= $seg1 == 'kelas' ? 'active' : '' ?>">
                            <a href="<?= base_url('kelas') ?>"><i class="fa fa-certificate fa-fw"></i> Master Kelas</a>
                        </li>
                        <li class="<?= $seg1 == 'tahun_akademik' ? 'active' : '' ?>">
                            <a href="<?= base_url('tahun_akademik') ?>"><i class="fa fa-calendar fa-fw"></i> Master Tahun Akademik</a>
                        </li>
                    </ul>
                </li>

                <li>
                    <a href="<?= base_url('mapel') ?>"><i class="fa fa-table"></i> Mata Pelajaran</a>
                </li>
                <li>
                    <a href="<?= base_url('jadwal') ?>"><i class="fa fa-table"></i> Jadwal Pelajaran</a>
                </li>
                <li>
                    <a href="<?= base_url('guru') ?>"><i class="fa fa-user"></i> Guru</a>
                </li>
                <li>
                    <a href="<?= base_url('siswa') ?>"><i class="fa fa-mortar-board"></i> Siswa</a>
                </li>
                <li>
                    <a href="<?= base_url('profile') ?>"><i class="fa fa-user-circle fa-fw"></i> Profile</a>
                </li>
            <?php } else { ?>
                <li class="<?= $seg1 == 'siswa' ? 'active' : '' ?>">
                    <a href="<?= base_url('siswa') ?>"><i class="fa fa-mortar-board"></i> Siswa</a>
                </li>
                <li class="<?= $seg1 == 'profile' ? 'active' : '' ?>">
                    <a href="<?= base_url('profile') ?>"><i class="fa fa-user-circle fa-fw"></i> Profile</a>
                </li>
            <?php } ?>

            <li class="active">
                <a href="<?= base_url('login/logout') ?>"><i class="fa fa-sign-out"></i> Logout</a>
            </li>
        </ul>
    </div>
    <!-- /.sidebar-collapse -->
</div>
<!-- /.navbar-static-side -->
</nav>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('#side-menu .master-toggle').forEach(function (toggle) {
            toggle.addEventListener('click', function (e) {
                e.preventDefault();
                var parentLi = this.parentElement;
                parentLi.classList.toggle('master-open');
            });
        });
    });
</script>

<!-- Page Content -->
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h2 class="page-header"><?= $title2 ?></h2>