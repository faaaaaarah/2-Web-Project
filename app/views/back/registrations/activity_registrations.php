<h1>Registrations for Activity: <?php echo htmlspecialchars($activity['name'] ?? ''); ?></h1>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Registered Members</h2>
    <a href="/admin/activities" class="btn btn-secondary">Back to Activities</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Member Name</th>
            <th>Email</th>
            <th>Registration Date</th>
        </tr>
    </thead>
    <tbody>
        <?php if (isset($registrations) && is_array($registrations)): ?>
            <?php foreach ($registrations as $registration): ?>
                <tr>
                    <td><?php echo htmlspecialchars($registration['id']); ?></td>
                    <td><?php echo htmlspecialchars($registration['user_name']); ?></td>
                    <td><?php echo htmlspecialchars($registration['email']); ?></td>
                    <td><?php echo htmlspecialchars($registration['registration_date']); ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="4" class="text-center">No registrations found</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>