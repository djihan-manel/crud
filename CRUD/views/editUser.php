<link rel="stylesheet" href="assets/css/style.css">

<div class="container">
<h2>تعديل المستخدم</h2>

<form method="POST">
    <input type="hidden" name="id" value="<?= $data['id'] ?>">
    <input type="email" name="email" value="<?= $data['email'] ?>" required>
    <button>تعديل</button>
</form>
</div>
