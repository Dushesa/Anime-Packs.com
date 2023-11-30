<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Карусель изображений</title>
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <style>
    iframe{
        width: 1040px;
        height: 585px;
    }
    .fullscreen iframe{
        width: 1920px;
        height: calc(1080px - 90px);
    }
    .swiper-container {
        width: 100%;
        height: 100%;
    }
    .fullscreen .swiper-container {
        width: 100%;
        height: 100%;
    }
    .swiper-button-next, .swiper-button-prev {
        display: ;
    }
    #carouselWindow {
        user-select: none;
        width: 100%;
        height: 100%;
        overflow: hidden;
        position: relative;
        margin: 0 auto;
        background-color: #dddddd;
    }
    .swiper-slide img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        cursor: grab;
    }
    .thumbs-container {
        width: 960px;
        height: 74px;
        margin: 10px auto;
    }
    .fullscreen .thumbs-container {
        position: absolute;
        bottom: 0px;
        height: 74px;
        z-index: 1;
        padding-top: 10px;
        background-color: rgba(211, 211, 211, 0.25); 
    }
    .thumbs-container .swiper-wrapper {
        justify-content: center;
    }
    .thumbs-container .swiper-slide {
        width: 96px;
        height: 54px;
    }
    .thumbs-container .swiper-slide img {
        width: 100%;
        height: 100%;
        cursor: pointer;
    }
    .thumbs-container .swiper-slide-thumb-active {
        border: 2px solid #007BFF;
    }
    #fullscreenButton {
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 10;
        cursor: pointer;
        height: 30px;
        width: 30px;
    }
    #fullscreenButton::before{
        content:"";
        display: block;
        background-size: cover;
        height: 30px;
        width: 30px;
        background-image: url('/images/fullscreenOn.png');
        z-index: 10;
    }
    .fullscreen #fullscreenButton::before{
        content:"";
        display: block;
        background-size: cover;
        height: 30px;
        width: 30px;
        background-image: url('/images/fullscreenOff.png');
        z-index: 10;
    }
    </style>
</head>
<body>
    <div id="carouselWindow">
        <div class="swiper-container gallery-top">
            <div class="swiper-wrapper">
                <?php
                $imgCount = 0;

                if (!empty($res['images'])) {
                    $image_links = explode(' ', $res['images']);
                    foreach ($image_links as $image_link) {
                        if (!empty($image_link)) { ?>
                            <div class="swiper-slide">
                            <img src="/content/images/<?php echo $image_link; ?>" alt="Image">
                            </div>
                        <?php }
                    }
                }
                ?>
            </div>
            <!-- Добавляем навигацию -->
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
        <div class="swiper-container thumbs-container gallery-thumbs">
            <div class="swiper-wrapper">
                <?php
                    if (!empty($res['images'])) {
                        $image_links = explode(' ', $res['images']);
                        foreach ($image_links as $image_link) {
                            if (!empty($image_link)) { ?>
                                <div class="swiper-slide">
                                <img src="/content/images/<?php echo $image_link; ?>" alt="Image">
                                </div>
                            <?php }
                        }
                    }
                
                ?>
            </div>
        </div>
        <!-- Добавляем кнопку для перехода в полноэкранный режим -->
        <div id="fullscreenButton"></div>
    </div>

    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <script>
    var galleryThumbs = new Swiper('.gallery-thumbs', {
    spaceBetween: 10,
    slidesPerView: 'auto',
    watchOverflow: true,
    freeMode: true,
    watchSlidesVisibility: true,
    watchSlidesProgress: true,
    slideToClickedSlide: true
    });

    var galleryTop = new Swiper('.gallery-top', {
    spaceBetween: 10,
    navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
    },
    thumbs: {
        swiper: galleryThumbs
    },
    loop: true
    });
    var carouselWindow = document.getElementById('carouselWindow');
    var fullscreenButton = document.getElementById('fullscreenButton');

    // Добавляем обработчик события для кнопки
    fullscreenButton.addEventListener('click', function() {
        if (!document.fullscreenElement) {
            carouselWindow.requestFullscreen();
            carouselWindow.classList.add('fullscreen');
            fullscreenButton.classList.add('fullscreen');
            video.classList.add('fullscreen');
        } else {
            if (document.exitFullscreen) {
                document.exitFullscreen();
                carouselWindow.classList.remove('fullscreen');
                fullscreenButton.classList.remove('fullscreen'); 
                video.classList.remove('fullscreen');
            } else if (document.mozCancelFullScreen) { // Firefox
                document.mozCancelFullScreen();
                carouselWindow.classList.remove('fullscreen');
                fullscreenButton.classList.remove('fullscreen'); 
            } else if (document.webkitExitFullscreen) { // Chrome, Safari and Opera
                document.webkitExitFullscreen();
                carouselWindow.classList.remove('fullscreen');
                fullscreenButton.classList.remove('fullscreen'); 
            } else if (document.msExitFullscreen) { // IE/Edge
                document.msExitFullscreen();
                carouselWindow.classList.remove('fullscreen');
                fullscreenButton.classList.remove('fullscreen'); 
            }
        }
    });
    // Добавляем обработчик события для отслеживания изменений состояния полноэкранного режима
    document.addEventListener('fullscreenchange', function() {
        if (!document.fullscreenElement) {
            carouselWindow.classList.remove('fullscreen');
            fullscreenButton.classList.remove('fullscreen');
            thumbs-container.classList.remove('fullscreen');
            video.classList.remove('fullscreen');
        }
    });
    </script>
</body>
</html>