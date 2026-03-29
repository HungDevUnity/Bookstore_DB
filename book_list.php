<?php
require_once "Connect_db.php";

$sql = "SELECT * FROM books ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Danh sách sách</title>
</head>
<body>

<h2>Danh sách sách</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Ảnh</th>
        <th>Tên sách</th>
        <th>Tác giả</th>
        <th>Mô tả</th>
        <th>Ngày tạo</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row["id"]; ?></td>

            <td>
                <?php if ($row["image"]) { ?>
                    <img src="uploads/<?php echo $row["image"]; ?>" width="100">
                <?php } ?>
            </td>

            <td><?php echo $row["title"]; ?></td>
            <td><?php echo $row["author"]; ?></td>
            <td><?php echo $row["description"]; ?></td>
            <td><?php echo $row["created_at"]; ?></td>
        </tr>
    <?php } ?>

</table>

</body>
</html>