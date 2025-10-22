<main class="auth">
    <h2 class="auth__heading"><?php echo $titulo; ?></h2>
    <p class="auth__texto">Recover your access to Webcamp</p> 

    <?php
        require_once __DIR__ . '/../templates/alertas.php';
    ?>

    <form method="POST" action="/olvide" class="formulario">
        <div class="formulario__campo">
            <label for="email" class="formulario__label">Email</label>
            <input
                type="email"
                class="formulario__input"
                placeholder="Your Email"
                id="email"
                name="email"
            >
        </div>

        <input type="submit" class="formulario__submit" value="Send Instructions">
    </form>

    <div class="acciones">
        <a href="/login" class="acciones__enlace">Already have an account? Log In</a>
        <a href="/registro" class="acciones__enlace">Don't have an account yet? Get one</a>
    </div>
</main>
