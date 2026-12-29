<?php
$pageTitle = 'Admin';
require __DIR__ . '/includes/header.php';
?>
<div class="page-head">
    <h1>Admin Moderation</h1>
    <p>Preview of the moderation dashboard. Actions are placeholders only.</p>
</div>

<div data-tabs>
    <div class="tab-list" role="tablist" aria-label="Admin sections">
        <button class="tab-btn active" type="button" role="tab" aria-selected="true" data-tab="items">Items</button>
        <button class="tab-btn" type="button" role="tab" aria-selected="false" data-tab="claims">Claims</button>
        <button class="tab-btn" type="button" role="tab" aria-selected="false" data-tab="users">Users</button>
    </div>

    <section class="tab-panel active" data-panel="items" role="tabpanel">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Type</th>
                        <th>Item</th>
                        <th>Reported By</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>#1</td>
                        <td><span class="badge badge-lost">Lost</span></td>
                        <td>Black Dell Laptop Bag</td>
                        <td>Demo Student</td>
                        <td>Active</td>
                        <td class="actions">
                            <a class="btn btn-secondary btn-sm" href="item.php?id=1">View</a>
                            <button class="btn btn-danger btn-sm" type="button" data-demo-action>Remove</button>
                        </td>
                    </tr>
                    <tr>
                        <td>#2</td>
                        <td><span class="badge badge-found">Found</span></td>
                        <td>Student ID Card</td>
                        <td>Demo Student</td>
                        <td>Active</td>
                        <td class="actions">
                            <a class="btn btn-secondary btn-sm" href="item.php?id=2">View</a>
                            <button class="btn btn-danger btn-sm" type="button" data-demo-action>Remove</button>
                        </td>
                    </tr>
                    <tr>
                        <td>#3</td>
                        <td><span class="badge badge-found">Found</span></td>
                        <td>Silver Wristwatch</td>
                        <td>Demo Student</td>
                        <td>Active</td>
                        <td class="actions">
                            <a class="btn btn-secondary btn-sm" href="item.php?id=3">View</a>
                            <button class="btn btn-danger btn-sm" type="button" data-demo-action>Remove</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <section class="tab-panel" data-panel="claims" role="tabpanel">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Claim ID</th>
                        <th>Item</th>
                        <th>Claimant</th>
                        <th>Proof</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>#1</td>
                        <td>Student ID Card</td>
                        <td>Demo Student</td>
                        <td>Receipt photo</td>
                        <td>Pending</td>
                        <td class="actions">
                            <button class="btn btn-secondary btn-sm" type="button" data-demo-action>Approve</button>
                            <button class="btn btn-danger btn-sm" type="button" data-demo-action>Reject</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <section class="tab-panel" data-panel="users" role="tabpanel">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>#1</td>
                        <td>Demo Student</td>
                        <td>student@college.edu.np</td>
                        <td>User</td>
                        <td>Active</td>
                    </tr>
                    <tr>
                        <td>#2</td>
                        <td>Demo Admin</td>
                        <td>admin@college.edu.np</td>
                        <td>Admin</td>
                        <td>Active</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</div>

<p class="small muted section">Sample data shown until database queries and admin auth are connected.</p>
<?php require __DIR__ . '/includes/footer.php'; ?>
