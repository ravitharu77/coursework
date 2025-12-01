<?php
include("db.php");

$id = $_GET['id'];
$sql = "SELECT * FROM music WHERE music_id = ?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$song = $stmt->get_result()->fetch_assoc();

// Set template variables
$page_title = htmlspecialchars($song['song_title']) . " - Details";
?>
<?php include('header.php'); ?>

<div class="container mt-4">
    <a href="list-music.php" class="btn btn-secondary mb-3">← Back to Songs</a>
    
    <div class="card" style="background: linear-gradient(135deg, #1a001a, #2a1a2a); border: 1px solid #8B008B;">
        <div class="card-body text-white">
            <h2 class="card-title text-white"><?= htmlspecialchars($song['song_title']) ?></h2>
            <p class="lead text-white">by <?= htmlspecialchars($song['artist']) ?></p>
            
            <div class="row mt-4">
                <div class="col-md-6">
                    <p class="text-white"><strong class="text-white">Album:</strong> <span class="text-white"><?= htmlspecialchars($song['album']) ?: 'N/A' ?></span></p>
                    <p class="text-white"><strong class="text-white">Genre:</strong> <span class="badge genre-badge"><?= htmlspecialchars($song['genre']) ?></span></p>
                    <p class="text-white"><strong class="text-white">Release Year:</strong> <span class="text-white"><?= $song['release_year'] ?></span></p>
                </div>
                <div class="col-md-6">
                    <p class="text-white"><strong class="text-white">Duration:</strong> <span class="text-white"><?= $song['duration'] ?: 'N/A' ?></span></p>
                    <p class="text-white"><strong class="text-white">Rating:</strong> 
                        <?php
                        $rating = $song['rating'];
                        for($i = 1; $i <= 5; $i++):
                            if($i <= $rating):
                                echo '<i class="bi bi-star-fill text-warning"></i>';
                            else:
                                echo '<i class="bi bi-star text-secondary"></i>';
                            endif;
                        endfor;
                        ?>
                        <span class="text-white">(<?= $rating ?>)</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>