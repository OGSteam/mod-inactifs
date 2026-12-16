<?php global $menuInactifs; ?>
<?php global $pub_subaction; ?>
<?php $classTag = ""; ?>
<?php
if (!defined('IN_SPYOGAME')) die("Hacking attempt");
?>

<?php

if (is_null($pub_subaction)) {
    $pub_subaction = "joueur_absent";
}


?>

<div class="ogspy-mod-header">
    <h2>Inactifs</h2>
</div>

<div class="nav-page-menu">
    <?php foreach ($menuInactifs as $menuItem): ?>
        <?php if ($pub_subaction == $menuItem[0]) : ?>
            <?php $classTag = "active"; ?>
        <?php endif; ?>

        <div class="nav-page-menu-item  <?php echo $classTag; ?>">

            <a class="nav-page-menu-link" href="index.php?action=inactifs&subaction=<?php echo $menuItem[0]; ?>">
                <?php echo $menuItem[1]; ?>
            </a>
            <?php $classTag = ""; ?>
        </div>
    <?php endforeach; ?>
</div>