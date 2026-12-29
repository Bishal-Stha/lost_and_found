<?php
$pageTitle = 'My Reports';
require __DIR__ . '/includes/header.php';

$reports = [
    ['id' => 1, 'type' => 'Lost', 'title' => 'Black Dell Laptop Bag', 'date' => '2026-12-26', 'status' => 'Active'],
    ['id' => 2, 'type' => 'Found', 'title' => 'Silver Wristwatch', 'date' => '2026-12-28', 'status' => 'Under Review'],
];

$claims = [
    ['id' => 1, 'item' => 'Student ID Card', 'submitted' => '2026-12-27', 'status' => 'Pending'],
];
?>
<div class="page-head">
    <h1>My Reports</h1>
    <p>Track the items you reported and the claims you have submitted.</p>
</div>

<section>
    <h2>Submitted Reports</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Type</th>
                    <th>Item</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reports as $report): ?>
                    <tr>
                        <td>#<?php echo (int) $report['id']; ?></td>
                        <td>
                            <span class="badge <?php echo $report['type'] === 'Lost' ? 'badge-lost' : 'badge-found'; ?>">
                                <?php echo htmlspecialchars($report['type']); ?>
                            </span>
                        </td>
                        <td><?php echo htmlspecialchars($report['title']); ?></td>
                        <td><?php echo htmlspecialchars($report['date']); ?></td>
                        <td><?php echo htmlspecialchars($report['status']); ?></td>
                        <td class="actions">
                            <a class="btn btn-secondary btn-sm" href="item.php?id=<?php echo (int) $report['id']; ?>">View</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="section">
    <h2>My Claims</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Item</th>
                    <th>Submitted</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($claims as $claim): ?>
                    <tr>
                        <td>#<?php echo (int) $claim['id']; ?></td>
                        <td><?php echo htmlspecialchars($claim['item']); ?></td>
                        <td><?php echo htmlspecialchars($claim['submitted']); ?></td>
                        <td><?php echo htmlspecialchars($claim['status']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="small muted section">Sample data shown until login and database queries are connected.</p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
