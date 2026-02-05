<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-clock"></i> User Sessions - <?= h($user->name) ?>
                </h4>
                <a href="<?= $this->Url->build(['controller' => 'Admin', 'action' => 'view', $user->id]) ?>" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to User
                </a>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <p class="text-muted">Showing all login sessions for <strong><?= h($user->name) ?></strong> (<?= h($user->email) ?>)</p>
                </div>
                
                <?php if (!empty($sessions)): ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Login Time</th>
                                <th>Logout Time</th>
                                <th>Duration</th>
                                <th>IP Address</th>
                                <th>Browser</th>
                                <th>OS</th>
                                <th>Device</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($sessions as $session): ?>
                            <tr>
                                <td><?= $session->login_time->format('M d, Y H:i:s') ?></td>
                                <td>
                                    <?php if ($session->logout_time): ?>
                                        <?= $session->logout_time->format('M d, Y H:i:s') ?>
                                    <?php else: ?>
                                        <span class="badge bg-success">Still Active</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php 
                                    if ($session->logout_time) {
                                        $duration = $session->login_time->diff($session->logout_time);
                                        echo $duration->format('%h hours %i minutes');
                                    } else {
                                        echo 'N/A';
                                    }
                                    ?>
                                </td>
                                <td><?= h($session->ip_address) ?></td>
                                <td>
                                    <span class="badge bg-info"><?= h($session->browser) ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary"><?= h($session->os) ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-warning"><?= h($session->device) ?></span>
                                </td>
                                <td>
                                    <?php if ($session->logout_time): ?>
                                        <span class="badge bg-secondary">Completed</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-3">
                    <p class="text-muted">
                        <strong>Total Sessions:</strong> <?= count($sessions) ?> | 
                        <strong>Active Sessions:</strong> <?= count(array_filter($sessions->toArray(), fn($s) => !$s->logout_time)) ?>
                    </p>
                </div>
                <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-clock fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No Sessions Found</h5>
                    <p class="text-muted">This user hasn't logged in yet.</p>
                </div>
                <?php endif; ?>
                
                <div class="mt-3">
                    <a href="<?= $this->Url->build(['controller' => 'Admin', 'action' => 'view', $user->id]) ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to User Details
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>