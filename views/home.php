<?php
    $boosters = $data['boosters'] ?? [];
    $cards = $data['cards'] ?? [];
    $legendaryCards = [];

    foreach($cards as $card){
        if ($card['card_rarity']=='divine'){
            $legendaryCards[$card['card_type']][] = $card; 
        }
    }
?>
<h1>Bienvenue sur ZelGacha !</h1>
<p class="legend_page">Auras-tu la chance absolue ?</p>
<div class="home_content">
    <h2>Les cartes les plus rares à collectionner : </h2>
        <?php
            foreach($legendaryCards as $type => $cards):
                echo '<h3> Les '.htmlspecialchars($type).' : <h3>';
                echo '<div class='.$type.'>';
                echo '<div class="cards_home">';
                foreach($cards as $card):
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
                <?php endforeach?>
            </div>
        </div>
            <?php endforeach ?> 
  
    </div>
    <h2>Ouvre le booster de ton choix : </h2>
    <div class="boosters_home">
        <?php
            foreach ($boosters as $booster):
                $image = $booster['booster_image'];
                $name = $booster['booster_name'];
                $code = $booster['booster_code'];
        ?>
        <div class="booster">
            <h3><?= $name ?></h3>
            <a href="?page=ouvrir&booster=<?= $code ?>"><img src="assets/img/<?= $image ?>" alt="booster : <?= $name ?>" class="booster_img"></a>            
        </div>
        <?php endforeach ?>
    </div>
</div>
