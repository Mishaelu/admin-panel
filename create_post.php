<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("CSRF token validation failed.");
    }

    $title = $_POST['title'];
    $author = "Mishael"; // Default for now
    $status = $_POST['status'] ?? 'Draft';
    $thumbnail_url = $_POST['thumbnail_url'];
    $content = $_POST['content'];
    $category = $_POST['category'];
    $tags = $_POST['tags'];
    $post_date = date('M d, Y');

    $stmt = $pdo->prepare("INSERT INTO posts (title, author, post_date, status, thumbnail_url, content, category, tags) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$title, $author, $post_date, $status, $thumbnail_url, $content, $category, $tags]);

    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Create New Blog Post - Mishael Interior Design</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <style>
        :root {
            --primary-color: #11d4b4;
            --bg-light: #f6f8f8;
        }
        body {
            font-family: 'Manrope', sans-serif;
            background-color: var(--bg-light);
            color: #111817;
        }
        .navbar {
            background-color: white;
            border-bottom: 1px solid #dee2e6;
        }
        .text-primary-custom {
            color: var(--primary-color) !important;
        }
        .bg-primary-custom {
            background-color: var(--primary-color) !important;
            color: #111817 !important;
        }
        .btn-primary-custom {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: #111817;
            font-weight: 700;
        }
        .btn-primary-custom:hover {
            opacity: 0.9;
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: #111817;
        }
        .editor-container {
            background-color: white;
            border-radius: 12px;
            border: 1px solid #dee2e6;
            overflow: hidden;
        }
        .toolbar {
            border-bottom: 1px solid #f1f3f5;
            padding: 8px;
        }
        .toolbar .btn {
            color: #6c757d;
            border: none;
            padding: 4px 8px;
        }
        .toolbar .btn:hover {
            background-color: #f8f9fa;
            color: #111817;
        }
        .composer-area {
            border: none;
            resize: none;
            padding: 2rem;
            font-size: 1.125rem;
            min-height: 500px;
        }
        .composer-area:focus {
            box-shadow: none;
            outline: none;
        }
        .settings-card {
            border-radius: 12px;
            border: 1px solid #dee2e6;
            background-color: white;
            padding: 1.5rem;
        }
        .label-uppercase {
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #adb5bd;
            margin-bottom: 0.5rem;
            display: block;
        }
        .material-symbols-outlined {
            vertical-align: middle;
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .image-upload-placeholder {
            aspect-ratio: 16/9;
            background-color: #f8f9fa;
            border: 2px dashed #dee2e6;
            border-radius: 8px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: border-color 0.2s;
        }
        .image-upload-placeholder:hover {
            border-color: var(--primary-color);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg sticky-top mb-4">
        <div class="container-fluid px-4">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark" href="index.php">
                <div class="text-primary-custom" style="width: 32px;">
                    <svg fill="none" viewbox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                        <path clip-rule="evenodd" d="M24 18.4228L42 11.475V34.3663C42 34.7796 41.7457 35.1504 41.3601 35.2992L24 42V18.4228Z" fill="currentColor" fill-rule="evenodd"></path>
                        <path clip-rule="evenodd" d="M24 8.18819L33.4123 11.574L24 15.2071L14.5877 11.574L24 8.18819ZM9 15.8487L21 20.4805V37.6263L9 32.9945V15.8487ZM27 37.6263V20.4805L39 15.8487V32.9945L27 37.6263ZM25.354 2.29885C24.4788 1.98402 23.5212 1.98402 22.646 2.29885L4.98454 8.65208C3.7939 9.08038 3 10.2097 3 11.475V34.3663C3 36.0196 4.01719 37.5026 5.55962 38.098L22.9197 44.7987C23.6149 45.0671 24.3851 45.0671 25.0803 44.7987L42.4404 38.098C43.9828 37.5026 45 36.0196 45 34.3663V11.475C45 10.2097 44.2061 9.08038 43.0155 8.65208L25.354 2.29885Z" fill="currentColor" fill-rule="evenodd"></path>
                    </svg>
                </div>
                <span>Mishael Interior</span>
            </a>
            <div class="ms-auto d-flex align-items-center gap-3">
                <button type="button" onclick="document.getElementById('postForm').submit();" class="btn btn-light fw-bold px-4">Save Draft</button>
                <button type="button" onclick="setStatusAndSubmit('Published')" class="btn btn-primary-custom px-4 fw-bold">Publish</button>
            </div>
        </div>
    </nav>

    <main class="container-fluid px-4 py-4">
        <form id="postForm" action="create_post.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <input type="hidden" name="status" id="postStatus" value="Draft">

            <div class="row g-4">
                <!-- Editor Content -->
                <div class="col-lg-9">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h1 class="fw-black h2">Create New Blog Post</h1>
                        <button type="button" class="btn btn-white border border-secondary-subtle fw-bold d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined small">visibility</span>
                            Preview
                        </button>
                    </div>

                    <input type="text" name="title" class="form-control form-control-lg border-0 bg-transparent px-0 fw-bold display-6 mb-4" placeholder="Enter post title here..." required>

                    <div class="editor-container shadow-sm">
                        <div class="toolbar d-flex align-items-center justify-content-between bg-white sticky-top" style="top: 64px; z-index: 10;">
                            <div class="d-flex align-items-center gap-1">
                                <button type="button" class="btn"><span class="material-symbols-outlined">format_h1</span></button>
                                <button type="button" class="btn fw-bold"><span class="material-symbols-outlined">format_bold</span></button>
                                <button type="button" class="btn italic"><span class="material-symbols-outlined">format_italic</span></button>
                                <div class="vr mx-2" style="height: 20px;"></div>
                                <button type="button" class="btn"><span class="material-symbols-outlined">format_list_bulleted</span></button>
                                <button type="button" class="btn"><span class="material-symbols-outlined">link</span></button>
                                <button type="button" class="btn"><span class="material-symbols-outlined">image</span></button>
                                <button type="button" class="btn"><span class="material-symbols-outlined">format_quote</span></button>
                            </div>
                            <button type="button" class="btn text-primary-custom fw-bold d-flex align-items-center gap-1" style="background-color: rgba(17, 212, 180, 0.1);">
                                <span class="material-symbols-outlined small">auto_fix_high</span>
                                AI Assistant
                            </button>
                        </div>
                        <textarea name="content" class="form-control composer-area" placeholder="Start writing your design story..."></textarea>
                        <div class="card-footer bg-light border-0 px-4 py-3 d-flex justify-content-between align-items-center">
                            <div class="d-flex gap-2 text-secondary">
                                <span class="material-symbols-outlined cursor-pointer">add_circle</span>
                                <span class="material-symbols-outlined cursor-pointer">video_library</span>
                                <span class="material-symbols-outlined cursor-pointer">code</span>
                            </div>
                            <span class="small text-secondary fw-medium" id="wordCount">0 words • Last saved just now</span>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-3">
                    <div class="settings-card shadow-sm mb-4">
                        <h3 class="h5 fw-bold mb-4">Post Settings</h3>

                        <div class="mb-4">
                            <label class="label-uppercase">Visibility</label>
                            <div class="d-flex justify-content-between align-items-center bg-light p-2 rounded-3">
                                <span class="small fw-semibold">Public</span>
                                <button type="button" class="btn btn-link p-0 text-primary-custom text-decoration-none small fw-bold">CHANGE</button>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="label-uppercase">Category</label>
                            <select name="category" class="form-select border-0 bg-light rounded-3 small fw-semibold">
                                <option>Interior Trends 2024</option>
                                <option>Modern Living</option>
                                <option>Sustainable Design</option>
                                <option>Minimalist Spaces</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="label-uppercase">Featured Image</label>
                            <div class="image-upload-placeholder mb-2" onclick="document.getElementById('thumbInput').focus()">
                                <span class="material-symbols-outlined text-secondary mb-1">add_photo_alternate</span>
                                <span class="small fw-bold text-secondary">Click to upload image</span>
                            </div>
                            <input type="url" name="thumbnail_url" id="thumbInput" class="form-control form-control-sm bg-light border-0" placeholder="Or enter image URL...">
                        </div>

                        <div class="mb-0">
                            <label class="label-uppercase">Tags</label>
                            <div class="d-flex flex-wrap gap-2 mb-2" id="tagList">
                                <span class="badge bg-primary-subtle text-dark px-2 py-1 rounded-2 d-flex align-items-center gap-1 fw-bold">
                                    Interior <span class="material-symbols-outlined small cursor-pointer" style="font-size: 14px;">close</span>
                                </span>
                            </div>
                            <input type="text" name="tags" class="form-control form-control-sm bg-light border-0" placeholder="Add a tag...">
                        </div>
                    </div>

                    <div class="settings-card shadow-sm">
                        <div class="d-grid gap-2">
                            <button type="button" onclick="setStatusAndSubmit('Published')" class="btn btn-primary-custom py-3 fw-black d-flex align-items-center justify-content-center gap-2">
                                <span class="material-symbols-outlined">send</span>
                                Publish Now
                            </button>
                            <button type="button" class="btn btn-light py-3 fw-bold d-flex align-items-center justify-content-center gap-2 text-dark">
                                <span class="material-symbols-outlined">schedule</span>
                                Schedule Post
                            </button>
                            <button type="button" onclick="location.href='index.php'" class="btn btn-link text-danger text-decoration-none fw-bold d-flex align-items-center justify-content-center gap-2 mt-2">
                                <span class="material-symbols-outlined">delete_outline</span>
                                Discard
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </main>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function setStatusAndSubmit(status) {
            document.getElementById('postStatus').value = status;
            document.getElementById('postForm').submit();
        }

        const composer = document.querySelector('.composer-area');
        const wordCountDisplay = document.getElementById('wordCount');

        composer.addEventListener('input', () => {
            const text = composer.value.trim();
            const words = text ? text.split(/\s+/).length : 0;
            wordCountDisplay.textContent = `${words.toLocaleString()} words • Last saved just now`;
        });
    </script>
</body>
</html>
