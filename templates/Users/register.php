<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Register</h4>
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
                        'label' => 'Email Address'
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
                    <?= $this->Form->control('password', [
                        'type' => 'password',
                        'class' => 'form-control',
                        'placeholder' => 'Enter your password',
                        'label' => 'Password'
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
                <div class="d-grid">
                    <?= $this->Form->button('Register', ['class' => 'btn btn-success']) ?>
                </div>
                <?= $this->Form->end() ?>
                
                <div class="text-center mt-3">
                    <p>Already have an account? <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'login']) ?>">Login here</a></p>
                </div>
            </div>
        </div>
    </div>
</div>