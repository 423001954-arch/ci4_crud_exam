<?php if (session()->getFlashdata('errors')) : ?>
    <div class="alert alert-danger">
        <ul>
            <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="mb-0 fw-bold">Update Student Profile</h5>
            </div>
            <div class="card-body p-4">
                <form action="<?= base_url('profile/update') ?>" method="POST" enctype="multipart/form-data">
                    
                    <div class="mb-4 text-center">
                        <img src="<?= base_url('uploads/profiles/' . ($user['profile_pic'] ?? 'default-user.png')) ?>" 
                             id="preview" class="rounded-circle border shadow-sm" style="width:120px; height:120px; object-fit:cover;">
                        <input type="file" name="profile_pic" class="form-control mt-2" onchange="previewImage(this)">
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">FULL NAME</label>
                            <input type="text" name="name" class="form-control" value="<?= esc($user['name']) ?>" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">EMAIL ADDRESS</label>
                            <input type="email" name="email" class="form-control" value="<?= esc($user['email']) ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold">STUDENT ID</label>
                            <input type="text" name="student_id" class="form-control" value="<?= esc($user['student_id']) ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold">PHONE NUMBER</label>
                            <input type="text" name="phone" class="form-control" value="<?= esc($user['phone']) ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold">COURSE</label>
                            <input type="text" name="course" class="form-control" value="<?= esc($user['course']) ?>">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold">YEAR</label>
                            <input type="number" name="year_level" class="form-control" value="<?= esc($user['year_level']) ?>">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold">SECTION</label>
                            <input type="text" name="section" class="form-control" value="<?= esc($user['section']) ?>">
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold">ADDRESS</label>
                            <textarea name="address" class="form-control" rows="2"><?= esc($user['address']) ?></textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-5">
                        <a href="<?= base_url('profile') ?>" class="btn btn-light px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary px-5 fw-bold">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) { document.getElementById('preview').src = e.target.result; }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
<?= $this->endSection() ?>