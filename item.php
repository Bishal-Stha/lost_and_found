<?php
$pageTitle = 'Item Details';
require __DIR__ . '/includes/header.php';

$items = [
    1 => [
        'type' => 'Lost',
        'title' => 'Black Dell Laptop Bag',
        'category' => 'Bags',
        'location' => 'Library, 2nd Floor',
        'date' => '2026-12-26',
        'reporter' => 'Demo Student',
        'description' => 'Black backpack with a padded laptop sleeve, charger, notebook, and a blue keychain attached to the side zip. Last seen near the reading tables on the second floor.',
    ],
    2 => [
        'type' => 'Found',
        'title' => 'Student ID Card',
        'category' => 'ID Cards',
        'location' => 'Canteen Entrance',
        'date' => '2026-12-27',
        'reporter' => 'Demo Student',
        'description' => 'BSc. CSIT student ID card found near the canteen entrance. The name is withheld until ownership is verified.',
    ],
    3 => [
        'type' => 'Found',
        'title' => 'Silver Wristwatch',
        'category' => 'Accessories',
        'location' => 'Lab 3, Block B',
        'date' => '2026-12-28',
        'reporter' => 'Demo Student',
        'description' => 'Silver analog wristwatch with a dark blue dial and a mesh strap, left on a desk after the afternoon lab session.',
    ],
];

$id = isset($_GET['id']) ? (int) $_GET['id'] : 1;
if (!isset($items[$id])) {
    $id = 1;
}
$item = $items[$id];
?>
<div class="page-head">
    <p class="small"><a href="index.php">&larr; Back to recent items</a></p>
</div>

<div class="two-col">
    <article class="detail-card">
        <span class="badge <?php echo $item['type'] === 'Lost' ? 'badge-lost' : 'badge-found'; ?>">
            <?php echo htmlspecialchars($item['type']); ?>
        </span>
        <h1><?php echo htmlspecialchars($item['title']); ?></h1>
        <p class="muted"><?php echo htmlspecialchars($item['description']); ?></p>

        <dl class="detail-list">
            <div>
                <dt>Category</dt>
                <dd><?php echo htmlspecialchars($item['category']); ?></dd>
            </div>
            <div>
                <dt>Location</dt>
                <dd><?php echo htmlspecialchars($item['location']); ?></dd>
            </div>
            <div>
                <dt>Date</dt>
                <dd><?php echo htmlspecialchars($item['date']); ?></dd>
            </div>
            <div>
                <dt>Reported by</dt>
                <dd><?php echo htmlspecialchars($item['reporter']); ?></dd>
            </div>
        </dl>

        <p class="small muted">Item ID #<?php echo (int) $id; ?> &middot; Sample data for layout preview.</p>
    </article>

    <aside class="form-card">
        <h2>Submit Claim with Proof</h2>
        <p class="muted small">Think this is yours? Describe unique details only the owner would know.</p>
        <form action="" method="post" enctype="multipart/form-data" data-demo-form>
            <div class="form-group">
                <label for="proof_details">Proof of ownership</label>
                <textarea id="proof_details" name="proof_details" placeholder="Serial number, receipt details, distinguishing marks, or contents of the bag..." required></textarea>
            </div>
            <div class="form-group">
                <label for="proof_file">Supporting document or photo</label>
                <input type="file" id="proof_file" name="proof_file" accept="image/*,.pdf">
                <p class="form-hint">Receipt, photo, or any document that supports your claim.</p>
            </div>
            <div class="form-actions">
                <button class="btn" type="submit">Submit Claim</button>
            </div>
            <p class="form-message" role="status"></p>
        </form>
    </aside>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
