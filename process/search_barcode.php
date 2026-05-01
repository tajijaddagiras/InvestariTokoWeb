<?php
include('../config/conn.php');

if (isset($_GET['barcode'])) {
    $barcode = mysqli_real_escape_string($con, $_GET['barcode']);
    $query = mysqli_query($con, "SELECT x.*, x1.nama_merek, x2.nama_kategori 
                                 FROM barang x 
                                 JOIN merek x1 ON x1.idmerek = x.merek_id 
                                 JOIN kategori x2 ON x2.idkategori = x.kategori_id 
                                 WHERE x.barcode = '$barcode'") or die(mysqli_error($con));

    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_array($query);
        echo json_encode([
            'status' => 'success',
            'data' => $data
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Barang tidak ditemukan'
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Parameter barcode tidak ada'
    ]);
}
?>