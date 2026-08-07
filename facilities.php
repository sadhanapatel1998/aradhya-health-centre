<?php
ob_start();
include("include/data.php");
?>

<!--Page Header Start-->
<section class="page-header">
    <div class="page-header-bg" style="background-image: url(assets/images/backgrounds/breadcrumb.png)">
    </div>
    <div class="container">
        <div class="page-header__inner">
            <h2>Our Facilities</h2>
            <ul class="thm-breadcrumb list-unstyled">
                <li><a href="index.php">Home</a></li>
                <li><span>/</span></li>
                <li>Our Facilities</li>
            </ul>
        </div>
    </div>
</section>
<!--Page Header End-->

<!--Facilities Start-->
<section class="services-five">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="section-title section-title--home-five text-left">
                    <span class="section-title__tagline">
                        <span class="section-title__tagline__icon">
                            <i class="bi bi-hospital"></i>
                        </span>
                        Our Facilities
                    </span>
                    <h2 class="section-title__title">
                        Modern Healthcare Facilities <br>
                        Under One Roof
                    </h2>
                </div>
            </div>
            <div class="col-lg-6">
                <p class="services-five__text border-0">
                    Aradhya Health Centre is equipped with advanced diagnostic technology and
                    essential medical facilities to provide accurate diagnosis, quality treatment,
                    and complete patient care in a comfortable environment.
                </p>
            </div>
        </div>
        <div class="row gutter-y-30">
            <div class="feature-two py-0">
                <div class="container">
                    <div class="row">
                        <?php foreach ($facilities as $facility): ?>
                            <div class="col-xl-4 col-lg-4 wow fadeInUp" data-wow-delay="100ms">
                                <div class="feature-two__single">
                                    <div class="feature-two__img-box">
                                        <div class="feature-two__img">
                                            <img src="<?= $facility['image']; ?>" alt="<?= $facility['title']; ?>">
                                        </div>
                                        <div class="feature-two__title-box">
                                            <h3>
                                                <a href="<?= $facility['slug']; ?>">
                                                    <?= $facility['title']; ?>
                                                </a>
                                            </h3>
                                        </div>
                                        <div class="feature-two__hover-title-box">
                                            <h3>
                                                <a href="<?= $facility['slug']; ?>">
                                                    <?= $facility['title']; ?>
                                                </a>
                                            </h3>
                                            <p class="feature-two__hover-text">
                                                <?= $facility['description']; ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--Facilities End-->




<?php
$content = ob_get_clean();
require 'layout.php';
?>