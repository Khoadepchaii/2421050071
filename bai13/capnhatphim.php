<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    $id = $_GET['id'];
    $sql = "select * from phim where id='$id'";
    $result = mysqli_query($conn, $sql);
    $phim = mysqli_fetch_assoc($result);

    $sql_ptl = "SELECT * FROM phim_the_loai WHERE phim_id='$id'";
    $result_ptl = mysqli_query($conn, $sql_ptl);
    $phim_the_loai = mysqli_fetch_assoc($result_ptl);
    ?>
    <h1>Cập nhật phim</h1>
    <form class="khoi" action="index.php?page_layout=capnhatphim&id=<?php echo $id ?>" method="POST" enctype="multipart/form-data">
        <div class="i-text">
            <input type="text" name="tenphim" value="<?php echo $phim['ten_phim']; ?>" placeholder="Tên phim" required>
        </div>
        <div class="i-text">
            <input type="text" name="quocgia" value="<?php echo $phim['quoc_Gia']; ?>" placeholder="Quốc gia" required>
        </div>
        <div class="i-text">
            <select name="theloai" required>
                <option value="">-- Chọn thể loại --</option>
                <?php
                $sql_tl = "SELECT * FROM the_loai";
                $result_tl = mysqli_query($conn, $sql_tl);
                while ($row = mysqli_fetch_array($result_tl)) {
                    $selected = (isset($phim_the_loai['the_loai_id']) && $row['id'] == $phim_the_loai['the_loai_id']) ? "selected" : "";
                ?>
                    <option value="<?php echo $row['id']; ?>" <?php echo $selected; ?>>
                        <?php echo $row['ten_The_Loai']; ?>
                    </option>
                <?php
                }
                ?>
            </select>
        </div>
        <div class="i-text">
            <select name="daodien" required>
                <option value="">-- Chọn đạo diễn --</option>
                <?php
                $sql_dd = "SELECT * FROM dao_dien";
                $result_dd = mysqli_query($conn, $sql_dd);
                while ($row = mysqli_fetch_array($result_dd)) {
                    $selected = ($row['id'] == $phim['dao_dien_id']) ? "selected" : "";
                ?>
                    <option value="<?php echo $row['id']; ?>" <?php echo $selected; ?>>
                        <?php echo $row['ho_ten']; ?>
                    </option>
                <?php
                }
                ?>
            </select>
        </div>
        <div class="i-text">
            <input type="date" name="nam" value="<?php echo date('Y-m-d', strtotime($phim['nam'])); ?>" required>
        </div>
        <div class="i-text">
            <input type="number" name="dotuoi" value="<?php echo $phim['do_tuoi']; ?>" placeholder="Độ tuổi" required>
        </div>
        <div class="i-text">
            <input type="text" name="mota" value="<?php echo $phim['mo_ta']; ?>" placeholder="Mô tả" required>
        </div>
        <div class="i-text">
            <input type="text" name="trailer" value="<?php echo $phim['trailer']; ?>" placeholder="Trailer" required>
        </div>
        <div class="i-text">
            <?php if (!empty($phim['poster_url'])) { ?>
                <img src="<?php echo $phim['poster_url']; ?>" alt="Poster" width="100" style="display: block; margin-bottom: 8px;">
            <?php } ?>
            <input type="file" name="fileToUpload">
        </div>
        <button>sửa</button>
    </form>

    <?php
    if (
        isset($_POST['tenphim']) &&
        isset($_POST['quocgia']) &&
        isset($_POST['theloai']) &&
        isset($_POST['daodien']) &&
        isset($_POST['nam']) &&
        isset($_POST['dotuoi']) &&
        isset($_POST['mota']) &&
        isset($_POST['trailer'])
    ) {
        $tenphim = $_POST['tenphim'];
        $quocgia = $_POST['quocgia'];
        $theloai = $_POST['theloai'];
        $daodien = $_POST['daodien'];
        $nam = $_POST['nam'];
        $dotuoi = $_POST['dotuoi'];
        $mota = $_POST['mota'];
        $trailer = $_POST['trailer'];
        if (
            !empty($tenphim) &&
            !empty($quocgia) &&
            !empty($theloai) &&
            !empty($daodien) &&
            !empty($nam) &&
            !empty($mota) &&
            !empty($trailer)
        ) {
            // Giữ nguyên ảnh poster cũ nếu người dùng không chọn ảnh mới
            $poster_url = $phim['poster_url'];
            $uploadOk = 1;

            // Nếu người dùng có chọn ảnh mới thì xử lý upload
            if (!empty($_FILES["fileToUpload"]["name"])) {
                $target_dir = "upload/";
                if (!is_dir($target_dir)) {
                    mkdir($target_dir, 0777, true);
                }
                $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
                $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
                $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
                if ($check === false) {
                    echo "<p style='color: red; text-align: center;'>File không phải là ảnh.</p>";
                    $uploadOk = 0;
                }

                if ($_FILES["fileToUpload"]["size"] > 1000000) {
                    echo "<p style='color: red; text-align: center;'>File quá lớn.</p>";
                    $uploadOk = 0;
                }

                if (
                    $imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
                    && $imageFileType != "gif"
                ) {
                    echo "<p style='color: red; text-align: center;'>Chỉ những file JPG, JPEG, PNG & GIF mới được chấp nhận.</p>";
                    $uploadOk = 0;
                }

                if ($uploadOk == 1) {
                    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
                        $poster_url = $target_file;
                    } else {
                        $uploadOk = 0;
                        echo "<p style='color: red; text-align: center;'>Tải ảnh thất bại.</p>";
                    }
                }
            }

            if ($uploadOk == 1) {
                $sql = "UPDATE `phim` SET 
                        `ten_phim`='$tenphim',
                        `quoc_Gia`='$quocgia',
                        `dao_dien_id`='$daodien',
                        `nam`='$nam',
                        `do_tuoi`='$dotuoi',
                        `mo_ta`='$mota',
                        `trailer`='$trailer',
                        `poster_url`='$poster_url' WHERE id='$id'";

                $result = mysqli_query($conn, $sql);

                if ($result) {
                    mysqli_query($conn, "DELETE FROM phim_the_loai WHERE phim_id='$id'");
                    mysqli_query($conn, "INSERT INTO phim_the_loai (phim_id,the_loai_id) values('$id','$theloai')");

                    header("location:index.php?page_layout=phim");
                } else {
                    echo "cập nhật phim thất bại nhé";
                }
            } 
        } else {
            //người dùng nhập thiếu thông tin
            echo "<p style='color: red'>Vui lòng nhập đầy đủ thông tin</p>";
        }
    }
    ?>
</body>

</html>