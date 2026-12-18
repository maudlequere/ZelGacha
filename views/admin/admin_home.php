<h1>Administration : </h1>
<?php 
    if (isset($_SESSION['user_id']) && $_SESSION['user_role']=="ADMIN"):
?>
<a href="?page=admin&action=createCard">Créer une carte </a>
<table class="table_cards">
  <caption>Liste de toutes les cartes</caption>
  <thead>
    <tr>
      <th>Nom</th>
      <th>Points</th>
      <th>Jeu</th>
      <th>Numéro</th>
      <th>Rareté</th>
      <th>Booster</th>
      <th>Type</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
<?php
    $cards = $data['cards'] ?? [];
    foreach ($cards as $card) :
        $id = $card['card_id'];
        $name = htmlspecialchars($card['card_name']);
        $point = htmlspecialchars($card['card_point']);
        $game = htmlspecialchars($card['card_game_name']);
        $number = htmlspecialchars($card['card_number']);
        $rarity = htmlspecialchars($card['card_rarity']);
        $booster = htmlspecialchars($card['booster_code']);
        $type = htmlspecialchars($card['card_type']);
?>
    <tr>
        <td><?= $name ?></td>
        <td><?= $point ?></td>
        <td><?= $game ?></td>
        <td><?= $number ?></td>
        <td><?= $rarity ?></td>
        <td><?= $booster ?></td>
        <td><?= $type ?></td>
        <td>
            <a href="?page=admin&action=modifyCard&id=<?= $id ?>" title="Modifier"><img src="https://cdn-icons-png.flaticon.com/128/15767/15767808.png" alt="modifier" class="table_img_a"></a>
            <a href="?page=admin&action=deleteCard&id=<?= $id ?>" title="Supprimer" onclick="return confirm('Supprimer la carte <?= $name ?>')"><img src="https://cdn-icons-png.flaticon.com/128/70/70287.png" alt="supprimer" class="table_img_a"></a>
        </td>
    </tr>
<?php endforeach ?>>
    </tbody>
</table>
<table class="table_users">
  <caption>Liste de tous les utilisateurs</caption>
  <thead>
    <tr>
      <th>Pseudo</th>
      <th>Email</th>
      <th>Role</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
<?php
    $users = $data['users'] ?? [];
    foreach ($users as $user) :
        $id = $user['user_id'];
        $username = $user['user_username'];
        $email = $user['user_email'];
        $role = $user['user_role'];
?>
    <tr>
        <td><?= $username ?></td>
        <td><?= $email ?></td>
        <td><?= $role ?></td>
        <td>
            <a href="?page=admin&action=modifyUser&id=<?= $id ?>" title="Modifier"><img src="https://cdn-icons-png.flaticon.com/128/15767/15767808.png" alt="modifier" class="table_img_a"></a>
            <a href="?page=admin&action=deleteUser&id=<?= $id ?>" title="Supprimer" onclick="confirm('Supprimer le profil de <?= $username ?>')"><img src="https://cdn-icons-png.flaticon.com/128/70/70287.png" alt="supprimer" class="table_img_a"></a>
        </td>
    </tr>
<?php endforeach ?>
    </tbody>
</table>
<?php endif ?>
<?php 
    if (empty($_SESSION['user_id']) || $_SESSION['user_role']!=="ADMIN"){
        echo "Vous n'avez pas les droits pour accéder à cet onglet !";
    }
?>