<?php
session_start();
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

require 'includes/koneksi.php';

$result = $conn->query("SELECT r.id_rekam, r.diagnosa, r.resep, r.tanggal, 
                       p.nama, p.umur, d.nama_dokter, d.spesialis 
                       FROM rekam_medis r 
                       JOIN pasien p ON r.id_pasien = p.id_pasien 
                       JOIN dokter d ON r.id_dokter = d.id_dokter 
                       ORDER BY r.tanggal DESC");

if (!$result || $result->num_rows == 0) {
    header('Content-Type: text/html; charset=UTF-8');
    echo '<!DOCTYPE html>
    <html>
    <head><meta charset="UTF-8"><title>Error</title><style>
    body { font-family: Arial; margin: 20px; background: #fee; }
    .box { background: white; padding: 20px; border: 2px solid #f00; border-radius: 5px; color: #c00; }
    a { color: #0066cc; }
    </style></head>
    <body>
    <div class="box">
        <h3>❌ Error</h3>
        <p>Tidak ada data rekam medis untuk diexport.</p>
        <p><a href="javascript:history.back()">← Kembali</a></p>
    </div>
    </body>
    </html>';
    exit;
}

// Generate HTML content yang compatible dengan MS Word
$html = '
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Laporan Rekam Medis</title>
  <style>
    * {
      margin: 0;
      padding: 0;
    }
    body {
      font-family: Calibri, Arial, sans-serif;
      line-height: 1.6;
      color: #333;
      padding: 40px;
      background: white;
    }
    h1 {
      text-align: center;
      color: #F63049;
      margin-bottom: 5px;
      font-size: 24px;
      font-weight: bold;
    }
    .date {
      text-align: center;
      font-size: 12px;
      color: #666;
      margin-bottom: 30px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin: 20px 0;
    }
    th {
      background-color: #8A244B;
      color: white;
      padding: 12px;
      text-align: left;
      font-weight: bold;
      border: 1px solid #000;
    }
    td {
      padding: 10px 12px;
      border: 1px solid #999;
    }
    tr:nth-child(even) {
      background-color: #f5f5f5;
    }
    .footer {
      margin-top: 30px;
      padding-top: 15px;
      border-top: 2px solid #F63049;
      font-size: 12px;
      color: #666;
    }
    .footer strong {
      display: block;
      margin-bottom: 10px;
      color: #111F35;
    }
  </style>
</head>
<body>
  <h1>📋 LAPORAN REKAM MEDIS</h1>
  <div class="date">Sistem Informasi Kesehatan - ' . date('d/m/Y H:i:s') . '</div>
  
  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Pasien</th>
        <th>Umur</th>
        <th>Dokter</th>
        <th>Spesialis</th>
        <th>Diagnosa</th>
        <th>Resep</th>
        <th>Tanggal</th>
      </tr>
    </thead>
    <tbody>
';

$no = 1;
while ($row = $result->fetch_assoc()) {
    $html .= '
      <tr>
        <td>' . $no . '</td>
        <td>' . htmlspecialchars($row['nama']) . '</td>
        <td>' . htmlspecialchars($row['umur'] . ' tahun') . '</td>
        <td>' . htmlspecialchars($row['nama_dokter']) . '</td>
        <td>' . htmlspecialchars($row['spesialis']) . '</td>
        <td>' . htmlspecialchars(substr($row['diagnosa'], 0, 80)) . '</td>
        <td>' . htmlspecialchars(substr($row['resep'], 0, 60)) . '</td>
        <td>' . date('d-m-Y', strtotime($row['tanggal'])) . '</td>
      </tr>
    ';
    $no++;
}

$html .= '
    </tbody>
  </table>
  
  <div class="footer">
    <strong>Total Rekam Medis: ' . ($no - 1) . '</strong>
    <p>© 2026 ABIPUTRA CARE - Sistem Informasi Kesehatan</p>
  </div>

</body>
</html>
';

// Output as Word-compatible HTML
header('Content-Type: application/msword; charset=utf-8');
header('Content-Disposition: attachment; filename="Rekam-Medis-' . date('d-m-Y-His') . '.doc"');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');

echo $html;
?>
?>

