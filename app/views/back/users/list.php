<h1>User Management</h1>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>All Users</h2>
    <a href="/admin/users/create" class="btn btn-primary">Add New User</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (isset($users) && is_array($users)): ?>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?php echo htmlspecialchars($user['id']); ?></td>
                    <td><?php echo htmlspecialchars($user['name']); ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td>
                        <?php 
                        switch ($user['role']) {
                            case 'admin':
                                echo '<span class="badge bg-danger">Admin</span>';
                                break;
                            case 'coach':
                                echo '<span class="badge bg-success">Coach</span>';
                                break;
                            case 'member':
                                echo '<span class="badge bg-primary">Member</span>';
                                break;
                        }
                        ?>
                    </td>
                    <td>
                        <a href="/admin/users/edit?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="/admin/users/delete?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-danger" 
                           onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" class="text-center">No users found</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>