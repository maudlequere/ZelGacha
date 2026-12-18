<h1>Voici votre collection</h1>
<div class="cards">
    
<?php
    $cards = $data ?? [];
    foreach($cards as $card):
        $nb_copy = $card['nb_copy'];
        $card = $card['card'];
        $name = $card['card_name'];
        $point = $card['card_point'];
        $images = json_decode($card['card_images'], true);
        $description = $card['card_description'];
        $game = $card['card_game_name'];
        $number = $card['card_number'];
        $rarity = $card['card_rarity'];
        $type = $card['card_type'];
        if ($type=="personnage"){
            $unity = "pv";
        }
        else if ($type == "arme"){
            $unity = "atq";
        }
        else if ($type == "mob"){
            $unity = "bcl";
        }
        else {
            $unity = "multi";
        }
?>
    <div class="<?= $rarity ?> card">
        <div class="card_header">
            <h3><?= $name ?></h3>
            <p><?= $unity ?> <?= $point ?><img src="<?= $images['logo'] ?>" class="card_header_img" alt="type energie"></p>
        </div>
        <img src="<?= $images['card'] ?>" class="card_img" alt="image carte">
        <div class="card_content">
            <p class="card_description"><?= $description ?></p>        </div>
        <div class="card_footer">
            <p class="card_game"><?= $game ?></p>
            <p class="card_number">- n°<?= $number ?></p>
        </div>
    </div>
<?php endforeach ?>
<?php
    if (empty($cards)){
        if (isset($_SESSION['user_id'])){
            echo "<div class=\"collection_empty\">";
                echo "<p> Vous n'avez pas de cartes </p>";
                echo "<a href=\"?page=booster\" class=\"collection_empty_a\">Ouvrir booster </a>";
            echo "</div>";
        }
        else {
            echo "<div class=\"collection_empty\">";
                echo "<p> Vous n'êtes pas connecter </p>";
                echo "<a href=\"?page=connexion\" class=\"collection_empty_a\">Se connecter / Créer un compte </a>";
            echo "</div>";
        }
    }
?>
</div>
