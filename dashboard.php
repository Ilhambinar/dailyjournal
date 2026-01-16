<?php
// ================== AMBIL DATA USER LOGIN ==================
$username = $_SESSION['username'];

$stmtUser = $conn->prepare("SELECT * FROM user WHERE username=?");
$stmtUser->bind_param("s", $username);
$stmtUser->execute();
$user = $stmtUser->get_result()->fetch_assoc();

// ================== HITUNG JUMLAH ARTICLE ==================
$jumlah_article = $conn->query("SELECT * FROM article")->num_rows;

// ================== HITUNG JUMLAH GALLERY ==================
$jumlah_gallery = $conn->query("SELECT * FROM gallery")->num_rows;
?>

<div class="container">

    <!-- SELAMAT DATANG -->
    <div class="text-center mt-4">
        <h5 class="text-muted">Selamat Datang,</h5>
        <h2 class="fw-bold text-danger"><?= $user['username']; ?></h2>

        <?php if ($user['foto'] != '' && file_exists("img/" . $user['foto'])) { ?>
            <img src="img/<?= $user['foto']; ?>"
                class="rounded-circle border shadow mt-2"
                style="width:180px;height:180px;object-fit:cover;">
        <?php } else { ?>
            <img src="img/banner.jpg"
                class="rounded-circle border shadow mt-2"
                style="width:180px;height:180px;object-fit:cover;">
        <?php } ?>
    </div>

    <!-- CARD ARTICLE + GALLERY -->
    <div class="row justify-content-center mt-5 g-4">

        <!-- ARTICLE -->
        <div class="col-12 col-md-3">
            <div class="card shadow border border-danger text-center">
                <div class="card-body d-flex justify-content-between align-items-center px-4 py-3">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-newspaper"></i>
                        <span>Article</span>
                    </div>
                    <span class="badge rounded-pill text-bg-danger fs-5">
                        <?= $jumlah_article; ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- GALLERY -->
        <div class="col-12 col-md-3">
            <div class="card shadow border border-danger text-center">
                <div class="card-body d-flex justify-content-between align-items-center px-4 py-3">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-camera"></i>
                        <span>Gallery</span>
                    </div>
                    <span class="badge rounded-pill text-bg-danger fs-5">
                        <?= $jumlah_gallery; ?>
                    </span>
                </div>
            </div>
        </div>

    </div>
</div>