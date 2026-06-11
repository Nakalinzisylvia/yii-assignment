<?php
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Login';
?>

<div class="row justify-content-center mt-5">
    <div class="col-md-5 col-lg-4">
        <div class="card shadow border-0">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <div class="display-5 text-primary"><i class="bi bi-shield-lock-fill"></i></div>
                    <h4 class="mt-2 fw-bold">Welcome Back</h4>
                    <p class="text-muted small">Sign in to continue</p>
                </div>

                <?php $form = ActiveForm::begin([
                    'id'          => 'login-form',
                    'fieldConfig' => [
                        'template'     => "{label}\n{input}\n{error}",
                        'labelOptions' => ['class' => 'form-label fw-semibold'],
                    ],
                ]) ?>

                <?= $form->field($model, 'username')->textInput([
                    'autofocus'   => true,
                    'placeholder' => 'Enter username',
                    'class'       => 'form-control',
                ])->label('Username <span class="text-danger">*</span>', ['encode' => false]) ?>

                <div class="mb-3 position-relative">
                    <?= $form->field($model, 'password')->passwordInput([
                        'placeholder' => 'Enter password',
                        'id'          => 'password-field',
                        'class'       => 'form-control pe-5',
                    ])->label('Password <span class="text-danger">*</span>', ['encode' => false]) ?>
                    <button type="button"
                            class="btn btn-link position-absolute end-0 text-muted"
                            style="top:32px; z-index:5;"
                            onclick="togglePassword()">
                        <i class="bi bi-eye" id="eye-icon"></i>
                    </button>
                </div>

                <?= $form->field($model, 'rememberMe')->checkbox([
                    'class' => 'form-check-input',
                ])->label('Remember Me', ['class' => 'form-check-label']) ?>

                <div class="d-grid mt-4">
                    <?= Html::submitButton('<i class="bi bi-box-arrow-in-right me-2"></i>Sign In', [
                        'class' => 'btn btn-primary btn-lg',
                        'name'  => 'login-button',
                    ]) ?>
                </div>

                <?php ActiveForm::end() ?>

                <hr class="my-4">
                <div class="text-center">
                    <small class="text-muted">
                        Demo: <code>admin / admin123</code> or <code>demo / demo123</code>
                    </small>
                </div>

                <div class="text-center mt-3">
                    <a href="#" class="text-muted small">Forgot password?</a>
                </div>

                <div class="d-flex gap-2 mt-3">
                    <button class="btn btn-outline-secondary flex-fill btn-sm" disabled>
                        <i class="bi bi-google me-1"></i>Google
                    </button>
                    <button class="btn btn-outline-secondary flex-fill btn-sm" disabled>
                        <i class="bi bi-facebook me-1"></i>Facebook
                    </button>
                </div>
                <p class="text-center text-muted mt-2" style="font-size:0.75rem;">
                    Social login buttons shown for UI demo — not wired up.
                </p>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const field = document.getElementById('password-field');
    const icon  = document.getElementById('eye-icon');
    if (field.type === 'password') {
        field.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        field.type = 'password';
        icon.className = 'bi bi-eye';
    }
}
</script>
