<?php require APP_ROOT . '/app/Views/layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h3 class="card-title text-center mb-4">Register Account</h3>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form action="<?php echo URL_ROOT; ?>/register" method="POST">
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" id="name" required value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email" name="email" class="form-control" id="email" required value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" id="password" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label d-block">Account Type</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="role" id="rolePatient" value="patient" <?php echo (!isset($role) || $role === 'patient') ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="rolePatient">Patient</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="role" id="roleDoctor" value="doctor" <?php echo (isset($role) && $role === 'doctor') ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="roleDoctor">Doctor</label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2">Create Account</button>
                </form>

                <div class="text-center mt-3">
                    <p class="text-muted">Already have an account? <a href="<?php echo URL_ROOT; ?>/login" class="text-decoration-none">Sign In</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require APP_ROOT . '/app/Views/layouts/footer.php'; ?>
