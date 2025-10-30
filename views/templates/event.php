<div class="event swiper-slide">
    <p class="event__time"><?php echo $event->time->time; ?></p>

    <div class="event__info">
        <h4 class="event__name"><?php echo $event->name; ?></h4>
        <p class="event__intro"><?php echo $event->description; ?></p>

        <div class="event__author-info">
            <picture>
                <source srcset="img/speakers/<?php echo $event->speaker->image; ?>.webp" type="image/webp">
                <source srcset="img/speakers/<?php echo $event->speaker->image; ?>.png" type="image/png">
                <img class="event__speaker-image"
                     loading="lazy"
                     width="200"
                     height="300"
                     src="img/speakers/<?php echo $event->speaker->image; ?>.png"
                     alt="Speaker Image">
            </picture>

            <p class="event__author-name">
                <?php echo $event->speaker->first_name . " " . $event->speaker->last_name; ?>
            </p>
        </div>
    </div>
</div>
