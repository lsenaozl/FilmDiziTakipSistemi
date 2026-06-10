<?php
include("db.php");

$message = "";

if (isset($_POST["register"])) {

    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $kontrol = "SELECT * FROM users WHERE email='$email'";
    $sonuc = mysqli_query($conn, $kontrol);

    if (mysqli_num_rows($sonuc) > 0) {

        $message = "Bu email adresi zaten kayıtlı.";

    } else {

        $sql = "INSERT INTO users(username,email,password)
                VALUES('$username','$email','$password')";

        if (mysqli_query($conn, $sql)) {
            $message = "Kayıt başarılı. Giriş yapabilirsiniz.";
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
    <title>Kayıt Ol</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark">

<div class="container mt-5">

    <div class="card p-4 shadow-lg border-0">

        <div class="text-center mb-4">
            <h1>🎬</h1>
            <h3>Film & Dizi Takip Sistemi</h3>
        </div>

        <h2>Kayıt Ol</h2>

        <?php
        if ($message != "") {
            echo "<div class='alert alert-info'>$message</div>";
        }
        ?>

        <form method="POST">

            <div class="mb-3">
                <label>Kullanıcı Adı</label>
                <input type="text" name="username" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Şifre</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" name="register" class="btn btn-primary">
                Kayıt Ol
            </button>

            <a href="login.php" class="btn btn-success">
                Giriş Yap
            </a>

        </form>

    </div>

</div>

</body>
</html>