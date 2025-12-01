<?php 
include("db.php");

// Set template variables
$page_title = "My Music Collection";
$include_ajax = true;
?>
<?php include('header.php'); ?>

<div class="container">
    <!-- Search Section -->
    <div class="row mb-4">
        <div class="col-md-8 mx-auto">
            <div class="search-container">
                <form action="search-music.php" method="post" class="d-flex" id="searchForm">
                    <input type="text" name="keywords" class="form-control form-control-lg me-2" 
                           placeholder="Search songs or artists..." id="liveSearchInput"
                           autocomplete="off">
                    <button type="submit" class="btn btn-primary-custom btn-lg">
                        <i class="bi bi-search"></i> Search
                    </button>
                </form>
            </div>
            <div class="text-center mt-2">
                <a href="advanced-search.php" class="text-light">🎵 Advanced Search</a>
            </div>
            <div class="text-center mt-1">
                <small class="text-muted">Try live search - results appear as you type!</small>
            </div>
        </div>
    </div>

    <!-- Music List -->
    <div class="card" style="background: linear-gradient(135deg, #1a001a, #2a1a2a); border: 1px solid #8B008B;">
        <div class="card-header" style="background: linear-gradient(135deg, #8B008B, #2D002D);">
            <h3 class="card-title mb-0 text-white">
                <i class="bi bi-music-note-beamed"></i> All Songs
                <span class="badge bg-light text-dark ms-2">
                    <?php
                    $count_sql = "SELECT COUNT(*) as total FROM music";
                    $count_result = mysqli_query($mysqli, $count_sql);
                    $count_row = mysqli_fetch_assoc($count_result);
                    echo $count_row['total'];
                    ?>
                </span>
            </h3>
        </div>
        <div class="card-body">
            <?php
            $sql = "SELECT * FROM music ORDER BY release_year DESC";
            $results = mysqli_query($mysqli, $sql);
            
            if(mysqli_num_rows($results) > 0): ?>
            <div class="table-responsive">
                <table class="table table-dark table-hover">
                    <thead>
                        <tr>
                            <th>Song Title</th>
                            <th>Artist</th>
                            <th>Album</th>
                            <th>Genre</th>
                            <th>Year</th>
                            <th>Rating</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($song = mysqli_fetch_assoc($results)): ?>
                        <tr>
                            <td>
                                <i class="bi bi-music-note me-2"></i>
                                <strong><?= htmlspecialchars($song['song_title']) ?></strong>
                            </td>
                            <td><?= htmlspecialchars($song['artist']) ?></td>
                            <td><?= htmlspecialchars($song['album']) ?></td>
                            <td>
                                <span class="badge genre-badge">
                                    <?= htmlspecialchars($song['genre']) ?>
                                </span>
                            </td>
                            <td><?= $song['release_year'] ?></td>
                            <td>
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
                                <small class="text-muted">(<?= $rating ?>)</small>
                            </td>
                            <td>
                                <a href="music-details.php?id=<?= $song['music_id'] ?>" class="btn btn-outline-info btn-sm">
                                    <i class="bi bi-eye"></i> View
                                </a>
                                <a href="edit-music-form.php?id=<?= $song['music_id'] ?>" class="btn btn-outline-warning btn-sm">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <a href="delete-music.php?id=<?= $song['music_id'] ?>" class="btn btn-outline-danger btn-sm" 
                                   onclick="return confirm('Delete this song?')">
                                    <i class="bi bi-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-emoji-frown display-1 text-muted"></i>
                <h3 class="text-muted mt-3">No songs found</h3>
                <p class="text-muted">Start by adding your first song to the collection!</p>
                <a href="add-music-form.php" class="btn btn-primary-custom">
                    <i class="bi bi-plus-circle"></i> Add Your First Song
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>