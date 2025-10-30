<?php
    // Include the conferences section
    include_once __DIR__ . '/conferences.php';
?>

<!-- Summary Section -->
<section class="summary">
    <div class="summary__grid">
        <div <?php aos_animation(); ?> class="summary__block">
            <p class="summary__text summary__text--number"><?php echo $total_speakers; ?></p>
            <p class="summary__text">Speakers</p>
        </div>

        <div <?php aos_animation(); ?> class="summary__block">
            <p class="summary__text summary__text--number"><?php echo $total_conferences; ?></p>
            <p class="summary__text">Conferences</p>
        </div>

        <div <?php aos_animation(); ?> class="summary__block">
            <p class="summary__text summary__text--number"><?php echo $total_workshops; ?></p>
            <p class="summary__text">Workshops</p>
        </div>

        <div <?php aos_animation(); ?> class="summary__block">
            <p class="summary__text summary__text--number">500</p>
            <p class="summary__text">Attendees</p>
        </div>
    </div>
</section>

<!-- Speakers Section -->
<section class="speakers">
    <h2 class="speakers__heading">Speakers</h2>
    <p class="speakers__description">Meet our WebCamp experts</p>

    <div class="speakers__grid">
        <?php foreach($speakers as $speaker) { ?>
            <div <?php aos_animation(); ?> class="speaker">
                <picture>
                    <source srcset="img/speakers/<?php echo $speaker->image; ?>.webp" type="image/webp">
                    <source srcset="img/speakers/<?php echo $speaker->image; ?>.png" type="image/png">
                    <img class="speaker__image" loading="lazy" width="200" height="300" src="img/speakers/<?php echo $speaker->image; ?>.png" alt="Speaker Image">
                </picture>

                <div class="speaker__info">
                    <h4 class="speaker__name">
                        <?php echo $speaker->first_name . ' ' . $speaker->last_name; ?>
                    </h4>

                    <p class="speaker__location">
                        <?php echo $speaker->city . ', ' . $speaker->country; ?>
                    </p>

                    <!-- Social Media Links -->
                    <nav class="speaker-socials">
                        <?php $social = json_decode($speaker->social); ?>

                        <?php if(!empty($social->facebook)) { ?>
                            <a class="speaker-socials__link" rel="noopener noreferrer" target="_blank" href="<?php echo $social->facebook; ?>">
                                <span class="speaker-socials__hidden">Facebook</span>
                            </a> 
                        <?php } ?>

                        <?php if(!empty($social->twitter)) { ?>
                            <a class="speaker-socials__link" rel="noopener noreferrer" target="_blank" href="<?php echo $social->twitter; ?>">
                                <span class="speaker-socials__hidden">Twitter</span>
                            </a> 
                        <?php } ?> 

                        <?php if(!empty($social->youtube)) { ?>
                            <a class="speaker-socials__link" rel="noopener noreferrer" target="_blank" href="<?php echo $social->youtube; ?>">
                                <span class="speaker-socials__hidden">YouTube</span>
                            </a> 
                        <?php } ?> 

                        <?php if(!empty($social->instagram)) { ?>
                            <a class="speaker-socials__link" rel="noopener noreferrer" target="_blank" href="<?php echo $social->instagram; ?>">
                                <span class="speaker-socials__hidden">Instagram</span>
                            </a> 
                        <?php } ?> 

                        <?php if(!empty($social->tiktok)) { ?>
                            <a class="speaker-socials__link" rel="noopener noreferrer" target="_blank" href="<?php echo $social->tiktok; ?>">
                                <span class="speaker-socials__hidden">TikTok</span>
                            </a> 
                        <?php } ?> 

                        <?php if(!empty($social->github)) { ?>
                            <a class="speaker-socials__link" rel="noopener noreferrer" target="_blank" href="<?php echo $social->github; ?>">
                                <span class="speaker-socials__hidden">GitHub</span>
                            </a>
                        <?php } ?> 
                    </nav>

                    <!-- Skills List -->
                    <ul class="speaker__skills-list">
                        <?php 
                            $tags = explode(',', $speaker->tags);
                            foreach($tags as $tag) { 
                        ?>
                            <li class="speaker__skill"><?php echo $tag; ?></li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
        <?php } ?>
    </div>
</section>

<!-- Map -->
<div id="map" class="map"></div>

<!-- Tickets Section -->
<section class="tickets">
    <h2 class="tickets__heading">Tickets & Pricing</h2>
    <p class="tickets__description">Choose your WebCamp ticket option</p>

    <div class="tickets__grid">
        <div <?php aos_animation(); ?> class="ticket ticket--in-person">
            <h4 class="ticket__logo">&#60;WebCamp /></h4>
            <p class="ticket__plan">In-person</p>
            <p class="ticket__price">$199</p>
        </div>

        <div <?php aos_animation(); ?> class="ticket ticket--virtual">
            <h4 class="ticket__logo">&#60;WebCamp /></h4>
            <p class="ticket__plan">Virtual</p>
            <p class="ticket__price">$49</p>
        </div>

        <div <?php aos_animation(); ?> class="ticket ticket--free">
            <h4 class="ticket__logo">&#60;WebCamp /></h4>
            <p class="ticket__plan">Free</p>
            <p class="ticekt__price">Free - $0</p>
        </div>
    </div>

    <div class="ticket__link-container">
        <a href="/packages" class="ticket__link">View Packages</a>
    </div>
</section>

