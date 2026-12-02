<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Thêm đạo diễn</h1>
    <form class="khoi" action="index.php?page_layout=themdaodien" method="POST">
        <div class="i-text">
            <input type="text" name="hoTen" id="" placeholder="Họ tên">
        </div>
        <div class="i-text">
            <input type="date" name="ngaySinh" id="" placeholder="Ngày sinh">
        </div>
        <button type="submit">Thêm</button>
    </form>

    <?php
    include 'connect.php';
    if (isset($_POST['hoTen']) && isset($_POST['ngaySinh'])) {
        $hoTen = $_POST['hoTen'];
        $ngaySinh = $_POST['ngaySinh'];
        if (!empty($hoTen) && !empty($ngaySinh)) {
            $sql = "INSERT INTO `dao_dien`(`ho_ten`, `ngay_sinh`) VALUES ('$hoTen', '$ngaySinh')";
            $result = mysqli_query($conn, $sql);
            if ($result) {
                header('Location: index.php?page_layout=daodien');
            } else {
                echo 'Thêm đạo diễn thất bại';
            }
        } else {
            echo "<p style='color: red'>Vui lòng nhập đầy đủ thông tin</p>";
        }
    }
    ?>
</body>
</html>