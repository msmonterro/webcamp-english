<main class="auth">
    <h2 class="auth__heading"><?php echo $title; ?></h2>
    <p class="auth__text">Enter your new password</p> 

    <?php
        require_once __DIR__ . '/../templates/alerts.php';
    ?>

    <?php if($valid_token) { ?>
        <form method="POST" class="form">
            <div class="form__field">
                <label for="password" class="form__label">New Password</label>
                <input
                    type="password"
                    class="form__input"
                    placeholder="Your New Password"
                    id="password"
                    name="password"
                >
            </div>

            <input type="submit" class="form__submit" value="Save Password">
        </form>
    <?php } ?>

    <div class="actions">
        <a href="/login" class="actions__link">Already have an account? Log In</a>
        <a href="/register" class="actions__link">Don't have an account yet? Sign up</a>
    </div>
</main>
