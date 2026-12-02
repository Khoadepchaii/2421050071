<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Danh sách phim</h1>
    <div class="header-phim">
        <a class="btn-them" href="index.php?page_layout=themphim">Thêm phim</a>
    </div>

    <?php
        // Lấy p.* để giữ đúng id của phim, và lấy ho_ten từ bảng dao_dien
        $sql = "SELECT p.*, dd.ho_ten AS ten_dao_dien,
                        GROUP_CONCAT(tl.ten_The_Loai SEPARATOR ', ')AS  danh_sach_the_loai
                FROM phim p
                JOIN dao_dien dd ON p.dao_dien_id = dd.id
                LEFT JOIN phim_the_loai ptl ON p.id=ptl.phim_id
                LEFT JOIN the_loai tl ON ptl.the_loai_id=tl.id
                GROUP BY p.id";    
        $result = mysqli_query($conn, $sql);
    ?>
    <table class="table-phim">
        <tr>
            <th>ID</th>
            <th>Tên phim</th>
            <th>Thể loại</th>
            <th>Quốc gia</th>
            <th>Đạo diễn</th>
            <th>Nam</th>
            <th>Độ tuổi</th>
            <th>Mô tả</th>
            <th>Trailer</th>
            <th>Poster</th>
            <th>Chức năng</th>
            
        </tr>

        <?php
        while($row=mysqli_fetch_array($result))
            {
        ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['ten_phim']; ?></td>
            <td><?php echo $row['danh_sach_the_loai'] ? $row['danh_sach_the_loai'] : 'Chưa có'; ?></td>
            <td><?php echo $row['quoc_Gia']; ?></td>
            <td><?php echo $row['ten_dao_dien']; ?></td>
            <td><?php echo date('Y', strtotime($row['nam'])); ?></td>
            <td><?php echo $row['do_tuoi']; ?></td>
            <td><?php echo $row['mo_ta']; ?></td>
            <td><?php echo $row['trailer'] ?></td>
            <td>
                <img src="<?php echo $row['poster_url'] ?>" alt="Poster" width="80">
            </td>
            <td>
                <a class="cap-nhat" href="index.php?page_layout=capnhatphim&id=<?php echo $row['id']?>">cập nhật</a>
                <a class="xoa" href="xoaphim.php&id=<?php echo $row['id']?>">xóa</a>
            </td>
        </tr>
        <?php
            }
        ?>
        
    </table>
</body>
</html>