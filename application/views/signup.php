<div class="container mt-5" style="max-width:500px;">
    <div class="card shadow">
        <div class="card-body">

            <h3 class="text-center mb-4">Create Account</h3>

            <?php if($this->session->flashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= $this->session->flashdata('error'); ?>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= site_url('signup') ?>">

                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="full_name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Sign Up
                </button>

            </form>

            <div class="text-center mt-3">
                Already have an account?
                <a href="<?= site_url('login') ?>">Login</a>
            </div>

        </div>
    </div>
</div>
