<?php
$pesan = "";

if (isset($_POST['ubah_password'])) {
    $password_lama = md5($_POST['password_lama']);
    $password_baru = $_POST['password_baru'];
    $konfirmasi = $_POST['konfirmasi_password'];

    $user = $_SESSION['user'];

    $cek = $db->get("users", [
        'user' => $user,
        'pass' => $password_lama,
        'role' => 'penghuni'
    ]);

    if (!$cek) {
        $pesan = "Password lama tidak sesuai!";
    } elseif (strlen($password_baru) < 8) {
        $pesan = "Password baru minimal 8 karakter!";
    } elseif ($password_baru !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak cocok!";
    } else {
        $berhasil = $db->save("users", [
            'pass' => md5($password_baru)
        ], [
            'user' => $user,
            'role' => 'penghuni'
        ]);

        if ($berhasil) {
            $pesan = "Password berhasil diubah!";
        } else {
            $pesan = "Password gagal diubah!";
        }
    }
}
?>

<div class="app-content">
  <div class="container-fluid">
    <h3 class="mb-3">Ubah Password</h3>

    <?php if ($pesan != ""): ?>
      <div class="alert alert-info">
        <?= htmlspecialchars($pesan); ?>
      </div>
    <?php endif; ?>

    <div class="card">
      <div class="card-body">
        <form method="POST">
          <div class="mb-3">
            <label>Password Lama</label>
            <input type="password" name="password_lama"
              class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Password Baru</label>
            <input type="password" name="password_baru"
              class="form-control" minlength="8" required>
          </div>

          <div class="mb-3">
            <label>Konfirmasi Password Baru</label>
            <input type="password" name="konfirmasi_password"
              class="form-control" minlength="8" required>
          </div>

          <button type="submit" name="ubah_password"
            class="btn btn-primary">
            Simpan Password
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
