<?php
$success = false;
$nama = $wa = $alamat = $catatan = '';
$totalHarga = 0;
$pesanan = [];

$hargaMenu = [
  'Makanan' => [
    'Horog-horog' => 12000, 'Bongko Mento' => 10000, 'Singit' => 20000,
    'Sop Udang' => 25000, 'Kuluban' => 8000, 'Lontong Krubyuk' => 15000
  ],
  'Minuman' => [
    'Gempol Pleret' => 7000, 'Adon Adon Coro' => 7000,
    'Es Rumput Laut' => 8000, 'Kopi Tempur' => 6000, 'Wedang Blung' => 9000
  ],
  'Jajanan' => [
    'Serta Kicak' => 5000, 'Rondho Royal' => 6000, 'Turuk Bintul' => 7000,
    'Bontosan' => 5000, 'Moto Belong' => 6000, 'Carang Madu' => 4000
  ]
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama = trim(filter_input(INPUT_POST, 'nama', FILTER_UNSAFE_RAW) ?: '');
  $wa = trim(filter_input(INPUT_POST, 'wa', FILTER_UNSAFE_RAW) ?: '');
  $alamat = trim(filter_input(INPUT_POST, 'alamat', FILTER_UNSAFE_RAW) ?: '');
  $catatan = trim(filter_input(INPUT_POST, 'catatan', FILTER_UNSAFE_RAW) ?: '');
  $menus = $_POST['menu'] ?? [];
  $quantities = $_POST['jumlah'] ?? [];

  $flatPrices = array_merge(...array_values($hargaMenu));
  foreach ($menus as $index => $menu) {
    $jumlah = max(1, (int) ($quantities[$index] ?? 1));
    $harga = $flatPrices[$menu] ?? 0;
    if (!$harga) continue;
    $subtotal = $harga * $jumlah;
    $totalHarga += $subtotal;
    $pesanan[] = ['menu' => $menu, 'jumlah' => $jumlah, 'subtotal' => $subtotal];
  }
  $success = $nama !== '' && $wa !== '' && $alamat !== '' && count($pesanan) > 0;
}

function rupiah(int $value): string {
  return 'Rp ' . number_format($value, 0, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Jelajahi kuliner tradisional khas Jepara dan pesan menu favorit Anda.">
  <title>KULJEP — Kuliner Khas Jepara</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="nav-wrap">
    <a class="brand" href="index.php" aria-label="Beranda KULJEP">Kuliner <span>Jepara</span></a>
    <nav class="navbar" aria-label="Navigasi utama">
      <a href="#beranda">Beranda</a>
      <a href="#kategori">Kategori</a>
      <a href="#pesan">Pemesanan</a>
      <a href="#tentang">Tentang</a>
    </nav>
  </div>
</header>

<main>
  <section class="hero" id="beranda">
    <div class="hero-inner">
      <div class="hero-copy">
        <div class="eyebrow">Rasa Tradisional Jepara</div>
        <h1>Cita Rasa Jepara dalam Satu Sajian</h1>
        <p>Temukan makanan, minuman, dan jajanan khas Jepara yang menghadirkan cerita dari setiap bumbu dan resep turun-temurun.</p>
        <div class="hero-actions">
          <a class="btn" href="#kategori">Lihat Kuliner</a>
          <a class="btn secondary" href="#pesan">Pesan Sekarang</a>
        </div>
      </div>
    </div>
  </section>

  <section class="section" id="kategori">
    <div class="section-heading">
      <div class="eyebrow" style="color:var(--orange)">Pilihan Terbaik</div>
      <h2>Eksplor Kuliner Jepara</h2>
      <p>Pilih kategori untuk melihat informasi dan karakter rasa dari setiap sajian tradisional.</p>
    </div>
    <div class="category-grid">
      <a class="category-card makanan" href="pages/makanan.php"><div><h3>Makanan</h3><p>6 hidangan khas Jepara</p></div></a>
      <a class="category-card minuman" href="pages/minuman.php"><div><h3>Minuman</h3><p>5 pilihan penyegar dan penghangat</p></div></a>
      <a class="category-card jajanan" href="pages/jajanan.php"><div><h3>Jajanan</h3><p>6 camilan tradisional</p></div></a>
    </div>
  </section>
</main>

<section class="order-section" id="pesan">
  <div class="order-card">
    <div class="order-copy">
      <div class="eyebrow">Pemesanan</div>
      <h2>Pesan menu favorit Anda</h2>
      <p>Isi data penerima, pilih menu, lalu tentukan jumlah pesanan. Total akan dihitung otomatis.</p>
    </div>

    <?php if (!$success): ?>
    <form method="POST" class="order-form">
      <div class="form-grid">
        <div class="form-group"><label for="nama">Nama Lengkap</label><input id="nama" type="text" name="nama" required maxlength="80"></div>
        <div class="form-group"><label for="wa">No. WhatsApp</label><input id="wa" type="tel" name="wa" required maxlength="20" placeholder="08xxxxxxxxxx"></div>

        <div class="form-group full">
          <label>Menu Pesanan</label>
          <div id="menu-wrapper">
            <div class="menu-item">
              <select name="menu[]" required aria-label="Pilih menu">
                <option value="">Pilih Menu</option>
                <?php foreach ($hargaMenu as $kategori => $items): ?>
                  <optgroup label="<?= htmlspecialchars($kategori) ?>">
                    <?php foreach ($items as $menu => $harga): ?><option value="<?= htmlspecialchars($menu) ?>"><?= htmlspecialchars($menu) ?> — <?= rupiah($harga) ?></option><?php endforeach; ?>
                  </optgroup>
                <?php endforeach; ?>
              </select>
              <input type="number" name="jumlah[]" class="jumlah" min="1" max="99" value="1" aria-label="Jumlah">
              <button type="button" class="hapus" aria-label="Hapus menu">×</button>
            </div>
            <button type="button" id="tambahMenu" class="tambah-menu">+ Tambah Menu</button>
          </div>
        </div>

        <div class="form-group full"><label for="alamat">Alamat Lengkap</label><input id="alamat" type="text" name="alamat" required maxlength="180"></div>
        <div class="form-group full"><label for="catatan">Catatan</label><textarea id="catatan" name="catatan" maxlength="300" placeholder="Contoh: tidak pedas atau tingkat manis tertentu"></textarea></div>
      </div>
      <div class="submit-row"><div class="total">Total: <span id="totalHarga">Rp 0</span></div><button class="btn" type="submit">Pesan Sekarang</button></div>
    </form>
    <?php elseif (count($pesanan) > 0): ?>
    <div class="success-card">
      <div class="eyebrow" style="color:var(--green)">Pesanan berhasil</div>
      <h2>Terima kasih, <?= htmlspecialchars($nama) ?>!</h2>
      <ul>
        <li><strong>WhatsApp:</strong> <?= htmlspecialchars($wa) ?></li>
        <li><strong>Alamat:</strong> <?= htmlspecialchars($alamat) ?></li>
        <li><strong>Catatan:</strong> <?= $catatan !== '' ? htmlspecialchars($catatan) : '-' ?></li>
      </ul>
      <ul><?php foreach ($pesanan as $p): ?><li><?= htmlspecialchars($p['menu']) ?> (<?= $p['jumlah'] ?>×) — <?= rupiah($p['subtotal']) ?></li><?php endforeach; ?></ul>
      <div class="total">Total: <?= rupiah($totalHarga) ?></div>
      <p><a class="btn" href="index.php#pesan">Pesan Lagi</a></p>
    </div>
    <?php else: ?>
    <div class="success-card"><h2>Pesanan belum lengkap</h2><p>Lengkapi nama, WhatsApp, alamat, dan pilih menu.</p><a class="btn" href="index.php#pesan">Kembali ke Form</a></div>
    <?php endif; ?>
  </div>
</section>

<section class="section" id="tentang">
  <div class="section-heading">
    <div class="eyebrow" style="color:var(--orange)">Tentang KULJEP</div>
    <h2>Melestarikan Rasa Khas Jepara</h2>
    <p>KULJEP hadir sebagai katalog kuliner digital untuk memperkenalkan makanan, minuman, dan jajanan tradisional Jepara kepada masyarakat luas.</p>
  </div>
</section>

<footer>
  <div class="footer-inner">
    <div>
      <h3>KULJEP</h3>
      <p>Menjelajahi cita rasa tradisional Jepara dan mendukung pelestarian kuliner lokal.</p>
    </div>
    <iframe title="Peta Jepara" src="https://www.google.com/maps?q=Jepara%20Kota&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
  </div>
  <div class="copyright">© <?= date('Y') ?> Kuliner Jepara</div>
</footer>
<script src="assets/js/main.js"></script>
</body>

</html>
