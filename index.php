<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Blog Posts Dashboard - Mishael Interior Design</title>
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
        .navbar-brand {
            font-weight: 800;
            color: #111817;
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
        .nav-tabs .nav-link {
            color: #618983;
            border: none;
            border-bottom: 3px solid transparent;
            font-weight: 700;
        }
        .nav-tabs .nav-link.active {
            color: #111817;
            background: none;
            border-bottom: 3px solid var(--primary-color);
        }
        .post-thumbnail {
            width: 40px;
            height: 40px;
            object-fit: cover;
            border-radius: 8px;
        }
        .status-badge {
            font-size: 0.75rem;
            font-weight: 700;
            padding: 0.25rem 0.75rem;
            border-radius: 50rem;
        }
        .status-Published {
            background-color: rgba(17, 212, 180, 0.2);
            color: #0d9488;
        }
        .status-Draft {
            background-color: #e9ecef;
            color: #6c757d;
        }
        .status-Archived {
            background-color: #e9ecef;
            color: #6c757d;
        }
        .material-symbols-outlined {
            vertical-align: middle;
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .action-btns {
            opacity: 0;
            transition: opacity 0.2s;
        }
        tr:hover .action-btns {
            opacity: 1;
        }
    </style>
</head>
<body>
    <?php
    require_once 'db.php';
    $stmt = $pdo->query("SELECT * FROM posts ORDER BY id DESC");
    $posts = $stmt->fetchAll();
    ?>
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container-fluid px-4">
            <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
                <div class="text-primary-custom" style="width: 32px;">
                    <svg fill="none" viewbox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                        <path clip-rule="evenodd" d="M24 18.4228L42 11.475V34.3663C42 34.7796 41.7457 35.1504 41.3601 35.2992L24 42V18.4228Z" fill="currentColor" fill-rule="evenodd"></path>
                        <path clip-rule="evenodd" d="M24 8.18819L33.4123 11.574L24 15.2071L14.5877 11.574L24 8.18819ZM9 15.8487L21 20.4805V37.6263L9 32.9945V15.8487ZM27 37.6263V20.4805L39 15.8487V32.9945L27 37.6263ZM25.354 2.29885C24.4788 1.98402 23.5212 1.98402 22.646 2.29885L4.98454 8.65208C3.7939 9.08038 3 10.2097 3 11.475V34.3663C3 36.0196 4.01719 37.5026 5.55962 38.098L22.9197 44.7987C23.6149 45.0671 24.3851 45.0671 25.0803 44.7987L42.4404 38.098C43.9828 37.5026 45 36.0196 45 34.3663V11.475C45 10.2097 44.2061 9.08038 43.0155 8.65208L25.354 2.29885Z" fill="currentColor" fill-rule="evenodd"></path>
                    </svg>
                </div>
                <span>Mishael Interior Design</span>
            </a>
            <div class="ms-auto d-flex align-items-center gap-4">
                <div class="input-group" style="max-width: 250px;">
                    <span class="input-group-text bg-light border-0"><span class="material-symbols-outlined">search</span></span>
                    <input id="searchInput" type="text" class="form-control bg-light border-0" placeholder="Search articles...">
                </div>
                <ul class="navbar-nav d-none d-md-flex gap-3">
                    <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link active text-primary-custom" href="#">Posts</a></li>
                </ul>
                <button class="btn btn-primary-custom px-4">Profile</button>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h1 class="fw-black display-5 mb-1">Blog Posts</h1>
                <p class="text-secondary">Manage and curate your interior design stories and trends.</p>
            </div>
            <a href="create_post.php" class="btn btn-primary-custom btn-lg d-flex align-items-center gap-2">
                <span class="material-symbols-outlined">add</span>
                <span class="text-uppercase small fw-bold">Create New Post</span>
            </a>
        </div>

        <ul class="nav nav-tabs mb-4" id="statusTabs">
            <li class="nav-item">
                <button class="nav-link active" data-status="All">All Posts</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-status="Published">Published</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-status="Draft">Drafts</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-status="Archived">Archived</button>
            </li>
        </ul>

        <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 py-3 text-uppercase small fw-bold text-secondary">Title</th>
                            <th class="px-4 py-3 text-uppercase small fw-bold text-secondary">Author</th>
                            <th class="px-4 py-3 text-uppercase small fw-bold text-secondary">Date</th>
                            <th class="px-4 py-3 text-uppercase small fw-bold text-secondary">Status</th>
                            <th class="px-4 py-3 text-uppercase small fw-bold text-secondary text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="postsTableBody">
                        <?php foreach ($posts as $post): ?>
                        <tr class="post-row" data-status="<?php echo htmlspecialchars($post['status']); ?>" data-title="<?php echo htmlspecialchars(strtolower($post['title'])); ?>">
                            <td class="px-4 py-3">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="<?php echo htmlspecialchars($post['thumbnail_url']); ?>" alt="" class="post-thumbnail">
                                    <span class="fw-semibold"><?php echo htmlspecialchars($post['title']); ?></span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-secondary small"><?php echo htmlspecialchars($post['author']); ?></td>
                            <td class="px-4 py-3 text-secondary small"><?php echo htmlspecialchars($post['post_date']); ?></td>
                            <td class="px-4 py-3">
                                <span class="status-badge status-<?php echo htmlspecialchars($post['status']); ?>">
                                    <?php echo htmlspecialchars($post['status']); ?>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-end">
                                <div class="action-btns d-flex justify-content-end gap-2">
                                    <a href="edit_post.php?id=<?php echo $post['id']; ?>" class="text-secondary text-decoration-none hover-primary">
                                        <span class="material-symbols-outlined">edit</span>
                                    </a>
                                    <form action="delete_post.php" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                        <input type="hidden" name="id" value="<?php echo $post['id']; ?>">
                                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                        <button type="submit" class="btn btn-link p-0 text-secondary border-0">
                                            <span class="material-symbols-outlined">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white px-4 py-3">
                <span class="small text-secondary" id="paginationInfo">Showing <?php echo count($posts); ?> results</span>
            </div>
        </div>
    </div>

    <footer class="container my-5 pt-5 text-secondary">
        <div class="d-flex justify-content-between small fw-bold text-uppercase">
            <div>© 2023 Mishael Interior Design CMS</div>
            <div class="d-flex gap-4">
                <a href="#" class="text-secondary text-decoration-none">Privacy Policy</a>
                <a href="#" class="text-secondary text-decoration-none">Guidelines</a>
                <a href="#" class="text-secondary text-decoration-none">Support</a>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const searchInput = document.getElementById('searchInput');
        const statusTabs = document.querySelectorAll('#statusTabs .nav-link');
        const postRows = document.querySelectorAll('.post-row');
        const paginationInfo = document.getElementById('paginationInfo');

        let currentStatus = 'All';
        let searchQuery = '';

        function filterPosts() {
            let visibleCount = 0;
            postRows.forEach(row => {
                const status = row.getAttribute('data-status');
                const title = row.getAttribute('data-title');
                const matchesStatus = (currentStatus === 'All' || status === currentStatus);
                const matchesSearch = title.includes(searchQuery.toLowerCase());

                if (matchesStatus && matchesSearch) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });
            paginationInfo.textContent = `Showing ${visibleCount} results`;
        }

        searchInput.addEventListener('input', (e) => {
            searchQuery = e.target.value;
            filterPosts();
        });

        statusTabs.forEach(tab => {
            tab.addEventListener('click', () => {
                statusTabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');

                currentStatus = tab.getAttribute('data-status');
                filterPosts();
            });
        });
    </script>
</body>
</html>
