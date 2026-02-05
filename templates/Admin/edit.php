<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-user-edit"></i> Edit User
                </h4>
                <div>
                    <a href="<?= $this->Url->build(['controller' => 'Admin', 'action' => 'view', $user->id]) ?>" class="btn btn-info btn-sm">
                        <i class="fas fa-eye"></i> View
                    </a>
                    <a href="<?= $this->Url->build(['controller' => 'Admin', 'action' => 'index']) ?>" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Back to Users
                    </a>
                </div>
            </div>
            <div class="card-body">
                <?= $this->Form->create($user, ['class' => 'needs-validation', 'novalidate' => true]) ?>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <?= $this->Form->control('name', [
                                'class' => 'form-control',
                                'placeholder' => 'Enter full name',
                                'label' => ['text' => 'Full Name <span class="text-danger">*</span>', 'escape' => false],
                                'required' => true
                            ]) ?>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <?= $this->Form->control('email', [
                                'type' => 'email',
                                'class' => 'form-control',
                                'placeholder' => 'Enter email address',
                                'label' => ['text' => 'Email Address <span class="text-danger">*</span>', 'escape' => false],
                                'readonly' => true
                            ]) ?>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <?= $this->Form->control('phone', [
                                'class' => 'form-control',
                                'placeholder' => 'Enter phone number',
                                'label' => 'Phone Number'
                            ]) ?>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <?= $this->Form->control('password', [
                                'type' => 'password',
                                'class' => 'form-control',
                                'placeholder' => 'Enter new password (leave blank to keep current)',
                                'label' => 'New Password',
                                'value' => '',
                                'required' => false
                            ]) ?>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <?= $this->Form->control('address', [
                        'type' => 'textarea',
                        'class' => 'form-control',
                        'placeholder' => 'Enter address',
                        'label' => 'Address',
                        'rows' => 3
                    ]) ?>
                </div>
                
                <div class="mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="status" id="status" <?= $user->status ? 'checked' : '' ?>>
                        <label class="form-check-label" for="status">
                            Active Account
                        </label>
                    </div>
                </div>
                
                <div class="d-flex gap-2">
                    <?= $this->Form->button('<i class="fas fa-save"></i> Update User', [
                        'class' => 'btn btn-warning',
                        'escape' => false
                    ]) ?>
                    <a href="<?= $this->Url->build(['controller' => 'Admin', 'action' => 'index']) ?>" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
                
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</div>