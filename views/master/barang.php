<?php hakAkses(['admin']); ?>
<script>
    var html5QrCode;

    function generateBarcode() {
        var date = new Date();
        var timestamp = date.getTime();
        $('[name="barcode"]').val("BRG-" + timestamp);
    }

    function stopScanner() {
        if (html5QrCode && html5QrCode.isScanning) {
            html5QrCode.stop().then(() => {
                $('#scanner-container').hide();
            }).catch((err) => {
                console.error("Gagal stop scanner", err);
            });
        } else {
            $('#scanner-container').hide();
        }
    }

    function openScannerInModal() {
        $('#scanner-container').show();
        html5QrCode = new Html5Qrcode("reader-modal");

        // Optimasi untuk barcode produk (1D)
        const config = {
            fps: 20,
            qrbox: { width: 300, height: 150 },
            formatsToSupport: [
                Html5QrcodeSupportedFormats.EAN_13,
                Html5QrcodeSupportedFormats.EAN_8,
                Html5QrcodeSupportedFormats.UPC_A,
                Html5QrcodeSupportedFormats.UPC_E,
                Html5QrcodeSupportedFormats.CODE_128,
                Html5QrcodeSupportedFormats.QR_CODE
            ]
        };

        html5QrCode.start({ facingMode: "environment" }, config, (decodedText) => {
            $('[name="barcode"]').val(decodedText);
            stopScanner();
        }).catch((err) => {
            console.error("Gagal kamera, mencoba fallback file upload", err);
        });
    }

    function scanFile(event) {
        if (!event.target.files || event.target.files.length == 0) return;

        const imageFile = event.target.files[0];

        // Tampilkan preview gambar
        const reader = new FileReader();
        reader.onload = function (e) {
            $('#reader-modal').html('<img src="' + e.target.result + '" class="img-fluid rounded" style="max-height: 250px; width: auto; object-fit: contain;">');
            $('#btn-hapus-foto').show();
        }
        reader.readAsDataURL(imageFile);

        const html5QrCodeFile = new Html5Qrcode("reader-modal");
        html5QrCodeFile.scanFile(imageFile, false) // Set to false agar tidak double preview
            .then(decodedText => {
                $('[name="barcode"]').val(decodedText);
            })
            .catch(err => {
                console.error("Gagal membaca gambar", err);
                alert("Gagal membaca gambar. Pastikan foto sangat jelas, tidak miring, dan barcode terlihat penuh.");
            });
    }

    function resetFile() {
        $('#qr-input-file').val('');
        $('#reader-modal').empty();
        $('#btn-hapus-foto').hide();
        // Langsung buka kembali scanner kamera
        openScannerInModal();
    }

    function submit(x) {
        stopScanner(); // Reset scanner if it was open
        if (x == 'add') {
            $('[name="nama_barang"]').val("");
            $('[name="barcode"]').val("");
            $('[name="merek_id"]').val("").trigger('change');
            $('[name="kategori_id"]').val("").trigger('change');
            $('[name="keterangan"]').val("");
            $('[name="harga"]').val("");
            $('[name="kadaluarsa"]').val("");
            $('#barangModal .modal-title').html('Tambah Barang');
            $('[name="ubah"]').hide();
            $('[name="tambah"]').show();
        } else {
            $('#barangModal .modal-title').html('Edit Barang');
            $('[name="tambah"]').hide();
            $('[name="ubah"]').show();

            $.ajax({
                type: "POST",
                data: {
                    id: x
                },
                url: '<?= base_url(); ?>process/view_barang.php',
                dataType: 'json',
                success: function (data) {
                    $('[name="idbarang"]').val(data.idbarang);
                    $('[name="barcode"]').val(data.barcode);
                    $('[name="merek_id"]').val(data.merek_id).trigger('change');
                    $('[name="kategori_id"]').val(data.kategori_id).trigger('change');
                    $('[name="nama_barang"]').val(data.nama_barang);
                    $('[name="keterangan"]').val(data.keterangan);
                    $('[name="harga"]').val(data.harga);
                    $('[name="kadaluarsa"]').val(data.kadaluarsa);
                }
            });
        }
    }
</script>
<script src="https://unpkg.com/html5-qrcode"></script>
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Barang</h1>
    </div>
    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <a href="#" class="btn btn-primary btn-icon-split btn-sm" data-toggle="modal" data-target="#barangModal"
                onclick="submit('add')">
                <span class="icon text-white-50">
                    <i class="fas fa-plus"></i>
                </span>
                <span class="text">Tambah</span>
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="20">NO</th>
                            <th>BARCODE</th>
                            <th>NAMA BARANG</th>
                            <th>MEREK</th>
                            <th>KATEGORI</th>
                            <th>harga</th>
                            <th>STOK</th>
                            <th width="80">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $n = 1;
                        $query = mysqli_query($con, "SELECT x.*,x1.nama_merek,x2.nama_kategori FROM barang x JOIN merek x1 ON x1.idmerek=x.merek_id JOIN kategori x2 ON x2.idkategori=x.kategori_id ORDER BY x.idbarang DESC") or die(mysqli_error($con));
                        while ($row = mysqli_fetch_array($query)):
                            ?>
                            <tr>
                                <td><?= $n++; ?></td>
                                <td><?= $row['barcode']; ?></td>
                                <td><?= $row['nama_barang']; ?></td>
                                <td><?= $row['nama_merek']; ?></td>
                                <td><?= $row['nama_kategori']; ?></td>
                                <td>Rp.<?php echo number_format($row['harga']); ?>,-</td>
                                <td><?= $row['stok']; ?></td>
                                <td>
                                    <a href="process/cetak_barcode.php?barcode=<?= $row['barcode']; ?>" target="_blank"
                                        class="btn btn-sm btn-circle btn-success"><i class="fas fa-print"></i></a>
                                    <a href="#barangModal" data-toggle="modal" onclick="submit(<?= $row['idbarang']; ?>)"
                                        class="btn btn-sm btn-circle btn-info"><i class="fas fa-edit"></i></a>
                                    <a href="<?= base_url(); ?>/process/barang.php?act=<?= encrypt('delete'); ?>&id=<?= encrypt($row['idbarang']); ?>"
                                        class="btn btn-sm btn-circle btn-danger btn-hapus"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

<!-- Modal Tambah barang -->
<div class="modal fade" id="barangModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form action="<?= base_url(); ?>process/barang.php" method="post">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"></h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="nama_barang">Nama Barang <span class="text-danger">*</span></label>
                                <input type="hidden" name="idbarang" class="form-control">
                                <input type="text" class="form-control" id="nama_barang" name="nama_barang" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="barcode">Barcode</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="barcode" name="barcode"
                                        placeholder="Scan/Ketik">
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-primary" type="button"
                                            onclick="openScannerInModal()" title="Scan Pake Kamera">
                                            <i class="fas fa-camera"></i>
                                        </button>
                                        <button class="btn btn-outline-secondary" type="button"
                                            onclick="generateBarcode()" title="Generate Otomatis">
                                            <i class="fas fa-sync"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12" id="scanner-container" style="display:none;">
                            <div class="card border-primary mb-3">
                                <div
                                    class="card-header bg-primary text-white py-2 d-flex justify-content-between align-items-center">
                                    <span>Scanner Aktif</span>
                                    <button type="button" class="btn btn-sm btn-light py-0"
                                        onclick="stopScanner()">Tutup</button>
                                </div>
                                <div class="card-body text-center p-2" style="background: #f8f9fc;">
                                    <div id="reader-modal"
                                        style="width: 100%; max-width: 400px; min-height: 150px; margin: auto; background: #eee; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                                    </div>
                                    <div class="mt-2 border-top pt-2">
                                        <p class="small text-muted mb-1">Punya foto barcodenya? Pilih di sini:</p>
                                        <div class="d-flex flex-column align-items-center">
                                            <input type="file" id="qr-input-file" accept="image/*"
                                                class="form-control-file mb-2 w-auto" onchange="scanFile(event)">
                                            <button type="button" id="btn-hapus-foto"
                                                class="btn btn-sm btn-outline-danger" style="display:none;"
                                                onclick="resetFile()"><i class="fas fa-trash-alt"></i> Hapus Foto /
                                                Reset</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="merek_id">Merek Barang <span class="text-danger">*</span></label>
                                <select name="merek_id" id="merek_id" class="form-control select2" style="width:100%;"
                                    required>
                                    <option value="">-- Pilih Merek --</option>
                                    <?= list_merek(); ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="kategori_id">Kategori Barang <span class="text-danger">*</span></label>
                                <select name="kategori_id" id="kategori_id" class="form-control select2"
                                    style="width:100%;" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <?= list_kategori(); ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="keterangan">Keterangan <span class="text-danger">*</span></label>
                                <textarea name="keterangan" id="keterangan" cols="30" rows="5" class="form-control"
                                    required></textarea>
                            </div>
                        </div>
                        <div class="form-group ">
                            <label for="harga" class="control-label col-lg-2" style="text-align: left;">Harga </label>
                            <div class="col-lg-5">
                                <input class="form-control " id="rupiah" type="number" name="harga" />
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="kadaluarsa" class="form-label"> kadaluarsa</label>
                            <input type="date" class="form-control" id="kadaluarsa" name="kadaluarsa"
                                value="<?php echo $row['kadaluarsa']; ?>">
                        </div>
                    </div>
                    <hr class="sidebar-divider">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal"><i class="fas fa-times"></i>
                        Batal</button>
                    <button class="btn btn-primary float-right" type="submit" name="tambah"><i class="fas fa-save"></i>
                        Tambah</button>
                    <button class="btn btn-primary float-right" type="submit" name="ubah"><i class="fas fa-save"></i>
                        Ubah</button>
                </div>
            </form>
        </div>
    </div>
</div>