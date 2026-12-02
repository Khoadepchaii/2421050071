<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Thêm phim</h1>
    <form class="khoi" action="index.php?page_layout=themphim" method="POST">
        <div class="i-text">
            <input type="text" name="tenphim" id="" placeholder="Tên Phim">
        </div>
        <div class="i-text">
            <input type="text" name="quocgia" id="" placeholder="Quốc gia">
        </div>
        <div class="i-text">
            <input type="date" name="nam" id="" placeholder="Năm">
        </div>
        <div class="i-text">
            <input type="number" name="dotuoi" id="" placeholder="Độ tuổi">
        </div>
        <div class="i-text">
            <input type="text" name="mota" id="" placeholder="Mô tả">
        </div>
        <div class="i-text">
            <input type="text" name="trailer" id="" placeholder="trailer">
        </div>
        <div class="i-text">
            <select name="theloai">
                <option value="">-- Chọn thể loại --</option>
                <?php
                    $sql_dd = "SELECT * FROM the_loai";
                    $result_dd = mysqli_query($conn, $sql_dd);
                    while($row = mysqli_fetch_array($result_dd)) {
                ?>
                    <option value="<?php echo $row['id']; ?>"><?php echo $row['ten_The_Loai']; ?></option>
                <?php 
                    } 
                ?>
            </select>
        </div>
        <div class="i-text">
            <select name="daodien">
                <option value="">-- Chọn đạo diễn --</option>
                <?php
                    $sql_dd = "SELECT * FROM dao_dien";
                    $result_dd = mysqli_query($conn, $sql_dd);
                    while($row = mysqli_fetch_array($result_dd)) {
                ?>
                    <option value="<?php echo $row['id']; ?>"><?php echo $row['ho_ten']; ?></option>
                <?php 
                    } 
                ?>
            </select>
        </div>
        <div class="i-text">
            <?php if (!empty($phim['poster_url'])) { ?>
                <img src="<?php echo $phim['poster_url']; ?>" alt="Poster" width="100" style="display: block; margin-bottom: 8px;">
            <?php } ?>
            <input type="file" name="fileToUpload">
        </div>
       
        <button>Thêm Phim</button>
    </form>
    
    <?php
        if(isset($_POST['tenphim']) && 
           isset($_POST['quocgia']) && 
           isset($_POST['daodien']) && 
           isset($_POST['nam']) &&
           isset($_POST['dotuoi']) &&
           isset($_POST['mota'])&&
           isset($_POST['trailer'])&&
           isset($_POST['theloai'])
           )
        {
            $tenPhim = $_POST['tenphim'];
            $quocGia = $_POST['quocgia'];
            $daoDien = $_POST['daodien'];
            $nam = $_POST['nam'];
            $doTuoi = $_POST['dotuoi'];
            $moTa = $_POST['mota'];
            $theloai = $_POST['theloai'];
            $trailer = $_POST['trailer'];
            if(!empty($tenPhim) && 
                !empty($quocGia) && 
                !empty($daoDien) && 
                !empty($nam) &&
                !empty($doTuoi) &&
                !empty($moTa)&&
                !empty($trailer)&&
                !empty($theloai)
                ){
                //người dùng nhập đủ thông tin

                $sql="INSERT INTO `phim`( `ten_phim`, `quoc_Gia`, `dao_dien_id`, `nam`, `do_tuoi`, `mo_ta`)
                VALUES ('$tenPhim','$quocGia','$daoDien','$nam','$doTuoi','$moTa')";

                $result=mysqli_query($conn,$sql);
                if ($result) {
                // BƯỚC 2: Lấy ID của bộ phim vừa mới được thêm vào
                $phim_id = mysqli_insert_id($conn);

                $sql_ptl = "INSERT INTO `phim_the_loai` (`phim_id`, `the_loai_id`) 
                            VALUES ('$phim_id', '$theloai')";
                $result_ptl = mysqli_query($conn, $sql_ptl);
                }
                if($result){
                    header("location:index.php?page_layout=phim");
                }
                else{
                    echo "thêm phim thất bại nhé";
                }
            }
            else{
                //người dùng nhập thiếu thông tin
                echo "<p style='color: red'>Vui lòng nhập đầy đủ thông tin</p>";
            }
            
        }
        
    ?>
</body>
</html>