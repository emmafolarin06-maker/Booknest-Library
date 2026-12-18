<?php
$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');

$navigation = [
    'index.php'       => 'Home',
    'about.php'       => 'About',
    'catalogue.php'   => 'Catalogue',
    'membership.php'  => 'Membership',
    'book-request.php'=> 'Book Request',
    'contact.php'     => 'Contact'
];

$documentTitle = isset($pageTitle) && $pageTitle !== ''
    ? $pageTitle . ' | BookNest Library'
    : 'BookNest Library';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Explore books, discover library services and request membership at BookNest Library.">

    <title><?= htmlspecialchars($documentTitle, ENT_QUOTES, 'UTF-8'); ?></title>

    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="site-header">
    <div class="header-container">

        <a href="index.php" class="logo" aria-label="BookNest Library home">
            <span>BookNest Library</span>
        </a>

        <button
            type="button"
            class="nav-toggle"
            id="navToggle"
            aria-label="Open navigation menu"
            aria-controls="mainNav"
            aria-expanded="false"
        >
            <span aria-hidden="true">&#9776;</span>
        </button>

        <nav class="main-nav" id="mainNav" aria-label="Main navigation">
            <?php foreach ($navigation as $file => $label): ?>
                <a
                    href="<?= htmlspecialchars($file, ENT_QUOTES, 'UTF-8'); ?>"
                    class="<?= $currentPage === $file ? 'active' : ''; ?>"
                    <?= $currentPage === $file ? 'aria-current="page"' : ''; ?>
                >
                    <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?>
                </a>
            <?php endforeach; ?>
        </nav>

    </div>
</header>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const menuButton = document.getElementById('navToggle');
    const navigation = document.getElementById('mainNav');

    if (!menuButton || !navigation) {
        return;
    }

    menuButton.addEventListener('click', function () {
        const isOpen = navigation.classList.toggle('open');

        menuButton.setAttribute('aria-expanded', String(isOpen));
        menuButton.setAttribute(
            'aria-label',
            isOpen ? 'Close navigation menu' : 'Open navigation menu'
        );
    });

    navigation.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
            navigation.classList.remove('open');
            menuButton.setAttribute('aria-expanded', 'false');
            menuButton.setAttribute('aria-label', 'Open navigation menu');
        });
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 768) {
            navigation.classList.remove('open');
            menuButton.setAttribute('aria-expanded', 'false');
            menuButton.setAttribute('aria-label', 'Open navigation menu');
        }
    });
});
</script>

<main class="site-main">
