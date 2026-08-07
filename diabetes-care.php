<?php
ob_start();
include("include/data.php");
?>

<section class="page-header">
    <div class="page-header-bg" style="background-image: url(assets/images/backgrounds/breadcrumb.png)">
    </div>
    <div class="container">
        <div class="page-header__inner">
            <h2>Diabetes Care</h2>
            <ul class="thm-breadcrumb list-unstyled">
                <li><a href="index.php">Home</a></li>
                <li><span>/</span></li>
                <li>Diabetes Care</li>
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
                        <img src="assets/images/services/diabetes.jpg" alt="Diabetes Care">
                    </div>

                    <h3 class="services-details__title-1">Diabetes Care</h3>

                    <p class="services-details__text-1">
                        Diabetes Care focuses on the diagnosis, treatment, and long-term management
                        of diabetes to help patients maintain healthy blood sugar levels and prevent
                        complications. At Aradhya Health Centre, we provide personalized diabetes
                        management plans, lifestyle guidance, medication support, and regular health
                        monitoring to improve overall well-being and quality of life.
                    </p>

                    <h3 class="services-details__title-2">
                        Complete Diabetes Management for Better Health
                    </h3>

                    <p class="services-details__text-2">
                        Whether you are newly diagnosed or living with diabetes for many years, our
                        specialists provide comprehensive evaluation, blood sugar monitoring,
                        nutritional counseling, medication management, and preventive care to reduce
                        the risk of diabetes-related complications.
                    </p>

                    <div class="services-details__benefit-content">

                        <h3 class="services-details__title-2">
                            Our Diabetes Care Services Include
                        </h3>

                        <ul class="services-details__benefit-points list-unstyled">

                            <li>
                                <div class="icon">
                                    <span class="fa fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>Comprehensive diabetes diagnosis and personalized treatment plans.</p>
                                </div>
                            </li>

                            <li>
                                <div class="icon">
                                    <span class="fa fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>Regular blood sugar monitoring and medication management.</p>
                                </div>
                            </li>

                            <li>
                                <div class="icon">
                                    <span class="fa fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>Diet, lifestyle, and exercise counseling for effective diabetes control.</p>
                                </div>
                            </li>

                            <li>
                                <div class="icon">
                                    <span class="fa fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>Screening and prevention of diabetes-related health complications.</p>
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