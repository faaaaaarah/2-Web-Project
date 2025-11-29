<h1>Activity Management</h1>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Edit Activity</h2>
    <a href="/admin/activities" class="btn btn-secondary">Back to Activities</a>
</div>

<?php if (isset($activity)): ?>
    <form action="/admin/activities/update?id=<?php echo $activity['id']; ?>" method="POST">
        <div class="mb-3">
            <label for="name" class="form-label">Activity Name</label>
            <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($activity['name']); ?>" required>
        </div>
        
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="3" required><?php echo htmlspecialchars($activity['description']); ?></textarea>
        </div>
        
        <div class="mb-3">
            <label for="coach_id" class="form-label">Coach</label>
            <select class="form-select" id="coach_id" name="coach_id" required>
                <option value="">Select Coach</option>
                <?php if (isset($coaches) && is_array($coaches)): ?>
                    <?php foreach ($coaches as $coach): ?>
                        <option value="<?php echo $coach['id']; ?>" <?php echo $coach['id'] == $activity['coach_id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($coach['name']); ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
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