<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title> 
</head>
<body>
    <h1>Thêm thể loại </h1>
    <form class="khoi" action="index.php?page_layout=themtheloai" method="POST">
        <div class="i-text">
            <input type="text" name="tenTheLoai" id="" placeholder="Tên thể loại">
        </div>
        <button>Thêm</button>
    </form>

    <?php
        if(isset($_POST['tenTheLoai'])
        )
        {
            $tenTheLoai = $_POST['tenTheLoai'];
            if(!empty($tenTheLoai)
                ){
                //người dùng nhập đủ thông tin

                $sql="INSERT INTO `the_loai`(`ten_The_Loai`) VALUES ('$tenTheLoai')";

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