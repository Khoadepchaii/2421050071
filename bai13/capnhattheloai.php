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
        $sql="select * from the_loai where id='$id'";
        $result=mysqli_query($conn,$sql);
        $theloai=mysqli_fetch_assoc($result);
    
    ?>
    <h1>Cập nhật thể loại</h1>
    <form class="khoi" action="index.php?page_layout=capnhattheloai&id=<?php echo $id?>" method="POST">
        <div class="i-text">
            <input type="text" name="theloai" value="<?php  echo $theloai['ten_The_Loai']?>" placeholder="Thể loại">
        </div>
        <button>Thêm</button>
    </form>

    <?php
        if(isset($_POST['theloai']))
        {
            $theloai = $_POST['theloai'];
            if(!empty($theloai) 
                ){
                    $sql="UPDATE `the_loai` SET 
                    `ten_The_Loai`='$theloai',
                    WHERE id='$id'";
                //người dùng nhập đủ thông tin

                $sql="UPDATE `the_loai` SET `ten_The_Loai`='$theloai' WHERE id='$id'";

                $result=mysqli_query($conn,$sql);

                if($result){
                    header("location:index.php?page_layout=theloai");
                }
                else{
                    echo "thêm thể loại thất bại nhé";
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