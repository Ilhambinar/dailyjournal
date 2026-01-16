<?php
include "koneksi.php";
include "upload_foto.php";

$username = $_SESSION['username'];

$stmt = $conn->prepare("SELECT * FROM user WHERE username=?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
?>

<div class="container-fluid">
    <div class="row justify-content-center">
        <!-- LEBIH LEBAR + FULL CENTER -->
        <div class="col-12 col-md-11 col-lg-10 col-xl-9">

            <div class="card shadow border-0 mx-auto" style="max-width: 1000px;">
                <div class="card-header bg-danger-subtle">
                    <h5 class="mb-0">Profile</h5>
                </div>

                <div class="card-body p-4">
                    <form method="post" enctype="multipart/form-data">

                        <div class="row g-4 align-items-center">

                            <!-- FOTO -->
                            <div class="col-12 col-md-4 text-center">
                                <div class="mb-3">
                                    <?php if ($data['foto'] != '' && file_exists("img/" . $data['foto'])) { ?>
                                        <img src="img/<?= $data['foto']; ?>"
                                            class="rounded-circle border shadow"
                                            style="width:180px;height:180px;object-fit:cover;">
                                    <?php } else { ?>
                                        <img src="img/banner.jpg"
                                            class="rounded-circle border shadow"
                                            style="width:180px;height:180px;object-fit:cover;">
                                    <?php } ?>
                                </div>
                                <div class="small text-muted">Foto Profil Saat Ini</div>
                            </div>

                            <!-- FORM -->
                            <div class="col-12 col-md-8">

                                <div class="mb-3">
                                    <label class="form-label">Username</label>
                                    <input type="text"
                                        class="form-control"
                                        value="<?= $data['username']; ?>"
                                        readonly>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Ganti Password</label>
                                    <input type="password"
                                        name="password"
                                        class="form-control"
                                        placeholder="Kosongkan jika tidak ingin mengganti password">
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Ganti Foto Profil</label>
                                    <input type="file"
                                        name="foto"
                                        class="form-control">
                                    <input type="hidden"
                                        name="foto_lama"
                                        value="<?= $data['foto']; ?>">
                                </div>

                                <div class="d-grid">
                                    <button type="submit"
                                        name="simpan"
                                        class="btn btn-primary btn-lg">
                                        simpan
                                    </button>
                                </div>

                            </div>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<?php
if (isset($_POST['simpan'])) {

    // UPDATE PASSWORD
    if ($_POST['password'] != '') {
        $pass = md5($_POST['password']);

        $stmt = $conn->prepare("UPDATE user SET password=? WHERE username=?");
        $stmt->bind_param("ss", $pass, $username);
        $stmt->execute();
    }

    // UPDATE FOTO
    if ($_FILES['foto']['name'] != '') {

        $upload = upload_foto($_FILES['foto']);

        if ($upload['status']) {

            // hapus foto lama
            if ($_POST['foto_lama'] != '' && file_exists("img/" . $_POST['foto_lama'])) {
                unlink("img/" . $_POST['foto_lama']);
            }

            $foto = $upload['message'];

            $stmt = $conn->prepare("UPDATE user SET foto=? WHERE username=?");
            $stmt->bind_param("ss", $foto, $username);
            $stmt->execute();
        } else {
            echo "<script>alert('" . $upload['message'] . "');</script>";
            exit;
        }
    }

    echo "<script>
        alert('Profile berhasil diupdate');
        document.location='admin.php?page=profile';
    </script>";
}
?>