<?php
require_once 'connection.php';

// Initialize variables
$edit_mode = false;
$edit_entry = null;

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $title = sanitize_input($_POST['title']);
                $content = sanitize_input($_POST['content']);
                
                if (!empty($title) && !empty($content)) {
                    $stmt = $pdo->prepare("INSERT INTO journal (title, content) VALUES (?, ?)");
                    $stmt->execute([$title, $content]);
                    header("Location: index.php?success=added");
                    exit();
                }
                break;
                
            case 'update':
                $id = (int)$_POST['id'];
                $title = sanitize_input($_POST['title']);
                $content = sanitize_input($_POST['content']);
                
                if (!empty($title) && !empty($content) && $id > 0) {
                    $stmt = $pdo->prepare("UPDATE journal SET title = ?, content = ? WHERE id = ?");
                    $stmt->execute([$title, $content, $id]);
                    header("Location: index.php?success=updated");
                    exit();
                }
                break;
        }
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM journal WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: index.php?success=deleted");
    exit();
}

// Handle edit
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM journal WHERE id = ?");
    $stmt->execute([$id]);
    $edit_entry = $stmt->fetch();
    if ($edit_entry) {
        $edit_mode = true;
    }
}

// Retrieve all journal entries
$stmt = $pdo->query("SELECT * FROM journal ORDER BY entry_date DESC");
$entries = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Personal Journal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            background: #f5f5f5;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            color: #1a1a1a;
            min-height: 100vh;
            padding: 40px 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        .header-title {
            color: #1a1a1a;
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: -0.5px;
            margin-bottom: 40px;
            text-align: center;
        }
        .card {
            background: #ffffff;
            border: 1px solid #e5e5e5;
            border-radius: 8px;
            padding: 24px;
            margin-bottom: 20px;
            transition: all 0.2s ease;
        }
        .card:hover {
            border-color: #d0d0d0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }
        .card-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 16px;
        }
        .form-label {
            font-size: 0.875rem;
            font-weight: 500;
            color: #4a4a4a;
            margin-bottom: 6px;
        }
        .form-control {
            border: 1px solid #e5e5e5;
            border-radius: 6px;
            padding: 10px 14px;
            font-size: 0.95rem;
            transition: border-color 0.2s;
        }
        .form-control:focus {
            border-color: #1a1a1a;
            box-shadow: 0 0 0 3px rgba(0,0,0,0.05);
        }
        .btn {
            font-size: 0.9rem;
            font-weight: 500;
            padding: 10px 20px;
            border-radius: 6px;
            border: none;
            transition: all 0.2s;
        }
        .btn-primary {
            background: #1a1a1a;
            color: white;
        }
        .btn-primary:hover {
            background: #000000;
            transform: translateY(-1px);
        }
        .btn-secondary {
            background: #f5f5f5;
            color: #1a1a1a;
        }
        .btn-secondary:hover {
            background: #e5e5e5;
        }
        .btn-outline-primary {
            border: 1px solid #e5e5e5;
            background: transparent;
            color: #1a1a1a;
        }
        .btn-outline-primary:hover {
            background: #f5f5f5;
            border-color: #d0d0d0;
        }
        .btn-outline-danger {
            border: 1px solid #e5e5e5;
            background: transparent;
            color: #dc3545;
        }
        .btn-outline-danger:hover {
            background: #fff5f5;
            border-color: #dc3545;
        }
        .journal-entry {
            transition: all 0.2s ease;
        }
        .journal-entry:hover {
            transform: translateY(-2px);
        }
        .journal-entry h5 {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 8px;
        }
        .entry-date {
            color: #737373;
            font-size: 0.85rem;
            margin-bottom: 12px;
        }
        .card-text {
            color: #4a4a4a;
            line-height: 1.6;
            font-size: 0.95rem;
        }
        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 20px;
        }
        .alert {
            border-radius: 6px;
            border: none;
            padding: 12px 16px;
        }
        .alert-success {
            background: #f0fdf4;
            color: #166534;
            border-left: 3px solid #22c55e;
        }
        .bi {
            vertical-align: middle;
        }
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #737373;
        }
        .empty-state i {
            font-size: 3rem;
            color: #d0d0d0;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="header-title">
            <i class="bi bi-journal-text"></i> My Personal Journal
        </h1>

        <!-- Success Messages -->
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php
                    switch($_GET['success']) {
                        case 'added': echo 'Entry added successfully!'; break;
                        case 'updated': echo 'Entry updated successfully!'; break;
                        case 'deleted': echo 'Entry deleted successfully!'; break;
                    }
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Add/Edit Entry Form -->
        <div class="card">
            <h5 class="card-title">
                <i class="bi bi-<?php echo $edit_mode ? 'pencil-square' : 'plus-circle'; ?>"></i>
                <?php echo $edit_mode ? 'Edit Entry' : 'New Entry'; ?>
            </h5>
            <form method="POST" action="index.php">
                    <input type="hidden" name="action" value="<?php echo $edit_mode ? 'update' : 'add'; ?>">
                    <?php if ($edit_mode): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_entry['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" 
                               value="<?php echo $edit_mode ? htmlspecialchars($edit_entry['title']) : ''; ?>" 
                               required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="content" class="form-label">Content</label>
                        <textarea class="form-control" id="content" name="content" rows="5" required><?php echo $edit_mode ? htmlspecialchars($edit_entry['content']) : ''; ?></textarea>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-<?php echo $edit_mode ? 'check-circle' : 'save'; ?>"></i>
                            <?php echo $edit_mode ? 'Update Entry' : 'Add Entry'; ?>
                        </button>
                        <?php if ($edit_mode): ?>
                            <a href="index.php" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Cancel
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

        <!-- Journal Entries List -->
        <h3 class="section-title">
            <i class="bi bi-book"></i> My Entries (<?php echo count($entries); ?>)
        </h3>

        <?php if (empty($entries)): ?>
            <div class="card">
                <div class="empty-state">
                    <i class="bi bi-journal-x"></i>
                    <p>No entries yet. Start writing your first journal entry!</p>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($entries as $entry): ?>
                <div class="card journal-entry">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <h5><?php echo htmlspecialchars($entry['title']); ?></h5>
                            <p class="entry-date">
                                <i class="bi bi-calendar3"></i>
                                <?php echo date('F j, Y - g:i A', strtotime($entry['entry_date'])); ?>
                            </p>
                            <p class="card-text"><?php echo nl2br(htmlspecialchars($entry['content'])); ?></p>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-3">
                        <a href="index.php?edit=<?php echo $entry['id']; ?>" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <a href="index.php?delete=<?php echo $entry['id']; ?>" 
                           class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Are you sure you want to delete this entry?');">
                            <i class="bi bi-trash"></i> Delete
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>