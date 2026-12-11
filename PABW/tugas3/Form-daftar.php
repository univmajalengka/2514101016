<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran Siswa Baru | SMK Coding</title>  
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="game-container">

    <div class="side-panel">
        <div class="game-label">✦ NEW WORLD ✦</div>

        <div class="pixel-character">🐰</div>

        <h1>HELLO,<br>CALON<br>SISWA-SISWI!</h1>
        <p class="welcome">
            Your new adventure starts here.
            Join our school community!
        </p>

        <div class="level-box">
            <span>PLAYER LEVEL</span>
            <strong>LV. 01</strong>
            <div class="level-bar">
                <div></div>
            </div>
        </div>

        <div class="game-stats">
            <div>♥ HP <b>100/100</b></div>
            <div>★ EXP <b>000</b></div>
        </div>

        <div class="decorations">✿ ✧ ♡ ✿</div>
        <div class="side-footer">PRESS START TO BEGIN</div>
    </div>

    <div class="form-panel">
        <div class="top-info">
            <span>REGISTRASI SISWA BARU</span>
            <span class="online">● ONLINE</span>
        </div>

        <div class="form-heading">
            <span class="small-title">WELCOME TO SMK CODING</span>
            <h2>PROFILE SISWA</h2>
            <p>Isi data dirimu untuk memulai petualangan barumu!</p>
        </div>

        <?php if (isset($_GET['status'])): ?>
          <?php $ok = $_GET['status'] === 'sukses'; ?>
              <p class="status <?= $ok ? 'sukses' : 'gagal' ?>">
          <?= $ok ? 'Pendaftaran berhasil!' : 'Pendaftaran gagal.' ?>
              </p>
        <?php endif; ?>


        <form action="proses-pendaftaran-2.php" method="POST">

            <div class="input-group">
                <label>♡ NAMA LENGKAP</label>
                <input type="text" name="nama"
                    placeholder="Masukkan nama kamu..." required>
            </div>

            <div class="input-group">
                <label>♡ ALAMAT</label>
                <textarea name="alamat"
                    placeholder="Di mana kamu tinggal?"
                    required></textarea>
            </div>

            <div class="input-group">
                <label>♡ JENIS KELAMIN</label>
                <div class="gender-options">
                    <label class="choice">
                        <input type="radio" name="jenis_kelamin"
                            value="laki-laki" required>
                        <span>♂ Laki-laki</span>
                    </label>

                    <label class="choice">
                        <input type="radio" name="jenis_kelamin"
                            value="perempuan">
                        <span>♀ Perempuan</span>
                    </label>
                </div>
            </div>

            <div class="input-group">
                <label>♡ AGAMA</label>
                <select name="agama" required>
                    <option value="">Pilih agama</option>
                    <option value="Islam">Islam</option>
                    <option value="Kristen">Kristen</option>
                    <option value="Hindu">Hindu</option>
                    <option value="Budha">Budha</option>
                    <option value="Atheis">Atheis</option>
                </select>
            </div>

            <div class="input-group">
                <label>♡ SEKOLAH ASAL</label>
                <input type="text" name="sekolah_asal"
                    placeholder="Nama sekolah asal..." required>
            </div>

            <button type="submit" name="daftar">
                ▶ START ADVENTURE
            </button>

        </form>

        <div class="form-footer">
            ✧ MADE WITH LOVE & KNOWLEDGE MAGIC ✧
        </div>
    </div>

</div>

</body>
</html>