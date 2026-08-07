<?php
ob_start();
include("include/data.php");
?>

<section class="page-header">
    <div class="page-header-bg" style="background-image: url(assets/images/backgrounds/breadcrumb.png)">
    </div>
    <div class="container">
        <div class="page-header__inner">
            <h2>Gallery</h2>
            <ul class="thm-breadcrumb list-unstyled">
                <li><a href="index.php">Home</a></li>
                <li><span>/</span></li>
                <li>Gallery</li>
            </ul>
        </div>
    </div>
</section>


<!--Gallery Page Start-->
<section class="gallery-page">
    <div class="container">
        <div class="section-title section-title--home-five text-center">
            <span class="section-title__tagline">
                <span class="section-title__tagline__icon">
                    <i class="bi bi-images"></i>
                </span>
                Our Gallery
            </span>

            <h2 class="section-title__title">
                Explore Our Healthcare
                Gallery
            </h2>
        </div>

        <div class="row masonary-layout">
            <?php foreach ($gallery_three as $image): ?>
                <div class="col-xl-6 col-lg-6 col-md-6">
                    <div class="gallery-page__single">
                        <div class="gallery-page__img">
                            <img src="<?= $image; ?>" alt="Aradhya Health Centre Gallery">
                            <div class="gallery-page__icon">
                                <a class="img-popup" href="<?= $image; ?>">
                                    <span class="icon-plus"></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="row masonary-layout">
            <?php foreach ($gallery_two as $image): ?>
                <div class="col-xl-4 col-lg-4 col-md-6">
                    <div class="gallery-page__single">
                        <div class="gallery-page__img">
                            <img src="<?= $image; ?>" alt="Aradhya Health Centre Gallery">
                            <div class="gallery-page__icon">
                                <a class="img-popup" href="<?= $image; ?>">
                                    <span class="icon-plus"></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="row masonary-layout">
            <?php foreach ($gallery_one as $image): ?>
                <div class="col-xl-3 col-lg-3 col-md-6">
                    <div class="gallery-page__single">
                        <div class="gallery-page__img">
                            <img src="<?= $image; ?>" alt="Aradhya Health Centre Gallery">
                            <div class="gallery-page__icon">
                                <a class="img-popup" href="<?= $image; ?>">
                                    <span class="icon-plus"></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<!--Gallery Page End-->




<?php
$content = ob_get_clean();
require 'layout.php';
?>