<h2 class="page__heading"><?php echo $title; ?></h2>
<p class="page__description">Choose up to 5 events to attend in person.</p>

<div class="events-registration">
    <main class="events-registration__list">
        <h3 class="events-registration__heading--conferences">&lt;Conferences /></h3>
        <p class="events-registration__date">Friday, October 5</p>

        <div class="events-registration__grid">
            <?php foreach($events['conferences_f'] as $event) { ?>
                <?php include __DIR__ . '/event.php'; ?>
            <?php } ?>
        </div>

        <p class="events-registration__date">Saturday, October 6</p>
        <div class="events-registration__grid">
            <?php foreach($events['conferences_s'] as $event) { ?>
                <?php include __DIR__ . '/event.php'; ?>
            <?php } ?>
        </div>

        <h3 class="events-registration__heading--workshops">&lt;Workshops /></h3>
        <p class="events-registration__date">Friday, October 5</p>

        <div class="events-registration__grid events--workshops">
            <?php foreach($events['workshops_f'] as $event) { ?>
                <?php include __DIR__ . '/event.php'; ?>
            <?php } ?>
        </div>

        <p class="events-registration__date">Saturday, October 6</p>
        <div class="events-registration__grid events--workshops">
            <?php foreach($events['workshops_s'] as $event) { ?>
                <?php include __DIR__ . '/event.php'; ?>
            <?php } ?>
        </div>
    </main>

    <aside class="registration">
        <h2 class="registration__heading">Your Registration</h2>

        <div id="registration-summary" class="registration__summary"></div>

        <div class="registration__gift">
            <label for="gift" class="registration__label">Select a gift</label>
            <select id="gift" class="registration__select">
                <option value="">-- Select your gift --</option>
                <?php foreach($gifts as $gift) { ?>
                    <option value="<?php echo $gift->id; ?>"><?php echo $gift->name; ?></option>
                <?php } ?>
            </select>
        </div>

        <form id="registration" class="form">
            <div class="form__field">
                <input type="submit" class="form__submit form__submit--full" value="Register">
            </div>
        </form>
    </aside>
</div>
