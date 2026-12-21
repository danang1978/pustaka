<!-- =========================================
EDIT USER
app/views/dashboard/users/edit.php
========================================= -->

<!DOCTYPE html>
<html lang="id">

<head>

<?php include '../app/views/layouts/head.php'; ?>

</head>

<body>

<div class="layout-container">

<?php include '../app/views/layouts/sidebar.php'; ?>

<div class="main-wrapper">

<?php include '../app/views/layouts/topbar.php'; ?>

<main class="content-area">

<div class="form-card">

<h2>
Edit User
</h2>

<form method="POST"

action="<?= base_url(
'user/update/' .
$user['id']
) ?>"

enctype="multipart/form-data">

<input type="hidden"
name="csrf_token"
value="<?= csrfToken() ?>">

<div class="form-group">

<label>
Fullname
</label>

<input type="text"
name="fullname"
class="form-control"

value="<?= $user['fullname'] ?>"

required>

</div>

<div class="form-group">

<label>
Username
</label>

<input type="text"
name="username"
class="form-control"

value="<?= $user['username'] ?>"

required>

</div>

<div class="form-group">

<label>
Email
</label>

<input type="email"
name="email"
class="form-control"

value="<?= $user['email'] ?>"

required>

</div>

<div class="form-group">

<label>
Password Baru
</label>

<input type="password"
name="password"
class="form-control">

<small>
Kosongkan jika tidak diubah
</small>

</div>

<div class="form-group">

<label>
Role
</label>

<select name="role_id"
class="form-control">

<option value="1"

<?= $user['role_id'] == 1
? 'selected'
: '' ?>>

Super Admin

</option>

<option value="2"

<?= $user['role_id'] == 2
? 'selected'
: '' ?>>

Admin

</option>

<option value="3"

<?= $user['role_id'] == 3
? 'selected'
: '' ?>>

Operator

</option>

<option value="4"

<?= $user['role_id'] == 4
? 'selected'
: '' ?>>

User

</option>

</select>

</div>

<div class="form-group">

<label>
Status
</label>

<select name="status"
class="form-control">

<option value="active"

<?= $user['status'] == 'active'
? 'selected'
: '' ?>>

Active

</option>

<option value="inactive"

<?= $user['status'] == 'inactive'
? 'selected'
: '' ?>>

Inactive

</option>

</select>

</div>

<div class="form-group">

<label>
Photo
</label>

<input type="file"
name="photo">

</div>

<?php if($user['photo']): ?>

<div class="form-preview">

<img src="<?= base_url(
'uploads/users/' .
$user['photo']
) ?>"

width="120">

</div>

<?php endif; ?>

<button type="submit"
class="btn-save">

Update User

</button>

</form>

</div>

</main>

</div>

</div>

<?php include '../app/views/layouts/admin_footer.php'; ?>

</body>
</html>