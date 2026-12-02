<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        a{
        color: black;
        }
    </style>
    
</head>
<body>
    <h1>Tài khoản</h1>
    <div>
        <a class="btn-them" href="index.php?page_layout=themtaikhoan">Thêm tài khoản</a>
    </div>
    <?php
        $sql="select * from nguoi_dung";    
        $result=mysqli_query($conn,$sql);
    ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Tên đăng nhập</th>
            <th>Email</th>
            <th>Họ tên</th>
            <th>Ngày sinh</th>
            <th>Số điện thoại</th>
            <th>Giới tính</th>
            <th>Chức Năng</th>
        </tr>

        <?php
        while($row=mysqli_fetch_array($result))
            {
        ?>
        <tr>
            <td><?php echo $row['id']?></td>
            <td><?php echo $row['ten_dang_nhap']?></td>
            <td><?php echo $row['email']?></td>
            <td><?php echo $row['ho_ten']?></td>
            <td><?php echo $row['ngay_sinh']?></td>
            <td><?php echo $row['so_dien_thoai']?></td>
            <td><?php echo $row['gioi_tinh']==true?"Nam":"Nữ"?></td>
            <td>
                <a class="cap-nhat" href="index.php?page_layout=capnhattaikhoan&id=<?php echo $row['id']?>">cập nhật</a>
                <a class="xoa"  href="xoataikhoan.php?id=<?php echo $row['id']?>">xóa</a>
            </td>
        </tr>
        <?php
            }
        ?>
        
    </table>
</body>
</html>