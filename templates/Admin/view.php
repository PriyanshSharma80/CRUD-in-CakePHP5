<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-user"></i> User Details
                </h4>
                <div>
                    <a href="<?= $this->Url->build(['controller' => 'Admin', 'action' => 'edit', $user->id]) ?>" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="<?= $this->Url->build(['controller' => 'Admin', 'action' => 'sessions', $user->id]) ?>" class="btn btn-info btn-sm">
                        <i class="fas fa-clock"></i> Sessions
                    </a>
                    <a href="<?= $this->Url->build(['controller' => 'Admin', 'action' => 'index']) ?>" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Back to Users
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h5 class="card-title text-primary">Personal Information</h5>
                        <table class="table table-borderless">
                            <tr>
                                <td width="150"><strong>ID:</strong></td>
                                <td><?= $user->id ?></td>
                            </tr>
                            <tr>
                                <td><strong>Name:</strong></td>
                                <td><?= h($user->name) ?></td>
                            </tr>
                            <tr>
                                <td><strong>Email:</strong></td>
                                <td><?= h($user->email) ?></td>
                            </tr>
                            <tr>
                                <td><strong>Phone:</strong></td>
                                <td><?= h($user->phone ?: 'Not provided') ?></td>
                            </tr>
                            <tr>
                                <td><strong>Address:</strong></td>
                                <td><?= h($user->address ?: 'Not provided') ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h5 class="card-title text-primary">Account Information</h5>
                        <table class="table table-borderless">
                            <tr>
                                <td width="150"><strong>Role:</strong></td>
                                <td>
                                    <span class="badge bg-info"><?= h($user->role) ?></span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Status:</strong></td>
                                <td>
                                    <?php if ($user->status): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Inactive</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Created:</strong></td>
                                <td><?= $user->created->format('M d, Y H:i:s') ?></td>
                            </tr>
                            <tr>
                                <td><strong>Modified:</strong></td>
                                <td><?= $user->modified->format('M d, Y H:i:s') ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <?php if (!empty($user->sessions)): ?>
                <hr>
                <h5 class="card-title text-primary">Recent Sessions</h5>
                <div class="table-responsive">
                    <table class="table table-striped table-sm">
                        <thead>
                            <tr>
                                <th>Login Time</th>
                                <th>Logout Time</th>
                                <th>IP Address</th>
                                <th>Browser</th>
                                <th>OS</th>
                                <th>Device</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($user->sessions as $session): ?>
                            <tr>
                                <td><?= $session->login_time->format('M d, Y H:i:s') ?></td>
                                <td><?= $session->logout_time ? $session->logout_time->format('M d, Y H:i:s') : 'Still active' ?></td>
                                <td><?= h($session->ip_address) ?></td>
                                <td><?= h($session->browser) ?></td>
                                <td><?= h($session->os) ?></td>
                                <td><?= h($session->device) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
                
                <div class="d-flex gap-2 mt-3">
                    <a href="<?= $this->Url->build(['controller' => 'Admin', 'action' => 'edit', $user->id]) ?>" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit User
                    </a>
                    <button type="button" class="btn btn-primary" onclick="changePassword(<?= $user->id ?>)">
                        <i class="fas fa-key"></i> Change Password
                    </button>
                    <button type="button" class="btn btn-secondary" onclick="toggleStatus(<?= $user->id ?>, <?= $user->status ? 0 : 1 ?>)">
                        <i class="fas fa-toggle-on"></i> <?= $user->status ? 'Deactivate' : 'Activate' ?>
                    </button>
                    <a href="<?= $this->Url->build(['controller' => 'Admin', 'action' => 'sessions', $user->id]) ?>" class="btn btn-info">
                        <i class="fas fa-clock"></i> View Sessions
                    </a>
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
</script>