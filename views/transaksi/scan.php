<?php hakAkses(['admin']); ?>
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Scan Barang</h1>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Kamera Scanner</h6>
                </div>
                <div class="card-body">
                    <div id="reader" style="width: 100%;"></div>
                    <div class="alert alert-info mt-3">
                        <h6><b>Cara Pakai:</b></h6>
                        <ol class="small mb-0">
                            <li>Pastikan barcode barang berada di dalam <b>kotak persegi panjang</b> di layar.</li>
                            <li>Tahan barang agar tidak goyang selama 1-2 detik.</li>
                            <li>Sistem akan otomatis mendeteksi tanpa perlu tekan tombol.</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Detail Barang</h6>
                </div>
                <div class="card-body" id="detail-barang">
                    <div class="text-center text-muted">Arahkan kamera ke barcode untuk melihat detail</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode"></script>
<script>
    function onScanSuccess(decodedText, decodedResult) {
        // Berhenti scan jika sudah dapat kodenya agar tidak panggil AJAX berkali-kali
        html5QrcodeScanner.clear();

        // Memutar suara beep jika diperlukan (bisa ditambah nanti)

        $('#detail-barang').html('<div class="text-center"><i class="fas fa-spinner fa-spin fa-2x"></i><br>Mencari data ke database...</div>');

        $.ajax({
            url: 'process/search_barcode.php',
            type: 'GET',
            data: { barcode: decodedText },
            dataType: 'json',
            success: function (response) {
                if (response.status === 'success') {
                    var data = response.data;
                    var html = `
                        <div class="alert alert-success">Barang Ditemukan!</div>
                        <table class="table table-striped">
                            <tr><th>Barcode</th><td>: <b>${data.barcode}</b></td></tr>
                            <tr><th>Nama Barang</th><td>: ${data.nama_barang}</td></tr>
                            <tr><th>Merek</th><td>: ${data.nama_merek}</td></tr>
                            <tr><th>Kategori</th><td>: ${data.nama_kategori}</td></tr>
                            <tr><th>Harga</th><td>: Rp. ${new Intl.NumberFormat().format(data.harga)}</td></tr>
                            <tr><th>Stok</th><td>: <span class="badge badge-info">${data.stok}</span></td></tr>
                        </table>
                        <button class="btn btn-primary btn-block mt-3" onclick="location.reload()"><i class="fas fa-sync"></i> Scan Lagi</button>
                    `;
                    $('#detail-barang').html(html);
                } else {
                    $('#detail-barang').html(`
                        <div class="alert alert-danger"><b>Ups!</b> ${response.message}</div>
                        <p class="text-center">Pastikan barang sudah didaftarkan di Master Barang dengan kode barcode: <b>${decodedText}</b></p>
                        <button class="btn btn-secondary btn-block mt-3" onclick="location.reload()">Coba Lagi</button>
                    `);
                }
            },
            error: function () {
                $('#detail-barang').html('<div class="alert alert-danger">Terjadi kesalahan pada server.</div>');
            }
        });
    }

    function onScanFailure(error) {
        // Abaikan error saat proses scanning sedang berjalan
    }

    // Konfigurasi scanner: dioptimalkan untuk barcode produk
    let html5QrcodeScanner = new Html5QrcodeScanner(
        "reader", {
        fps: 20,
        qrbox: { width: 320, height: 160 },
        aspectRatio: 1.0,
        supportedScanTypes: [Html5QrcodeScanType.SCAN_TYPE_CAMERA],
        formatsToSupport: [
            Html5QrcodeSupportedFormats.EAN_13,
            Html5QrcodeSupportedFormats.EAN_8,
            Html5QrcodeSupportedFormats.UPC_A,
            Html5QrcodeSupportedFormats.UPC_E,
            Html5QrcodeSupportedFormats.CODE_128,
            Html5QrcodeSupportedFormats.QR_CODE
        ]
    }, /* verbose= */ false);
    html5QrcodeScanner.render(onScanSuccess, onScanFailure);
</script>

<style>
    #reader__scan_region img {
        display: none;
        /* Sembunyikan gambar instruksi bawaan yang besar */
    }

    #reader__dashboard_section_csr button {
        background-color: #4e73df;
        color: white;
        border: none;
        padding: 5px 15px;
        border-radius: 5px;
        margin: 5px;
    }

    #reader__dashboard_section_csr button:hover {
        background-color: #2e59d9;
    }
</style>