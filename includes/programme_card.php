<?php
// Shared programme card partial
// Expects: $prog (programme row with LevelName, LeaderName, etc.)
$cardImage = getProgrammeImage($prog['ProgrammeName']);
?>
<div class="programme-card">
    <div class="card-image">
        <img src="<?= e($cardImage) ?>" alt="<?= e($prog['ProgrammeName']) ?>">
        <span class="level-badge"><?= e($prog['LevelName']) ?></span>
    </div>
    <div class="card-content">
        <h3><?= e($prog['ProgrammeName']) ?></h3>
        <p><?= truncate($prog['Description'], 100) ?></p>
        <?php if (!empty($prog['LeaderName'])): ?>
            <div class="leader-info">
                <i class="fas fa-user-graduate"></i> Lead: <?= e($prog['LeaderName']) ?>
            </div>
        <?php endif; ?>
        <a href="programme.php?id=<?= $prog['ProgrammeID'] ?>" class="btn-view">
            View Details <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</div>
