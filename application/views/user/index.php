    <?php if (!isset($title)) $title = 'My Profile';
    if (!isset($user)) $user = ['image' => 'default.jpg', 'name' => '', 'email' => '', 'date_created' => time(), 'role_id' => 2]; ?>
    <!-- Begin Page Content -->
    <div class="container-fluid">

        <!-- Page Heading -->
        <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>

        <div class="card mb-3" style="max-width: 540px;">
            <div class="row g-0">
                <div class="col-md-4">
                    <img src="<?= base_url('assets/img/profile/') . $user['image']; ?>" class="img-fluid rounded-start">
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                        <h5 class="card-title"><?= $user['name'] ?></h5>
                        <p class="card-text"><?= $user['email'] ?></p>
                        <?php $roleLabel = (isset($user['role_id']) && $user['role_id'] == 1) ? 'Admin' : 'Member'; ?>
                        <p class="card-text">
                            <span class="badge badge-<?= $roleLabel == 'Admin' ? 'danger' : 'secondary' ?>"><?= $roleLabel ?></span>
                        </p>
                        <p class="card-text"><small class="text-body-secondary">Member since <?= date('d F Y', $user['date_created']); ?></small></p>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- /.container-fluid -->

    </div>
    <!-- End of Main Content -->