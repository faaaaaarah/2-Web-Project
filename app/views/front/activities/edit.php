<h1>Edit Activity</h1>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Update Activity</h2>
    <a href="/coach/activities" class="btn btn-secondary">Back to My Activities</a>
</div>

<?php if (isset($activity)): ?>
    <form action="/coach/activities/update?id=<?php echo $activity['id']; ?>" method="POST">
        <div class="mb-3">
            <label for="name" class="form-label">Activity Name</label>
            <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($activity['name']); ?>" required>
        </div>
        
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="3" required><?php echo htmlspecialchars($activity['description']); ?></textarea>
        </div>
        
        <div class="mb-3">
            <label for="schedule" class="form-label">Schedule</label>
            <input type="datetime-local" class="form-control" id="schedule" name="schedule" value="<?php echo date('Y-m-d\TH:i', strtotime($activity['schedule'])); ?>" required>
        </div>
        
        <div class="mb-3">
            <label for="capacity" class="form-label">Capacity</label>
            <input type="number" class="form-control" id="capacity" name="capacity" min="1" value="<?php echo htmlspecialchars($activity['capacity']); ?>" required>
        </div>
        
        <button type="submit" class="btn btn-primary">Update Activity</button>
    </form>
<?php else: ?>
    <div class="alert alert-danger">Activity not found</div>
<?php endif; ?>