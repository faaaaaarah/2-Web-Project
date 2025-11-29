<h1>Activity Management</h1>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>All Activities</h2>
    <a href="/admin/activities/create" class="btn btn-primary">Add New Activity</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Coach</th>
            <th>Schedule</th>
            <th>Capacity</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (isset($activities) && is_array($activities)): ?>
            <?php foreach ($activities as $activity): ?>
                <tr>
                    <td><?php echo htmlspecialchars($activity['id']); ?></td>
                    <td><?php echo htmlspecialchars($activity['name']); ?></td>
                    <td><?php echo htmlspecialchars($activity['coach_name']); ?></td>
                    <td><?php echo htmlspecialchars($activity['schedule']); ?></td>
                    <td><?php echo htmlspecialchars($activity['capacity']); ?></td>
                    <td>
                        <a href="/admin/activities/edit?id=<?php echo $activity['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="/admin/activities/delete?id=<?php echo $activity['id']; ?>" class="btn btn-sm btn-danger" 
                           onclick="return confirm('Are you sure you want to delete this activity?')">Delete</a>
                        <a href="/admin/registrations/view?activity_id=<?php echo $activity['id']; ?>" class="btn btn-sm btn-info">View Registrations</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" class="text-center">No activities found</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>