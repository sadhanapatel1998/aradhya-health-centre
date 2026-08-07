<?php
ob_start();
include("include/data.php");
?>

<section class="page-header">
    <div class="page-header-bg" style="background-image: url(assets/images/backgrounds/breadcrumb.png)">
    </div>
    <div class="container">
        <div class="page-header__inner">
            <h2>High-Risk Pregnancy</h2>
            <ul class="thm-breadcrumb list-unstyled">
                <li><a href="index.php">Home</a></li>
                <li><span>/</span></li>
                <li>High-Risk Pregnancy</li>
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
                        <img src="assets/images/services/high-risk-pregnancy.jpg" alt="High-Risk Pregnancy">
                    </div>

                    <h3 class="services-details__title-1">High-Risk Pregnancy</h3>

                    <p class="services-details__text-1">
                        High-Risk Pregnancy Care focuses on the specialized management of pregnancies
                        that require close medical attention due to maternal or fetal health
                        conditions. At Aradhya Health Centre, we provide comprehensive monitoring,
                        timely diagnosis, and personalized treatment to ensure the safest possible
                        pregnancy journey for both mother and baby.
                    </p>

                    <h3 class="services-details__title-2">
                        Specialized Care for High-Risk Pregnancies
                    </h3>

                    <p class="services-details__text-2">
                        Whether the pregnancy involves diabetes, hypertension, multiple pregnancies,
                        advanced maternal age, or other medical complications, our experienced
                        specialists provide continuous monitoring, advanced diagnostics, and
                        evidence-based treatment to minimize risks and promote healthy outcomes.
                    </p>

                    <div class="services-details__benefit-content">

                        <h3 class="services-details__title-2">
                            Our High-Risk Pregnancy Services Include
                        </h3>

                        <ul class="services-details__benefit-points list-unstyled">

                            <li>
                                <div class="icon">
                                    <span class="fa fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>Comprehensive monitoring for high-risk maternal and fetal conditions.</p>
                                </div>
                            </li>

                            <li>
                                <div class="icon">
                                    <span class="fa fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>Management of pregnancy with diabetes, hypertension, and medical disorders.</p>
                                </div>
                            </li>

                            <li>
                                <div class="icon">
                                    <span class="fa fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>Advanced fetal assessment with ultrasound, CTG, and regular health evaluation.</p>
                                </div>
                            </li>

                            <li>
                                <div class="icon">
                                    <span class="fa fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>Personalized treatment plans with continuous care until safe delivery.</p>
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