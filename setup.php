<?php
require_once 'db.php';

try {
    $driver = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);

    // For MySQL, we might need to create the database first
    // Note: If db.php connected to a specific database that doesn't exist, it might have failed already.
    // But since db.php handles the connection, we assume it's working or using fallback.

    $idType = ($driver === 'mysql') ? 'INT AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';

    $sql = "CREATE TABLE IF NOT EXISTS posts (
        id $idType,
        title VARCHAR(255) NOT NULL,
        author VARCHAR(100) NOT NULL,
        post_date VARCHAR(50) NOT NULL,
        status VARCHAR(20) NOT NULL,
        thumbnail_url TEXT,
        content TEXT,
        category VARCHAR(100),
        tags TEXT
    )";

    $pdo->exec($sql);
    echo "Table 'posts' created successfully.\n";

    // Clear existing data to avoid duplicates on re-run
    $pdo->exec("DELETE FROM posts");

    // Seed data
    $posts = [
        ['Minimalist Living Room Guide', 'Mishael', 'Oct 12, 2023', 'Published', 'https://lh3.googleusercontent.com/aida-public/AB6AXuCCuiAcvQEeopfyRWdG2Piz2gzBK_E-Nh7otMfp45zkXHRd6m8N9OM4PWVRltrll8HcGTtjB7tEgglYJNSgah8pUMgcBcr_EI9eHASRV0nhd6dt9FZpCNogaEKCging3nfcSzBi1LzF8Jjx_CCs2tt8MJMK7966u2fizHcLZ4Y0V-cECkYV_D5w1f3Z6Jqv-l7vRx_15ucmbwCDl-u13leRR_F9X3ovqiEtyFWOCxcbu-HQp6MMhkoj-ebEi4vbov6VX9ZCjo05RK8', 'Learn how to create a minimalist living room...', 'Modern Living', 'minimalism, interior'],
        ['The Power of Neutral Tones', 'Sarah J.', 'Oct 10, 2023', 'Draft', 'https://lh3.googleusercontent.com/aida-public/AB6AXuAsCtUjJfFgmpxmlYysenK3TNW2hIIQGrpBZLGSpo6NWplUwlZsmjL2-UI60TeT8ga5Efd4uOi6DTzTFtL1uIBoMYz2G5WiriQA5EGHKAJFHNUp41EwIvualpS5jN5j2W1LfTltCX4MRZRdX1xTjLdhTSNQEZXo7ynvJ21XcQGdTfsOpvTtwoNQC2m6RX9_lcuLD3DM_IuuDJHNEmzsbQ2kFRp-mMNqrRWP1Y8kcjNZwawmO7opVC9L6GxWpuEM27Enjh6KcDOWreU', 'Neutral tones can transform your space...', 'Interior Trends 2024', 'neutral, design'],
        ['Lighting Trends for 2024', 'David L.', 'Oct 08, 2023', 'Published', 'https://lh3.googleusercontent.com/aida-public/AB6AXuArXRY9iFRkPHMI1doqcYU6pu3p65NCNtbOls1uMwcCAn7e2BeBKFSkGFacAIjrUet45cG-8a4pzjsN6tRxjq-d7ObPw04_SjiqcvoZzyWOBVy6PRCiI2ur1LonXakQLyqx2WS-sWORpcUxalXcGva8Dd3kofoFno6U3ikR_9VqqnuJ7dVlg7pSMX5FtsrIQF6RwrKHcqr-eZnXzbqzOQboBVfl-6qOorETKU1l4s7CtYgBBzm-rpgGecQ8jkxLAKVib8D3uFuM9jI', 'Explore the latest in lighting design...', 'Modern Living', 'lighting, 2024'],
        ['Sustainable Material Sourcing', 'Mishael', 'Oct 05, 2023', 'Published', 'https://lh3.googleusercontent.com/aida-public/AB6AXuA1-sn_OTO83wjOE7NwUAJJNF5NLsN7-rleoYYRbbGgTJItQ52TcmLXxVWLamkPKqXhKkncjDUIQdckbPwN3hrheosD8xAImR_NC5ND5rcBYCMlrltG4nCM_uRoq-YEKSDZm4bquKezZlLeLe_FSyAiLLuiM9hzVtbW4fjqys7REsaBQwmssGTfUWJ8tx2CO7jXr7HmYckwqmsOQIXoH-9_mzUYTYfcbhhWHbH3VsQzcunGDcLJSesJaYb7XeffjV_zJQvqjHiLGG4', 'Sustainability is key in modern design...', 'Sustainable Design', 'sustainable, materials'],
        ['Choosing the Right Rug', 'Sarah J.', 'Oct 01, 2023', 'Draft', 'https://lh3.googleusercontent.com/aida-public/AB6AXuAHUox97V4ohJRU5Pqu4itetwfZMEeqQ-H3UTcruQ2zY4rOISXePTcNPelbph4Z_SN28a5kEOeTIWP9GbnRzvZpclfRqN1B4tPDPGAJlx7h2mQvEARvFzIAkWvRFGD1h-YPJ3u3yf6-8C3cb753pJ-MRbMaaowJTG2YaqaV03pbd7qG-rHZE9zTe0P5h7OBgpWj9kzRdDq_M-ygMQgG_fljXMLXXmypWIJ-BRkuFUyMZVaW6ejnS5m_FSomBcgBW8cv9NDH-nBeePg', 'A rug can tie a room together...', 'Minimalist Spaces', 'rugs, interior']
    ];

    $stmt = $pdo->prepare("INSERT INTO posts (title, author, post_date, status, thumbnail_url, content, category, tags) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    foreach ($posts as $post) {
        $stmt->execute($post);
    }
    echo "Sample data seeded successfully.\n";

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
