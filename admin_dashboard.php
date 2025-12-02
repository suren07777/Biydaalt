<?php
session_start();
require_once 'db.php';

// Нэвтрээгүй бол login руу буцаана
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $image = trim($_POST['image'] ?? '');
    $house = trim($_POST['house'] ?? '');

    if ($name === '' || $image === '') {
        $error = 'Нэр болон зурагны файлын нэрийг заавал бөглөнө үү.';
    } else {
        $stmt = $conn->prepare("INSERT INTO characters (name, image, house) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $image, $house);

        if ($stmt->execute()) {
            $success = 'Шинэ character амжилттай бүртгэлээ!';
        } else {
            $error = 'Алдаа гарлаа: ' . $conn->error;
        }

        $stmt->close();
    }
}

// Сүүлд бүртгэсэн 10 character-ийг харуулъя
$result = $conn->query("SELECT id, name, image, house, created_at FROM characters ORDER BY id DESC LIMIT 10");
?>
<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="UTF-8">
    <title>Admin – Characters</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">🧙 Admin – Add Character</h1>
        <div>
            <span class="me-2">Hello, <strong><?php echo htmlspecialchars($_SESSION['admin_username']); ?></strong></span>
            <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success py-2"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger py-2"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-body bg-secondary">
            <h2 class="h5 mb-3">New Character</h2>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Harry Potter" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Image file name</label>
                    <input type="text" name="image" class="form-control" placeholder="harry.jpg" required>
                    <div class="form-text text-light">
                        Зураг чинь <code>image/</code> хавтас дотор байрласан байх ёстой (жишээ: image/harry.jpg).
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">House (optional)</label>
                    <input type="text" name="house" class="form-control"
                           placeholder="Gryffindor, Slytherin ...">
                </div>

                <button type="submit" class="btn btn-warning">Save character</button>
            </form>
        </div>
    </div>

    <h2 class="h5 mb-2">Last added characters</h2>
    <div class="card">
        <div class="card-body p-0 bg-secondary">
            <table class="table table-dark table-striped mb-0">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Image</th>
                    <th>House</th>
                    <th>Created at</th>
                </tr>
                </thead>
                <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['image']); ?></td>
                            <td><?php echo htmlspecialchars($row['house']); ?></td>
                            <td><?php echo $row['created_at']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-3">Одоогоор character бүртгээгүй байна.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
</body>
</html>