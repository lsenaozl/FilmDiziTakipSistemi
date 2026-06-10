<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

include("db.php");

$user_id = $_SESSION["user_id"];

$sql = "SELECT * FROM movies WHERE user_id='$user_id'";
$result = mysqli_query($conn, $sql);

$total = 0;
$filmSayisi = 0;
$diziSayisi = 0;
$tamamlanan = 0;

$movies = [];

while ($row = mysqli_fetch_assoc($result)) {
    $movies[] = $row;
    $total++;

    if ($row["type"] == "Film") {
        $filmSayisi++;
    }

    if ($row["type"] == "Dizi") {
        $diziSayisi++;
    }

    if ($row["status"] == "Tamamlandı") {
        $tamamlanan++;
    }
}
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <title>Film & Dizi Takip Sistemi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark">

<div class="container mt-5 mb-5">

    <div class="card shadow-lg border-0">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-1">🎬 Film & Dizi Takip Sistemi</h2>
                    <p class="text-muted mb-0">
                        Hoş geldin, <strong><?php echo $_SESSION["username"]; ?></strong>
                    </p>
                </div>

                <a href="logout.php" class="btn btn-outline-danger">
                    Çıkış Yap
                </a>
            </div>

            <div class="row mb-4">

                <div class="col-md-3 mb-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h6>Toplam Kayıt</h6>
                            <h3><?php echo $total; ?></h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h6>Film Sayısı</h6>
                            <h3><?php echo $filmSayisi; ?></h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <h6>Dizi Sayısı</h6>
                            <h3><?php echo $diziSayisi; ?></h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card bg-warning text-dark">
                        <div class="card-body">
                            <h6>Tamamlanan</h6>
                            <h3><?php echo $tamamlanan; ?></h3>
                        </div>
                    </div>
                </div>

            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4>Eklenen Film ve Diziler</h4>
                <div class="mb-3">
                    <input type="text"
                    id="aramaKutusu"
                    class="form-control"
                    placeholder="Film veya dizi ara...">
                </div>

                <a href="add_movie.php" class="btn btn-success">
                    + Film / Dizi Ekle
                </a>
            </div>

            <?php if ($total == 0) { ?>

                <div class="alert alert-info">
                    Henüz film veya dizi eklenmemiş.
                </div>

            <?php } else { ?>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-dark">
                        <tr>
                            <th>Ad</th>
                            <th>Tür</th>
                            <th>Kategori</th>
                            <th>Yıl</th>
                            <th>Durum</th>
                            <th>Puan</th>
                            <th>Not</th>
                            <th>İşlem</th>
                        </tr>
                        </thead>

                        <tbody>

                        <?php foreach ($movies as $row) { ?>

                            <tr>

                                <td>
                                    <strong><?php echo $row["title"]; ?></strong>
                                </td>

                                <td>
                                    <?php if ($row["type"] == "Film") { ?>
                                        <span class="badge bg-primary">Film</span>
                                    <?php } elseif ($row["type"] == "Dizi") { ?>
                                        <span class="badge bg-info">Dizi</span>
                                    <?php } elseif ($row["type"] == "Animasyon") { ?>
                                        <span class="badge bg-warning text-dark">Animasyon</span>
                                    <?php } else { ?>
                                        <span class="badge bg-secondary">Belgesel</span>
                                    <?php } ?>
                                </td>

                                <td><?php echo $row["genre"]; ?></td>

                                <td><?php echo $row["release_year"]; ?></td>

                                <td>
                                    <?php if ($row["status"] == "Tamamlandı") { ?>
                                        <span class="badge bg-success">Tamamlandı</span>
                                    <?php } elseif ($row["status"] == "İzleniyor") { ?>
                                        <span class="badge bg-warning text-dark">İzleniyor</span>
                                    <?php } else { ?>
                                        <span class="badge bg-secondary">İzlenecek</span>
                                    <?php } ?>
                                </td>

                                <td>
                                    ⭐ <?php echo $row["rating"]; ?>/10
                                </td>

                                <td>
                                    <?php echo $row["note"]; ?>
                                </td>

                                <td>
                                    <a href="edit_movie.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">
                                        Düzenle
                                    </a>

                                    <a href="delete_movie.php?id=<?php echo $row['id']; ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Bu film/dizi silinsin mi?');">
                                        Sil
                                    </a>
                                </td>
                            </tr>

                        <?php } ?>

                        </tbody>

                    </table>
                </div>

            <?php } ?>

        </div>
    </div>

</div>
<script>
document.getElementById("aramaKutusu").addEventListener("keyup", function() {

    let aranan = this.value.toLowerCase();

    let satirlar = document.querySelectorAll("tbody tr");

    satirlar.forEach(function(satir) {

        let metin = satir.textContent.toLowerCase();

        if (metin.includes(aranan)) {
            satir.style.display = "";
        } else {
            satir.style.display = "none";
        }

    });

});
</script>

</body>
</html>