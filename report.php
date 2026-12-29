<?php
$pageTitle = 'Report Item';
require __DIR__ . '/includes/header.php';
?>
<div class="page-head">
    <h1>Report an Item</h1>
    <p>Tell us what was lost or found so it can be matched with its owner.</p>
</div>

<div class="form-card">
    <form action="" method="post" enctype="multipart/form-data" data-demo-form>
        <div class="form-group">
            <label for="type">Report type</label>
            <select id="type" name="type" required>
                <option value="Lost">I lost an item</option>
                <option value="Found">I found an item</option>
            </select>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="title">Item name</label>
                <input type="text" id="title" name="title" placeholder="e.g. Black Dell Laptop Bag" required>
            </div>
            <div class="form-group">
                <label for="category">Category</label>
                <select id="category" name="category" required>
                    <option value="">Select a category</option>
                    <option value="Electronics">Electronics</option>
                    <option value="Books &amp; Stationery">Books &amp; Stationery</option>
                    <option value="Bags">Bags</option>
                    <option value="ID Cards">ID Cards</option>
                    <option value="Accessories">Accessories</option>
                    <option value="Other">Other</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" placeholder="Color, brand, distinguishing marks, and any other details that help identify the item." required></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="location">Location</label>
                <input type="text" id="location" name="location" placeholder="e.g. Library, 2nd Floor" required>
            </div>
            <div class="form-group">
                <label for="date">Date lost / found</label>
                <input type="date" id="date" name="date" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="contact_name">Your name</label>
                <input type="text" id="contact_name" name="contact_name" placeholder="Full name" required>
            </div>
            <div class="form-group">
                <label for="contact_info">Contact info</label>
                <input type="text" id="contact_info" name="contact_info" placeholder="Phone number or college email" required>
            </div>
        </div>

        <div class="form-group">
            <label for="image">Item photo</label>
            <input type="file" id="image" name="image" accept="image/*">
            <p class="form-hint">Optional. JPG or PNG works best. Uploads are not processed yet in this preview.</p>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Submit Report</button>
            <a class="btn btn-secondary" href="index.php">Cancel</a>
        </div>
        <p class="form-message" role="status"></p>
    </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
