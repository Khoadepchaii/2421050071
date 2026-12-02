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
    <h1>Thể loại</h1>
    <div>
        <a class="btn-them" href="index.php?page_layout=themtheloai">Thêm thể loại</a>
    </div>
    <?php
        $sql="select * from the_loai";    
        $result=mysqli_query($conn,$sql);
    ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Tên thể loại</th>
            <th>Chức năng</th>
        </tr>

        <?php
        while($row=mysqli_fetch_array($result))
            {
        ?>
        <tr>
            <td><?php echo $row['id']?></td>
            <td><?php echo $row['ten_The_Loai']?></td>
            <td>
                <a class="cap-nhat" href="index.php?page_layout=capnhattheloai&id=<?php echo $row['id']?>">cập nhật</a>
                <a class="xoa" href="xoatheloai.php?id=<?php echo $row['id']?>">xóa</a>
            </td>
        </tr>
        <?php
            }
        ?>
        
    </table>
</body>
</html>