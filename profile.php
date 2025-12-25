<?php 
require_once 'config.php';
requireLogin();

/* ================== MODE ================== */
$editMode = isset($_GET['edit']) && $_GET['edit'] == 1;

/* ================== IDENTITAS LOGIN ================== */
$nim     = $_SESSION['mhs_nim'];
$nama    = $_SESSION['mhs_nama'];
$status  = $_SESSION['mhs_status'];
$role    = $_SESSION['mhs_role'];
$emailLg = $_SESSION['mhs_email'] ?? '';

/* ================== FILE PROFIL ================== */
$profileDir  = __DIR__ . '/data/profiles';
$profileFile = $profileDir . '/' . $nim . '.json';

if (!is_dir($profileDir)) {
    mkdir($profileDir, 0777, true);
}

/* ================== DATA DEFAULT ================== */
$profile = [
    'nama' => $nama,
    'nim' => $nim,
    'status_mahasiswa' => $status,
    'role' => $role,
    'email' => $emailLg,
    'no_hp' => '',
    'fakultas' => '',
    'prodi' => '',
    'ukm' => '',
    'status_ukm' => 'Calon Anggota',
    'tanggal_gabung' => '',
    'prestasi' => '',
    'foto' => 'default.png'
];

/* ================== LOAD DATA ================== */
if (file_exists($profileFile)) {
    $profile = array_merge(
        $profile,
        json_decode(file_get_contents($profileFile), true)
    );
}

/* ================== SIMPAN DATA ================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $editMode) {
    $fields = [
        'email','no_hp','fakultas','prodi',
        'ukm','status_ukm','tanggal_gabung','prestasi'
    ];

    foreach ($fields as $f) {
        if (isset($_POST[$f])) {
            $profile[$f] = htmlspecialchars(trim($_POST[$f]));
        }
    }

    if (!empty($_FILES['foto']['name'])) {
        $uploadDir = __DIR__ . '/uploads';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg','jpeg','png'])) {
            $filename = 'profile_' . $nim . '.' . $ext;
            move_uploaded_file($_FILES['foto']['tmp_name'], $uploadDir . '/' . $filename);
            $profile['foto'] = $filename;
        }
    }

    file_put_contents($profileFile, json_encode($profile, JSON_PRETTY_PRINT));
    header("Location: profile.php");
    exit;
}

function f($v){ return htmlspecialchars($v); }
function d($e){ return $e ? '' : 'disabled'; }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Mahasiswa - <?= f($profile['nama']); ?></title>
    
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        /* CSS UNTUK TAMPILAN FULL SCREEN */
        body {
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        /* Container dibuat selebar mungkin */
        .profile-container {
            width: 100%;
            padding: 20px;
            box-sizing: border-box;
        }

        .profile-box {
            width: 98%; /* Mengambil hampir seluruh lebar layar */
            max-width: 1600px; /* Batas maksimal agar tidak terlalu renggang di monitor ultra-wide */
            margin: 0 auto;
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            box-sizing: border-box;
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 30px;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }

        .profile-header img {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #800000;
        }

        /* Grid diubah menjadi 3 kolom agar ruang penuh terisi dengan rapi */
        .profile-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr); 
            gap: 30px;
        }

        .profile-grid div label {
            display: block;
            font-weight: bold;
            margin-bottom: 10px;
            color: #444;
        }

        .profile-grid input, 
        .profile-grid select, 
        .profile-grid textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            background: #fff;
            box-sizing: border-box;
            font-size: 16px;
        }

        .profile-grid input:disabled {
            background-color: #f9f9f9;
            border-color: #eee;
        }

        /* Textarea dibuat penuh melewati 3 kolom */
        .full-row {
            grid-column: 1 / span 3;
        }

        .button-group {
            margin-top: 40px;
        }

        .btn-main {
            padding: 15px 35px;
            background: #800000;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        /* Perbaikan responsif untuk layar sedang (tablet) */
        @media (max-width: 1024px) {
            .profile-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .full-row {
                grid-column: 1 / span 2;
            }
        }

        /* Perbaikan untuk layar kecil (HP) */
        @media (max-width: 768px) {
            .profile-grid {
                grid-template-columns: 1fr;
            }
            .full-row {
                grid-column: 1;
            }
            .profile-header {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>
<body>

<?php include __DIR__ . '/partials/header.php'; ?>

<div class="profile-container">
    <div class="profile-box">
        <form method="POST" enctype="multipart/form-data">

            <div class="profile-header">
                <img src="uploads/<?= f($profile['foto']); ?>" alt="Foto Profil">
                <div>
                    <h2 style="font-size: 32px; margin: 0;"><?= f($profile['nama']); ?></h2>
                    <p style="font-size: 20px; color: #666; margin: 5px 0;"><?= f($profile['nim']); ?></p>
                    <span style="background: #800000; color: white; padding: 4px 12px; border-radius: 5px; font-size: 14px;"><?= f($profile['role']); ?></span>

                    <?php if ($editMode): ?>
                        <div style="margin-top: 15px;">
                            <label style="font-size: 12px; display: block;">Ubah Foto:</label>
                            <input type="file" name="foto" accept="image/*">
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="profile-grid">
                <div>
                    <label>Nama</label>
                    <input value="<?= f($profile['nama']); ?>" disabled>
                </div>
                <div>
                    <label>NIM</label>
                    <input value="<?= f($profile['nim']); ?>" disabled>
                </div>
                <div>
                    <label>Status</label>
                    <input value="<?= f($profile['status_mahasiswa']); ?>" disabled>
                </div>
                <div>
                    <label>Email</label>
                    <input name="email" value="<?= f($profile['email']); ?>" <?= d($editMode); ?>>
                </div>
                <div>
                    <label>No HP</label>
                    <input name="no_hp" value="<?= f($profile['no_hp']); ?>" <?= d($editMode); ?>>
                </div>
                <div>
                    <label>Fakultas</label>
                    <input name="fakultas" value="<?= f($profile['fakultas']); ?>" <?= d($editMode); ?>>
                </div>
                <div>
                    <label>Prodi</label>
                    <input name="prodi" value="<?= f($profile['prodi']); ?>" <?= d($editMode); ?>>
                </div>
                <div>
                    <label>UKM</label>
                    <input name="ukm" value="<?= f($profile['ukm']); ?>" <?= d($editMode); ?>>
                </div>
                <div>
                    <label>Status UKM</label>
                    <select name="status_ukm" <?= d($editMode); ?>>
                        <option <?= $profile['status_ukm']=='Calon Anggota'?'selected':''; ?>>Calon Anggota</option>
                        <option <?= $profile['status_ukm']=='Anggota Aktif'?'selected':''; ?>>Anggota Aktif</option>
                        <option <?= $profile['status_ukm']=='Alumni'?'selected':''; ?>>Alumni</option>
                    </select>
                </div>
                <div>
                    <label>Tanggal Bergabung</label>
                    <input type="date" name="tanggal_gabung" value="<?= f($profile['tanggal_gabung']); ?>" <?= d($editMode); ?>>
                </div>

                <div class="full-row">
                    <label>Prestasi</label>
                    <textarea name="prestasi" <?= d($editMode); ?> rows="4"><?= f($profile['prestasi']); ?></textarea>
                </div>
            </div>

            <div class="button-group">
                <?php if ($editMode): ?>
                    <button type="submit" class="btn-main"><i class="fas fa-save"></i> Simpan Profil</button>
                    <a href="profile.php" class="btn-main" style="background:#555;">Batal</a>
                <?php else: ?>
                    <a href="profile.php?edit=1" class="btn-main"><i class="fas fa-edit"></i> Edit Profil</a>
                <?php endif; ?>
            </div>

        </form>
    </div>
</div>



</body>
<?php include __DIR__ . '/partials/footer.php'; ?>
</html>