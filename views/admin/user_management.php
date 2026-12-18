<?php
    $user = $data ?? [];
    $role = "";
    if (isset($_GET['id'])){
        $username = $user['user_username'];
        $email = $user['user_email'];
        $role = $user['user_role'];
    }
?>
<form action="?page=gestion&modify=user" method="POST">
    <input type="hidden" value="<?= $_GET['id'] ?? "" ?>" name="user_id">
    <fieldset>
        <legend>Utilisateur <?= $username ?? "" ?></legend>
        <label for="username">
            Identifiant :
                <input type="text" name="user_username" id="username" value="<?= $username ?? "" ?>">
        </label>
        <label for="email">
            Email : 
            <input type="text" name="user_email" id="email" value="<?= $email ?? "" ?>">
        </label>
        <label for="role">
            Rôle :
            <select name="user_role" id="role">
                <option value="USER" <?= $role === "USER" ? 'selected' : "" ?>>Utilisateur</option>
                <option value="ADMIN" <?= $role === "ADMIN" ? 'selected' : "" ?>>Administrateur</option>
            </select>
        </label>
    </fieldset>
    <button class="user_form_btn">Modifier</button>
</form>
