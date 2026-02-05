<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Blog Posts Dashboard - Mishael Interior Design</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@100..700,0..1&amp;display=swap" rel="stylesheet"/>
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
                    borderRadius: {"DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px"},
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-[#111817] dark:text-white transition-colors duration-200">
    <?php
    require_once 'db.php';
    $stmt = $pdo->query("SELECT * FROM posts ORDER BY id DESC");
    $posts = $stmt->fetchAll();
    ?>
    <div class="relative flex h-auto min-h-screen w-full flex-col group/design-root overflow-x-hidden">
        <div class="layout-container flex h-full grow flex-col">
            <!-- TopNavBar -->
            <header class="flex items-center justify-between whitespace-nowrap border-b border-solid border-slate-200 dark:border-slate-800 bg-white dark:bg-[#152a27] px-10 py-3 sticky top-0 z-50">
                <div class="flex items-center gap-8">
                    <div class="flex items-center gap-4 text-[#111817] dark:text-primary">
                        <div class="size-6">
                            <svg class="w-full h-full" fill="none" viewbox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                                <path clip-rule="evenodd" d="M24 18.4228L42 11.475V34.3663C42 34.7796 41.7457 35.1504 41.3601 35.2992L24 42V18.4228Z" fill="currentColor" fill-rule="evenodd"></path>
                                <path clip-rule="evenodd" d="M24 8.18819L33.4123 11.574L24 15.2071L14.5877 11.574L24 8.18819ZM9 15.8487L21 20.4805V37.6263L9 32.9945V15.8487ZM27 37.6263V20.4805L39 15.8487V32.9945L27 37.6263ZM25.354 2.29885C24.4788 1.98402 23.5212 1.98402 22.646 2.29885L4.98454 8.65208C3.7939 9.08038 3 10.2097 3 11.475V34.3663C3 36.0196 4.01719 37.5026 5.55962 38.098L22.9197 44.7987C23.6149 45.0671 24.3851 45.0671 25.0803 44.7987L42.4404 38.098C43.9828 37.5026 45 36.0196 45 34.3663V11.475C45 10.2097 44.2061 9.08038 43.0155 8.65208L25.354 2.29885Z" fill="currentColor" fill-rule="evenodd"></path>
                            </svg>
                        </div>
                        <h2 class="text-[#111817] dark:text-white text-lg font-bold leading-tight tracking-[-0.015em]">Mishael Interior Design</h2>
                    </div>
                    <label class="flex flex-col min-w-40 !h-10 max-w-64">
                        <div class="flex w-full flex-1 items-stretch rounded-lg h-full">
                            <div class="text-[#618983] flex border-none bg-slate-100 dark:bg-slate-800 items-center justify-center pl-4 rounded-l-lg border-r-0">
                                <span class="material-symbols-outlined text-xl">search</span>
                            </div>
                            <input id="searchInput" class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-[#111817] dark:text-white focus:outline-0 focus:ring-0 border-none bg-slate-100 dark:bg-slate-800 focus:border-none h-full placeholder:text-[#618983] px-4 rounded-l-none border-l-0 pl-2 text-base font-normal" placeholder="Search articles..." value=""/>
                        </div>
                    </label>
                </div>
                <div class="flex flex-1 justify-end gap-8 items-center">
                    <nav class="flex items-center gap-9">
                        <a class="text-[#111817] dark:text-white text-sm font-medium hover:text-primary transition-colors" href="index.php">Dashboard</a>
                        <a class="text-primary text-sm font-bold border-b-2 border-primary py-1" href="#">Posts</a>
                        <a class="text-[#111817] dark:text-white text-sm font-medium hover:text-primary transition-colors" href="#">Collections</a>
                        <a class="text-[#111817] dark:text-white text-sm font-medium hover:text-primary transition-colors" href="#">Designers</a>
                    </nav>
                    <button class="flex min-w-[84px] cursor-pointer items-center justify-center rounded-lg h-10 px-4 bg-primary text-[#111817] text-sm font-bold transition-transform hover:scale-105 active:scale-95">
                        <span class="truncate">Profile</span>
                    </button>
                    <div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10 border-2 border-primary/20" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDN0rezryFpqB2fMJKzdmH8kp6XRgFSpGF1C3QP7x2ojlyRCpvqZYDtFhf6toqSUHdjr24S8Jx3dmaCp5zgZJsY9ih3Ykn3y71p3-hQbMCIoIzDtzOx2dPkXF4ZdFtU9msprn4qActETUFNaT4ud-LLegjhEe6alRDp-LX9pDvmchclobYP0FYuYlB7S1CVU8Gvd5kDpR_2GzdvahFcr5REusAujIvS1m9TR5ZUwFwjMXdQ0l6JJ1SZy5gP4l3MqsVuKJp48Mdqq4o");'></div>
                </div>
            </header>

            <main class="flex-1 flex flex-col max-w-7xl mx-auto w-full px-4 sm:px-10 py-10 gap-6">
                <!-- PageHeading -->
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div class="flex flex-col gap-2">
                        <p class="text-[#111817] dark:text-white text-4xl font-black leading-tight tracking-[-0.033em]">Blog Posts</p>
                        <p class="text-[#618983] dark:text-slate-400 text-base font-normal">Manage and curate your interior design stories and trends.</p>
                    </div>
                    <a href="create_post.php" class="flex items-center justify-center rounded-lg h-12 px-6 bg-primary text-[#111817] text-sm font-bold tracking-tight hover:shadow-lg transition-all gap-2">
                        <span class="material-symbols-outlined text-lg">add</span>
                        <span class="truncate uppercase tracking-wider">Create New Post</span>
                    </a>
                </div>

                <!-- Tabs -->
                <div class="border-b border-slate-200 dark:border-slate-800">
                    <div class="flex gap-8 overflow-x-auto scrollbar-hide" id="statusTabs">
                        <button class="status-tab active flex flex-col items-center justify-center border-b-[3px] border-b-primary text-[#111817] dark:text-white pb-[13px] pt-4 px-2" data-status="All">
                            <p class="text-sm font-bold leading-normal tracking-wide">All Posts</p>
                        </button>
                        <button class="status-tab flex flex-col items-center justify-center border-b-[3px] border-b-transparent text-[#618983] dark:text-slate-400 pb-[13px] pt-4 px-2 hover:text-primary transition-colors" data-status="Published">
                            <p class="text-sm font-bold leading-normal tracking-wide">Published</p>
                        </button>
                        <button class="status-tab flex flex-col items-center justify-center border-b-[3px] border-b-transparent text-[#618983] dark:text-slate-400 pb-[13px] pt-4 px-2 hover:text-primary transition-colors" data-status="Draft">
                            <p class="text-sm font-bold leading-normal tracking-wide">Drafts</p>
                        </button>
                        <button class="status-tab flex flex-col items-center justify-center border-b-[3px] border-b-transparent text-[#618983] dark:text-slate-400 pb-[13px] pt-4 px-2 hover:text-primary transition-colors" data-status="Archived">
                            <p class="text-sm font-bold leading-normal tracking-wide">Archived</p>
                        </button>
                    </div>
                </div>

                <!-- ToolBar -->
                <div class="flex justify-between items-center bg-white dark:bg-[#152a27] p-3 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm">
                    <div class="flex items-center gap-1">
                        <button class="p-2 text-[#618983] hover:text-primary hover:bg-slate-50 dark:hover:bg-slate-800 rounded-lg transition-colors">
                            <span class="material-symbols-outlined">search</span>
                        </button>
                        <button class="p-2 text-[#618983] hover:text-primary hover:bg-slate-50 dark:hover:bg-slate-800 rounded-lg transition-colors">
                            <span class="material-symbols-outlined">filter_list</span>
                        </button>
                        <button class="p-2 text-[#618983] hover:text-primary hover:bg-slate-50 dark:hover:bg-slate-800 rounded-lg transition-colors">
                            <span class="material-symbols-outlined">sort</span>
                        </button>
                    </div>
                    <div class="flex gap-3">
                        <div class="hidden sm:flex items-center text-xs text-[#618983] font-semibold tracking-wider uppercase px-2">
                            Sorted by: Date Created
                        </div>
                        <button class="flex items-center justify-center rounded-lg h-10 bg-slate-100 dark:bg-slate-800 text-[#111817] dark:text-white gap-2 text-sm font-bold px-4 border border-slate-200 dark:border-slate-700 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                            <span class="truncate">Category: All</span>
                            <span class="material-symbols-outlined text-sm">expand_more</span>
                        </button>
                    </div>
                </div>

                <!-- Table Content -->
                <div class="@container">
                    <div class="overflow-hidden rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-[#152a27] shadow-sm">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50/50 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-800">
                                    <th class="px-6 py-4 text-[#111817] dark:text-white text-xs font-bold uppercase tracking-widest">Title</th>
                                    <th class="px-6 py-4 text-[#111817] dark:text-white text-xs font-bold uppercase tracking-widest">Author</th>
                                    <th class="px-6 py-4 text-[#111817] dark:text-white text-xs font-bold uppercase tracking-widest">Date</th>
                                    <th class="px-6 py-4 text-[#111817] dark:text-white text-xs font-bold uppercase tracking-widest">Status</th>
                                    <th class="px-6 py-4 text-[#618983] dark:text-slate-400 text-xs font-bold uppercase tracking-widest text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-slate-800" id="postsTableBody">
                                <?php foreach ($posts as $post): ?>
                                <tr class="post-row hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors group" data-status="<?php echo htmlspecialchars($post['status']); ?>" data-title="<?php echo htmlspecialchars(strtolower($post['title'])); ?>">
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-3">
                                            <div class="size-10 rounded-lg bg-slate-200 overflow-hidden flex-shrink-0">
                                                <img alt="post thumbnail" class="w-full h-full object-cover" src="<?php echo htmlspecialchars($post['thumbnail_url']); ?>"/>
                                            </div>
                                            <span class="text-[#111817] dark:text-white text-sm font-semibold group-hover:text-primary transition-colors cursor-pointer"><?php echo htmlspecialchars($post['title']); ?></span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 text-[#618983] dark:text-slate-400 text-sm"><?php echo htmlspecialchars($post['author']); ?></td>
                                    <td class="px-6 py-5 text-[#618983] dark:text-slate-400 text-sm"><?php echo htmlspecialchars($post['post_date']); ?></td>
                                    <td class="px-6 py-5">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold <?php echo $post['status'] === 'Published' ? 'bg-primary/20 text-[#0d9488] dark:text-primary' : 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300'; ?>">
                                            <?php echo htmlspecialchars($post['status']); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-5 text-right">
                                        <div class="flex justify-end gap-3 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <a href="edit_post.php?id=<?php echo $post['id']; ?>" class="text-[#618983] hover:text-primary transition-colors">
                                                <span class="material-symbols-outlined text-lg">edit</span>
                                            </a>
                                            <form action="delete_post.php" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                                                <input type="hidden" name="id" value="<?php echo $post['id']; ?>">
                                                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                                <button type="submit" class="text-[#618983] hover:text-red-500 transition-colors align-middle">
                                                    <span class="material-symbols-outlined text-lg">delete</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <div class="px-6 py-4 flex items-center justify-between border-t border-slate-200 dark:border-slate-800 bg-slate-50/30 dark:bg-slate-800/20">
                            <span class="text-sm text-[#618983] dark:text-slate-400" id="paginationInfo">Showing <?php echo count($posts); ?> results</span>
                        </div>
                    </div>
                </div>
            </main>

            <!-- Footer -->
            <footer class="max-w-7xl mx-auto w-full px-10 py-12 flex justify-between items-center text-[#618983] dark:text-slate-500 text-xs tracking-widest uppercase font-semibold">
                <div>© 2023 Mishael Interior Design CMS</div>
                <div class="flex gap-6">
                    <a class="hover:text-primary transition-colors" href="#">Privacy Policy</a>
                    <a class="hover:text-primary transition-colors" href="#">Guidelines</a>
                    <a class="hover:text-primary transition-colors" href="#">Support</a>
                </div>
            </footer>
        </div>
    </div>
    <script>
        const searchInput = document.getElementById('searchInput');
        const statusTabs = document.querySelectorAll('.status-tab');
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
                statusTabs.forEach(t => {
                    t.classList.remove('active', 'border-b-primary', 'text-[#111817]', 'dark:text-white');
                    t.classList.add('border-b-transparent', 'text-[#618983]', 'dark:text-slate-400');
                });
                tab.classList.add('active', 'border-b-primary', 'text-[#111817]', 'dark:text-white');
                tab.classList.remove('border-b-transparent', 'text-[#618983]', 'dark:text-slate-400');

                currentStatus = tab.getAttribute('data-status');
                filterPosts();
            });
        });
    </script>
</body>
</html>
