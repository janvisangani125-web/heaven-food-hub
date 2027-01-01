<?php
require_once __DIR__ . '/admin_header.php';
require_admin();

$users_result = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>

<div class="py-3">
    <h3 class="font-serif font-bold text-dark border-bottom pb-3 mb-4">Registered Customers</h3>

    <div class="card border rounded shadow-sm bg-white p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle fs-7">
                <thead class="table-light uppercase fs-8">
                    <tr>
                        <th>User ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Joined Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($users_result && $users_result->num_rows > 0): ?>
                        <?php while ($u = $users_result->fetch_assoc()): ?>
                            <tr>
                                <td>#USR-<?php echo $u['id']; ?></td>
                                <td class="fw-bold text-dark"><?php echo htmlspecialchars($u['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($u['email']); ?></td>
                                <td><?php echo htmlspecialchars($u['phone']); ?></td>
                                <td class="text-muted"><?php echo htmlspecialchars($u['address']); ?></td>
                                <td><?php echo date('d M Y', strtotime($u['created_at'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">No registered customers found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
