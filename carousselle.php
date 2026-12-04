
<?php
    require_once('connexion.php');

    $stmt = $connexion->prepare('SELECT * FROM livre ORDER BY dateajout DESC LIMIT 3');
    $stmt->setFetchMode(PDO::FETCH_OBJ);
    $stmt->execute();

    echo '<div id="myCarousel" class="carousel slide" data-ride="carousel">

            <!-- Indicators -->
            <ol class="carousel-indicators">
                <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
                <li data-target="#myCarousel" data-slide-to="1"></li>
                <li data-target="#myCarousel" data-slide-to="2"></li>
            </ol>

            <div class="carousel-inner">';

    $i = 0;

    while($energ = $stmt->fetch()) {

        if($i == 0) {
            echo '<div class="item active">';
        } else {
            echo '<div class="item">';
        }

        echo '<img src="img/'.$energ->photo.'"
                   alt="image de '.$energ->titre.'"
                   style="height: 350px; margin: auto;">';

        echo '</div>';

        $i++;
    }

    echo '</div>

            <!-- Left and right controls -->
            <a class="left carousel-control" href="#myCarousel" data-slide="prev">
                <span class="glyphicon glyphicon-chevron-left"></span>
                <span class="sr-only">Previous</span>
            </a>

            <a class="right carousel-control" href="#myCarousel" data-slide="next">
                <span class="glyphicon glyphicon-chevron-right"></span>
                <span class="sr-only">Next</span>
            </a>

        </div>';
?>
