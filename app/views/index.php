<?php
// Variables attendues : $users, $categories, $objets, $userobjets
?>
<h1>Tableaux de données</h1>

<h2>Utilisateurs</h2>
<table border="1" cellpadding="6" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach (($users ?? []) as $u): ?>
            <tr>
                <td><?php echo htmlspecialchars($u['id']); ?></td>
                <td><?php echo htmlspecialchars($u['username']); ?></td>
                <td><?php echo htmlspecialchars($u['email']); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h2>Catégories d'objets</h2>
<table border="1" cellpadding="6" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach (($categories ?? []) as $c): ?>
            <tr>
                <td><?php echo htmlspecialchars($c['id']); ?></td>
                <td><?php echo htmlspecialchars($c['nom']); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h2>Objets</h2>
<table border="1" cellpadding="6" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Catégorie ID</th>
            <th>Nom</th>
            <th>Image</th>
            <th>Description</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach (($objets ?? []) as $o): ?>
            <tr>
                <td><?php echo htmlspecialchars($o['id']); ?></td>
                <td><?php echo htmlspecialchars($o['id_categorie']); ?></td>
                <td><?php echo htmlspecialchars($o['nom']); ?></td>
                <td><?php echo htmlspecialchars($o['image']); ?></td>
                <td><?php echo htmlspecialchars($o['description']); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h2>Relations utilisateur → objet</h2>
<table border="1" cellpadding="6" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>ID Utilisateur</th>
            <th>ID Objet</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach (($userobjets ?? []) as $uo): ?>
            <tr>
                <td><?php echo htmlspecialchars($uo['id']); ?></td>
                <td><?php echo htmlspecialchars($uo['id_user']); ?></td>
                <td><?php echo htmlspecialchars($uo['id_objet']); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>