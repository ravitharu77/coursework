<?php include("db.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Advanced Music Search</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">
    <div class="container mt-4">
        <h2>🎵 Advanced Music Search</h2>
        <form method="post" action="advanced-search-results.php">
            <div class="row g-3">
                <div class="col-md-4">
                    <label>Song Title:</label>
                    <input type="text" name="title" class="form-control" placeholder="Search by title">
                </div>
                <div class="col-md-4">
                    <label>Artist:</label>
                    <input type="text" name="artist" class="form-control" placeholder="Search by artist">
                </div>
                <div class="col-md-4">
                    <label>Genre:</label>
                    <select name="genre" class="form-control">
                        <option value="">All Genres</option>
                        <option value="Pop">Pop</option>
                        <option value="Rock">Rock</option>
                        <option value="Hip Hop">Hip Hop</option>
                        <option value="Jazz">Jazz</option>
                        <option value="Electronic">Electronic</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Release Year From:</label>
                    <input type="number" name="year_from" class="form-control" min="1900" max="2024" placeholder="1970">
                </div>
                <div class="col-md-3">
                    <label>Release Year To:</label>
                    <input type="number" name="year_to" class="form-control" min="1900" max="2024" placeholder="2024">
                </div>
                <div class="col-md-3">
                    <label>Min Rating:</label>
                    <input type="number" name="min_rating" class="form-control" min="1" max="5" step="0.1" placeholder="3.0">
                </div>
                <div class="col-md-3">
                    <label>Max Rating:</label>
                    <input type="number" name="max_rating" class="form-control" min="1" max="5" step="0.1" placeholder="5.0">
                </div>
            </div>
            <button type="submit" class="btn btn-primary mt-3">🔍 Search</button>
            <a href="list-music.php" class="btn btn-secondary mt-3">← Back to All Songs</a>
        </form>
    </div>
</body>
</html>