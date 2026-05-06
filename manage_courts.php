<?php
require_once __DIR__ . '/includes/init.php';
require_role('admin');
$conn = db();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form'] ?? '') === 'create') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $rate = (float)($_POST['hourly_rate'] ?? 0);
    $isActive = isset($_POST['is_active']) ? 1 : 0;

    if ($name === '') {
        $error = 'Court name is required.';
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO courts (name, description, hourly_rate, is_active) VALUES (?, ?, ?, ?)");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'ssdi', $name, $description, $rate, $isActive);
            if (mysqli_stmt_execute($stmt)) {
                $message = 'Court created successfully.';
            } else {
                $error = 'Failed to create court.';
            }
            mysqli_stmt_close($stmt);
        } else {
            $error = 'Failed to create court.';
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form'] ?? '') === 'update') {
    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $rate = (float)($_POST['hourly_rate'] ?? 0);
    $isActive = isset($_POST['is_active']) ? 1 : 0;

    if ($id <= 0 || $name === '') {
        $error = 'Invalid court update request.';
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE courts SET name = ?, description = ?, hourly_rate = ?, is_active = ? WHERE id = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'ssdii', $name, $description, $rate, $isActive, $id);
            if (mysqli_stmt_execute($stmt)) {
                $message = 'Court updated successfully.';
            } else {
                $error = 'Failed to update court.';
            }
            mysqli_stmt_close($stmt);
        } else {
            $error = 'Failed to update court.';
        }
    }
}

$courts = mysqli_query($conn, "SELECT id, name, description, hourly_rate, is_active FROM courts ORDER BY id ASC");

render_header('Court Management');
?>

<div class="dashboard-container" style="margin: 0; max-width: 1100px;">
    <div class="dashboard-header">
        <p>Add courts, set hourly rates, and enable/disable booking availability.</p>
    </div>

    <?php if ($message !== '') : ?>
        <div class="alert alert-success"><?php echo e($message); ?></div>
    <?php endif; ?>
    <?php if ($error !== '') : ?>
        <div class="alert alert-error"><?php echo e($error); ?></div>
    <?php endif; ?>

    <section class="dashboard-panel full-width">
        <h3>Add New Court</h3>
        <form method="post" class="form-grid">
            <input type="hidden" name="form" value="create">
            <div class="form-group">
                <label for="name">Court name</label>
                <input type="text" id="name" name="name" placeholder="e.g. Court 4">
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <input type="text" id="description" name="description" placeholder="Optional">
            </div>
            <div class="form-group">
                <label for="hourly_rate">Hourly rate (₱)</label>
                <input type="text" id="hourly_rate" name="hourly_rate" placeholder="0.00">
            </div>
            <div class="form-group form-check">
                <label>
                    <input type="checkbox" name="is_active" checked>
                    Active (bookable)
                </label>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">Create Court</button>
            </div>
        </form>
    </section>

    <section class="dashboard-panel full-width">
        <h3>Existing Courts</h3>
        <div class="table-card">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Hourly Rate</th>
                        <th>Status</th>
                        <th>Update</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($courts && mysqli_num_rows($courts) > 0) : ?>
                        <?php while ($c = mysqli_fetch_assoc($courts)) : ?>
                            <tr>
                                <td><?php echo (int)$c['id']; ?></td>
                                <td><?php echo e($c['name']); ?></td>
                                <td><?php echo e((string)($c['description'] ?? '')); ?></td>
                                <td>₱<?php echo number_format((float)$c['hourly_rate'], 2); ?></td>
                                <td>
                                    <?php if ((int)$c['is_active'] === 1) : ?>
                                        <span class="status-pill status-completed">ACTIVE</span>
                                    <?php else : ?>
                                        <span class="status-pill status-cancelled">DISABLED</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <form method="post" class="inline-form">
                                        <input type="hidden" name="form" value="update">
                                        <input type="hidden" name="id" value="<?php echo (int)$c['id']; ?>">
                                        <input type="text" name="name" value="<?php echo e($c['name']); ?>" required>
                                        <input type="text" name="description" value="<?php echo e((string)($c['description'] ?? '')); ?>" placeholder="Description">
                                        <input type="text" name="hourly_rate" value="<?php echo e((string)$c['hourly_rate']); ?>" style="max-width: 110px;">
                                        <label style="display:flex; align-items:center; gap:8px; margin:0;">
                                            <input type="checkbox" name="is_active" <?php echo (int)$c['is_active'] === 1 ? 'checked' : ''; ?>>
                                            Active
                                        </label>
                                        <button type="submit" class="btn btn-secondary btn-xs">Save</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else : ?>
                        <tr><td colspan="6" class="empty-state">No courts found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<?php render_footer(); ?>

