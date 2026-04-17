<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Student Profile</h4>
                <a href="<?= base_url('profile/edit') ?>" class="btn btn-sm btn-outline-light">Edit Profile</a>
            </div>
            <div class="card-body text-center">
                <div class="mb-4">
                    <?php 
                        $imagePath = !empty($user['profile_image']) ? $user['profile_image'] : 'default.png';
                    ?>
                    <img src="<?= base_url('uploads/profiles/' . esc($imagePath)) ?>" 
                         alt="Profile Picture" 
                         class="rounded-circle img-thumbnail" 
                         style="width: 150px; height: 150px; object-fit: cover;">
                </div>
                
                <h3 class="mb-1"><?= esc($user['name']) ?></h3>
                <p class="text-muted"><?= esc($user['email']) ?></p>
                <hr>

                <div class="row text-start">
                    <div class="col-sm-6">
                        <dl>
                            <dt class="text-muted small">Student ID</dt>
                            <dd class="fw-bold"><?= esc($user['student_id'] ?? 'Not Set') ?></dd>

                            <dt class="text-muted small">Course</dt>
                            <dd><?= esc($user['course'] ?? 'Not Set') ?></dd>

                            <dt class="text-muted small">Year & Section</dt>
                            <dd><?= esc($user['year_level'] ?? '-') ?> - <?= esc($user['section'] ?? '-') ?></dd>
                        </dl>
                    </div>
                    <div class="col-sm-6">
                        <dl>
                            <dt class="text-muted small">Phone Number</dt>
                            <dd><?= esc($user['phone'] ?? 'Not Set') ?></dd>

                            <dt class="text-muted small">Home Address</dt>
                            <dd><?= esc($user['address'] ?? 'Not Set') ?></dd>

                            <dt class="text-muted small">Member Since</dt>
                            <dd><?= date('M d, Y', strtotime($user['created_at'] ?? 'now')) ?></dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>