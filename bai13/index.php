<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>

</style>
<body>
    <h1>
        Trang chu
    </h1>
    <?php
        session_start();
        if(!isset($_SESSION['dangnhap'])&&$_SESSION['dangnhap']=="thanhcong"){
            header("Location: dangnhap.php");
        }
        include 'connect.php';
    ?>
    <header>
    <nav>
        <ul class="menu">
            <li><a href="index.php?page_layout=trangchu">Trang chủ</li>
            <li><a href="index.php?page_layout=taikhoan">Tài khoản</li>
            <li><a href="index.php?page_layout=danhmuc">Danh mục</li>
            <li><a href="index.php?page_layout=phim">Phim</li>
        </ul>
    </nav>
    </header>
    <?php
        if(isset($_GET['page_layout'])){
            $page=$_GET['page_layout'];
            switch($page){
                case 'trangchu':
                    include 'trangchu.php';
                    break;
                case 'taikhoan':
                    include 'taikhoan.php';
                    break;
                case 'danhmuc':
                    include 'danhmuc.php';
                    break;
                case 'phim':
                    include 'phim.php';
                    break;
            }
        }
    ?>
</body>
</html>