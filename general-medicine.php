<?php
ob_start();
include("include/data.php");
?>

<section class="page-header">
    <div class="page-header-bg" style="background-image: url(assets/images/backgrounds/breadcrumb.png)">
    </div>
    <div class="container">
        <div class="page-header__inner">
            <h2>General Medicine</h2>
            <ul class="thm-breadcrumb list-unstyled">
                <li><a href="index.php">Home</a></li>
                <li><span>/</span></li>
                <li>General Medicine</li>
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
                        <img src="assets/images/services/general-medicine.jpg" alt="General Medicine">
                    </div>
                    <h3 class="services-details__title-1">General Medicine</h3>
                    <p class="services-details__text-1">
                        General Medicine focuses on the prevention, diagnosis, and treatment of a wide
                        range of acute and chronic medical conditions. At Aradhya Health Centre, our
                        experienced physicians provide comprehensive medical care for patients of all
                        ages with personalized treatment plans, accurate diagnosis, and compassionate
                        healthcare to ensure long-term wellness and improved quality of life.
                    </p>
                    <h3 class="services-details__title-2">
                        Comprehensive Care for Your Everyday Health
                    </h3>
                    <p class="services-details__text-2">
                        Whether you are suffering from fever, infections, hypertension, diabetes,
                        respiratory illnesses, digestive disorders, or other medical concerns, our
                        specialists offer timely diagnosis, evidence-based treatment, and continuous
                        follow-up care using modern diagnostic facilities under one roof.
                    </p>
                    <div class="services-details__benefit-content">
                        <h3 class="services-details__title-2">
                            Our General Medicine Services Include
                        </h3>
                        <ul class="services-details__benefit-points list-unstyled">
                            <li>
                                <div class="icon">
                                    <span class="fa fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>Diagnosis and treatment of common acute and chronic illnesses.</p>
                                </div>
                            </li>
                            <li>
                                <div class="icon">
                                    <span class="fa fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>Expert management of diabetes, hypertension, and infectious diseases.</p>
                                </div>
                            </li>
                            <li>
                                <div class="icon">
                                    <span class="fa fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>Preventive health checkups and personalized wellness consultations.</p>
                                </div>
                            </li>
                            <li>
                                <div class="icon">
                                    <span class="fa fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>Modern diagnostic support with Laboratory, ECG, and other investigations.</p>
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