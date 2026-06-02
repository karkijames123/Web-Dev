<?php
// Set page title for the browser tab
$pageTitle = 'Available Programmes';
require 'includes/header.php';

// Get selected level from URL (if any)
$level = $_GET['level'] ?? '';
// Fetch all programme levels from database
$levels = $pdo->query("SELECT * FROM Levels")->fetchAll();

// Build filter for published programmes, optionally by level
$where = "p.is_published = 1";
$params = [];
if ($level !== '') {
    $where .= " AND p.LevelID = ?";
    $params[] = (int)$level;
}
$programmes = fetchProgrammes($pdo, $where, $params);
?>

<!-- Hero Section with Welcome Message and Search -->
<div class="hero-section">
    <div class="container text-center">
        <h1>Welcome to <?= e(SITE_NAME) ?></h1>
        <p>Discover your path to success with our world-class programmes</p>
        <div class="search-form">
            <form action="search.php" method="GET" class="d-flex">
                <input type="text" name="q" class="form-control" placeholder="Search programmes...">
                <button type="submit" class="btn-primary">
                    <i class="fas fa-search"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<div class="container">
    <!-- Filter Section -->
    <div class="mb-4">
        <h2>Our Programmes</h2>
        <form method="GET">
            <select name="level" class="form-select" onchange="this.form.submit()">
                <option value="">All Levels</option>
                <?php foreach ($levels as $lvl): ?>
                    <option value="<?= $lvl['LevelID'] ?>" <?= $level == $lvl['LevelID'] ? 'selected' : '' ?>>
                        <?= e($lvl['LevelName']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

    <!-- Programme Cards Grid -->
    <?php if (empty($programmes)): ?>
        <div class="alert alert-info">No programmes found matching your criteria.</div>
    <?php else: ?>
        <div class="programmes-grid">
            <?php foreach ($programmes as $prog): ?>
                <?php include 'includes/programme_card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require 'includes/footer.php'; ?>
