<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    nav{
        background-color: black;
        padding: 10px;
    }
    ul{
        display:flex;
        gap:30px;
    }
    li{
        list-style: none;
  

    }
    a{
      text-decoration: none;
        color: white;
        font-size: 20px;


    }
</style>
<body>
    <h1>
        Trang chủ
    </h1>
    <?php
        session_start();
        if(!isset($_SESSION['dangnhap'])&& isset($POST['thanhcong'])){
            header("Location: dangnhap.php");
        }
        include 'connect.php';
    ?>
    <header>
    <nav>
        <ul class="menu">
            <li><a href="index.php?page_layout=trangchu">Trang chủ </a></li>
            <li><a href="index.php?page_layout=taikhoan">Tài khoản</a></li>
            <li><a href="index.php?page_layout=danhmuc">Danh mục</a></li>
            <li><a href="index.php?page_layout=phim">Phim</a></li>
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
                case 'themtaikhoan':
                    include 'themtaikhoan.php';
                    break;
                case 'capnhattaikhoan':
                    include 'capnhattaikhoan.php';
                    break;
                case 'xoataikhoan':
                    include 'xoataikhoan.php';
                    break;
            }
        }
    ?>
</body>
</html>