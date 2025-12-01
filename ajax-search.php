<?php
include("db.php");

header('Content-Type: application/json');

// Get search term from AJAX request
$searchTerm = $_GET['q'] ?? '';

if (empty($searchTerm)) {
    echo json_encode([]);
    exit;
}

// Safe search using prepared statement
$sql = "SELECT music_id, song_title, artist, genre FROM music 
        WHERE song_title LIKE ? OR artist LIKE ? 
        ORDER BY release_year DESC 
        LIMIT 10";
$search_param = "%$searchTerm%";
$results = safeQuery($mysqli, $sql, [$search_param, $search_param]);

$songs = [];
if ($results) {
    while ($song = $results->fetch_assoc()) {
        $songs[] = [
            'id' => $song['music_id'],
            'song_title' => htmlspecialchars($song['song_title']),
            'artist' => htmlspecialchars($song['artist']),
            'genre' => htmlspecialchars($song['genre'])
        ];
    }
}

echo json_encode($songs);
?>