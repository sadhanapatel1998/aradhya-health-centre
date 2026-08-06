<?php
ob_start();
include("include/data.php");
?>

<!-- Main Sllider Five Start -->



<!-- Main Sllider Start -->
<section class="main-slider">
    <div class="main-slider__carousel owl-carousel owl-theme thm-owl__carousel" data-owl-options='{"loop": true, "items": 1, "navText": ["<span class=\"icon-left-arrow\"></span>","<span class=\"icon-right-arrow\"></span>"], "margin": 0, "dots": true, "nav": true, "animateOut": "slideOutDown", "animateIn": "fadeIn", "active": true, "smartSpeed": 1000, "autoplay": true, "autoplayTimeout": 7000, "autoplayHoverPause": false}'>
        <div class="item main-slider__slide-1">
            <div class="main-slider__bg">
                <img src="assets/images/banner/banner-1.jpg" alt="Aradhya Health Center" class="Banner">
            </div>
        </div>
        <div class="item main-slider__slide-2">
            <div class="main-slider__bg">
                <img src="assets/images/banner/banner-2.jpg" alt="Aradhya Health Center" class="Banner">
            </div>
        </div>
    </div>
</section>
<!--Main Sllider Start -->

<!--Feature Start-->
<section class="feature-six">
    <div class="container">
        <ul class="feature-six__list">

            <!-- Feature 1 -->
            <li class="feature-six__single">
                <div class="feature-six__single__icon">
                    <i class="delogis-icons-two-expertise"></i>
                </div>
                <h3 class="feature-six__single__title">
                    Expert <br>Medical Care
                </h3>
                <p class="feature-six__single__text">
                    Comprehensive diagnosis and treatment by experienced specialists for diabetes, hypertension, infectious diseases, and general health concerns.
                </p>
                <a class="feature-six__single__rm" href="general-medicine.php">
                    <span class="icon-right-arrow"></span>
                </a>
            </li>

            <!-- Feature 2 -->
            <li class="feature-six__single feature-six__single--featured"
                style="background-image: url(assets/images/resources/feature-6-1.jpg);">
                <div class="feature-six__single__icon">
                    <span class="icon-woman"></span>
                </div>
                <h3 class="feature-six__single__title">
                    Women's Health <br>& Pregnancy Care
                </h3>
                <p class="feature-six__single__text">
                    Specialized gynecology, infertility treatment, high-risk pregnancy management, and Level-1 ART approved IUI services.
                </p>
                <a class="feature-six__single__rm" href="womens-health.php">
                    <span class="icon-right-arrow"></span>
                </a>
            </li>

            <!-- Feature 3 -->
            <li class="feature-six__single">
                <div class="feature-six__single__icon">
                    <i class="bi bi-hospital-fill"></i>
                </div>
                <h3 class="feature-six__single__title">
                    Advanced <br>Diagnostic Facilities
                </h3>
                <p class="feature-six__single__text">
                    In-house laboratory, sonography, ECG, 2D Echo, CTG, pharmacy, and ethical branded medicines for complete patient care.
                </p>
                <a class="feature-six__single__rm" href="facilities.php">
                    <span class="icon-right-arrow"></span>
                </a>
            </li>

        </ul>
    </div>
</section>
<!--Feature End-->

<!--About Start-->
<section class="about-six">
    <div class="about-six__bg"
        style="background-image: url(assets/images/shapes/about-bg-6.png);"></div>

    <div class="container">
        <div class="row">

            <!-- Image -->
            <div class="col-lg-6">
                <div class="about-six__image wow fadeInUp" data-wow-delay="00ms">
                    <img src="assets/images/resources/about.jpg" alt="Aradhya Health Centre">

                    <div class="about-six__experience count-box">
                        <div class="about-six__experience__icon">
                            <i class="bi bi-heart-pulse-fill"></i>
                        </div>

                        <div class="about-six__experience__number">
                            <h3 class="about-six__experience__number__item count-text"
                                data-stop="30" data-speed="1500">00</h3>
                            <h3 class="about-six__experience__number__item">+</h3>
                        </div>

                        <h5 class="about-six__experience__text">
                            Years of <br>Trusted Healthcare
                        </h5>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="col-lg-6">
                <div class="about-six__content">

                    <div class="section-title section-title--home-five text-left">
                        <span class="section-title__tagline">
                            <span class="section-title__tagline__icon">
                                <i class="bi bi-hospital"></i>
                            </span>
                            About Aradhya Health Centre
                        </span>

                        <h2 class="section-title__title">
                            Trusted Healthcare for Every Stage of Life
                        </h2>
                    </div>

                    <p class="about-six__content__text">
                        Providing quality healthcare with experienced specialists, modern diagnostic facilities, and compassionate care for families, women, and patients across Ujjain.
                    </p>

                    <!-- Highlight Box -->
                    <div class="about-six__box-wrapper"
                        style="background-image: url(assets/images/resources/about-6-2.jpg);">

                        <div class="about-six__box">
                            <div class="about-six__box__icon">
                                <i class="bi bi-heart-pulse-fill"></i>
                            </div>

                            <h3 class="about-six__box__title">
                                Comprehensive Medical Care
                            </h3>

                            <p class="about-six__box__text">
                                From general medicine to women's health and advanced diagnostics, we deliver personalized treatment with a patient-first approach.
                            </p>
                        </div>
                    </div>

                    <!-- Points -->
                    <ul class="about-three__points-list list-unstyled">

                        <li>
                            <div class="icon">
                                <span class="fa fa-check"></span>
                            </div>
                            <div class="text">
                                <p>Experienced physicians and gynecology specialists.</p>
                            </div>
                        </li>

                        <li>
                            <div class="icon">
                                <span class="fa fa-check"></span>
                            </div>
                            <div class="text">
                                <p>Advanced diagnostics including Lab, ECG, 2D Echo and Sonography.</p>
                            </div>
                        </li>

                        <li>
                            <div class="icon">
                                <span class="fa fa-check"></span>
                            </div>
                            <div class="text">
                                <p>Trusted care for diabetes, pregnancy, infertility and women's health.</p>
                            </div>
                        </li>

                    </ul>

                    <a href="about-us.php" class="thm-btn thm-btn--two mt-3">
                        Learn More
                    </a>

                </div>
            </div>

        </div>
    </div>
</section>
<!--About End-->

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
                <?php foreach ($homeServices as $service): ?>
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

<!--Counter One Start-->
<section class="counter-one">
    <div class="counter-one__bg jarallax" data-jarallax="" data-speed="0.2" data-imgposition="50% 0%" style="background-image: url(assets/images/backgrounds/counter-one-bg.jpg);">
    </div>
    <div class="container">
        <div class="row">
            <div class="col-xl-6 col-lg-6">
                <div class="counter-one__left">
                    <div class="section-title text-left">
                        <span class="section-title__tagline text-white">Why Choose Us</span>
                        <h2 class="section-title__title">
                            We’re Always <span>Committed</span>
                            <br>to Delivering Quality
                            Healthcare
                        </h2>
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6">
                <div class="counter-one__right">
                    <ul class="counter-one__count-box list-unstyled">

                        <li>
                            <div class="counter-one__icon">
                                <span class="icon-recommend"></span>
                            </div>
                            <div class="counter-one__count count-box d-flex align-items-center justify-content-center">
                                <h3 class="count-text" data-stop="30" data-speed="1500">00</h3>
                                <h3>+</h3>
                            </div>
                            <p class="counter-one__text">Years of Experience</p>
                        </li>

                        <li>
                            <div class="counter-one__icon">
                                <span class="icon-multiple-user"></span>
                            </div>
                            <div class="counter-one__count count-box d-flex align-items-center justify-content-center">
                                <h3 class="count-text" data-stop="5000" data-speed="1500">00</h3>
                                <h3>+</h3>

                            </div>
                            <p class="counter-one__text">Happy Patients</p>
                        </li>

                        <li>
                            <div class="counter-one__icon">
                                <span class="plus-icon">+</span>
                            </div>
                            <div class="counter-one__count count-box d-flex align-items-center justify-content-center">
                                <h3 class="count-text" data-stop="15" data-speed="1500">00</h3>
                                <h3>+</h3>
                            </div>
                            <p class="counter-one__text">Advanced Diagnostics</p>
                        </li>

                    </ul>
                </div>
            </div>
        </div>

        <div class="counter-one__bottom">
            <div class="counter-one__text">
                <p>We're dedicated to providing trusted healthcare with compassion and excellence.</p>
            </div>

            <div class="counter-one__btn-box">
                <a href="appointment.php" class="counter-one__btn thm-btn">
                    Book an Appointment
                </a>
            </div>
        </div>
    </div>
</section>
<!--Counter One End-->

<!--Facilities Start-->
<section class="services-five">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="section-title section-title--home-five text-left">
                    <span class="section-title__tagline">
                        <span class="section-title__tagline__icon">
                            <i class="bi bi-hospital"></i>
                        </span>
                        Our Facilities
                    </span>
                    <h2 class="section-title__title">
                        Modern Healthcare Facilities <br>
                        Under One Roof
                    </h2>
                </div>
            </div>
            <div class="col-lg-6">
                <p class="services-five__text">
                    Aradhya Health Centre is equipped with advanced diagnostic technology and
                    essential medical facilities to provide accurate diagnosis, quality treatment,
                    and complete patient care in a comfortable environment.
                </p>
            </div>
        </div>
        <div class="row gutter-y-30">
            <div class="feature-two py-0">
                <div class="container">
                    <div class="row">
                        <?php foreach (array_slice($facilities, 0, 6) as $facility): ?>
                            <div class="col-xl-4 col-lg-4 wow fadeInUp" data-wow-delay="100ms">
                                <div class="feature-two__single">
                                    <div class="feature-two__img-box">
                                        <div class="feature-two__img">
                                            <img src="<?= $facility['image']; ?>" alt="<?= $facility['title']; ?>">
                                        </div>
                                        <div class="feature-two__title-box">
                                            <h3>
                                                <a href="<?= $facility['slug']; ?>">
                                                    <?= $facility['title']; ?>
                                                </a>
                                            </h3>
                                        </div>
                                        <div class="feature-two__hover-title-box">
                                            <h3>
                                                <a href="<?= $facility['slug']; ?>">
                                                    <?= $facility['title']; ?>
                                                </a>
                                            </h3>
                                            <p class="feature-two__hover-text">
                                                <?= $facility['description']; ?>
                                            </p>
                                        </div>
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
<!--Facilities End-->

<!--Why Choose Two Start-->
<section class="why-choose-two">
    <div class="why-choose-two__bg" style="background-image: url(assets/images/shapes/why-choose-two-bg.png);"></div>
    <div class="why-choose-five py-0">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="why-choose-five__image wow slideInLeft" data-wow-delay="100ms">
                        <img src="assets/images/resources/why-choose.jpg" alt="Aradhya Health Centre">
                        <div class="why-choose-five__info wow fadeInUp" data-wow-delay="200ms">
                            <div class="why-choose-five__info__icon">
                                <span class="delogis-icons-two-phone-call"></span>
                            </div>
                            <span class="why-choose-five__info__title">Book Appointment</span>

                            <h5 class="why-choose-five__info__text">
                                <a href="tel:+917342530766">+91 73425 30766</a>
                            </h5>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 wow fadeInUp" data-wow-delay="00ms">
                    <div class="why-choose-five__content">
                        <div class="section-title section-title--home-five text-left">
                            <span class="section-title__tagline">
                                <span class="section-title__tagline__icon">
                                    <i class="bi bi-heart-pulse-fill"></i>
                                </span>
                                Why Choose Us
                            </span>
                            <h2 class="section-title__title">
                                Why Patients Trust<br>
                                Aradhya Health Centre?
                            </h2>
                        </div>
                        <ul class="why-choose-five__box list-unstyled">
                            <li>
                                <div class="why-choose-five__box__icon">
                                    <span class="delogis-icons-two-expertise"></span>
                                </div>
                                <h3 class="why-choose-five__box__title">
                                    Experienced<br>
                                    Specialists
                                </h3>
                            </li>
                            <li>
                                <div class="why-choose-five__box__icon">
                                    <i class="bi bi-heart-pulse-fill"></i>
                                </div>

                                <h3 class="why-choose-five__box__title">
                                    Modern<br>
                                    Diagnostics
                                </h3>
                            </li>
                        </ul>

                        <p class="why-choose-five__content__text">
                            We provide trusted healthcare with experienced doctors, advanced diagnostic
                            facilities and compassionate patient care. Every treatment is focused on
                            accuracy, safety and your long-term well-being, ensuring personalized medical
                            attention, timely diagnosis, effective treatment, and a comfortable
                            healthcare experience for every patient.
                        </p>
                        <a href="about.php" class="thm-btn thm-btn--two">
                            Discover More
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--Why Choose Two End-->

<!--Team Page Start-->
<section class="team-page">
    <div class="container">
        <div class="row">
            <div class="col-xl-4 col-lg-4 col-md-6">
                    <div class="section-title section-title--home-five text-left">
                    <span class="section-title__tagline">
                        <span class="section-title__tagline__icon">
                           <i class="bi bi-person-badge-fill"></i> 
                        </span>
                        Our Team
                    </span>
                    <h2 class="section-title__title">
                        Meet Our Expert Doctors
                    </h2>
                </div>

                <p class="testimonial-two__text">
                    Our experienced consultants are committed to providing compassionate,
                    personalized, and quality healthcare for every patient.
                </p>

                <a href="contact-us.php" class="thm-btn thm-btn--two mt-4">
                    Get In Touch
                </a>
            </div>

            <!-- Doctor 1 -->
            <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="100ms">
                <div class="team-one__single">
                    <div class="team-one__img-box">

                        <div class="team-one__img">
                            <img src="assets/images/team/dr-manoj-kumar-maheshwari.jpg" alt="Dr Manoj Kumar Maheshwari">
                        </div>

                        <div class="team-one__shape-1"></div>

                        <div class="team-one__name-box">
                            <h3>
                                <a href="dr-manoj-kumar-maheshwari.php">
                                    Dr. Manoj Kumar Maheshwari
                                </a>
                            </h3>
                        </div>

                        <div class="team-one__sub-title-and-share-btn">
                            <div class="team-one__sub-title">
                                <p>MD (Medicine)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Doctor 2 -->
            <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="200ms">
                <div class="team-one__single">
                    <div class="team-one__img-box">

                        <div class="team-one__img">
                            <img src="assets/images/team/dr-rupali-maheshwari.jpg" alt="Dr Rupali Maheshwari">
                        </div>

                        <div class="team-one__shape-1"></div>
                        <div class="team-one__name-box">
                            <h3>
                                <a href="dr-rupali-maheshwari.php">
                                   Dr. Rupali Maheshwari
                                </a>
                            </h3>
                        </div>

                        <div class="team-one__sub-title-and-share-btn">
                            <div class="team-one__sub-title">
                                <p>MS (OBGY), FMAS</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--CTA Start-->
        <!-- <div class="cta-two">
            <div class="cta-two__inner">
                <div class="cta-two__img">
                    <img src="assets/images/resources/cta-two-img.jpg" alt="">
                    <div class="cta-two__icon">
                        <span class="icon-psychologist-1"></span>
                    </div>
                </div>
                <div class="cta-two__text">
                    <p>Looking for a Psychology
                        <br> Counseling Services?
                    </p>
                </div>
                <div class="cta-two__btn-box">
                    <a href="make-appointment.html" class="cta-two__btn thm-btn">Make Appointment</a>
                </div>
            </div>
        </div> -->
        <!--CTA End-->

    </div>
</section>
<!--Team Page End-->

<!--Contact Start-->
<section class="contact-one">
    <div class="contact-one__shape-1 float-bob-x">
        <img src="assets/images/shapes/contact-one-shape-1.png" alt="">
    </div>
    <div class="contact-one__shape-2">
        <img src="assets/images/shapes/contact-one-shape-2.png" alt="">
    </div>
    <div class="contact-one__img-1">
        <img src="assets/images/resources/contact-one-img-1.png" alt="">
    </div>
    <div class="container">
        <div class="row">
            <div class="col-xl-6 col-lg-4">
                <div class="contact-one__left">
                    <div class="contact-one__contact-box">
                        <div class="contact-one__contact-box-bg" style="background-image: url(assets/images/backgrounds/contact-one-contact-box-bg.png);">
                        </div>
                        <div class="contact-one__icon">
                            <span class="icon-phone"></span>
                        </div>
                        <p class="contact-one__sub-title">Call now</p>
                        <h3 class="contact-one__title">10 Minutes
                            Free for First
                            Session</h3>
                        <p class="contact-one__nummber"><a href="tel:+926668880000">+92 (666) 888 0000</a></p>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-lg-8">
                <div class="contact-one__right">

                  <div class="section-title section-title--home-five text-left">
                    <span class="section-title__tagline">
                        <span class="section-title__tagline__icon">
                           <i class="bi bi-person-badge-fill"></i> 
                        </span>
                        contact with us
                    </span>
                    <h2 class="section-title__title">
                        Fill the Form, <span>Book</span>
                            Online Consultations
                    </h2>
                </div>
                    <div class="contact-one__form-box">
                        <form action="assets/inc/sendemail.php" class="contact-one__form contact-form-validated" novalidate="novalidate">
                            <div class="row">
                                <div class="col-xl-6 col-lg-6">
                                    <div class="contact-one__form-input-box">
                                        <input type="text" placeholder="Full Name" name="name">
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-6">
                                    <div class="contact-one__form-input-box">
                                        <input type="text" placeholder="Phone" name="phone">
                                    </div>
                                </div>
                                <div class="col-xl-12 col-lg-12">
                                    <div class="contact-one__form-input-box">
                                        <select class="selectpicker" aria-label="Default select example">
                                            <option selected="">Select a Program</option>
                                            <option value="1">Select a Program 01</option>
                                            <option value="2">Select a Program 02</option>
                                            <option value="3">Select a Program 02</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-6">
                                    <div class="contact-one__form-input-box">
                                        <select class="selectpicker" aria-label="Default select example">
                                            <option selected="">Booking for?</option>
                                            <option value="1">Booking for 01</option>
                                            <option value="2">Booking for 02</option>
                                            <option value="3">Booking for 03</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-6">
                                    <div class="contact-one__form-input-box">
                                        <input type="text" placeholder="Select Date" name="date" id="datepicker">
                                        <div class="contact-one__form-icon">
                                            <i class="fas fa-calendar"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="contact-one__form btn-box">
                                        <button type="submit" class="thm-btn contact-one__form-btn">Book Online
                                            Now</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="result"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--Contact End-->

<!--Testimonial Start -->
<section class="testimonial-two">
    <div class="container">
        <div class="row">
            <div class="col-xl-4">
                <div class="testimonial-two__left">
                    <div class="section-title text-left">
                        <span class="section-title__tagline">our testimonials</span>
                        <h2 class="section-title__title">What <span>They’re</span>
                            Talking?</h2>
                    </div>
                    <p class="testimonial-two__text">Lorem ipsum is simply free text dolor sit amet, consectetur
                        notted adipisicing elit.</p>
                    <div class="testimonial-two__ratting-box">
                        <p class="testimonial-two__ratting-title">4.9 Average Rating</p>
                        <div class="testimonial-two__ratting">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-8">
                <div class="testimonial-two__right">
                    <div class="testimonial-two__carousel owl-carousel owl-theme thm-owl__carousel" data-owl-options='{
                                "loop": true,
                                "autoplay": true,
                                "margin": 30,
                                "nav": true,
                                "dots": false,
                                "smartSpeed": 500,
                                "autoplayTimeout": 10000,
                                "navText": ["<span class=\"icon-left-arrow\"></span>","<span class=\"icon-right-arrow\"></span>"],
                                "responsive": {
                                    "0": {
                                        "items": 1
                                    },
                                    "768": {
                                        "items": 2
                                    },
                                    "992": {
                                        "items": 2
                                    },
                                    "1200": {
                                        "items": 2
                                    }
                                }
                            }'>
                        <!--Testimonial Two Single Start-->
                        <div class="item">
                            <div class="testimonial-two__single">
                                <div class="testimonial-two__inner">
                                    <div class="testimonial-two__shape-1">
                                        <img src="assets/images/shapes/testimonial-two-shape-1.png" alt="">
                                    </div>
                                    <div class="testimonial-two__icon-quote">
                                        <img src="assets/images/icon/testimonial-two-icon-quote.png" alt="">
                                    </div>
                                    <div class="testimonial-two__client-info">
                                        <div class="testimonial-two__client-img">
                                            <img src="assets/images/testimonial/testimonial-2-1.jpg" alt="">
                                        </div>
                                        <div class="testimonial-two__client-content">
                                            <p>customer</p>
                                            <h3>Alexa Ronobs</h3>
                                            <div class="testimonial-two__client-ratting">
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="testimonial-two__client-text">This is due to their excellent
                                        service,
                                        competitive pricing and customer support. It’s throughly refresing to
                                        get
                                        such a personal touch.</p>
                                </div>
                            </div>
                        </div>
                        <!--Testimonial Two Single End-->
                        <!--Testimonial Two Single Start-->
                        <div class="item">
                            <div class="testimonial-two__single">
                                <div class="testimonial-two__inner">
                                    <div class="testimonial-two__shape-1">
                                        <img src="assets/images/shapes/testimonial-two-shape-1.png" alt="">
                                    </div>
                                    <div class="testimonial-two__icon-quote">
                                        <img src="assets/images/icon/testimonial-two-icon-quote.png" alt="">
                                    </div>
                                    <div class="testimonial-two__client-info">
                                        <div class="testimonial-two__client-img">
                                            <img src="assets/images/testimonial/testimonial-2-2.jpg" alt="">
                                        </div>
                                        <div class="testimonial-two__client-content">
                                            <p>customer</p>
                                            <h3>Christine Eve</h3>
                                            <div class="testimonial-two__client-ratting">
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="testimonial-two__client-text">This is due to their excellent
                                        service,
                                        competitive pricing and customer support. It’s throughly refresing to
                                        get
                                        such a personal touch.</p>
                                </div>
                            </div>
                        </div>
                        <!--Testimonial Two Single End-->
                        <!--Testimonial Two Single Start-->
                        <div class="item">
                            <div class="testimonial-two__single">
                                <div class="testimonial-two__inner">
                                    <div class="testimonial-two__shape-1">
                                        <img src="assets/images/shapes/testimonial-two-shape-1.png" alt="">
                                    </div>
                                    <div class="testimonial-two__icon-quote">
                                        <img src="assets/images/icon/testimonial-two-icon-quote.png" alt="">
                                    </div>
                                    <div class="testimonial-two__client-info">
                                        <div class="testimonial-two__client-img">
                                            <img src="assets/images/testimonial/testimonial-2-3.jpg" alt="">
                                        </div>
                                        <div class="testimonial-two__client-content">
                                            <p>customer</p>
                                            <h3>Alesha Martin</h3>
                                            <div class="testimonial-two__client-ratting">
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="testimonial-two__client-text">This is due to their excellent
                                        service,
                                        competitive pricing and customer support. It’s throughly refresing to
                                        get
                                        such a personal touch.</p>
                                </div>
                            </div>
                        </div>
                        <!--Testimonial Two Single End-->
                        <!--Testimonial Two Single Start-->
                        <div class="item">
                            <div class="testimonial-two__single">
                                <div class="testimonial-two__inner">
                                    <div class="testimonial-two__shape-1">
                                        <img src="assets/images/shapes/testimonial-two-shape-1.png" alt="">
                                    </div>
                                    <div class="testimonial-two__icon-quote">
                                        <img src="assets/images/icon/testimonial-two-icon-quote.png" alt="">
                                    </div>
                                    <div class="testimonial-two__client-info">
                                        <div class="testimonial-two__client-img">
                                            <img src="assets/images/testimonial/testimonial-2-4.jpg" alt="">
                                        </div>
                                        <div class="testimonial-two__client-content">
                                            <p>customer</p>
                                            <h3>Pamela Kapor</h3>
                                            <div class="testimonial-two__client-ratting">
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="testimonial-two__client-text">This is due to their excellent
                                        service,
                                        competitive pricing and customer support. It’s throughly refresing to
                                        get
                                        such a personal touch.</p>
                                </div>
                            </div>
                        </div>
                        <!--Testimonial Two Single End-->
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--Testimonial End -->

<!--FAQ Start-->
<section class="faq-one">
    <div class="faq-one__bg" style="background-image: url(assets/images/backgrounds/faq-one-bg.png);"></div>
    <div class="container">
        <div class="row">
            <div class="col-xl-6">
                <div class="faq-one__left">
                    <div class="section-title text-left">
                        <span class="section-title__tagline">question & answers</span>
                        <h2 class="section-title__title">Issues of <span>Psychological</span>
                            Therapy by Expert</h2>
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
                                    <h3>Donec Quis felis</h3>
                                    <p>Lorem ipsum is simply free text amet, pass of consect notted.</p>
                                </div>
                            </li>
                            <li>
                                <div class="icon">
                                    <span class="icon-right-arrow"></span>
                                </div>
                                <div class="content">
                                    <h3>Better Help Therapy</h3>
                                    <p>Lorem ipsum is simply free text amet, pass of consect notted.</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="faq-one__right">
                    <div class="accrodion-grp" data-grp-name="faq-one-accrodion">
                        <div class="accrodion">
                            <div class="accrodion-title">
                                <h4>Is Better Help Therapy Right for You?</h4>
                            </div>
                            <div class="accrodion-content">
                                <div class="inner">
                                    <p>There are many variations of passages of available but the have suffered
                                        alteration in that some form by injected.</p>
                                </div><!-- /.inner -->
                            </div>
                        </div>
                        <div class="accrodion  active">
                            <div class="accrodion-title">
                                <h4>What are the Different Types of Psychotherapy?</h4>
                            </div>
                            <div class="accrodion-content">
                                <div class="inner">
                                    <p>There are many variations of passages of available but the have suffered
                                        alteration in that some form by injected.</p>
                                </div><!-- /.inner -->
                            </div>
                        </div>
                        <div class="accrodion">
                            <div class="accrodion-title">
                                <h4>What is a Psychological Evaluation?</h4>
                            </div>
                            <div class="accrodion-content">
                                <div class="inner">
                                    <p>There are many variations of passages of available but the have suffered
                                        alteration in that some form by injected.</p>
                                </div><!-- /.inner -->
                            </div>
                        </div>
                        <div class="accrodion">
                            <div class="accrodion-title">
                                <h4>You have Difficulty Sustaining your Attention?</h4>
                            </div>
                            <div class="accrodion-content">
                                <div class="inner">
                                    <p>There are many variations of passages of available but the have suffered
                                        alteration in that some form by injected.</p>
                                </div><!-- /.inner -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--FAQ End-->

<!--Blog Four Start-->
<section class="blog-four">
    <div class="container">
        <div class="section-title section-title--home-five text-center">
            <span class="section-title__tagline"><span class="section-title__tagline__icon"><i class="delogis-icons-two-brain"></i></span>Article</span>
            <h2 class="section-title__title">Latest News & Articles <br>From the Blog</h2>
        </div>
        <div class="row gutter-y-30">
            <!--Blog Start-->
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="00ms">
                <div class="blog-four__single">
                    <div class="blog-four__single__image">
                        <img src="assets/images/blog/blog-4-1.jpg" alt="Aradhya Health Center">
                        <a href="blog-details.html" class="blog-four__single__image__link"></a>
                    </div>
                    <div class="blog-four__single__content">
                        <div class="blog-four__single__date"><span>09</span>Jan</div>
                        <div class="blog-four__single__comment">
                            <span class="fas fa-comments"></span><a href="blog-details.html">2 Comments</a>
                        </div>
                        <h3 class="blog-four__single__title"><a href="blog-details.html">5 Essential Tips for
                                Managing Over whelming Situations</a></h3>
                    </div>
                    <a class="blog-four__single__rm" href="blog-details.html">Read More<span class="delogis-icons-two-right-arrow"></span></a>
                </div>
            </div>
            <!--Blog End-->
            <!--Blog Start-->
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="100ms">
                <div class="blog-four__single">
                    <div class="blog-four__single__image">
                        <img src="assets/images/blog/blog-4-2.jpg" alt="Aradhya Health Center">
                        <a href="blog-details.html" class="blog-four__single__image__link"></a>
                    </div>
                    <div class="blog-four__single__content">
                        <div class="blog-four__single__date"><span>13</span>Apr</div>
                        <div class="blog-four__single__comment">
                            <span class="fas fa-comments"></span><a href="blog-details.html">2 Comments</a>
                        </div>
                        <h3 class="blog-four__single__title"><a href="blog-details.html">5 Things to Remember
                                When You Can't Take it Anymore</a></h3>
                    </div>
                    <a class="blog-four__single__rm" href="blog-details.html">Read More<span class="delogis-icons-two-right-arrow"></span></a>
                </div>
            </div>
            <!--Blog End-->
            <!--Blog Start-->
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="200ms">
                <div class="blog-four__single">
                    <div class="blog-four__single__image">
                        <img src="assets/images/blog/blog-4-3.jpg" alt="Aradhya Health Center">
                        <a href="blog-details.html" class="blog-four__single__image__link"></a>
                    </div>
                    <div class="blog-four__single__content">
                        <div class="blog-four__single__date"><span>10</span>Mar</div>
                        <div class="blog-four__single__comment">
                            <span class="fas fa-comments"></span><a href="blog-details.html">2 Comments</a>
                        </div>
                        <h3 class="blog-four__single__title"><a href="blog-details.html">See What is an ‘Energy
                                and How to Protect Yourself</a></h3>
                    </div>
                    <a class="blog-four__single__rm" href="blog-details.html">Read More<span class="delogis-icons-two-right-arrow"></span></a>
                </div>
            </div>
            <!--Blog End-->
        </div>
    </div>
</section>
<!--Blog Four End-->


<?php
$content = ob_get_clean();
require 'layout.php';
?>