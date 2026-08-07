<?php
ob_start();
?>

<section class="page-header">
    <div class="page-header-bg" style="background-image: url(assets/images/backgrounds/breadcrumb.png)">
    </div>
    <div class="container">
        <div class="page-header__inner">
            <h2>Contact us</h2>
            <ul class="thm-breadcrumb list-unstyled">
                <li><a href="index.php">Home</a></li>
                <li><span>/</span></li>
                <li>Contact Us</li>
            </ul>
        </div>
    </div>
</section>

<!--Contact Page Start-->
<section class="contact-page">
    <div class="container">

        <div class="section-title section-title--home-five text-center">
            <span class="section-title__tagline">
                <span class="section-title__tagline__icon">
                    <i class="bi bi-images"></i>
                </span>
                Contact with Us
            </span>

            <h2 class="section-title__title">
                Feel Free to Get in Touch with us
            </h2>
        </div>
        <div class="row">
            <div class="col-xl-5">
                <div class="contact-details">
                    <div class="contact-details__inner">
                        <div class="contact-details__inner-content">
                            <div class="contact-details__shape-1 float-bob-y">
                                <img src="assets/images/shapes/contact-details-shape-1.png" alt="">
                            </div>

                            <ul class="list-unstyled contact-details__list">

                                <li>
                                    <div class="icon">
                                        <span class="icon-help"></span>
                                    </div>
                                    <div class="content">
                                        <p>Call Us</p>
                                        <h4>
                                            <a href="tel:+917342530766">+91 73425 30766</a><br>
                                            <a href="tel:+919109530766">+91 91095 30766</a>
                                        </h4>
                                    </div>
                                </li>

                                <!-- <li>
                                    <div class="icon">
                                        <span class="icon-mailbox"></span>
                                    </div>
                                    <div class="content">
                                        <p>Email Us</p>
                                        <h4>
                                            <a href="mailto:info@aradhyahealthcentre.com">
                                                info@aradhyahealthcentre.com
                                            </a>
                                        </h4>
                                    </div>
                                </li> -->

                                <li>
                                    <div class="icon">
                                        <span class="icon-maps-and-flags"></span>
                                    </div>
                                    <div class="content">
                                        <p>Visit Centre</p>
                                        <h4>
                                            <a href="https://maps.app.goo.gl/2HDUCawj8vxfjBvJ7" target="_blank">
                                                28/1 daishara maidan near hotel Surana palace in front of mukhiya nursing home ujjain 456010
                                            </a>
                                        </h4>
                                    </div>
                                </li>

                                <!-- <li>
                                    <div class="contact-details__social">
                                        <a href="#"><i class="fab fa-facebook"></i></a>
                                        <a href="#"><i class="fab fa-instagram"></i></a>
                                        <a href="#"><i class="fab fa-youtube"></i></a>
                                        <a href="#"><i class="fab fa-linkedin"></i></a>
                                    </div>
                                </li> -->

                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-7">
                <div class="contact-page__form-box">
                    <form id="contactForm" class="contact-page__form">
                        <div class="row">
                            <div class="col-xl-6 col-lg-6">
                                <div class="contact-page__form-input-box">
                                    <input type="text" id="cname" placeholder="Your Name">
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6">
                                <div class="contact-page__form-input-box">
                                    <input type="email" id="cemail" placeholder="Email">
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6">
                                <div class="contact-page__form-input-box">
                                   <input type="text" id="cphone" placeholder="Phone">
                                </div>
                            </div>

                            <div class="col-xl-6 col-lg-6">
                                <div class="contact-page__form-input-box">
                                    <input type="text" id="csubject" placeholder="Subject">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xl-12">
                                <div class="contact-page__form-input-box text-message-box">
                                   <textarea id="cmessage" placeholder="Write Message"></textarea>
                                </div>
                                <div class="contact-page__form-btn-box">
                                    <button type="button" onclick="sendContact()" class="thm-btn contact-page__form-btn">Send a Message</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</section>
<!--Contact Page End-->

<!--Google Map Two Start-->
<section class="google-map-two">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3665.852844531634!2d75.74448819999999!3d23.248441399999997!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3963759e8ffb5b61%3A0x6173704fc0c20784!2sAaradhya%20Health%20Centre!5e0!3m2!1sen!2sin!4v1786081476966!5m2!1sen!2sin"
        class="google-map__two" allowfullscreen="">
    </iframe>
</section>
<!--Google Map Two End-->





<?php
$content = ob_get_clean();
require 'layout.php';
?>