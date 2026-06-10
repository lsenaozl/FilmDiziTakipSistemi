<?php
session_start();
include("db.php");

$message = "";

if (isset($_POST["login"])) {

    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user["password"])) {

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["username"];

            header("Location: dashboard.php");
            exit();

        } else {
            $message = "Şifre hatalı.";
        }

    } else {
        $message = "Kullanıcı bulunamadı.";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Giriş Yap</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark">

<div class="container mt-5">

    <div class="card p-4 shadow-lg border-0">

        <div class="text-center mb-4">
            <h1>🎬</h1>
            <h3>Film & Dizi Takip Sistemi</h3>
        </div>

        <h2>Giriş Yap</h2>

        <?php
        if ($message != "") {
            echo "<div class='alert alert-danger'>$message</div>";
        }
        ?>

        <form method="POST">

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Şifre</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" name="login" class="btn btn-primary">
                Giriş Yap
            </button>

        </form>

        <hr>

        <div class="card p-3 bg-light">
            <h5>Hesabın yok mu?</h5>
            <p>Yeni kullanıcı kaydı oluşturmak için aşağıdaki butona tıkla.</p>

            <a href="register.php" class="btn btn-success">
                Üye Ol
            </a>
        </div>

    </div>

</div>

</body>
</html>