<?php
session_start();
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

require 'includes/koneksi.php';
$page_title = 'Data Dokter';
include 'includes/header.php';

$action = $_GET['action'] ?? '';
$id_dokter = $_GET['id'] ?? '';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_dokter = $_POST['nama_dokter'] ?? '';
    $spesialis = $_POST['spesialis'] ?? '';
    $no_hp = $_POST['no_hp'] ?? '';
    
    if ($action == 'add') {
        $stmt = $conn->prepare("INSERT INTO dokter (nama_dokter, spesialis, no_hp) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nama_dokter, $spesialis, $no_hp);
        if ($stmt->execute()) {
            $success = "Data dokter berhasil ditambahkan!";
        }
        $stmt->close();
    } elseif ($action == 'edit') {
        $stmt = $conn->prepare("UPDATE dokter SET nama_dokter=?, spesialis=?, no_hp=? WHERE id_dokter=?");
        $stmt->bind_param("sssi", $nama_dokter, $spesialis, $no_hp, $id_dokter);
        if ($stmt->execute()) {
            $success = "Data dokter berhasil diupdate!";
        }
        $stmt->close();
    }
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM dokter WHERE id_dokter = $id");
    $success = "Data dokter berhasil dihapus!";
}

$edit_data = null;
if ($action == 'edit' && $id_dokter) {
    $result = $conn->query("SELECT * FROM dokter WHERE id_dokter = $id_dokter");
    $edit_data = $result->fetch_assoc();
}

?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Dokter</h2>
    <?php if (!$action): ?>
        <a href="dokter.php?action=add" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Dokter
        </a>
    <?php endif; ?>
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
                <div class="mb-3">
                    <label for="nama_dokter" class="form-label">Nama Dokter</label>
                    <input type="text" class="form-control" id="nama_dokter" name="nama_dokter" value="<?= $edit_data['nama_dokter'] ?? '' ?>" required>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="spesialis" class="form-label">Spesialis</label>
                            <input type="text" class="form-control" id="spesialis" name="spesialis" value="<?= $edit_data['spesialis'] ?? '' ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="no_hp" class="form-label">No. HP</label>
                            <input type="text" class="form-control" id="no_hp" name="no_hp" value="<?= $edit_data['no_hp'] ?? '' ?>">
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success"><i class="bi bi-check"></i> Simpan</button>
                    <a href="dokter.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
                </div>
            </form>
        </div>
    </div>
<?php else: ?>
    <div class="card">
        <div class="card-body">
            <table class="table table-striped table-hover">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Nama Dokter</th>
                        <th>Spesialis</th>
                        <th>No. HP</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = $conn->query("SELECT * FROM dokter ORDER BY id_dokter DESC");
                    $no = 1;
                    while ($row = $result->fetch_assoc()):
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['nama_dokter'] ?></td>
                        <td><?= $row['spesialis'] ?></td>
                        <td><?= $row['no_hp'] ?></td>
                        <td>
                            <a href="dokter.php?action=edit&id=<?= $row['id_dokter'] ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                            <a href="dokter.php?delete=<?= $row['id_dokter'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
