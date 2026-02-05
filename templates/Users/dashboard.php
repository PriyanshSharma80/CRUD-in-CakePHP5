<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">
                    <i class="fas fa-user-circle"></i> 
                    Welcome, <?= h($userData->name) ?>!
                </h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h5 class="card-title text-primary">Profile Information</h5>
                        <div class="mb-3">
                            <label class="form-label text-muted">Email Address</label>
                            <p class="form-control-plaintext fw-bold"><?= h($userData->email) ?></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted">Phone Number</label>
                            <p class="form-control-plaintext"><?= h($userData->phone ?: 'Not provided') ?></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted">Address</label>
                            <p class="form-control-plaintext"><?= h($userData->address ?: 'Not provided') ?></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h5 class="card-title text-primary">Account Status</h5>
                        <div class="mb-3">
                            <label class="form-label text-muted">Status</label>
                            <p>
                                <?php if ($userData->status): ?>
                                    <span class="badge bg-success fs-6">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-danger fs-6">Inactive</span>
                                <?php endif; ?>
                            </p>
                        </div>
                        <?php if ($lastSession): ?>
                        <div class="mb-3">
                            <label class="form-label text-muted">Last Login</label>
                            <p class="form-control-plaintext">
                                <i class="fas fa-clock"></i>
                                <?= $lastSession->login_time->format('M d, Y H:i:s') ?>
                            </p>
                        </div>
                        <?php endif; ?>
                        <div class="mb-3">
                            <label class="form-label text-muted">Account Type</label>
                            <p>
                                <span class="badge bg-info fs-6"><?= h($userData->role) ?></span>
                            </p>
                        </div>
                    </div>
                </div>
                
                <hr>
                
                <div class="d-flex gap-2">
                    <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'profile']) ?>" class="btn btn-primary">
                        <i class="fas fa-edit"></i> Update Profile
                    </a>
                    <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'logout']) ?>" class="btn btn-outline-secondary">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>