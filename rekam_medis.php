<?php
session_start();
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

require 'includes/koneksi.php';
$page_title = 'Rekam Medis';
include 'includes/header.php';

$action = $_GET['action'] ?? '';
$id_rekam = $_GET['id'] ?? '';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_pasien = $_POST['id_pasien'] ?? '';
    $id_dokter = $_POST['id_dokter'] ?? '';
    $diagnosa = $_POST['diagnosa'] ?? '';
    $resep = $_POST['resep'] ?? '';
    $tanggal = $_POST['tanggal'] ?? '';
    
    if ($action == 'add') {
        $stmt = $conn->prepare("INSERT INTO rekam_medis (id_pasien, id_dokter, diagnosa, resep, tanggal) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iisss", $id_pasien, $id_dokter, $diagnosa, $resep, $tanggal);
        if ($stmt->execute()) {
            $success = "Rekam medis berhasil ditambahkan!";
        }
        $stmt->close();
    } elseif ($action == 'edit') {
        $stmt = $conn->prepare("UPDATE rekam_medis SET id_pasien=?, id_dokter=?, diagnosa=?, resep=?, tanggal=? WHERE id_rekam=?");
        $stmt->bind_param("iisssi", $id_pasien, $id_dokter, $diagnosa, $resep, $tanggal, $id_rekam);
        if ($stmt->execute()) {
            $success = "Rekam medis berhasil diupdate!";
        }
        $stmt->close();
    }
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM rekam_medis WHERE id_rekam = $id");
    $success = "Rekam medis berhasil dihapus!";
}

$edit_data = null;
if ($action == 'edit' && $id_rekam) {
    $result = $conn->query("SELECT * FROM rekam_medis WHERE id_rekam = $id_rekam");
    $edit_data = $result->fetch_assoc();
}

?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Rekam Medis</h2>
    <div class="gap-2 d-flex">
        <?php if (!$action): ?>
            <a href="rekam_medis.php?action=add" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Rekam Medis
            </a>
            <a href="export_pdf.php" class="btn btn-danger" target="_blank">
                <i class="bi bi-file-pdf"></i> Export PDF
            </a>
            <a href="export_word.php" class="btn btn-info">
                <i class="bi bi-file-word"></i> Export Word
            </a>
        <?php endif; ?>
    </div>
</div>

<?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= $success ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= $error ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($action == 'add' || $action == 'edit'): ?>
    <div class="card">
        <div class="card-body">
            <form method="POST">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="id_pasien" class="form-label">Pasien</label>
                            <select class="form-control" id="id_pasien" name="id_pasien" required>
                                <option value="">Pilih Pasien</option>
                                <?php
                                $pasien_result = $conn->query("SELECT id_pasien, nama FROM pasien ORDER BY id_pasien DESC");
                                while ($p = $pasien_result->fetch_assoc()):
                                ?>
                                <option value="<?= $p['id_pasien'] ?>" <?= ($edit_data['id_pasien'] ?? '') == $p['id_pasien'] ? 'selected' : '' ?>>
                                    <?= $p['nama'] ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="id_dokter" class="form-label">Dokter</label>
                            <select class="form-control" id="id_dokter" name="id_dokter" required>
                                <option value="">Pilih Dokter</option>
                                <?php
                                $dokter_result = $conn->query("SELECT id_dokter, nama_dokter FROM dokter ORDER BY id_dokter DESC");
                                while ($d = $dokter_result->fetch_assoc()):
                                ?>
                                <option value="<?= $d['id_dokter'] ?>" <?= ($edit_data['id_dokter'] ?? '') == $d['id_dokter'] ? 'selected' : '' ?>>
                                    <?= $d['nama_dokter'] ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="tanggal" class="form-label">Tanggal</label>
                            <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?= $edit_data['tanggal'] ?? date('Y-m-d') ?>" required>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="diagnosa" class="form-label">Diagnosa</label>
                    <textarea class="form-control" id="diagnosa" name="diagnosa" rows="3" required><?= $edit_data['diagnosa'] ?? '' ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="resep" class="form-label">Resep</label>
                    <textarea class="form-control" id="resep" name="resep" rows="3"><?= $edit_data['resep'] ?? '' ?></textarea>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success"><i class="bi bi-check"></i> Simpan</button>
                    <a href="rekam_medis.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
                </div>
            </form>
        </div>
    </div>
<?php else: ?>
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Pasien</th>
                            <th>Dokter</th>
                            <th>Tanggal</th>
                            <th>Diagnosa</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $conn->query("SELECT r.id_rekam, r.id_pasien, r.id_dokter, r.diagnosa, r.resep, r.tanggal, 
                                              p.nama, d.nama_dokter 
                                              FROM rekam_medis r 
                                              JOIN pasien p ON r.id_pasien = p.id_pasien 
                                              JOIN dokter d ON r.id_dokter = d.id_dokter 
                                              ORDER BY r.tanggal DESC");
                        $no = 1;
                        while ($row = $result->fetch_assoc()):
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $row['nama'] ?></td>
                            <td><?= $row['nama_dokter'] ?></td>
                            <td><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>
                            <td><?= substr($row['diagnosa'], 0, 50) ?>...</td>
                            <td>
                                <a href="rekam_medis.php?action=edit&id=<?= $row['id_rekam'] ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                                <a href="rekam_medis.php?delete=<?= $row['id_rekam'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
