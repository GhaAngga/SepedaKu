```php
<div class="main-content">

    <!-- Header -->
    <div class="page-header">
        <h2>Profil Saya</h2>
        <p>Kelola informasi akun dan data pribadi Anda.</p>
    </div>

    <div class="booking-layout">

        <!-- Informasi Profil -->
        <div>

            <div class="card mb-3">

                <div class="card-body text-center">

                    <div style="
                        width:100px;
                        height:100px;
                        border-radius:50%;
                        background:var(--primary);
                        color:white;
                        font-size:36px;
                        font-weight:bold;
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        margin:0 auto 20px;
                    ">
                        <?= strtoupper(substr($user->nama,0,1)) ?>
                    </div>

                    <h3><?= $user->nama ?></h3>

                    <p style="color:var(--gray);">
                        <?= $user->email ?>
                    </p>

                    <span class="badge badge-success">
                        <?= ucfirst($user->role) ?>
                    </span>

                </div>

            </div>

            <div class="card">

                <div class="card-body">

                    <h3 class="mb-2">Informasi Akun</h3>

                    <table class="table">

                        <tr>
                            <td width="180"><strong>Nama Lengkap</strong></td>
                            <td><?= $user->nama ?></td>
                        </tr>

                        <tr>
                            <td><strong>Email</strong></td>
                            <td><?= $user->email ?></td>
                        </tr>

                        <tr>
                            <td><strong>No. HP</strong></td>
                            <td><?= !empty($user->no_hp) ? $user->no_hp : '-' ?></td>
                        </tr>

                        <tr>
                            <td><strong>Alamat</strong></td>
                            <td><?= !empty($user->alamat) ? nl2br($user->alamat) : '-' ?></td>
                        </tr>

                        <tr>
                            <td><strong>Role</strong></td>
                            <td><?= ucfirst($user->role) ?></td>
                        </tr>

                    </table>

                </div>

            </div>

        </div>

        <!-- Form Edit -->
        <div>

            <div class="card">

                <div class="card-body">

                    <h3 class="mb-3">Edit Profil</h3>

                    <form action="<?= base_url('penyewa/update_profil') ?>"
                          method="POST">

                        <div class="form-group">

                            <label class="form-label">
                                Nama Lengkap
                            </label>

                            <input
                                type="text"
                                name="nama"
                                class="form-control"
                                value="<?= set_value('nama',$user->nama) ?>"
                                required>

                        </div>

                        <div class="form-group">

                            <label class="form-label">
                                Email
                            </label>

                            <input
                                type="email"
                                class="form-control"
                                value="<?= $user->email ?>"
                                readonly>

                            <small class="form-text">
                                Email tidak dapat diubah.
                            </small>

                        </div>

                        <div class="form-group">

                            <label class="form-label">
                                Nomor HP
                            </label>

                            <input
                                type="text"
                                name="no_hp"
                                class="form-control"
                                value="<?= set_value('no_hp',$user->no_hp) ?>">

                        </div>

                        <div class="form-group">

                            <label class="form-label">
                                Alamat
                            </label>

                            <textarea
                                name="alamat"
                                class="form-control"
                                rows="4"><?= set_value('alamat',$user->alamat) ?></textarea>

                        </div>

                        <hr style="margin:20px 0;">

                        <h4 style="margin-bottom:15px;">
                            Ubah Password
                        </h4>

                        <div class="form-group">

                            <label class="form-label">
                                Password Baru
                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control">

                            <small class="form-text">
                                Kosongkan jika tidak ingin mengubah password.
                            </small>

                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary btn-block">

                            💾 Simpan Perubahan

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>
```

