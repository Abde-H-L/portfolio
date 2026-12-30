<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Abderrahman Hachad Lebrini Portfolio</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<header>
    <nav>
        <a href="#about"><?= $t['nav_about'] ?></a>
        <a href="#skills"><?= $t['nav_skills'] ?></a>
        <a href="https://github.com/Abde-H-L" target="_blank" rel="noopener">GitHub</a>
        <a href="https://www.linkedin.com/in/TU_USUARIO" target="_blank" rel="noopener">LinkedIn</a>
        <span>
            <a href="?lang=en" class="<?= $lang === 'en' ? 'active' : '' ?>">EN</a> /
            <a href="?lang=es" class="<?= $lang === 'es' ? 'active' : '' ?>">ES</a>
        </span>
        <a class="cv" href="assets/cv.pdf" download><?= $t['nav_cv'] ?></a>
    </nav>
</header>
