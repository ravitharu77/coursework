<?php
// Set default title if not provided
$page_title = $page_title ?? 'My Music Collection';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #0c0c0c 0%, #1a001a 50%, #0c0c0c 100%);
            color: #fff;
            min-height: 100vh;
        }
        .hero-section {
            background: linear-gradient(135deg, #8B008B 0%, #2D002D 50%, #000000 100%);
            color: white;
            padding: 3rem 0;
            margin-bottom: 2rem;
            border-bottom: 3px solid #00ffff;
        }
        .music-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
            border-radius: 10px;
            background: linear-gradient(145deg, #1a1a1a, #2a002a);
            color: #fff;
        }
        .music-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(139, 0, 139, 0.3);
        }
        .btn-primary-custom {
            background: linear-gradient(135deg, #8B008B, #FF00FF);
            border: none;
            color: white;
        }
        .btn-primary-custom:hover {
            background: linear-gradient(135deg, #FF00FF, #8B008B);
        }
        .genre-badge {
            background: linear-gradient(135deg, #00ffff, #008888);
            color: #000;
            font-weight: bold;
        }
        
        /* Ajax Search Styles */
        .search-suggestions {
            border-radius: 5px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            border: 1px solid #8B008B !important;
        }
        .search-result-item {
            transition: background-color 0.2s ease;
        }
        .search-result-item:hover {
            background: linear-gradient(135deg, #8B008B, #2D002D);
            color: white !important;
        }
        .search-result-item:hover small {
            color: #ccc !important;
        }
        .search-container {
            position: relative;
        }
    </style>
</head>
<body>
    <?php if (!isset($hide_hero) || !$hide_hero): ?>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold">🎵 My Music Collection</h1>
                    <p class="lead">Discover and manage your favorite songs</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
                        <div class="d-flex align-items-center justify-content-end">
                            <span class="text-light me-3">
                                <i class="bi bi-person"></i> <?= htmlspecialchars($_SESSION['user_id']) ?>
                            </span>
                            <a href="logout.php" class="btn btn-outline-light btn-sm">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </a>
                        </div>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-light btn-lg">
                            <i class="bi bi-person"></i> Login
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>