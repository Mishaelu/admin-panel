<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'db.php';

    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("CSRF token validation failed.");
    }

    $title = $_POST['title'];
    $author = $_POST['author'];
    $status = $_POST['status'];
    $thumbnail_url = $_POST['thumbnail_url'];
    $post_date = date('M d, Y');

    $stmt = $pdo->prepare("INSERT INTO posts (title, author, post_date, status, thumbnail_url) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$title, $author, $post_date, $status, $thumbnail_url]);

    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Create New Post - Mishael Interior Design</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&amp;display=swap" rel="stylesheet"/>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#11d4b4",
                        "background-light": "#f6f8f8",
                        "background-dark": "#10221f",
                    },
                    fontFamily: {
                        "display": ["Manrope", "sans-serif"]
                    },
                },
            },
        }
    </script>
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-[#111817] dark:text-white">
    <div class="max-w-2xl mx-auto py-12 px-4">
        <h1 class="text-3xl font-bold mb-8">Create New Post</h1>
        <form action="create_post.php" method="POST" class="space-y-6 bg-white dark:bg-[#152a27] p-8 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <div>
                <label class="block text-sm font-medium mb-2">Title</label>
                <input type="text" name="title" required class="w-full rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">Author</label>
                <input type="text" name="author" required class="w-full rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">Status</label>
                <select name="status" class="w-full rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800">
                    <option value="Published">Published</option>
                    <option value="Draft">Draft</option>
                    <option value="Archived">Archived</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">Thumbnail URL</label>
                <input type="url" name="thumbnail_url" class="w-full rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800" placeholder="https://example.com/image.jpg">
            </div>
            <div class="flex gap-4 pt-4">
                <button type="submit" class="bg-primary text-[#111817] px-6 py-2 rounded-lg font-bold hover:scale-105 transition-transform">Create Post</button>
                <a href="index.php" class="bg-slate-100 dark:bg-slate-800 px-6 py-2 rounded-lg font-bold hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>
