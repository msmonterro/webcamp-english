<main class="auth">
    <h2 class="auth__heading"><?php echo $titulo; ?></h2>
    <p class="auth__texto">Enter your new password</p> 

    <?php
        require_once __DIR__ . '/../templates/alertas.php';
    ?>

    <?php if($token_valido) { ?>
        <form method="POST" class="formulario">
            <div class="formulario__campo">
                <label for="password" class="formulario__label">New Password</label>
                <input
                    type="password"
                    class="formulario__input"
                    placeholder="Your New Password"
                    id="password"
                    name="password"
                >
            </div>

            <input type="submit" class="formulario__submit" value="Save Password">
        </form>
    <?php } ?>

    <div class="acciones">
        <a href="/login" class="acciones__enlace">Already have an account? Log In</a>
        <a href="/registro" class="acciones__enlace">Don't have an account yet? Get one</a>
    </div>
</main>
