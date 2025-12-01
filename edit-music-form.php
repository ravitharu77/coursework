<?php
include('auth.php');
checkAuth();
include("db.php");

$id = $_GET['id'];
$sql = "SELECT * FROM music WHERE music_id = ?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$song = $stmt->get_result()->fetch_assoc();

// Set template variables
$page_title = "Edit Song - " . htmlspecialchars($song['song_title']);
$hide_hero = true;
?>
<?php include('header.php'); ?>

<div class="container mt-5">
    <h2>Edit Song</h2>
    <form action="update-music.php" method="post">
        <input type="hidden" name="id" value="<?= $song['music_id'] ?>">
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Song Title *</label>
                <input type="text" name="song_title" class="form-control" value="<?= htmlspecialchars($song['song_title']) ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Artist *</label>
                <input type="text" name="artist" class="form-control" value="<?= htmlspecialchars($song['artist']) ?>" required>
            </div>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Album</label>
            <input type="text" name="album" class="form-control" value="<?= htmlspecialchars($song['album']) ?>">
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Genre *</label>
                <select name="genre" class="form-control" required>
                    <option value="Pop" <?= $song['genre'] == 'Pop' ? 'selected' : '' ?>>Pop</option>
                    <option value="Rock" <?= $song['genre'] == 'Rock' ? 'selected' : '' ?>>Rock</option>
                    <option value="Hip Hop" <?= $song['genre'] == 'Hip Hop' ? 'selected' : '' ?>>Hip Hop</option>
                    <option value="Jazz" <?= $song['genre'] == 'Jazz' ? 'selected' : '' ?>>Jazz</option>
                    <option value="Electronic" <?= $song['genre'] == 'Electronic' ? 'selected' : '' ?>>Electronic</option>
                    <option value="R&B" <?= $song['genre'] == 'R&B' ? 'selected' : '' ?>>R&B</option>
                    <option value="Country" <?= $song['genre'] == 'Country' ? 'selected' : '' ?>>Country</option>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Release Year *</label>
                <input type="number" name="release_year" class="form-control" value="<?= $song['release_year'] ?>" required>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Duration</label>
                <input type="text" name="duration" class="form-control" value="<?= $song['duration'] ?>">
            </div>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Rating (1-5) *</label>
            <input type="number" name="rating" class="form-control" value="<?= $song['rating'] ?>" min="1" max="5" step="0.1" required>
        </div>
        
        <button type="submit" class="btn btn-primary">Update Song</button>
        <a href="list-music.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php include('footer.php'); ?>