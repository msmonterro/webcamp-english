<main class="page">
    <h2 class="page__heading"><?php echo $title; ?></h2>
    <p class="page__description">
        Your Ticket – We recommend saving it; you can also share it on social media.
    </p>

    <div class="virtual-ticket">
        <div class="ticket ticket--<?php echo strtolower($registration->package->name ?? ''); ?> ticket--access">
            <div class="ticket__content">
                <h4 class="ticket__logo">&#60;WebCamp /></h4>
                <p class="ticket__plan">
                    <?php echo $registration->package->name ?? 'No package'; ?>
                </p>
                <p class="ticket__name">
                    <?php echo $registration->user->first_name . " " . $registration->user->last_name; ?>
                </p>
            </div>

            <p class="ticket__code">
                <?php echo '#' . $registration->token; ?>
            </p>
        </div>
    </div>
</main>
