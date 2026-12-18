<h1>Wiki : </h1>
<p class="legend_page">Quel sera la prochaine carte que tu auras ?</p>
<div class="cards">
<?php
    $cards = $data ?? [];
    foreach ($cards as $card) :
        $name = htmlspecialchars($card['card_name']);
        $point = htmlspecialchars($card['card_point']);
        $images = json_decode($card['card_images'], true);
        $description = htmlspecialchars($card['card_description']);
        $game = htmlspecialchars($card['card_game_name']);
        $number = htmlspecialchars($card['card_number']);
        $rarity = htmlspecialchars($card['card_rarity']);
        $type = htmlspecialchars($card['card_type']);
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
            <p><?= $unity ?> <?= $point ?><img src="<?= htmlspecialchars($images['logo']) ?>" class="card_header_img" alt="type energie"></p>
        </div>
        <img src="<?= htmlspecialchars($images['card']) ?>" class="card_img" alt="image carte">
        <div class="card_content">
            <p class="card_description"><?= $description ?></p>        
        </div>
        <div class="card_footer">
            <p class="card_game"><?= $game ?></p>
            <p class="card_number">- n°<?= $number ?></p>
        </div>
    </div> 
<?php endforeach ?>
</div>