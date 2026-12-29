<?php
$pageTitle = 'Home';
require __DIR__ . '/includes/header.php';

$items = [
    [
        'id' => 1,
        'type' => 'Lost',
        'title' => 'Black Dell Laptop Bag',
        'location' => 'Library, 2nd Floor',
        'date' => '2026-12-26',
        'description' => 'Black backpack with a laptop sleeve, charger, and a blue keychain on the side zip.',
    ],
    [
        'id' => 2,
        'type' => 'Found',
        'title' => 'Student ID Card',
        'location' => 'Canteen Entrance',
        'date' => '2026-12-27',
        'description' => 'BSc. CSIT student ID card found near the canteen entrance. Name is withheld until claimed.',
    ],
    [
        'id' => 3,
        'type' => 'Found',
        'title' => 'Silver Wristwatch',
        'location' => 'Lab 3, Block B',
        'date' => '2026-12-28',
        'description' => 'Silver analog wristwatch with a dark blue dial, left on a desk after the afternoon lab.',
    ],
];
?>
<section class="hero">
    <h1>Campus lost something? Let's get it back.</h1>
    <p>
        Report lost or found items, search recent posts, and submit ownership claims with proof.
        This is a preview skeleton — every page is clickable while the backend is being built.
    </p>
    <div class="hero-actions">
        <a class="btn" href="report.php">Report an Item</a>
        <a class="btn btn-secondary" href="my_reports.php">My Reports</a>
    </div>
</section>

<section>
    <div class="page-head">
        <h2>Recent Items</h2>
        <p>Sample listings to preview the card layout.</p>
    </div>

    <div class="grid">
        <?php foreach ($items as $item): ?>
            <a class="card" href="item.php?id=<?php echo (int) $item['id']; ?>">
                <span class="badge <?php echo $item['type'] === 'Lost' ? 'badge-lost' : 'badge-found'; ?>">
                    <?php echo htmlspecialchars($item['type']); ?>
                </span>
                <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                <p><?php echo htmlspecialchars($item['description']); ?></p>
                <div class="card-meta">
                    <span><?php echo htmlspecialchars($item['location']); ?></span>
                    <span><?php echo htmlspecialchars($item['date']); ?></span>
                </div>
                <span class="card-link">View details &rarr;</span>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
