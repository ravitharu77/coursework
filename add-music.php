<?php
include('auth.php');
checkAuth();
include("db.php");

$song_title = $_POST['song_title'];
$artist = $_POST['artist'];
$album = $_POST['album'];
$genre = $_POST['genre'];
$release_year = $_POST['release_year'];
$duration = $_POST['duration'];
$rating = $_POST['rating'];

// Format duration properly
if (!empty($duration) && !strpos($duration, ':')) {
    $duration = '00:' . $duration;
}

$sql = "INSERT INTO music (song_title, artist, album, genre, release_year, duration, rating) VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("ssssisd", $song_title, $artist, $album, $genre, $release_year, $duration, $rating);

if($stmt->execute()) {
    header("location: list-music.php");
} else {
    echo "Error adding song: " . $mysqli->error;
}
?>