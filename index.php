<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dimsum Spontan</title>

  <?php
  $cssPath = 'assets/css/style.css';
  $bgPath  = 'assets/img/bg.jpg';
  $logoPath = 'assets/img/logo.jpg';
  ?>

  <?php if (file_exists($cssPath)): ?>
    <link rel="stylesheet" href="<?php echo $cssPath; ?>">
  <?php else: ?>
    <?php echo $cssPath; ?>
    <style>
    
      body { margin:0; font-family: Poppins, sans-serif; background:#fff5f5; }
    </style>
  <?php endif; ?>

  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: "Poppins", sans-serif;
      background: url('<?php echo $bgPath; ?>') no-repeat center center fixed;
      background-size: cover;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      position: relative;
      overflow: hidden;
    }

    .overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(254, 255, 252, 1);
      z-index: 0;
    }

    .container {
      position: relative;
      z-index: 1;
      text-align: center;
      color: #fff;
      backdrop-filter: blur(4px);
      padding: 40px 60px;
      border-radius: 20px;
      background: #b22222;
      box-shadow: 0 0 30px rgba(8, 8, 8, 0.37);
      max-width: 90%;
    }

    .container img {
      max-width: 180px;
      margin-bottom: 20px;
      border-radius: 50%;
      box-shadow: 0 0 15px rgba(13, 13, 13, 0.45);
    }

    h1 {
      font-size: 48px;
      margin: 10px 0;
      color: #ffffffff;
      text-shadow: 0 0 10px rgba(25, 22, 22, 0.32);
    }

    p {
      font-size: 18px;
      margin-bottom: 30px;
      color: #ffffffff;
    }

    .btn {
      display: inline-block;
      padding: 14px 40px;
      background: #fcfbfbff;
      color: #ff0000ff;
      font-size: 20px;
      font-weight: bold;
      border-radius: 30px;
      text-decoration: none;
      transition: 0.3s;
      box-shadow: 0 5px 15px rgba(255, 0, 0, 0.4);
    }

    .btn:hover {
      background: #f9f6f6ff;
      transform: scale(1.05);
    }

    footer {
      position: absolute;
      bottom: 20px;
      width: 100%;
      text-align: center;
      color: #0a0909ff;
      font-size: 14px;
    }

    @media (max-width: 480px) {
      h1 { font-size: 32px; }
      .container { padding: 24px; }
      .container img { max-width: 120px; }
    }
  </style>
</head>

<body>
  <div class="overlay"></div>

  <div class="container" role="main" aria-labelledby="welcomeTitle">
    <?php
    if (!file_exists($logoPath)) {
      echo "<!-- MISSING: $logoPath -->";
    }
    if (!file_exists($bgPath)) {
      echo "<!-- MISSING: $bgPath -->";
    }
    ?>

    <?php if (file_exists($logoPath)): ?>
      <img src="<?php echo $logoPath; ?>" alt="logo.jpg" width="180" height="180">
    <?php else: ?>
      <div style="width:180px;height:180px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:rgba(255,255,255,0.08);margin:0 auto 16px;">
        <strong style="color:#ffe5e5">Logo</strong>
      </div>
    <?php endif; ?>

    <h1 id="welcomeTitle">Selamat Datang</h1>
    <p>Nikmati berbagai menu dimsum pilihan terbaik setiap hari</p>
    <a href="menu.php" class="btn" role="button">Lihat Menu</a>
  </div>

  <footer>
    &copy; <?php echo date("Y"); ?> Dimsum Spontan. Semua hak dilindungi.
  </footer>
</body>
</html>
