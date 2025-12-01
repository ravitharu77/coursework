<?php 
include('auth.php');
checkAuth();
include("db.php");

// Set template variables
$page_title = "Add New Song";
$hide_hero = true;
?>
<?php include('header.php'); ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card" style="background: linear-gradient(135deg, #1a001a, #2a1a2a); border: 1px solid #8B008B;">
                <div class="card-header" style="background: linear-gradient(135deg, #8B008B, #2D002D);">
                    <h3 class="mb-0"><i class="bi bi-plus-circle"></i> Add New Song</h3>
                </div>
                <div class="card-body">
                    <form action="add-music.php" method="post">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Song Title *</label>
                                <input type="text" name="song_title" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Artist *</label>
                                <input type="text" name="artist" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Album</label>
                            <input type="text" name="album" class="form-control">
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Genre *</label>
                                <select name="genre" class="form-control" required>
                                    <option value="">Select Genre</option>
                                    <option value="Pop">Pop</option>
                                    <option value="Rock">Rock</option>
                                    <option value="Hip Hop">Hip Hop</option>
                                    <option value="Jazz">Jazz</option>
                                    <option value="Classical">Classical</option>
                                    <option value="Electronic">Electronic</option>
                                    <option value="R&B">R&B</option>
                                    <option value="Country">Country</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Release Year *</label>
                                <input type="number" name="release_year" class="form-control" min="1900" max="2024" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Duration (mm:ss)</label>
                                <input type="text" name="duration" class="form-control" placeholder="03:30">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Rating (1-5) *</label>
                            <input type="number" name="rating" class="form-control" min="1" max="5" step="0.1" required>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <a href="list-music.php" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary-custom">Add Song</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>