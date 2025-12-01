<?php
include("db.php");

$keywords = $_POST['keywords'];

// Safe search using prepared statement
$sql = "SELECT * FROM music WHERE song_title LIKE ? OR artist LIKE ? ORDER BY release_year DESC";
$search_term = "%$keywords%";
$results = safeQuery($mysqli, $sql, [$search_term, $search_term]);

// Set template variables
$page_title = "Search Results";
?>
<?php include('header.php'); ?>

<div class="container mt-4">
    <h2>Search Results for "<?= htmlspecialchars($keywords) ?>"</h2>
    
    <?php if($results && $results->num_rows > 0): ?>
        <p>Found <?= $results->num_rows ?> song(s)</p>
        <div class="list-group">
            <?php while($song = $results->fetch_assoc()): ?>
            <a href="music-details.php?id=<?= $song['music_id'] ?>" class="list-group-item list-group-item-action bg-secondary text-white">
                <strong><?= htmlspecialchars($song['song_title']) ?></strong> by <?= htmlspecialchars($song['artist']) ?>
                <span class="badge bg-light text-dark float-end"><?= $song['genre'] ?></span>
            </a>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p>No songs found matching your search.</p>
    <?php endif; ?>
    
    <a href="list-music.php" class="btn btn-primary-custom mt-3">Back to All Songs</a>
</div>

<?php include('footer.php'); ?>