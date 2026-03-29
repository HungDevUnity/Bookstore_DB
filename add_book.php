<?php
require_once "Connect_db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST["title"];
    $author = $_POST["author"];
    $description = $_POST["description"];

    // Xử lý upload ảnh
    $imageName = "";
    if (!empty($_FILES["image"]["name"])) {
        $targetDir = "uploads/1.jpg";
        $imageName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $imageName;

        move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile);
    }

    // Insert DB
    $sql = "INSERT INTO books (title, author, description, image)
            VALUES ('$title', '$author', '$description', '$imageName')";

    if ($conn->query($sql) === TRUE) {
        echo "Thêm sách thành công!";
    } else {
        echo "Lỗi: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Thêm sách</title>
</head>
<body>

<h2>Thêm sách mới</h2>

<form method="POST" enctype="multipart/form-data">
    Tên sách: <br>
    <input type="text" name="title" required><br><br>

    Tác giả: <br>
    <input type="text" name="author" required><br><br>

    Mô tả: <br>
    <textarea name="description"></textarea><br><br>

    Ảnh: <br>
    <input type="file" name="image"><br><br>

    <button type="submit">Thêm sách</button>
</form>

</body>
</html>