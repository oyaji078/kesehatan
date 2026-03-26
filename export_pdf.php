<?php
session_start();
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

require 'vendor/autoload.php';
use Dompdf\Dompdf;
use Dompdf\Options;

// Suppress output buffering
ob_start();

try {
    require 'includes/koneksi.php';
    
    $result = $conn->query("SELECT r.id_rekam, r.diagnosa, r.resep, r.tanggal, 
                           p.nama, p.umur, d.nama_dokter, d.spesialis 
                           FROM rekam_medis r 
                           JOIN pasien p ON r.id_pasien = p.id_pasien 
                           JOIN dokter d ON r.id_dokter = d.id_dokter 
                           ORDER BY r.tanggal DESC");

    if (!$result || $result->num_rows == 0) {
        throw new Exception("Tidak ada data rekam medis.");
    }

    $html = '<!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Laporan Rekam Medis</title>
        <style>
            body { font-family: Calibri, Arial, sans-serif; font-size: 10px; }
            h2 { text-align: center; color: #F63049; margin: 10px 0; }
            p { margin: 5px 0; }
            table { width: 100%; border-collapse: collapse; margin-top: 10px; }
            th { background: #8A244B; color: white; padding: 8px; text-align: left; border: 1px solid #999; font-weight: bold; }
            td { padding: 8px; border: 1px solid #ddd; }
            tr:nth-child(even) { background: #f9f9f9; }
        </style>
    </head>
    <body>
        <h2>📋 LAPORAN REKAM MEDIS</h2>
        <p>Tanggal: ' . date('d-m-Y H:i:s') . '</p>
        <table>
            <tr>
                <th>No</th><th>Pasien</th><th>Umur</th><th>Dokter</th>
                <th>Spesialis</th><th>Diagnosa</th><th>Resep</th><th>Tanggal</th>
            </tr>';

    $no = 1;
    while ($row = $result->fetch_assoc()) {
        $html .= '<tr>
            <td>' . $no++ . '</td>
            <td>' . $row['nama'] . '</td>
            <td>' . $row['umur'] . ' tahun</td>
            <td>' . $row['nama_dokter'] . '</td>
            <td>' . $row['spesialis'] . '</td>
            <td>' . substr($row['diagnosa'], 0, 80) . '</td>
            <td>' . substr($row['resep'], 0, 60) . '</td>
            <td>' . date('d-m-Y', strtotime($row['tanggal'])) . '</td>
        </tr>';
    }

    $html .= '</table></body></html>';

    ob_end_clean();
    
    $options = new Options();
    $options->set('isRemoteEnabled', false);
    $options->set('chroot', __DIR__);
    
    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();
    
    $filename = 'Rekam_Medis_' . date('YmdHis') . '.pdf';
    
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Cache-Control: private, max-age=0, must-revalidate');
    header('Pragma: public');
    
    echo $dompdf->output();
    exit;
    
} catch (Exception $e) {
    ob_end_clean();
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
        <h3>❌ Export PDF Error</h3>
        <p>' . htmlspecialchars($e->getMessage()) . '</p>
        <p><a href="javascript:history.back()">← Kembali</a></p>
    </div>
    </body>
    </html>';
    exit;
}
?>

