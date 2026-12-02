<?php ob_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    .khoi{
        border: 1px solid black;
        border-radius: 10px;
        width: 250px;
        margin: 20vh auto;
        background-color: antiquewhite;
        }
    .i-text input,
    .i-text select{
        padding: 5px 0;
        margin: 10px 0;
        width: 100%;
        }
    button{
        padding: 5px 0;
        width: 100%;
        }
    form{
        padding: 10px;
        }
    h1{
        margin: 15px 15px 15px 0px;
        }
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 20px;
    }
    nav {
        background-color: #141414;
        padding: 15px 20px;
        border-radius: 6px;
    }
    nav ul {
        display: flex;
        gap: 30px;
        margin: 0;
        padding: 0;
    }
    nav li {
        list-style: none;
    }
    nav a {
        text-decoration: none;
        color: white;
        font-size: 18px;
        font-weight: bold;
    }
    nav a:hover {
        color: #e50914;
    }
   .btn-them {
            background-color: #28a745;
            color: white;
            padding: 10px 16px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
    .btn-them:hover {
            background-color: #218838;
        }
    table {
        width: 100%;
        border-collapse: collapse;
        border: 1px solid #333;
        margin-top: 10px;
        font-size: 15px;
    }
    table th, table td {
        border: 1px solid #333;
        padding: 10px 12px;
        text-align: left;
    }
    table th {
        background-color: #222;
        color: white;
    }
    table tr:nth-child(even) {
        background-color: #f9f9f9;
    }
    table tr:hover {
        background-color: #f1f1f1;
    }

    /* Cột chức năng & Nút Cập nhật / Xóa */
    .chuc-nang {
        white-space: nowrap;
    }
    .cap-nhat, .xoa {
        display: inline-block;
        padding: 5px 10px;
        text-decoration: none;
        color: white;
        border-radius: 4px;
        font-size: 13px;
    }
    .cap-nhat {
        background-color: #007bff;
        margin-right: 4px;
    }
    .cap-nhat:hover {
        background-color: #0056b3;
    }
    .xoa {
        background-color: #dc3545;
    }
    .xoa:hover {
        background-color: #c82333;
    }
</style>
<body>
    <?php
        session_start();
        if(!isset($_SESSION['dangnhap'])&& isset($_POST['thanhcong'])){
            header("Location: dangnhap.php");
        }
        include 'connect.php';
    ?>
    <header>
    <nav>
        <ul class="menu">
            <li><a href="index.php?page_layout=trangchu">Trang chủ </a></li>
            <li><a href="index.php?page_layout=taikhoan">Tài khoản</a></li>
            <li><a href="index.php?page_layout=theloai">Thể loại</a></li>
            <li><a href="index.php?page_layout=phim">Phim</a></li>
            <li><a href="index.php?page_layout=daodien">Đạo diễn</a></li>
            <li><a href="index.php?page_layout=dangxuat">Đăng xuất</a></li>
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
                case 'theloai':
                    include 'theloai.php';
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
                case 'themtheloai':
                    include 'themtheloai.php';
                    break;
                case 'capnhattheloai':
                    include 'capnhattheloai.php';
                    break;
                case 'xoatheloai':
                    include 'xoatheloai.php';
                    break;
                case 'themphim':
                    include 'themphim.php';
                    break;
                case 'capnhatphim':
                    include 'capnhatphim.php';
                    break;
                case 'xoaphim':
                    include 'xoaphim.php';
                    break;
                case 'daodien':
                    include 'daodien.php';
                    break;
                case 'themdaodien':
                    include 'themdaodien.php';
                    break;
                case 'capnhatdaodien':
                    include 'capnhatdaodien.php';
                    break;
                case 'xoadaodien':
                    include 'xoadaodien.php';
                    break;
                case 'dangxuat':
                    session_destroy();
                    header("location: dangnhap.php");
                    break;
            }
                
        }
    ?>
</body>
</html>