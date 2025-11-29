<h1>User Management</h1>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Edit User</h2>
    <a href="/admin/users" class="btn btn-secondary">Back to Users</a>
</div>

<?php if (isset($user)): ?>
    <form action="/admin/users/update?id=<?php echo $user['id']; ?>" method="POST">
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
        </div>
        
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
        </div>
        
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password">
            <div class="form-text">Leave blank to keep current password</div>
        </div>
        
        <div class="mb-3">
            <label for="role" class="form-label">Role</label>
            <select class="form-select" id="role" name="role" required>
                <option value="">Select Role</option>
                <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                <option value="coach" <?php echo $user['role'] === 'coach' ? 'selected' : ''; ?>>Coach</option>
                <option value="member" <?php echo $user['role'] === 'member' ? 'selected' : ''; ?>>Member</option>
            </select>
        </div>
        
        <button type="submit" class="btn btn-primary">Update User</button>
    </form>
<?php else: ?>
    <div class="alert alert-danger">User not found</div>
<?php endif; ?>