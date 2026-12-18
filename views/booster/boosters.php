<?php
    $boosters = $data ?? [];
?>
<h1>Teste ta chance !</h1>
<p class="legend_page">Trouveras-tu les plus rares ?</p>
<h2>Ouvre le booster de ton choix : </h2>
<div class="boosters">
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
