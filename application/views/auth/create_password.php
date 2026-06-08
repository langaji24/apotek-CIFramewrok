<div class="container">

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-5">
                    <div class="text-center">
                        <h1 class="h4 text-gray-900 mb-4">Create New Password</h1>
                    </div>

                    <?= $this->session->flashdata('message') ?>

                    <form method="post" action="<?= base_url('auth/create_password') ?>">
                        <div class="form-group">
                            <input type="password" class="form-control form-control-user" id="password1" name="password1" placeholder="New Password">
                            <?= form_error('password1', '<small class="text-danger pl-3">', '</small>'); ?>
                        </div>
                        <div class="form-group">
                            <input type="password" class="form-control form-control-user" id="password2" name="password2" placeholder="Repeat New Password">
                        </div>

                        <button type="submit" class="btn btn-primary btn-user btn-block">Change Password</button>
                    </form>

                    <hr>
                    <div class="text-center">
                        <a class="small" href="<?= base_url('auth') ?>">Back to Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>