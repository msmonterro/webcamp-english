<h2 class="dashboard__heading"><?php echo $title; ?></h2>

<main class="blocks">
    <div class="blocks__grid">
        <!-- Latest Registrations -->
        <div class="block">
            <h3 class="block__heading">Latest Registrations</h3>

            <?php if (!empty($registrations)) { ?>
                <?php foreach ($registrations as $registration) { ?>
                    <div class="block__content">
                        <p class="block__text">
                            <?php 
                                if (!empty($registration->user)) {
                                    echo $registration->user->first_name . " " . $registration->user->last_name;
                                } else {
                                    echo "Unknown user";
                                }
                            ?>
                        </p>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <p class="block__text">No registrations yet.</p>
            <?php } ?>
        </div>

        <!-- Income -->
        <div class="block">
            <h3 class="block__heading">Total Income</h3>
            <p class="block__text--amount">
                $ <?php echo number_format($revenue, 2); ?>
            </p>
        </div>

        <!-- Events with Fewest Available Spots -->
        <div class="block">
            <h3 class="block__heading">Events With Fewest Available Spots</h3>

            <?php if (!empty($least_available)) { ?>
                <?php foreach ($least_available as $event) { ?>
                    <div class="block__content">
                        <p class="block__text">
                            <?php echo $event->name . " - " . $event->available . " Available"; ?>
                        </p>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <p class="block__text">No event data available.</p>
            <?php } ?>
        </div>

        <!-- Events with Most Available Spots -->
        <div class="block">
            <h3 class="block__heading">Events With Most Available Spots</h3>

            <?php if (!empty($most_available)) { ?>
                <?php foreach ($most_available as $event) { ?>
                    <div class="block__content">
                        <p class="block__text">
                            <?php echo $event->name . " - " . $event->available . " Available"; ?>
                        </p>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <p class="block__text">No event data available.</p>
            <?php } ?>
        </div>
    </div>
</main>
