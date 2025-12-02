<?php
session_start();
include "db.php";

// LOGIN шалгах
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $_SESSION['admin'] = $username;
    } else {
        $login_error = "Нэвтрэх нэр эсвэл нууц үг буруу!";
    }
}

// LOGOUT
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

// CHARACTER INSERT
if (isset($_POST['add_character'])) {
    
    $name = $_POST['name'];
    $desc = $_POST['description'];

    // Image upload
    $img = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp, "image/" . $img);

    $sql = "INSERT INTO characters(name, image, description)
            VALUES('$name', '$img', '$desc')";

    $conn->query($sql);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <style>
        body { font-family: Arial; background: #222; color: white; padding: 20px; }
        .box { background: #333; padding: 20px; width: 400px; margin: auto; border-radius: 10px; }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; }
        button { padding:10px 20px; background:#d1b272; border:0; cursor:pointer; }
    </style>
</head>
<body>

<?php if (!isset($_SESSION['admin'])) { ?>
    <div class="box">
        <h2>Admin Login</h2>
        <form method="post">
            <input type="text" name="username" placeholder="Нэвтрэх нэр" required>
            <input type="password" name="password" placeholder="Нууц үг" required>
            <button name="login">Нэвтрэх</button>
        </form>
        <p style="color:red;"><?php echo $login_error ?? ""; ?></p>
    </div>

<?php } else { ?>

    <h2>Welcome, <?php echo $_SESSION['admin']; ?></h2>
    <a href="admin.php?logout=true" style="color:#d1b272;">Logout</a>

    <div class="box">
        <h2>Character нэмэх</h2>
        <form method="post" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="Нэр" required>
            <textarea name="description" placeholder="Тайлбар"></textarea>
            <input type="file" name="image" required>
            <button name="add_character">Add Character</button>
        </form>
    </div>

<?php } ?>

</body>
</html>
