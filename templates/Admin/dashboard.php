<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Admin Dashboard</h4>
                <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'logout']) ?>" class="btn btn-danger btn-sm">Logout</a>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <h5>User Management</h5>
                        <p class="text-muted">Manage all registered users in the system</p>
                        <div class="mb-3">
                            <a href="<?= $this->Url->build(['controller' => 'Admin', 'action' => 'index']) ?>" class="btn btn-primary">Manage Users</a>
                            <a href="<?= $this->Url->build(['controller' => 'Admin', 'action' => 'add']) ?>" class="btn btn-success">Add New User</a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h6>Total Users</h6>
                                <h3><?= count($users) ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-12">
                        <h5>Recent Login Activity</h5>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>Login Time</th>
                                        <th>IP Address</th>
                                        <th>Browser</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentSessions as $session): ?>
                                    <tr>
                                        <td><?= h($session->user->name) ?></td>
                                        <td><?= $session->login_time->format('Y-m-d H:i:s') ?></td>
                                        <td><?= h($session->ip_address) ?></td>
                                        <td><?= h($session->browser) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>