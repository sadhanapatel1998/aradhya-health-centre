<?php
ob_start();
include("include/data.php");
?>

<section class="page-header">
    <div class="page-header-bg" style="background-image: url(assets/images/backgrounds/breadcrumb.png)">
    </div>
    <div class="container">
        <div class="page-header__inner">
            <h2>All Services</h2>
            <ul class="thm-breadcrumb list-unstyled">
                <li><a href="index.php">Home</a></li>
                <li><span>/</span></li>
                <li>All Services</li>
            </ul>
        </div>
    </div>
</section>

<!--Services Start-->
<section class="services-three">
    <div class="container">
        <div class="services-three__top">
            <div class="row">
                <div class="col-lg-6">
                    <div class="section-title section-title--home-five text-left">
                        <span class="section-title__tagline">
                            <span class="section-title__tagline__icon">
                                <i class="bi bi-hospital"></i>
                            </span>
                            Our Services
                        </span>

                        <h2 class="section-title__title">
                            Comprehensive Healthcare <br>
                            Services for Every Family
                        </h2>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="services-three__right">
                        <p class="services-three__text">
                            We provide quality healthcare through experienced specialists,
                            modern diagnostics, women's healthcare, and personalized medical
                            treatment under one roof.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <div class="services-three__bottom">
            <div class="row">
                <?php foreach ($services as $service): ?>
                    <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="200ms">
                        <div class="services-three__single">
                            <div class="services-three__img-box">
                                <div class="services-three__img">
                                    <img src="<?= $service['image']; ?>" alt="<?= $service['title']; ?>">
                                </div>
                                <div class="services-three__icon">
                                    <i class="<?= $service['icon']; ?>"></i>
                                </div>
                            </div>

                            <div class="services-three__content">
                                <div class="services-three__content-inner">
                                    <div class="services-three__content-top">
                                        <h3 class="services-three__title">
                                            <a href="<?= $service['slug']; ?>">
                                                <?= $service['title']; ?>
                                            </a>
                                        </h3>

                                        <p class="services-three__text">
                                            <?= $service['description']; ?>
                                        </p>

                                    </div>
                                    <div class="services-three__btn-box">
                                        <a href="<?= $service['slug']; ?>" class="services-three__btn">
                                            <span class="icon-right-arrow"></span>
                                            More
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<!--Services End-->

<?php
$content = ob_get_clean();
require 'layout.php';
?>