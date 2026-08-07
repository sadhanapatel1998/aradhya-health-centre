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
            <h2>Blogs</h2>
            <ul class="thm-breadcrumb list-unstyled">
                <li><a href="index.php">Home</a></li>
                <li><span>/</span></li>
                <li>Blogs</li>
            </ul>
        </div>
    </div>
</section>
<!--Page Header End-->


<!--Blog Four Start-->
<section class="blog-four">
    <div class="container">
        <div class="section-title section-title--home-five text-center">
            <span class="section-title__tagline">
                <span class="section-title__tagline__icon">
                    <i class="bi bi-journal-medical"></i>
                </span>
                Health Articles
            </span>

            <h2 class="section-title__title">
                Latest Health Tips & <br>
                Medical Articles
            </h2>
        </div>
        <div class="row gutter-y-30">
            <?php foreach ($blogs as $blog): ?>
                <div class="col-lg-4 col-md-6 wow fadeInUp">
                    <div class="blog-four__single">
                        <div class="blog-four__single__image">
                            <img src="<?= $blog['image']; ?>" alt="<?= $blog['title']; ?>">
                            <a href="<?= $blog['slug']; ?>" class="blog-four__single__image__link"></a>
                        </div>
                        <div class="blog-four__single__content">

                            <div class="blog-four__single__date">
                                <span><?= $blog['day']; ?></span><?= $blog['month']; ?>
                            </div>
                            <h3 class="blog-four__single__title">
                                <a href="<?= $blog['slug']; ?>">
                                    <?= $blog['title']; ?>
                                </a>
                            </h3>
                            <p class="mt-3"><?= $blog['description']; ?></p>
                        </div>
                        <!-- <a class="blog-four__single__rm" href="<?= $blog['slug']; ?>">
                            Read More
                            <span class="delogis-icons-two-right-arrow"></span>
                        </a> -->
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<!--Blog Four End-->


<!--FAQ Start-->
<section class="faq-one">
    <div class="faq-one__bg" style="background-image: url(assets/images/backgrounds/faq-one-bg.png);"></div>
    <div class="container">
        <div class="row">
            <div class="col-xl-6">
                <div class="faq-one__left">
                    <div class="section-title section-title--home-five text-left">
                        <span class="section-title__tagline">
                            <span class="section-title__tagline__icon">
                                <i class="bi bi-question-circle-fill"></i>
                            </span>
                            Frequently Asked Questions
                        </span>
                        <h2 class="section-title__title">
                            Your <span>Healthcare</span>
                            Questions Answered
                        </h2>
                    </div>
                    <div class="faq-one__img-and-points">
                        <div class="faq-one__img">
                            <img src="assets/images/resources/faq-one-img.jpg" alt="">
                        </div>
                        <ul class="faq-one__points list-unstyled">
                            <li>
                                <div class="icon">
                                    <span class="icon-right-arrow"></span>
                                </div>
                                <div class="content">
                                    <h3>Experienced Specialists</h3>
                                    <p>Expert care in General Medicine, Diabetes, Women's Health and Pregnancy Care.</p>
                                </div>
                            </li>
                            <li>
                                <div class="icon">
                                    <span class="icon-right-arrow"></span>
                                </div>
                                <div class="content">
                                    <h3>Modern Diagnostic Facilities</h3>
                                    <p>Laboratory, Sonography, ECG, 2D Echo, CTG and Pharmacy under one roof.</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="faq-one__right">
                    <div class="accrodion-grp" data-grp-name="faq-one-accrodion">
                        <?php foreach ($faqs as $index => $faq): ?>
                            <div class="accrodion <?= $index == 0 ? 'active' : ''; ?>">
                                <div class="accrodion-title">
                                    <h4><?= $faq['question']; ?></h4>
                                </div>
                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p><?= $faq['answer']; ?></p>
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
<!--FAQ End-->


<?php
$content = ob_get_clean();
require 'layout.php';
?>