<?php
session_start();
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

require 'includes/koneksi.php';
$page_title = 'Dashboard';
include 'includes/header.php';

$total_pasien = $conn->query("SELECT COUNT(*) as count FROM pasien")->fetch_assoc()['count'];
$total_dokter = $conn->query("SELECT COUNT(*) as count FROM dokter")->fetch_assoc()['count'];
$total_rekam = $conn->query("SELECT COUNT(*) as count FROM rekam_medis")->fetch_assoc()['count'];
?>

<div class="row">
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-people"></i> Data Pasien</h5>
                <h2><?= $total_pasien ?></h2>
                <a href="pasien.php" class="btn btn-light btn-sm">Lihat Detail</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-person-badge"></i> Data Dokter</h5>
                <h2><?= $total_dokter ?></h2>
                <a href="dokter.php" class="btn btn-light btn-sm">Lihat Detail</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-file-medical"></i> Rekam Medis</h5>
                <h2><?= $total_rekam ?></h2>
                <a href="rekam_medis.php" class="btn btn-light btn-sm">Lihat Detail</a>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5>Rekam Medis Terbaru</h5>
            </div>
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Pasien</th>
                            <th>Dokter</th>
                            <th>Diagnosa</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $conn->query("SELECT r.id_rekam, p.nama, d.nama_dokter, r.diagnosa, r.tanggal 
                                             FROM rekam_medis r 
                                             JOIN pasien p ON r.id_pasien = p.id_pasien 
                                             JOIN dokter d ON r.id_dokter = d.id_dokter 
                                             ORDER BY r.tanggal DESC LIMIT 5");
                        $no = 1;
                        while ($row = $result->fetch_assoc()):
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $row['nama'] ?></td>
                            <td><?= $row['nama_dokter'] ?></td>
                            <td><?= substr($row['diagnosa'], 0, 50) ?>...</td>
                            <td><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
