<?php
require_once __DIR__ . '/data.php';
require_once __DIR__ . '/partials/paragraph.php';

$activePage  = $activePage  ?? 'index';
$activeTitle = $activeTitle ?? 'index';
?>
<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= htmlspecialchars($activeTitle) ?></title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>

<div class="layout">


    <section class="b b1">
        <div class="badge x"><?= htmlspecialchars($x) ?></div>
        <div class="b1-right">
            <?php
            if ($menuBlock === 1) { require __DIR__ . '/partials/menu.php'; }
            else { render_paragraphs($text1); }
            ?>
        </div>
    </section>


    <section class="b b2">
        <?php if ($activePage === 'world1'): ?>
            <ul>
                <?php foreach ($listUl as $li): ?>
                    <li><?= htmlspecialchars($li) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <?php render_paragraphs($text2); ?>
        <?php endif; ?>
    </section>

    <section class="b b3">
        <?php if ($activePage === 'world1'): ?>
            <?php require __DIR__ . '/partials/accordion_form.php'; ?>
        <?php elseif ($activePage === 'world2'): ?>
            <?php require __DIR__ . '/partials/accordion_view.php'; ?>
        <?php else: ?>
            <?php render_paragraphs($text3); ?>
        <?php endif; ?>
    </section>

    <section class="b b4">
        <?php require __DIR__ . '/partials/menu.php'; ?>
    </section>


    <section class="b b5">
        <?php if ($activePage === 'world3'): ?>
            <ul class="links">
                <?php foreach ($links as $lnk): ?>
                    <li><a href="<?= htmlspecialchars($lnk['href']) ?>" target="_blank" rel="noopener">
                            <?= htmlspecialchars($lnk['label']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <?php render_paragraphs($text5); ?>
        <?php endif; ?>
    </section>

    <section class="b b6">
        <?php if ($activePage === 'world4'): ?>
            <img src="<?= htmlspecialchars($imageSrc) ?>"
                 alt="<?= htmlspecialchars($imageAlt) ?>"
                 width="500" loading="lazy">
        <?php else: ?>
            <?php render_paragraphs($text6); ?>
        <?php endif; ?>
    </section>

    <section class="b b7">
        <?php if ($activePage === 'world5'): ?>
            <img src="<?= htmlspecialchars($imageSrc) ?>"
                 alt="<?= htmlspecialchars($imageAlt) ?>"
                 usemap="#<?= htmlspecialchars($useMapName) ?>"
                 width="500">
            <map name="<?= htmlspecialchars($useMapName) ?>">
                <?php foreach ($imageMapAreas as $a): ?>
                    <area shape="<?= htmlspecialchars($a['shape']) ?>"
                          coords="<?= htmlspecialchars($a['coords']) ?>"
                          href="<?= htmlspecialchars($a['href']) ?>"
                          alt="<?= htmlspecialchars($a['title']) ?>"
                          title="<?= htmlspecialchars($a['title']) ?>">
                <?php endforeach; ?>
            </map>
        <?php else: ?>
            <div class="b7-left"><?php render_paragraphs($text7); ?></div>
            <div class="badge y"><?= htmlspecialchars($y) ?></div>
        <?php endif; ?>
    </section>

</div>

</body>
</html>
