<h1>User Management</h1>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Create New User</h2>
    <a href="/admin/users" class="btn btn-secondary">Back to Users</a>
</div>

<form action="/admin/users/create/process" method="POST">
    <div class="mb-3">
        <label for="name" class="form-label">Name</label>
        <input type="text" class="form-control" id="name" name="name" required>
    </div>
    
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" required>
    </div>
    
    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password" required>
        <div class="form-text">Password must be at least 6 characters long</div>
    </div>
    
    <div class="mb-3">
        <label for="role" class="form-label">Role</label>
        <select class="form-select" id="role" name="role" required>
            <option value="">Select Role</option>
            <option value="admin">Admin</option>
            <option value="coach">Coach</option>
            <option value="member">Member</option>
        </select>
    </div>
    
    <button type="submit" class="btn btn-primary">Create User</button>
</form>