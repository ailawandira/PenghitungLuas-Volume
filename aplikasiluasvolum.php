<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kalkulator Bangun Ruang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  font-family: 'Poppins', sans-serif;
  overflow: hidden;
  background: linear-gradient(-45deg, #ff9a9e, #fad0c4, #a1c4fd, #c2e9fb);
  background-size: 400% 400%;
  animation: gradientShift 12s ease infinite;
}

@keyframes gradientShift {
  0% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}
    .card {
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
      animation: fadeIn 1s ease;
      background: #fff;
    }
    h2 {
      font-weight: 700;
      background: linear-gradient(45deg, #36d1dc, #5b86e5);
      background-clip: text;
      -webkit-background-clip: text;
      color: transparent;
      -webkit-text-fill-color: transparent;
      animation: glow 2s infinite alternate;
    }
    @keyframes glow {
      from { text-shadow: 0 0 10px #5b86e5; }
      to   { text-shadow: 0 0 25px #36d1dc; }
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: scale(0.9); }
      to   { opacity: 1; transform: scale(1); }
    }
    .btn-custom {
      background: linear-gradient(45deg, #36d1dc, #5b86e5);
      border: none;
      color: white;
      font-weight: 600;
      border-radius: 30px;
      transition: all 0.3s;
    }
    .btn-custom:hover {
      transform: scale(1.1);
      box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    }
    .bubbles span {
      position: absolute;
      bottom: -50px;
      background: rgba(255,255,255,0.25);
      border-radius: 50%;
      animation: bubble 10s infinite;
    }
    @keyframes bubble {
      0%   { transform: translateY(0) scale(0.5); opacity: 0.7; }
      50%  { opacity: 1; }
      100% { transform: translateY(-100vh) scale(1); opacity: 0; }
    }
  </style>
</head>
<body>

<!-- Bubble hiasan -->
<div class="bubbles">
  <?php for ($i=0; $i<12; $i++): ?>
    <span style="left:<?=rand(0,100)?>%; width:<?=rand(15,50)?>px; height:<?=rand(15,50)?>px; animation-delay:<?=rand(0,10)?>s;"></span>
  <?php endfor; ?>
</div>

<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card p-4">
        <h2 class="text-center">Kalkulator Bangun Ruang</h2>
        <form method="post" id="formBangun">
          <div class="mb-3">
            <label class="form-label">Pilih Bangun Ruang:</label>
            <select name="bangun" id="bangun" class="form-select" onchange="showInputs()" required>
              <option value="">-- Pilih --</option>
              <option value="kubus">Kubus</option>
              <option value="balok">Balok</option>
              <option value="bola">Bola</option>
              <option value="tabung">Tabung</option>
              <option value="kerucut">Kerucut</option>
            </select>
          </div>

          <!-- Input akan muncul otomatis -->
          <div id="inputs"></div>

          <div class="text-center">
            <button type="submit" name="hitung" class="btn btn-custom px-4 py-2">Hitung</button>
          </div>
        </form>

        <div class="mt-4">
        <?php
        if (isset($_POST['hitung'])) {
            $bangun = $_POST['bangun'];
            $phi = 3.14;
            $hasil = "";

            switch ($bangun) {
                case 'kubus':
                    $s = $_POST['sisi'];
                    $luas = 6 * ($s**2);
                    $vol  = $s**3;
                    $hasil = "<h5>Kubus</h5>Sisi = $s <br>Luas = $luas <br>Volume = $vol";
                    break;
                case 'balok':
                    $p = $_POST['panjang'];
                    $l = $_POST['lebar'];
                    $t = $_POST['tinggi'];
                    $luas = 2 * (($p*$l)+($p*$t)+($l*$t));
                    $vol  = $p*$l*$t;
                    $hasil = "<h5>Balok</h5>P=$p, L=$l, T=$t <br>Luas = $luas <br>Volume = $vol";
                    break;
                case 'bola':
                    $r = $_POST['jari'];
                    $luas = 4*$phi*($r**2);
                    $vol  = (4/3)*$phi*($r**3);
                    $hasil = "<h5>Bola</h5>r=$r <br>Luas = $luas <br>Volume = $vol";
                    break;
                case 'tabung':
                    $r = $_POST['jari'];
                    $t = $_POST['tinggi'];
                    $luas = 2*$phi*$r*($r+$t);
                    $vol  = $phi*($r**2)*$t;
                    $hasil = "<h5>Tabung</h5>r=$r, T=$t <br>Luas = $luas <br>Volume = $vol";
                    break;
                case 'kerucut':
                    $r = $_POST['jari'];
                    $t = $_POST['tinggi'];
                    $s = sqrt(($r**2)+($t**2));
                    $luas = $phi*$r*($r+$s);
                    $vol  = (1/3)*$phi*($r**2)*$t;
                    $hasil = "<h5>Kerucut</h5>r=$r, T=$t <br>Luas = $luas <br>Volume = $vol";
                    break;
            }
            echo "<div class='alert alert-info mt-3 animate__animated animate__fadeIn'>$hasil</div>";
        }
        ?>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
function showInputs() {
  let bangun = document.getElementById("bangun").value;
  let container = document.getElementById("inputs");
  container.innerHTML = "";

  if (bangun === "kubus") {
    container.innerHTML = `
      <div class="mb-3"><label class="form-label">Sisi:</label>
      <input type="number" name="sisi" class="form-control" required></div>`;
  }
  else if (bangun === "balok") {
    container.innerHTML = `
      <div class="mb-3"><label class="form-label">Panjang:</label>
      <input type="number" name="panjang" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Lebar:</label>
      <input type="number" name="lebar" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Tinggi:</label>
      <input type="number" name="tinggi" class="form-control" required></div>`;
  }
  else if (bangun === "bola") {
    container.innerHTML = `
      <div class="mb-3"><label class="form-label">Jari-jari:</label>
      <input type="number" name="jari" class="form-control" required></div>`;
  }
  else if (bangun === "tabung" || bangun === "kerucut") {
    container.innerHTML = `
      <div class="mb-3"><label class="form-label">Jari-jari:</label>
      <input type="number" name="jari" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Tinggi:</label>
      <input type="number" name="tinggi" class="form-control" required></div>`;
  }
}
</script>

</body>
</html>
