<?php
ob_start();
include("include/data.php");
?>

<section class="page-header">
    <div class="page-header-bg" style="background-image: url(assets/images/backgrounds/breadcrumb.png)">
    </div>
    <div class="container">
        <div class="page-header__inner">
            <h2>Women's Health</h2>
            <ul class="thm-breadcrumb list-unstyled">
                <li><a href="index.php">Home</a></li>
                <li><span>/</span></li>
                <li>Women's Health</li>
            </ul>
        </div>
    </div>
</section>

<!--Services Details Start-->
<div class="services-details">
    <div class="container">
        <div class="row">
            <div class="col-xl-4 col-lg-5 order-md-1 order-2 mt-md-0 mt-5">
                <?php include("include/services-sidebar.php"); ?>
            </div>
            <div class="col-xl-8 col-lg-7">
                <div class="services-details__right">

                    <div class="services-details__img">
                        <img src="assets/images/services/womens-health.jpg" alt="Women's Health">
                    </div>

                    <h3 class="services-details__title-1">Women's Health</h3>

                    <p class="services-details__text-1">
                        Women's Health focuses on comprehensive medical care for women at every
                        stage of life. At Aradhya Health Centre, we provide expert consultation,
                        preventive care, diagnosis, and treatment for a wide range of gynecological
                        conditions while ensuring compassionate care, privacy, and personalized
                        treatment to support every woman's health and well-being.
                    </p>

                    <h3 class="services-details__title-2">
                        Complete Healthcare for Every Woman
                    </h3>

                    <p class="services-details__text-2">
                        Whether you require routine gynecological checkups, menstrual disorder
                        management, hormonal care, family planning, menopause support, or preventive
                        screenings, our specialists provide advanced medical care with modern
                        diagnostic facilities for accurate diagnosis and effective treatment.
                    </p>

                    <div class="services-details__benefit-content">

                        <h3 class="services-details__title-2">
                            Our Women's Health Services Include
                        </h3>

                        <ul class="services-details__benefit-points list-unstyled">

                            <li>
                                <div class="icon">
                                    <span class="fa fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>Routine gynecological examinations and preventive health screenings.</p>
                                </div>
                            </li>

                            <li>
                                <div class="icon">
                                    <span class="fa fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>Diagnosis and treatment of menstrual and hormonal disorders.</p>
                                </div>
                            </li>

                            <li>
                                <div class="icon">
                                    <span class="fa fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>Family planning, menopause care, and reproductive health services.</p>
                                </div>
                            </li>

                            <li>
                                <div class="icon">
                                    <span class="fa fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>Modern diagnostic support with ultrasound and comprehensive women's care.</p>
                                </div>
                            </li>

                        </ul>

                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<!--Services Details End-->



<?php
$content = ob_get_clean();
require 'layout.php';
?>