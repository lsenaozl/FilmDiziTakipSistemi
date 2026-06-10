<?php
session_start();
include("db.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$id = $_GET["id"];
$user_id = $_SESSION["user_id"];

$sql = "SELECT * FROM movies
        WHERE id='$id'
        AND user_id='$user_id'";

$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <title>Film Düzenle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card p-4 shadow-sm">

        <h2>Film / Dizi Düzenle</h2>

        <form action="update_movie.php" method="POST">

            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

            <div class="mb-3">
                <label>Ad</label>
                <input type="text" name="title" class="form-control"
                       value="<?php echo $row['title']; ?>" required>
            </div>

            <div class="mb-3">
                <label>Tür</label>
                <select name="type" class="form-control">

                    <option value="Film"
                        <?php if($row['type']=="Film") echo "selected"; ?>>
                        Film
                    </option>

                    <option value="Dizi"
                        <?php if($row['type']=="Dizi") echo "selected"; ?>>
                        Dizi
                    </option>

                    <option value="Animasyon"
                        <?php if($row['type']=="Animasyon") echo "selected"; ?>>
                        Animasyon
                    </option>

                    <option value="Belgesel"
                        <?php if($row['type']=="Belgesel") echo "selected"; ?>>
                        Belgesel
                    </option>

                </select>
            </div>

            <div class="mb-3">
                <label>Kategori</label>
                <select name="genre" class="form-control">

                    <option value="Aksiyon" <?php if($row['genre']=="Aksiyon") echo "selected"; ?>>Aksiyon</option>

                    <option value="Bilim Kurgu" <?php if($row['genre']=="Bilim Kurgu") echo "selected"; ?>>Bilim Kurgu</option>

                    <option value="Dram" <?php if($row['genre']=="Dram") echo "selected"; ?>>Dram</option>

                    <option value="Komedi" <?php if($row['genre']=="Komedi") echo "selected"; ?>>Komedi</option>

                    <option value="Korku" <?php if($row['genre']=="Korku") echo "selected"; ?>>Korku</option>

                    <option value="Gerilim" <?php if($row['genre']=="Gerilim") echo "selected"; ?>>Gerilim</option>

                    <option value="Macera" <?php if($row['genre']=="Macera") echo "selected"; ?>>Macera</option>

                    <option value="Romantik" <?php if($row['genre']=="Romantik") echo "selected"; ?>>Romantik</option>

                    <option value="Fantastik" <?php if($row['genre']=="Fantastik") echo "selected"; ?>>Fantastik</option>

                </select>
            </div>

            <div class="mb-3">
                <label>Yayın Yılı</label>
                <input type="number"
                       name="release_year"
                       class="form-control"
                       min="1900"
                       max="2100"
                       value="<?php echo $row['release_year']; ?>"
                       required>
            </div>

            <div class="mb-3">
                <label>Durum</label>

                <select name="status" class="form-control">

                    <option value="İzlenecek"
                        <?php if($row['status']=="İzlenecek") echo "selected"; ?>>
                        İzlenecek
                    </option>

                    <option value="İzleniyor"
                        <?php if($row['status']=="İzleniyor") echo "selected"; ?>>
                        İzleniyor
                    </option>

                    <option value="Tamamlandı"
                        <?php if($row['status']=="Tamamlandı") echo "selected"; ?>>
                        Tamamlandı
                    </option>

                </select>
            </div>

            <div class="mb-3">
                <label>Puan</label>
                <input type="number"
                       name="rating"
                       class="form-control"
                       min="1"
                       max="10"
                       value="<?php echo $row['rating']; ?>"
                       required>
            </div>
            
            <div class="mb-3">
                <label>Not</label>
                
                <textarea name="note" class="form-control" rows="3"><?php echo $row['note']; ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Güncelle
            </button>

            <a href="dashboard.php" class="btn btn-secondary">
                Geri Dön
            </a>

        </form>

    </div>

</div>

</body>
</html>