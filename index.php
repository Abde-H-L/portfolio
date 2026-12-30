<?php require __DIR__ . '/includes/lang.php'; ?>
<?php require __DIR__ . '/includes/header.php'; ?>

<main>
    <section id="home">
        <h1>Abderrahman Hachad Lebrini</h1>
        <p class="hero-text"><?= $t['hero_text'] ?></p>
        <p class="hero-looking"><?= $t['hero_looking'] ?></p>

        <div class="bubbles">
            <a href="#about"><?= $t['nav_about'] ?></a>
            <a href="#skills"><?= $t['nav_skills'] ?></a>
            <a href="#contact"><?= $t['nav_contact'] ?></a>
        </div>
    </section>

    <section id="about">
        <h2><?= $t['about'] ?></h2>
        <p class="about-text"><?= $t['about_text'] ?></p>

        <h3><?= $t['languages'] ?></h3>
        <ul class="languages">
            <?php foreach ($t['language_list'] as $name => $level): ?>
            <li><strong><?= $name ?></strong> <span><?= $level ?></span></li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section id="skills">
        <h2><?= $t['skills'] ?></h2>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
