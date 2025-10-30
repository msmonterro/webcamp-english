<h2 class="dashboard__heading"><?php echo $title; ?></h2>

<div class="dashboard__button-container">
    <a class="dashboard__button" href="/admin/speakers">
        <i class="fa-solid fa-circle-arrow-left"></i>
        Back
    </a>
</div>

<div class="dashboard__form">
    <?php 
        include_once __DIR__ . './../../templates/alerts.php';
    ?>

    <form method="POST" enctype="multipart/form-data" class="form">
        <?php include_once __DIR__ . '/form.php'; ?>

        <input class="form__submit form__submit--update" type="submit" value="Update Speaker">
    </form>
</div>
