<?php
include('../config/conn.php');
include('../config/function.php');

$barcode = $_GET['barcode'];

if (!$barcode) {
    echo "Barcode tidak ditemukan";
    exit;
}

// Fetch item name for better label
$query = mysqli_query($con, "SELECT nama_barang FROM barang WHERE barcode = '$barcode'");
$row = mysqli_fetch_array($query);
$nama_barang = $row ? $row['nama_barang'] : 'Barang';
?>
<!DOCTYPE html>
<html>

<head>
    <title>Cetak Barcode -
        <?= $barcode ?>
    </title>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.0/dist/JsBarcode.all.min.js"></script>
    <style>
        .barcode-container {
            text-align: center;
            margin-top: 50px;
            font-family: Arial, sans-serif;
        }

        .item-name {
            font-size: 14px;
            margin-bottom: 5px;
            font-weight: bold;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="barcode-container">
        <div class="item-name">
            <?= $nama_barang ?>
        </div>
        <svg id="barcode-img"></svg>
        <div class="no-print" style="margin-top: 20px;">
            <button onclick="window.print()">Cetak</button>
        </div>
    </div>

    <script>
        JsBarcode("#barcode-img", "<?= $barcode ?>", {
            format: "CODE128",
            lineColor: "#000",
            width: 2,
            height: 40,
            displayValue: true
        });

        window.onload = function () {
            setTimeout(function () {
                // window.print();
            }, 500);
        };
    </script>
</body>

</html>