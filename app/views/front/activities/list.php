<h1>My Activities</h1>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Activities I'm Coaching</h2>
    <a href="/coach/activities/create" class="btn btn-primary">Add New Activity</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>Name</th>
            <th>Description</th>
            <th>Schedule</th>
            <th>Capacity</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (isset($activities) && is_array($activities)): ?>
            <?php foreach ($activities as $activity): ?>
                <tr>
                    <td><?php echo htmlspecialchars($activity['name']); ?></td>
                    <td><?php echo htmlspecialchars(substr($activity['description'], 0, 50)) . '...'; ?></td>
                    <td><?php echo htmlspecialchars($activity['schedule']); ?></td>
                    <td><?php echo htmlspecialchars($activity['capacity']); ?></td>
                    <td>
                        <a href="/coach/activities/edit?id=<?php echo $activity['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="/coach/activities/delete?id=<?php echo $activity['id']; ?>" class="btn btn-sm btn-danger" 
                           onclick="return confirm('Are you sure you want to delete this activity?')">Delete</a>
                        <a href="/coach/registrations/view?activity_id=<?php echo $activity['id']; ?>" class="btn btn-sm btn-info">View Registrations</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" class="text-center">You are not coaching any activities</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>