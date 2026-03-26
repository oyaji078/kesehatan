<?php
session_start();
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

require 'includes/koneksi.php';
$page_title = 'Data Pasien';
include 'includes/header.php';

$action = $_GET['action'] ?? '';
$id_pasien = $_GET['id'] ?? '';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'] ?? '';
    $umur = $_POST['umur'] ?? '';
    $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
    $alamat = $_POST['alamat'] ?? '';
    $no_hp = $_POST['no_hp'] ?? '';
    
    if ($action == 'add') {
        $stmt = $conn->prepare("INSERT INTO pasien (nama, umur, jenis_kelamin, alamat, no_hp) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sisss", $nama, $umur, $jenis_kelamin, $alamat, $no_hp);
        if ($stmt->execute()) {
            $success = "Data pasien berhasil ditambahkan!";
        }
        $stmt->close();
    } elseif ($action == 'edit') {
        $stmt = $conn->prepare("UPDATE pasien SET nama=?, umur=?, jenis_kelamin=?, alamat=?, no_hp=? WHERE id_pasien=?");
        $stmt->bind_param("sisssi", $nama, $umur, $jenis_kelamin, $alamat, $no_hp, $id_pasien);
        if ($stmt->execute()) {
            $success = "Data pasien berhasil diupdate!";
        }
        $stmt->close();
    }
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM pasien WHERE id_pasien = $id");
    $success = "Data pasien berhasil dihapus!";
}

$edit_data = null;
if ($action == 'edit' && $id_pasien) {
    $result = $conn->query("SELECT * FROM pasien WHERE id_pasien = $id_pasien");
    $edit_data = $result->fetch_assoc();
}

?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Pasien</h2>
    <?php if (!$action): ?>
        <a href="pasien.php?action=add" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Pasien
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
                    <label for="nama" class="form-label">Nama Pasien</label>
                    <input type="text" class="form-control" id="nama" name="nama" value="<?= $edit_data['nama'] ?? '' ?>" required>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="umur" class="form-label">Umur</label>
                            <input type="number" class="form-control" id="umur" name="umur" value="<?= $edit_data['umur'] ?? '' ?>" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                            <select class="form-control" id="jenis_kelamin" name="jenis_kelamin" required>
                                <option value="">Pilih</option>
                                <option value="Laki-laki" <?= ($edit_data['jenis_kelamin'] ?? '') == 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                                <option value="Perempuan" <?= ($edit_data['jenis_kelamin'] ?? '') == 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="no_hp" class="form-label">No. HP</label>
                            <input type="text" class="form-control" id="no_hp" name="no_hp" value="<?= $edit_data['no_hp'] ?? '' ?>">
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat</label>
                    <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?= $edit_data['alamat'] ?? '' ?></textarea>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success"><i class="bi bi-check"></i> Simpan</button>
                    <a href="pasien.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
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
                        <th>Nama</th>
                        <th>Umur</th>
                        <th>Jenis Kelamin</th>
                        <th>No. HP</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = $conn->query("SELECT * FROM pasien ORDER BY id_pasien DESC");
                    $no = 1;
                    while ($row = $result->fetch_assoc()):
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['nama'] ?></td>
                        <td><?= $row['umur'] ?> tahun</td>
                        <td><?= $row['jenis_kelamin'] ?></td>
                        <td><?= $row['no_hp'] ?></td>
                        <td><?= substr($row['alamat'], 0, 50) ?>...</td>
                        <td>
                            <a href="pasien.php?action=edit&id=<?= $row['id_pasien'] ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                            <a href="pasien.php?delete=<?= $row['id_pasien'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
