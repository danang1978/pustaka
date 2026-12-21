<?php include '../app/views/frontend/layouts/header.php'; ?>

<?php

require_once '../app/controllers/HeroController.php';

$hero = new HeroController();

$hero->index();

?>

<?php include '../app/views/frontend/features.php'; ?>
<?php include '../app/views/frontend/ebook.php'; ?>

<?php include '../app/views/frontend/layouts/footer.php'; ?>