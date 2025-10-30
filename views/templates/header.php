<header class="header">
    <div class="header__container">
        <nav class="header__navigation">
            <?php if(is_auth()) { ?>
                <a href="<?php echo is_admin() ? '/admin/dashboard' : '/complete-registration'; ?>" class="header__link">Admin</a>
                <form method="POST" action="/logout" class="header__form">
                    <input type="submit" value="Log Out" class="header__submit">
                </form>
            <?php } else { ?>
                <a href="/register" class="header__link">Register</a>
                <a href="/login" class="header__link">Log In</a>
            <?php } ?>
        </nav>

        <div class="header__content">
            <a href="/">
                <h1 class="header__logo">&#60;WebCamp /></h1>
            </a>

            <p class="header__text">October 5–6, 2023</p>
            <p class="header__text header__text--mode">Online – In Person</p>

            <a href="/register" class="header__button">Buy Pass</a>
        </div>
    </div>
</header>


<div class="navbar">
    <div class="navbar__content">
        <a href="/">
            <h2 class="navbar__logo">
                &#60;WebCamp />
            </h2>
        </a>
        <nav class="navigation">
            <a href="/devwebcamp" class="navigation__link <?php echo current_page('/devwebcamp') ? 'navigation__link--active' : ''; ?>">Event</a>
            <a href="/packages" class="navigation__link <?php echo current_page('/packages') ? 'navigation__link--active' : ''; ?>">Packages</a>
            <a href="/workshops-conferences" class="navigation__link <?php echo current_page('/workshops-conferences') ? 'navigation__link--active' : ''; ?>">Workshops / Conferences</a>
            <a href="/register" class="navigation__link <?php echo current_page('/register') ? 'navigation__link--active' : ''; ?>">Buy Pass</a>
        </nav>
    </div>
</div>
