<?php
include('auth.php');
checkAuth();
include("db.php");

$id = $_GET['id'];
$sql = "DELETE FROM music WHERE music_id = ?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $id);

if($stmt->execute()) {
    header("location: list-music.php");
} else {
    echo "Error deleting song: " . $mysqli->error;
}
?>