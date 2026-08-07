<?php
ob_start();
include("include/data.php");
?>

<section class="page-header">
    <div class="page-header-bg" style="background-image: url(assets/images/backgrounds/breadcrumb.png)">
    </div>
    <div class="container">
        <div class="page-header__inner">
            <h2>Hypertension Care</h2>
            <ul class="thm-breadcrumb list-unstyled">
                <li><a href="index.php">Home</a></li>
                <li><span>/</span></li>
                <li>Hypertension Care</li>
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
                        <img src="assets/images/services/hypertension.jpg" alt="Hypertension Care">
                    </div>

                    <h3 class="services-details__title-1">Hypertension Care</h3>

                    <p class="services-details__text-1">
                        Hypertension Care focuses on the early diagnosis, effective treatment, and
                        long-term management of high blood pressure to reduce the risk of heart,
                        kidney, and brain-related complications. At Aradhya Health Centre, our
                        experienced physicians provide personalized treatment plans, regular blood
                        pressure monitoring, and lifestyle guidance for better heart health.
                    </p>

                    <h3 class="services-details__title-2">
                        Complete Blood Pressure Management for a Healthier Life
                    </h3>

                    <p class="services-details__text-2">
                        Whether you have newly diagnosed hypertension or uncontrolled blood pressure,
                        our specialists provide comprehensive evaluation, medication management,
                        dietary counseling, and preventive care to minimize complications while
                        helping you maintain a healthy and active lifestyle.
                    </p>

                    <div class="services-details__benefit-content">

                        <h3 class="services-details__title-2">
                            Our Hypertension Care Services Include
                        </h3>

                        <ul class="services-details__benefit-points list-unstyled">

                            <li>
                                <div class="icon">
                                    <span class="fa fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>Accurate diagnosis and comprehensive hypertension management.</p>
                                </div>
                            </li>

                            <li>
                                <div class="icon">
                                    <span class="fa fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>Regular blood pressure monitoring and personalized medication plans.</p>
                                </div>
                            </li>

                            <li>
                                <div class="icon">
                                    <span class="fa fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>Diet, lifestyle, and exercise guidance for better heart health.</p>
                                </div>
                            </li>

                            <li>
                                <div class="icon">
                                    <span class="fa fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>Prevention of heart, kidney, and stroke-related complications.</p>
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