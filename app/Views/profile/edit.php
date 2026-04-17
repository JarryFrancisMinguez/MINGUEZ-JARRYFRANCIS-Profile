<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h4 class="mb-0">Edit Profile Details</h4>
            </div>
            <div class="card-body">
                <form action="<?= base_url('profile/update') ?>" method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    
                    <div class="row mb-4">
                        <div class="col-md-4 text-center">
                            <label class="form-label d-block text-muted small">Profile Photo</label>
                            <img id="preview" src="<?= base_url('uploads/profiles/' . esc($user['profile_image'] ?? 'default.png')) ?>" 
                                 class="rounded-circle img-thumbnail mb-2" 
                                 style="width: 120px; height: 120px; object-fit: cover;">
                            <input type="file" name="profile_image" class="form-control form-control-sm" accept="image/*" onchange="previewImage(event)">
                        </div>
                        
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="name" class="form-control <?= session('validation')?->hasError('name') ? 'is-invalid' : '' ?>" value="<?= old('name', esc($user['name'])) ?>">
                                <div class="invalid-feedback"><?= session('validation')?->getError('name') ?></div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control <?= session('validation')?->hasError('email') ? 'is-invalid' : '' ?>" value="<?= old('email', esc($user['email'])) ?>">
                                <div class="invalid-feedback"><?= session('validation')?->getError('email') ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Student ID</label>
                            <input type="text" name="student_id" class="form-control" value="<?= old('student_id', esc($user['student_id'] ?? '')) ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Course</label>
                            <input type="text" name="course" class="form-control" value="<?= old('course', esc($user['course'] ?? '')) ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Year Level</label>
                            <select name="year_level" class="form-select">
                                <?php for($i=1; $i<=5; $i++): ?>
                                    <option value="<?= $i ?>" <?= old('year_level', $user['year_level']) == $i ? 'selected' : '' ?>><?= $i ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Section</label>
                            <input type="text" name="section" class="form-control" value="<?= old('section', esc($user['section'] ?? '')) ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-control" value="<?= old('phone', esc($user['phone'] ?? '')) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Home Address</label>
                        <textarea name="address" class="form-control" rows="2"><?= old('address', esc($user['address'] ?? '')) ?></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?= base_url('profile') ?>" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = (e) => { 
        document.getElementById('preview').src = e.target.result; 
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>
<?= $this->endSection() ?>