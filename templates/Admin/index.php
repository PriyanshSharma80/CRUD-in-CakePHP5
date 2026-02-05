<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Manage Users</h4>
                <a href="<?= $this->Url->build(['controller' => 'Admin', 'action' => 'add']) ?>" class="btn btn-success btn-sm">Add New User</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped" id="usersTable">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Phone Number</th>
                                <th>Email</th>
                                <th>Address</th>
                                <th>Login Time</th>
                                <th>Logout Time</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= h($user->name) ?></td>
                                <td><?= h($user->phone) ?></td>
                                <td><?= h($user->email) ?></td>
                                <td><?= h($user->address) ?></td>
                                <td><?= $user->last_session ? $user->last_session->login_time->format('Y-m-d H:i:s') : '-' ?></td>
                                <td><?= $user->last_session && $user->last_session->logout_time ? $user->last_session->logout_time->format('Y-m-d H:i:s') : '-' ?></td>
                                <td>
                                    <?php if ($user->status): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= $this->Url->build(['controller' => 'Admin', 'action' => 'view', $user->id]) ?>" class="btn btn-info">View</a>
                                        <a href="<?= $this->Url->build(['controller' => 'Admin', 'action' => 'edit', $user->id]) ?>" class="btn btn-warning">Edit</a>
                                        <button type="button" class="btn btn-primary" onclick="changePassword(<?= $user->id ?>)">Change Password</button>
                                        <button type="button" class="btn btn-secondary" onclick="toggleStatus(<?= $user->id ?>, <?= $user->status ? 0 : 1 ?>)">
                                            <?= $user->status ? 'Deactivate' : 'Activate' ?>
                                        </button>
                                        <a href="<?= $this->Url->build(['controller' => 'Admin', 'action' => 'sessions', $user->id]) ?>" class="btn btn-success">Sessions</a>
                                        <button type="button" class="btn btn-danger" onclick="deleteUser(<?= $user->id ?>)">Delete</button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Change Password Modal -->
<div class="modal fade" id="changePasswordModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Change User Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="changePasswordForm">
                    <input type="hidden" id="userId">
                    <div class="mb-3">
                        <label for="password" class="form-label">New Password</label>
                        <input type="password" class="form-control" id="password" required>
                    </div>
                    <div class="mb-3">
                        <label for="confirmPassword" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="confirmPassword" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="savePassword()">Save Password</button>
            </div>
        </div>
    </div>
</div>

<script>
function changePassword(userId) {
    $('#userId').val(userId);
    $('#password').val('');
    $('#confirmPassword').val('');
    $('#changePasswordModal').modal('show');
}

function savePassword() {
    var userId = $('#userId').val();
    var password = $('#password').val();
    var confirmPassword = $('#confirmPassword').val();
    
    if (password !== confirmPassword) {
        alert('Passwords do not match!');
        return;
    }
    
    $.ajax({
        url: '<?= $this->Url->build(['controller' => 'Admin', 'action' => 'changePassword']) ?>/' + userId,
        method: 'POST',
        data: {
            password: password,
            confirm_password: confirmPassword
        },
        success: function(response) {
            $('#changePasswordModal').modal('hide');
            location.reload();
        },
        error: function(xhr) {
            alert('Error changing password: ' + xhr.responseText);
        }
    });
}

function toggleStatus(userId, newStatus) {
    if (confirm('Are you sure you want to ' + (newStatus ? 'activate' : 'deactivate') + ' this user?')) {
        $.ajax({
            url: '<?= $this->Url->build(['controller' => 'Admin', 'action' => 'changeStatus']) ?>/' + userId,
            method: 'POST',
            success: function(response) {
                location.reload();
            },
            error: function(xhr) {
                alert('Error changing status: ' + xhr.responseText);
            }
        });
    }
}

function deleteUser(userId) {
    if (confirm('Are you sure you want to delete this user?')) {
        $.ajax({
            url: '<?= $this->Url->build(['controller' => 'Admin', 'action' => 'delete']) ?>/' + userId,
            method: 'POST',
            success: function(response) {
                location.reload();
            },
            error: function(xhr) {
                alert('Error deleting user: ' + xhr.responseText);
            }
        });
    }
}
</script>