<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php if (session()->getFlashdata('success')) : ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= session()->getFlashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 overflow-hidden">
            <div class="bg-primary py-5 text-center text-white">
                <div class="position-relative d-inline-block">
                    <img src="<?= base_url('uploads/profiles/' . ($user['profile_pic'] ?? 'default-user.png')) ?>"
                         class="rounded-circle border border-4 border-white shadow" 
                         style="width: 140px; height: 140px; object-fit: cover;">
                </div>
                <h3 class="mt-3 fw-bold mb-0"><?= esc($user['name']) ?></h3>
                <p class="opacity-75"><?= esc($user['email']) ?></p>
            </div>
            
            <div class="card-body p-4 p-lg-5">
                <div class="row g-4">
                    <div class="col-sm-6">
                        <label class="small text-uppercase fw-bold text-muted d-block mb-1">Student Number</label>
                        <div class="p-2 bg-light rounded border-start border-primary border-4">
                            <?= $user['student_id'] ?: '<i class="text-muted">Not provided</i>' ?>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label class="small text-uppercase fw-bold text-muted d-block mb-1">Course & Section</label>
                        <div class="p-2 bg-light rounded border-start border-primary border-4">
                            <?= esc($user['course']) ?> - <?= esc($user['section']) ?>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label class="small text-uppercase fw-bold text-muted d-block mb-1">Contact Number</label>
                        <div class="p-2 bg-light rounded border-start border-primary border-4">
                            <?= esc($user['phone']) ?: 'N/A' ?>
                        </div>
                    </div>
                </div>

                <div class="mt-5 d-flex gap-2">
                    <a href="<?= base_url('profile/edit') ?>" class="btn btn-primary px-4 fw-bold">Edit Profile Info</a>
                    <a href="<?= base_url('logout') ?>" class="btn btn-outline-danger px-4 fw-bold ms-auto">Logout</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>