<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>

<body>
    <Nav class="danh-muc">
        <ul class="danh-sach-muc">
            <li class="muc logo"><a class="lien-ket-muc" href="#"><img src="img/logo.png"></a></li>
            <li class="muc dang-chon"><a class="lien-ket-muc" href="#">Trang chủ</a></li>
            <li class="muc"><a class="lien-ket-muc" href="#">Nhân vật</a></li>
            <li class="muc"><a class="lien-ket-muc" href="#">Series</a></li>
            <li class="muc"><a class="lien-ket-muc" href="#">Phim</a></li>
            <li class="muc"><a class="lien-ket-muc" href="#">Mới & phổ biến</a></li>
            <li class="muc"><a class="lien-ket-muc" href="#">Netflix của tôi</a></li>
            <li class="muc"><a class="lien-ket-muc" href="#">Duyệt tìm theo ngôn ngữ</a></li>
            <li class="muc avata-anh"><img class="avata" src="img/avata.png" alt=""></li>
        </ul>
    </Nav>
    <div class="chuc-nang">
        <div class="tim-kiem"></div>
    </div>

    <main>
        <img id="banner-anh" onclick="video(0)" style="display: block;" class="banner-img" src="img/banner.jpg">
        <iframe id="banner-video" class="banner-img" style="display: none;"
            src="https://www.youtube.com/embed/dQw4w9WgXcQ" frameborder="0" title="YouTube video player"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
            allowfullscreen referrerpolicy="strict-origin-when-cross-origin">
        </iframe>
        
        <!-- thể loại -->
        <?php
        include "connect.php";
        $sqlTheLoai= "select * from the_loai";
        $danhSachTheLoai=mysqli_query($conn,$sqlTheLoai);
        while($theLoai=mysqli_fetch_array ($danhSachTheLoai)){
            $idTheLoai=$theLoai['id'];
            $sqlPhim="SELECT p.*, dd.ho_ten AS ten_dao_dien,
                        GROUP_CONCAT(tl.ten_The_Loai SEPARATOR ', ')AS  danh_sach_the_loai
                FROM phim p
                JOIN dao_dien dd ON p.dao_dien_id = dd.id
                LEFT JOIN phim_the_loai ptl ON p.id=ptl.phim_id
                LEFT JOIN the_loai tl ON ptl.the_loai_id=tl.id
                GROUP BY p.id where p.id='$idTheLoai' d";
                $danhSachPhim=mysqli_query($conn,$sqlPhim);
                while($phim=mysqli_fetch_array($danhSachPhim)){
        ?>

        </div>
        <div class="danh-sach-the-loai">
            <div class="the-loai">
                <p> có thể bạn chưa xem </p>
                <div class="danh-sach-phim">
                    <div class="phim">
                        <!-- <img onclick="chonPhim(1) src="img/a1.png" alt=""> -->
                        <?php
                         if(!empty ($phim['poster_url'])){
                            $url="../bai13/".$phim['poster_url'];
                        }       
                        else{
                            $url="./img/error.png";
                        }
                        ?>
                    </div>  
                    <?php } ?>
                </div>
                    </div>  
                    <?php } ?>
                </div>
            </div>
        </div>

        <div class="footer">
            <div bo-cuc>
                <ul class="tt">
                    <li class="font-chu">mô hình âm thanh</li>
                    <li class="font-chu">việc làm</li>
                    <li class="font-chu">Tùy chọn cookie</li>
                    <li class="font-chu">1997-2026 Netflix,inc</li>
                </ul>
            </div>
            <div bo-cuc>
                <ul class="tt">
                    <li class="font-chu">thẻ quà tặng</li>
                    <li class="font-chu">Điều khoản sử dụng</li>
                    <li class="font-chu">Thông tin doanh nghiệp</li>
                </ul>
            </div>
            <div bo-cuc>
                <ul class="tt">
                    <li class="font-chu">Trung tâm đa phương tiện</li>
                    <li class="font-chu">Quyền riêng tư</li>
                    <li class="font-chu">Liên hệ với chúng tôi</li>
                </ul>
            </div>
            <div bo-cuc>
                <ul class="tt">
                    <li class="font-chu">Quan hệ với nhà đầu tư</li>
                    <li class="font-chu">Thông tin pháp lý</li>
                </ul>
            </div>
        </div>
        <div class="tre-em">
            <img src="img/treem.png" alt="Trẻ em">
        </div>
    </main>
</body>

</html>