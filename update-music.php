<?php
include('auth.php');
checkAuth();
include("db.php");

$id = $_POST['id'];
$song_title = $_POST['song_title'];
$artist = $_POST['artist'];
$album = $_POST['album'];
$genre = $_POST['genre'];
$release_year = $_POST['release_year'];
$duration = $_POST['duration'];
$rating = $_POST['rating'];

$sql = "UPDATE music SET song_title=?, artist=?, album=?, genre=?, release_year=?, duration=?, rating=? WHERE music_id=?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("ssssisdi", $song_title, $artist, $album, $genre, $release_year, $duration, $rating, $id);

if($stmt->execute()) {
    header("location: list-music.php");
} else {
    echo "Error updating song: " . $mysqli->error;
}
?>