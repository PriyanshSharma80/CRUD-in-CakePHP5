<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Update Profile</h4>
            </div>
            <div class="card-body">
                <?= $this->Form->create($user) ?>
                <div class="mb-3">
                    <?= $this->Form->control('name', [
                        'class' => 'form-control',
                        'placeholder' => 'Enter your full name',
                        'label' => 'Full Name'
                    ]) ?>
                </div>
                <div class="mb-3">
                    <?= $this->Form->control('email', [
                        'type' => 'email',
                        'class' => 'form-control',
                        'placeholder' => 'Enter your email',
                        'label' => 'Email Address',
                        'readonly' => true
                    ]) ?>
                </div>
                <div class="mb-3">
                    <?= $this->Form->control('phone', [
                        'class' => 'form-control',
                        'placeholder' => 'Enter your phone number',
                        'label' => 'Phone Number'
                    ]) ?>
                </div>
                <div class="mb-3">
                    <?= $this->Form->control('address', [
                        'type' => 'textarea',
                        'class' => 'form-control',
                        'placeholder' => 'Enter your address',
                        'label' => 'Address',
                        'rows' => 3
                    ]) ?>
                </div>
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
                <div class="d-grid">
                    <?= $this->Form->button('Update Profile', ['class' => 'btn btn-primary']) ?>
                </div>
                <?= $this->Form->end() ?>
                
                <div class="mt-3">
                    <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'dashboard']) ?>" class="btn btn-secondary">Back to Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</div>