<?php
session_start();
include("db.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$message = "";

if (isset($_POST["save"])) {

    $user_id = $_SESSION["user_id"];
    $title = $_POST["title"];
    $type = $_POST["type"];
    $genre = $_POST["genre"];
    $release_year = $_POST["release_year"];
    $status = $_POST["status"];
    $rating = $_POST["rating"];
    $note = $_POST["note"];

    if ($rating < 1 || $rating > 10) {
        $message = "Puan 1 ile 10 arasında olmalıdır.";
    } else {

        $sql = "INSERT INTO movies
        (user_id,title,type,genre,release_year,status,rating,note)
        VALUES
        ('$user_id','$title','$type','$genre','$release_year','$status','$rating','$note')";

        if (mysqli_query($conn, $sql)) {
            header("Location: dashboard.php");
            exit();
        } else {
            $message = "Hata oluştu.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <title>Film Ekle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="card p-4 shadow-sm">

        <h2>Film / Dizi Ekle</h2>

        <?php
        if ($message != "") {
            echo "<div class='alert alert-danger'>$message</div>";
        }
        ?>

        <form method="POST">

            <div class="mb-3">
                <label>Ad</label>
                <input type="text" name="title" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Tür</label>
                <select name="type" class="form-control" required>
                    <option value="">Tür Seçiniz</option>
                    <option>Film</option>
                    <option>Dizi</option>
                    <option>Animasyon</option>
                    <option>Belgesel</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Kategori</label>
                <select name="genre" class="form-control" required>
                    <option value="">Kategori Seçiniz</option>
                    <option>Aksiyon</option>
                    <option>Bilim Kurgu</option>
                    <option>Dram</option>
                    <option>Komedi</option>
                    <option>Korku</option>
                    <option>Gerilim</option>
                    <option>Macera</option>
                    <option>Romantik</option>
                    <option>Fantastik</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Yayın Yılı</label>
                <input type="number" name="release_year" class="form-control" min="1900" max="2100" required>
            </div>

            <div class="mb-3">
                <label>Durum</label>
                <select name="status" class="form-control" required>
                    <option>İzlenecek</option>
                    <option>İzleniyor</option>
                    <option>Tamamlandı</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Puan</label>
                <input type="number" name="rating" class="form-control" min="1" max="10" required>
            </div>

            <div class="mb-3">
                <label>Not</label>
                <textarea name="note" class="form-control"></textarea>
            </div>

            <button type="submit" name="save" class="btn btn-primary">
                Kaydet
            </button>

            <a href="dashboard.php" class="btn btn-secondary">
                Geri Dön
            </a>

        </form>

    </div>
</div>

</body>
</html>