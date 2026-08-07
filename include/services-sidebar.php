    <div class="services-details__sidebar">
        <div class="services-details__services-list">
            <ul class="services-details__services list-unstyled">
                <?php foreach ($sidebar_services as $service): ?>
                    <li class="<?= ($currentPage == $service['link']) ? 'active' : ''; ?>">
                        <a href="<?= $service['link']; ?>">
                            <?= $service['title']; ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="banner-one">
            <div class="banner-one__bg" style="background-image: url(assets/images/backgrounds/banner-one-bg.png);"></div>
            <div class="banner-one__shape-1 float-bob-x">
                <img src="assets/images/shapes/banner-one-shape.png" alt="">
            </div>
            <h3 class="banner-one__title">
                Need Expert
                <br> Medical Care?
                <br> Contact Us
            </h3>
            <div class="banner-one__btn-box">
                <a href="contact-us.php" class="banner-one__btn thm-btn">Contact Now</a>
            </div>
        </div>
    </div>