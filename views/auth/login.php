<main class="auth">
    <h2 class="auth__heading"><?php echo $titulo; ?></h2>
    <p class="auth__texto">Log in to Webcamp</p> 

    <?php 
        require_once __DIR__ . '/../templates/alertas.php';
    ?>

    <form method="POST" action="/login" class="formulario">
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

        <div class="formulario__campo">
            <label for="password" class="formulario__label">Password</label>
            <input
                type="password"
                class="formulario__input"
                placeholder="Your Password"
                id="password"
                name="password"
            >
        </div>

        <input type="submit" class="formulario__submit" value="Log In">
    </form>

    <div class="acciones">
        <a href="/registro" class="acciones__enlace">Don't have an account yet? Get one</a>
        <a href="/olvide" class="acciones__enlace">Forgot your Password?</a>
    </div>
</main>
