<?php
$pageTitle = 'Search Programmes';
require 'includes/header.php';

$query = trim($_GET['q'] ?? '');
$results = [];

if ($query !== '') {
    $searchTerm = "%$query%";
    $results = fetchProgrammes(
        $pdo,
        "p.is_published = 1 AND (p.ProgrammeName LIKE ? OR p.Description LIKE ?)",
        [$searchTerm, $searchTerm]
    );
}
?>

<div class="container">
    <div class="text-center mb-5">
        <h1>Search Programmes</h1>
        <form method="GET" class="d-flex" style="max-width: 500px; margin: 0 auto;">
            <input type="text" name="q" class="form-control" placeholder="Search by programme name or keyword..." value="<?= e($query) ?>" required>
            <button type="submit" class="btn-primary" style="margin-left: 10px;">
                <i class="fas fa-search"></i> Search
            </button>
        </form>
    </div>

    <?php if ($query !== ''): ?>
        <h3 class="mb-4">Results for "<?= e($query) ?>"</h3>

        <?php if (empty($results)): ?>
            <div class="alert alert-info">
                No programmes found matching your search. Try different keywords.
            </div>
        <?php else: ?>
            <div class="programmes-grid">
                <?php foreach ($results as $prog): ?>
                    <?php include 'includes/programme_card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php require 'includes/footer.php'; ?>
