<?php
// gallery.php
include "koneksi.php";
include "upload_foto.php";
?>

<div class="container">

    <!-- HEADER + BUTTON + SEARCH -->
    <div class="row mb-3">
        <div class="col-md-6">
            <button type="button"
                class="btn btn-secondary"
                data-bs-toggle="modal"
                data-bs-target="#modalTambah">
                <i class="bi bi-plus-lg"></i> Tambah Gallery
            </button>
        </div>
        <div class="col-md-6">
            <div class="input-group">
                <input type="text" id="search" class="form-control"
                    placeholder="Cari Gallery...">
                <span class="input-group-text">
                    <i class="bi bi-search"></i>
                </span>
            </div>
        </div>
    </div>

    <!-- TABLE -->
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Deskripsi</th>
                    <th>Gambar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="result">
                <!-- data dari AJAX -->
            </tbody>
        </table>
    </div>

</div>

<!-- ================= MODAL TAMBAH ================= -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Gallery</h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Judul</label>
                        <input type="text" name="judul"
                            class="form-control"
                            required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Gambar</label>
                        <input type="file" name="gambar"
                            class="form-control"
                            required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary"
                        data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary"
                        name="simpan">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================= AJAX ================= -->
<script>
    function loadData(keyword = '') {
        $.ajax({
            url: "gallery_search.php",
            type: "POST",
            data: {
                keyword: keyword
            },
            success: function(data) {
                $("#result").html(data);
            }
        });
    }

    // load awal
    loadData();

    // pencarian
    $("#search").on("keyup", function() {
        let keyword = $(this).val();
        if (keyword.length >= 3 || keyword.length === 0) {
            loadData(keyword);
        }
    });
</script>

<?php
/* ================= PROSES SIMPAN / UPDATE ================= */
if (isset($_POST['simpan'])) {

    $judul    = $_POST['judul'];
    $username = $_SESSION['username'];
    $tanggal  = date("Y-m-d H:i:s");
    $gambar   = '';

    // upload gambar
    if ($_FILES['gambar']['name'] != '') {
        $upload = upload_foto($_FILES['gambar']);

        if ($upload['status']) {
            $gambar = $upload['message'];
        } else {
            echo "<script>
                alert('" . $upload['message'] . "');
                document.location='admin.php?page=gallery';
            </script>";
            exit;
        }
    }

    // UPDATE
    if (isset($_POST['id'])) {

        $id = $_POST['id'];

        if ($gambar == '') {
            $gambar = $_POST['gambar_lama'];
        } else {
            if ($_POST['gambar_lama'] != '') {
                unlink("img/" . $_POST['gambar_lama']);
            }
        }

        $stmt = $conn->prepare(
            "UPDATE gallery
             SET judul=?, gambar=?, username=?, tanggal=?
             WHERE id=?"
        );
        $stmt->bind_param(
            "ssssi",
            $judul,
            $gambar,
            $username,
            $tanggal,
            $id
        );
    }
    // INSERT
    else {

        $stmt = $conn->prepare(
            "INSERT INTO gallery (judul, gambar, username, tanggal)
             VALUES (?,?,?,?)"
        );
        $stmt->bind_param(
            "ssss",
            $judul,
            $gambar,
            $username,
            $tanggal
        );
    }

    if ($stmt->execute()) {
        echo "<script>
            alert('Simpan data sukses');
            document.location='admin.php?page=gallery';
        </script>";
    } else {
        echo "<script>
            alert('Simpan data gagal');
            document.location='admin.php?page=gallery';
        </script>";
    }

    $stmt->close();
}

/* ================= PROSES HAPUS ================= */
if (isset($_POST['hapus'])) {

    $id     = $_POST['id'];
    $gambar = $_POST['gambar'];

    if ($gambar != '') {
        unlink("img/" . $gambar);
    }

    $stmt = $conn->prepare(
        "DELETE FROM gallery WHERE id=?"
    );
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>
            alert('Hapus data sukses');
            document.location='admin.php?page=gallery';
        </script>";
    } else {
        echo "<script>
            alert('Hapus data gagal');
            document.location='admin.php?page=gallery';
        </script>";
    }

    $stmt->close();
}
?>