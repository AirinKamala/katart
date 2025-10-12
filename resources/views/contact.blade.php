<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Beranda Blog</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: #0b0e1c;
      color: white;
    }
    .hero {
      background: linear-gradient(to bottom right, #3b3b98, #0b0e1c);
      padding: 60px 40px;
      text-align: left;
    }
    .hero h1 {
      font-size: 40px;
      font-weight: bold;
    }
    .hero p {
      font-size: 18px;
      color: #ccc;
      max-width: 700px;
    }
    .posts {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      padding: 40px;
      justify-content: center;
      background: #101428;
    }
    .post {
      background: #1a1f3c;
      border-radius: 8px;
      overflow: hidden;
      width: 300px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    }
    .post img {
      width: 100%;
      height: 180px;
      object-fit: cover;
    }
    .post-content {
      padding: 20px;
    }
    .post-content h3 {
      margin: 0;
      color: #fff;
    }
    .post-content p {
      color: #ccc;
      font-size: 14px;
    }
  </style>
</head>
<body>

  <div class="hero">
    <h1>Kami Tidak Menemukan Ulang Roda</h1>
    <p>
      Blog ini adalah ruang berpikir, merenung, dan mencari makna. Sebuah perjalanan menemukan jati diri melalui seni, tulisan, dan eksplorasi ide. Tulisan-tulisan di sini adalah hasil pemikiran mendalam, pengalaman pribadi, dan pencarian terus-menerus akan arti hidup.
    </p>
  </div>

  <div class="posts">
    <div class="post">
      <img src="https://via.placeholder.com/300x180" alt="Awal Pencarian">
      <div class="post-content">
        <h3>Awal Dari Proses Pencarian Jati Diri</h3>
        <p>Siapakah diri kita? Pertanyaan yang sederhana namun mendalam...</p>
      </div>
    </div>
    <div class="post">
      <img src="https://via.placeholder.com/300x180" alt="Monolog">
      <div class="post-content">
        <h3>Monolog Antara Pikir dan Rasa</h3>
        <p>Perdebatan batin antara logika dan emosi dalam menghadapi realita hidup.</p>
      </div>
    </div>
    <!-- Tambahkan lebih banyak postingan di sini -->
  </div>

</body>
</html>
