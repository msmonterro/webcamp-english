<main class="schedule">
    <h2 class="schedule__heading">Workshops & Conferences</h2>
    <p class="schedule__description">Workshops and conferences led by web development experts</p>

    <div class="events">
        <h3 class="events__heading">&lt;Conferences /></h3>
        <p class="events__date">Friday, October 5</p>

        <div class="events__list slider swiper">
            <div class="swiper-wrapper">
                <?php if(!empty($events['conferences_fri'])) { ?>
                    <?php foreach($events['conferences_fri'] as $event) { ?>
                         <?php include __DIR__ . '../../templates/event.php'; ?>
                    <?php } ?>
                <?php } ?>
            </div>

            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>

        <p class="events__date">Saturday, October 6</p>

        <div class="events__list slider swiper">
            <div class="swiper-wrapper">
                <?php if(!empty($events['conferences_sat'])) { ?>
                    <?php foreach($events['conferences_sat'] as $event) { ?>
                        <?php include __DIR__ . '../../templates/event.php'; ?>
                    <?php } ?>
                <?php } ?>
            </div>

            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </div>

    <div class="events events--workshops">
        <h3 class="events__heading">&lt;Workshops /></h3>
        <p class="events__date">Friday, October 5</p>

        <div class="events__list slider swiper">
            <div class="swiper-wrapper">
                <?php if(!empty($events['workshops_fri'])) { ?>
                    <?php foreach($events['workshops_fri'] as $event) { ?>
                        <?php include __DIR__ . '../../templates/event.php'; ?>
                    <?php } ?>
                <?php } ?>
            </div>

            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>

        <p class="events__date">Saturday, October 6</p>

        <div class="events__list slider swiper">
            <div class="swiper-wrapper">
                <?php if(!empty($events['workshops_sat'])) { ?>
                    <?php foreach($events['workshops_sat'] as $event) { ?>
                        <?php include __DIR__ . '../../templates/event.php'; ?>
                    <?php } ?>
                <?php } ?>
            </div>

            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </div>
</main>
