<?php require __DIR__ . '/includes/lang.php'; ?>
<?php $skills = require __DIR__ . '/data/skills.php'; ?>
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

        <?php foreach ($skills as $skill): ?>
            <details class="skill">
                <summary>
                    <strong><?= $skill['title'][$lang] ?></strong>
                    <span><?= $skill['text'][$lang] ?></span>
                </summary>

                <ul class="tags">
                    <?php foreach ($skill['tags'] as $tag): ?>
                        <li><?= $tag ?></li>
                    <?php endforeach; ?>
                </ul>

                <?php if (empty($skill['projects'])): ?>
                    <p><?= $t['soon'] ?></p>
                <?php endif; ?>

                <?php foreach ($skill['projects'] as $project): ?>
                    <article class="project">
                        <h4><?= $project['name'] ?></h4>
                        <p><?= $project['text'][$lang] ?></p>

                        <?php foreach ($project['images'] as $image): ?>
                            <img src="assets/img/<?= $image ?>" alt="<?= $project['name'] ?>" loading="lazy">
                        <?php endforeach; ?>

                        <?php if (!empty($project['url'])): ?>
                            <a href="<?= $project['url'] ?>" target="_blank" rel="noopener"><?= $t['code'] ?></a>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </details>
        <?php endforeach; ?>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
