<?php
    $card = $data ?? [];
    $rarity = "";
    $type = "";
    if (isset($_GET['id'])){
        $id = intval($_GET['id']);
        $name = $card['card_name'];
        $point = $card['card_point'];
        $images = json_decode($card['card_images'], true);
        $description = $card['card_description'];
        $game = $card['card_game_name'];
        $number = intval($card['card_number']);
        $rarity = $card['card_rarity'];
        $code = $card['booster_code'];
        $type = $card['card_type'];
        echo '<form action="?page=gestion&modify=card" method="POST">';
        echo '<input type="hidden" value="'.$id.'" name="card_id">';
    }
    else{
        echo '<form action="?page=gestion&action=create" method="POST">';
    }
?>

    <fieldset>  
        <legend> Header de la carte </legend>
        <label for="name">
            Nom de la carte :
            <input type="text" name="card_name" id="name" value="<?= $name ?? "" ?>">
        </label>
        <label for="point">
            Points :
            <input type="number" name="card_point" id="point" value="<?= $point ?? "" ?>">
        </label>
    </fieldset>  
    <fieldset>
        <legend>Contenu de la carte </legend>
        <label for="logo">
            Lien du logo :
            <input type="text" name="card_logo" id="logo" value="<?= $images['logo'] ?? "" ?>">
        </label>
        <label for="image">
            Lien du image :
            <input type="text" name="card_image" id="image" value="<?= $images['card'] ?? "" ?>">
        </label>
        <label for="description">
            Description :
            <textarea name="card_description" id="description" value="<?= $description ?? "" ?>">
                <?= $description ?? "" ?>
            </textarea>
        </label>
    </fieldset>
    <fieldset>
        <legend> Footer de la carte</legend>
        <label for="game">
            Jeu :
            <input type="text" name="card_game_name" id="game" value="<?= $game ?? "" ?>">
        </label>
        <label for="number">
            Numéro de carte :
            <input type="number" name="card_number" id="number" value="<?= $number ?? "" ?>">
        </label>    
        <label for="rarity">
            Rareté :
            <select name="card_rarity" id="rarity">
                <option value="divine" <?= $rarity ==="divine" ? 'selected' : "" ?>>Divine</option>
                <option value="legendaire" <?= $rarity === "legendaire" ? 'selected' : "" ?>>Légendaire</option>
                <option value="commune"<?= $rarity === "commune" ? 'selected' : "" ?>>Commune</option>
            </select>
        </label>
        <label for="code">
            Code du booster :
            <input type="text" name="booster_code" id="code" value="<?= $code ?? "" ?>">
        </label>
        <label for="type">
            Type :
            <select name="card_type" id="type">
                <option value="personnage" <?= $type ==="personnage" ? 'selected' : "" ?>>Personnage</option>
                <option value="mob" <?= $type === "mob" ? 'selected' : "" ?>>Mob</option>
                <option value="arme"<?= $type === "arme" ? 'selected' : "" ?>>Arme</option>
                <option value="lieu"<?= $type === "lieu" ? 'selected' : "" ?>>Lieu</option>
            </select>
        </label>    
    </fieldset>
    <?php 
        if ($_GET['action']=="modifyCard"){
            echo "<button class=\"card_form_btn\"> Modifier </button>";
        }
        else {
            echo "<button class=\"card_form_btn\"> Créer </button>";
        }
    ?>
</form>