<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $id=$_GET['id'];
        $sql="select * from dao_dien where id='$id'";
        $result=mysqli_query($conn,$sql);
        $daodien=mysqli_fetch_assoc($result);
    ?>
    <h1>Cập nhật đạo diễn</h1>
    <form class="khoi" action="index.php?page_layout=capnhatdaodien&id=<?php echo $id?>" method="POST">
        <div class="i-text">
            <input type="text" name="hoten" value="<?php echo $daodien['ho_ten']?>" placeholder="Họ tên">
        </div>
        <div class="i-text">
            <input type="date" name="ngaysinh" value="<?php echo date('Y-m-d', strtotime($daodien['ngay_sinh']))?>">
        </div>
        <button>Sửa</button>
    </form>

    <?php
        if(isset($_POST['hoten']) && isset($_POST['ngaysinh']))
        {
            $hoten = $_POST['hoten'];
            $ngaysinh = $_POST['ngaysinh'];
            if(!empty($hoten) && !empty($ngaysinh)){
                //người dùng nhập đủ thông tin
                $sql="UPDATE `dao_dien` SET `ho_ten`='$hoten', `ngay_sinh`='$ngaysinh' WHERE id='$id'";

                $result=mysqli_query($conn,$sql);

                if($result){
                    header("location:index.php?page_layout=daodien");
                }
                else{
                    echo "cập nhật đạo diễn thất bại nhé";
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