<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white text-center">
                <h4 class="mb-0">User Login</h4>
            </div>
            <div class="card-body">
                <form action="<?= base_url('login/auth') ?>" method="POST">
                    <?= csrf_field() ?>
                    
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-dark w-100">Login</button>
                </form>
            </div>
            <div class="card-footer text-center">
                <small>New user? <a href="<?= base_url('register') ?>">Create an account</a></small>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>