<?php
include("db.php");

// Get search criteria
$title = $_POST['title'] ?? '';
$artist = $_POST['artist'] ?? '';
$genre = $_POST['genre'] ?? '';
$year_from = $_POST['year_from'] ?? '';
$year_to = $_POST['year_to'] ?? '';
$min_rating = $_POST['min_rating'] ?? '';
$max_rating = $_POST['max_rating'] ?? '';

// Build dynamic WHERE clause
$where = [];
$params = [];
$types = '';

if (!empty($title)) {
    $where[] = "song_title LIKE ?";
    $params[] = "%$title%";
    $types .= 's';
}

if (!empty($artist)) {
    $where[] = "artist LIKE ?";
    $params[] = "%$artist%";
    $types .= 's';
}

if (!empty($genre)) {
    $where[] = "genre = ?";
    $params[] = $genre;
    $types .= 's';
}

if (!empty($year_from)) {
    $where[] = "release_year >= ?";
    $params[] = $year_from;
    $types .= 'i';
}

if (!empty($year_to)) {
    $where[] = "release_year <= ?";
    $params[] = $year_to;
    $types .= 'i';
}

if (!empty($min_rating)) {
    $where[] = "rating >= ?";
    $params[] = $min_rating;
    $types .= 'd';
}

if (!empty($max_rating)) {
    $where[] = "rating <= ?";
    $params[] = $max_rating;
    $types .= 'd';
}

// Build final SQL
$sql = "SELECT * FROM music";
if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY release_year DESC";

// Execute safe query
$results = safeQuery($mysqli, $sql, $params);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Advanced Search Results</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">
    <div class="container mt-4">
        <h2>Advanced Search Results</h2>
        
        <?php if($results && $results->num_rows > 0): ?>
            <p>Found <?= $results->num_rows ?> song(s) matching your criteria</p>
            <div class="table-responsive">
                <table class="table table-dark table-hover">
                    <thead>
                        <tr>
                            <th>Song</th>
                            <th>Artist</th>
                            <th>Genre</th>
                            <th>Year</th>
                            <th>Rating</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($song = $results->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($song['song_title']) ?></td>
                            <td><?= htmlspecialchars($song['artist']) ?></td>
                            <td><span class="badge bg-info"><?= htmlspecialchars($song['genre']) ?></span></td>
                            <td><?= $song['release_year'] ?></td>
                            <td>
                                <?= str_repeat('⭐', floor($song['rating'])) ?> (<?= $song['rating'] ?>)
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-warning">
                No songs found matching your search criteria.
            </div>
        <?php endif; ?>
        
        <a href="advanced-search.php" class="btn btn-primary">New Search</a>
        <a href="list-music.php" class="btn btn-secondary">Back to All Songs</a>
    </div>
</body>
</html>