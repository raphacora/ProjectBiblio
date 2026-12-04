<?php
    require_once('connexion.php');
    $stmt = $connexion->prepare('SELECT * FROM livre ORDER BY dateajout DESC LIMIT 3');
    $stmt->setFetchMode(PDO::FETCH_OBJ);
    $stmt->execute();
    while($energ=$stmt->fetch()){
        echo "<img src=img/".$energ->photo." alt='image de .$energ->titre.', style=height: 80px;'>";
    }


?>



