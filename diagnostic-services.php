<?php
ob_start();
include("include/data.php");
?>

<section class="page-header">
    <div class="page-header-bg" style="background-image: url(assets/images/backgrounds/breadcrumb.png)">
    </div>
    <div class="container">
        <div class="page-header__inner">
            <h2>Advanced Diagnostic Services</h2>
            <ul class="thm-breadcrumb list-unstyled">
                <li><a href="index.php">Home</a></li>
                <li><span>/</span></li>
                <li>Advanced Diagnostic Services</li>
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
                        <img src="assets/images/services/diagnostics.jpg" alt="Diagnostic Services">
                    </div>
                    <h3 class="services-details__title-1">Advanced Diagnostic Services</h3>
                    <p class="services-details__text-1">
                        Advanced Diagnostic Services play a vital role in the early detection,
                        diagnosis, and effective management of various medical conditions. At
                        Aradhya Health Centre, we offer modern diagnostic facilities with accurate
                        testing, advanced technology, and experienced healthcare professionals to
                        ensure timely diagnosis and better treatment outcomes for every patient.
                    </p>
                    <h3 class="services-details__title-2">
                        Accurate Diagnosis for Better Healthcare
                    </h3>
                    <p class="services-details__text-2">
                        Our comprehensive diagnostic facilities support physicians with precise
                        medical investigations, helping patients receive timely and appropriate
                        treatment. From routine health screenings to specialized diagnostic tests,
                        we are committed to delivering reliable results with quality patient care.
                    </p>
                    <div class="services-details__benefit-content">
                        <h3 class="services-details__title-2">
                            Our Diagnostic Services Include
                        </h3>
                        <ul class="services-details__benefit-points list-unstyled">
                            <li>
                                <div class="icon">
                                    <span class="fa fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>Fully equipped Laboratory with accurate pathology and diagnostic testing.</p>
                                </div>
                            </li>
                            <li>
                                <div class="icon">
                                    <span class="fa fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>Advanced Sonography and 2D Echocardiography for detailed medical evaluation.</p>
                                </div>
                            </li>
                            <li>
                                <div class="icon">
                                    <span class="fa fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>ECG and CTG monitoring for comprehensive cardiac and fetal assessment.</p>
                                </div>
                            </li>
                            <li>
                                <div class="icon">
                                    <span class="fa fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>Reliable reporting with modern equipment and expert medical supervision.</p>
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