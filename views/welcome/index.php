<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BoNotes - Welcome</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= h(ASSETS_URL) ?>/css/style.css">
    <link rel="stylesheet" href="<?= h(ASSETS_URL) ?>/fonts/phosphor-bold.css">
</head>
<body class="welcome-page">
    <div class="welcome-container">
        <div class="welcome-card">
            <div class="welcome-icon">
                <i class="ph-bold ph-note-pencil"></i>
            </div>
            <h1 class="welcome-title">BoNotes</h1>
            <p class="welcome-subtitle">A Web-Based Notes Management System</p>
            <p class="welcome-description">
                Organize your thoughts, manage categories, tag notes with labels, 
                and explore how database relationships work.
            </p>
            <div class="welcome-features">
                <div class="feature-chip"><i class="ph-bold ph-note"></i> Notes CRUD</div>
                <div class="feature-chip"><i class="ph-bold ph-folder"></i> Categories</div>
                <div class="feature-chip"><i class="ph-bold ph-tag"></i> Labels</div>
                <div class="feature-chip"><i class="ph-bold ph-git-branch"></i> FK Demo</div>
            </div>
            <a href="<?= h(BASE_URL) ?>/dashboard" class="btn btn-primary btn-lg welcome-btn">Get Started</a>
        </div>
    </div>
</body>
</html>
