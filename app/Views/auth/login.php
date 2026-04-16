<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white py-3 text-center">
                <h5 class="mb-0 fw-bold">Student Login</h5>
            </div>
            <div class="card-body p-4">
                <?php if(session()->getFlashdata('success')): ?>
                    <div class="alert alert-success py-2 small"><?= session()->getFlashdata('success') ?></div>
                <?php endif; ?>
                
                <?php if(session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger py-2 small"><?= session()->getFlashdata('error') ?></div>
                <?php endif; ?>

                <form action="<?= base_url('login/auth') ?>" method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">EMAIL</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">PASSWORD</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2 mt-2">Sign In</button>
                </form>
                <div class="text-center mt-3">
                    <p class="small text-muted">New student? <a href="<?= base_url('register') ?>" class="text-decoration-none">Register</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>