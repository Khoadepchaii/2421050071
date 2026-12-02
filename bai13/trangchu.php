    <link rel="stylesheet" href="style.css">
    <?php
    $sql = "SELECT * FROM `phim` ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);
    $ds_phim = mysqli_fetch_all($result, MYSQLI_ASSOC); 
    ?>
    <body>
        <main>
            <img id="banner-anh" onclick="video('https://www.youtube.com/embed/dQw4w9WgXcQ?si=un5qvaAm2g0otrcq')" style="display: block;" class="banner-img" src="img/banner.jpg">
            <iframe id="banner-video" class="banner-img" style="display: none;"
                src="https://www.youtube.com/embed/dQw4w9WgXcQ" frameborder="0" title="YouTube video player"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                allowfullscreen referrerpolicy="strict-origin-when-cross-origin">
            </iframe>

            <div class="danh-sach-the-loai">
                <div class="the-loai">
                    <p> có thể bạn chưa xem </p>
                    <div class="danh-sach-phim">
                        <div class="phim">
                            <?php foreach ($ds_phim as $row) { ?>
                                <img src="<?php echo $row['poster_url']; ?>" class="phim-poster" onclick="video('<?php echo $row['trailer']; ?>')">
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <div class="the-loai">
                    <p> Hoạt hình </p>
                    <div class="danh-sach-phim">
                        <div class="phim">
                            <?php foreach ($ds_phim as $row) { ?>
                                <img src="<?php echo $row['poster_url']; ?>" class="phim-poster" onclick="video('<?php echo $row['trailer']; ?>')">
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <div class="the-loai">
                    <p> phim hài hước </p>
                    <div class="danh-sach-phim">
                        <div class="phim">
                            <?php foreach ($ds_phim as $row) { ?>
                                <img src="<?php echo $row['poster_url']; ?>" class="phim-poster" onclick="video('<?php echo $row['trailer']; ?>')">
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <div class="the-loai">
                    <p> Mọi người đang xem </p>
                    <div class="danh-sach-phim">
                        <div class="phim">
                            <?php foreach ($ds_phim as $row) { ?>
                                <img src="<?php echo $row['poster_url']; ?>" class="phim-poster" onclick="video('<?php echo $row['trailer']; ?>')">
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <div class="the-loai">
                    <p> nhân vật </p>
                    <div class="danh-sach-phim">
                        <div class="anh-nhan-vat">
                            <img src="img/avt1.jpg" class="nv">
                            <img src="img/avt2.jpg" class="nv">
                            <img src="img/avt3.png" class="nv">
                            <img src="img/avt4.jpg" class="nv">
                            <img src="img/avt5.jpg" class="nv">
                            <img src="img/avt6.jpg" class="nv">
                            <img src="img/avt7.jpg" class="nv">
                        </div>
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

        <script>
            function video(linkTrailer) {
                if (linkTrailer == "") {
                    return;
                }
                document.getElementById("banner-anh").style.display = "none";

                var khungVideo = document.getElementById("banner-video");
                khungVideo.style.display = "block";

                if (linkTrailer.indexOf("?") != -1) {
                    khungVideo.src = linkTrailer + "&autoplay=1";
                } else {
                    khungVideo.src = linkTrailer + "?autoplay=1";
                }
            }
        </script>
    </body>
