<link rel="stylesheet" href="assets/css/style.css">

<div class="container">
<h2>CRUD Users</h2>

<a href="index.php?page=addUser">➕ إضافة مستخدم</a>

<table>
<tr>
    <th>ID</th>
    <th>Email</th>
    <th>Actions</th>
</tr>

<?php foreach($users as $u): ?>
<tr>
    <td><?= $u['id'] ?></td>
    <td><?= $u['email'] ?></td>
    <td class="actions">
        <a href="index.php?page=editUser&id=<?= $u['id'] ?>">✏️</a>
        <a href="index.php?page=deleteUser&id=<?= $u['id'] ?>">🗑️</a>
    </td>
</tr>
<?php endforeach; ?>
</table>
</div>
