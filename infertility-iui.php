<?php
ob_start();
include("include/data.php");
?>

<section class="page-header">
    <div class="page-header-bg" style="background-image: url(assets/images/backgrounds/breadcrumb.png)">
    </div>
    <div class="container">
        <div class="page-header__inner">
            <h2>Infertility & IUI</h2>
            <ul class="thm-breadcrumb list-unstyled">
                <li><a href="index.php">Home</a></li>
                <li><span>/</span></li>
                <li>Infertility & IUI</li>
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
                        <img src="assets/images/services/iui.jpg" alt="Infertility & IUI">
                    </div>
                    <h3 class="services-details__title-1">Infertility & IUI</h3>
                    <p class="services-details__text-1">
                        Infertility & IUI services focus on helping couples achieve their dream of
                        parenthood through comprehensive fertility evaluation and advanced
                        reproductive care. At Aradhya Health Centre, we provide personalized
                        infertility assessment, expert consultation, and evidence-based treatment
                        plans with compassionate support at every stage of the journey.
                    </p>
                    <h3 class="services-details__title-2">
                        Advanced Fertility Care with Personalized Treatment
                    </h3>
                    <p class="services-details__text-2">
                        Whether you are experiencing difficulty conceiving or require fertility
                        treatment, our specialists offer complete infertility evaluation,
                        ovulation monitoring, counseling, and Intrauterine Insemination (IUI)
                        procedures using modern diagnostic facilities and individualized care.
                    </p>
                    <div class="services-details__benefit-content">
                        <h3 class="services-details__title-2">
                            Our Infertility & IUI Services Include
                        </h3>
                        <ul class="services-details__benefit-points list-unstyled">
                            <li>
                                <div class="icon">
                                    <span class="fa fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>Comprehensive infertility evaluation for both male and female partners.</p>
                                </div>
                            </li>
                            <li>
                                <div class="icon">
                                    <span class="fa fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>Ovulation monitoring, fertility assessment, and treatment planning.</p>
                                </div>
                            </li>
                            <li>
                                <div class="icon">
                                    <span class="fa fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>Safe and effective IUI procedures performed by experienced specialists.</p>
                                </div>
                            </li>
                            <li>
                                <div class="icon">
                                    <span class="fa fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>Compassionate counseling and continuous fertility care throughout treatment.</p>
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