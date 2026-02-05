<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Login</h4>
            </div>
            <div class="card-body">
               
                <?= $this->Form->create(null, ['url' => ['controller' => 'Users', 'action' => 'login']]) ?>
                <div class="mb-3">
                    <?= $this->Form->control('email', [
                        'type' => 'email',
                        'class' => 'form-control',
                        'placeholder' => 'Enter your email',
                        'label' => 'Email Address'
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
                <div class="d-grid">
                    <?= $this->Form->button('Login', ['class' => 'btn btn-primary']) ?>
                </div>
                <?= $this->Form->end() ?>
                
                <div class="text-center mt-3">
                    <p>Don't have an account? <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'register']) ?>">Register here</a></p>
                </div>
            </div>
        </div>
    </div>
</div>