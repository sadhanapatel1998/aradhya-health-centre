<?php
ob_start();
include("include/data.php");
?>

<section class="page-header">
    <div class="page-header-bg" style="background-image: url(assets/images/backgrounds/breadcrumb.png)">
    </div>
    <div class="container">
        <div class="page-header__inner">
            <h2>Pregnancy Care</h2>
            <ul class="thm-breadcrumb list-unstyled">
                <li><a href="index.php">Home</a></li>
                <li><span>/</span></li>
                <li>Pregnancy Care</li>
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
                        <img src="assets/images/services/pregnancy.jpg" alt="Pregnancy Care">
                    </div>

                    <h3 class="services-details__title-1">Pregnancy Care</h3>

                    <p class="services-details__text-1">
                        Pregnancy Care focuses on ensuring the health and well-being of both mother
                        and baby throughout every stage of pregnancy. At Aradhya Health Centre, we
                        provide comprehensive prenatal care, regular health monitoring, expert
                        guidance, and personalized treatment to support a safe, healthy, and
                        comfortable pregnancy journey.
                    </p>

                    <h3 class="services-details__title-2">
                        Complete Care for a Healthy Pregnancy
                    </h3>

                    <p class="services-details__text-2">
                        From early pregnancy checkups to delivery planning, our experienced
                        specialists offer routine antenatal examinations, ultrasound guidance,
                        nutritional counseling, fetal monitoring, and timely medical support to
                        ensure the best possible care for both mother and baby.
                    </p>

                    <div class="services-details__benefit-content">

                        <h3 class="services-details__title-2">
                            Our Pregnancy Care Services Include
                        </h3>

                        <ul class="services-details__benefit-points list-unstyled">

                            <li>
                                <div class="icon">
                                    <span class="fa fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>Comprehensive antenatal checkups and routine pregnancy monitoring.</p>
                                </div>
                            </li>

                            <li>
                                <div class="icon">
                                    <span class="fa fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>Ultrasound guidance, fetal assessment, and maternal health evaluation.</p>
                                </div>
                            </li>

                            <li>
                                <div class="icon">
                                    <span class="fa fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>Nutrition, lifestyle guidance, and pregnancy health counseling.</p>
                                </div>
                            </li>

                            <li>
                                <div class="icon">
                                    <span class="fa fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>Safe pregnancy management with continuous care until delivery.</p>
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