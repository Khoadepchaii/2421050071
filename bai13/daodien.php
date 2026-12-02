<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Đạo diễn</h1>
    <a class="btn-them" href="index.php?page_layout=themdaodien">Thêm đạo diễn</a>
    <?php
    include 'connect.php';

    $sql = "SELECT * FROM dao_dien";
    $result = mysqli_query($conn, $sql);
    ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Họ tên</th>
            <th>Ngày sinh</th>
            <th>Chức năng</th>
        </tr>
        <?php
        while ($row = mysqli_fetch_array($result)) {
        ?>
            <tr>
                <td><?php echo $row['id'] ?></td>
                <td><?php echo $row['ho_ten'] ?></td>
                <td><?php echo $row['ngay_sinh'] ?></td>
                <td>
                    <a class="cap-nhat" href="index.php?page_layout=capnhatdaodien&id=<?php echo $row['id'] ?>" class="capnhat">Cập nhật</a>
                    <a class="xoa" href="xoadaodien.php?id=<?php echo $row['id'] ?>" >Xoá</a>
                </td>
            </tr>
        <?php
        }
        ?>
    </table>
</body>

</html>