<link rel="stylesheet" href="caroussellestylesheet.css">
<?php
require_once('connexion.php');

$stmt = $connexion->prepare(
    "SELECT * FROM livre ORDER BY dateajout DESC LIMIT 3"
);

$stmt->execute();
$livres = $stmt->fetchAll(PDO::FETCH_OBJ);

if (count($livres) > 0) {
?>

<div id="myCarousel" class="carousel slide" data-bs-ride="carousel">

    <div class="carousel-indicators">
        <?php foreach ($livres as $i => $livre) { ?>
            <button type="button"
                    data-bs-target="#myCarousel"
                    data-bs-slide-to="<?= $i ?>"
                    class="<?= $i == 0 ? 'active' : '' ?>"
                    aria-current="<?= $i == 0 ? 'true' : 'false' ?>"
                    aria-label="Image <?= $i + 1 ?>">
            </button>
        <?php } ?>
    </div>

    <div class="carousel-inner">

        <?php foreach ($livres as $i => $livre) { ?>

            <div class="carousel-item <?= $i == 0 ? 'active' : '' ?>">

                <img src="img/<?= htmlspecialchars($livre->photo) ?>"
                     class="d-block w-100"
                     alt="<?= htmlspecialchars($livre->titre) ?>"
                     style="height:500px; object-fit:contain;">

            </div>

        <?php } ?>

    </div>

    <button class="carousel-control-prev"
            type="button"
            data-bs-target="#myCarousel"
            data-bs-slide="prev">

        <span class="carousel-control-prev-icon"></span>
        <span class="visually-hidden">Précédent</span>

    </button>

    <button class="carousel-control-next"
            type="button"
            data-bs-target="#myCarousel"
            data-bs-slide="next">

        <span class="carousel-control-next-icon"></span>
        <span class="visually-hidden">Suivant</span>

    </button>

</div>

<?php
}
?>
