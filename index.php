<?php
function temizle_kullanici_adi($s) {
    $s = strip_tags(trim($s));
    // Yalnızca harf, rakam ve alt çizgi kalsın
    return preg_replace('/[^\p{L}\p{N}_]/u', '', $s) ?? '';
}

function sifre_puani($s) {
    $puan = 0;
    if (preg_match('/.{8,}/u', $s)) $puan++;           // uzunluk
    if (preg_match('/\p{Lu}/u', $s)) $puan++;          // büyük harf
    if (preg_match('/\p{Ll}/u', $s)) $puan++;          // küçük harf
    if (preg_match('/\d/', $s)) $puan++;               // rakam
    if (preg_match('/[^\p{L}\p{N}\s]/u', $s)) $puan++; // özel karakter
    return $puan;
}

function sifre_seviyesi($puan) {
    if ($puan <= 2) return "Zayıf";
    if ($puan <= 4) return "Orta";
    return "Güçlü";
}

function eposta_maskele($eposta) {
    [$ad, $alan] = explode("@", $eposta, 2);
    return substr($ad, 0, min(2, strlen($ad) - 1)) . "***@" . $alan;
}

function e($s) {
    return htmlspecialchars($s, ENT_QUOTES, "UTF-8");
}

$kullanici = $eposta = $mesaj = "";
$hatalar = [];
$puan = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $kullanici = temizle_kullanici_adi((string)($_POST["kullanici"] ?? ""));
    $eposta = trim((string)($_POST["eposta"] ?? ""));
    $sifre = (string)($_POST["sifre"] ?? "");
    $puan = sifre_puani($sifre);

    if (!preg_match('/^.{3,20}$/u', $kullanici)) {
        $hatalar[] = "Kullanıcı adı 3-20 karakter olmalı (harf, rakam, alt çizgi).";
    }
    if (!filter_var($eposta, FILTER_VALIDATE_EMAIL)) {
        $hatalar[] = "Geçerli bir e-posta adresi yazın.";
    }
    if ($puan < 5) {
        $hatalar[] = "Şifre en az 8 karakter olmalı; büyük harf, küçük harf, rakam ve özel karakter içermeli.";
    }
    if (!$hatalar) {
        $mesaj = "Hoş geldin, $kullanici! Kayıt e-postan: " . eposta_maskele($eposta);
    }
}

$conn = new mysqli("localhost", "azr237cercomtr_username01a", "SIFRE", "azr237cercomtr_site1");
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("Veritabani baglanti hatasi: " . $conn->connect_error);
}

$sql = "SELECT * FROM arabalar ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Araba Galerisi</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f2f4f7;
            color: #222;
        }

        header {
            background: #172033;
            color: white;
            padding: 25px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        header h1 {
            margin: 0;
        }

        .ekle {
            background: #e63946;
            color: white;
            padding: 12px 18px;
            text-decoration: none;
            border-radius: 6px;
        }

        .ekle:hover {
            background: #c92d3a;
        }

        .container {
            width: 84%;
            max-width: 1200px;
            margin: 35px auto;
        }

        .arabalar {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 22px;
        }

        .araba {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 12px #00000012;
            transition: transform 0.2s;
        }

        .araba:hover {
            transform: translateY(-5px);
        }

        .araba-resim {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
            background: #e5e7eb;
        }

        .resim-yok {
            height: 200px;
            background: #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
        }

        .araba-bilgi {
            padding: 20px;
        }

        .araba h2 {
            color: #172033;
            margin-top: 0;
        }

        .fiyat {
            color: #e63946;
            font-size: 22px;
            font-weight: bold;
        }

        .yil {
            color: #666;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #666;
        }

        @media (max-width: 600px) {
            .container {
                width: 92%;
            }

            header {
                padding: 22px 5%;
            }
        }
        .kayit { max-width: 420px; margin: 35px auto; padding: 24px; background: white; border-radius: 10px; }
        .kayit label { display: block; margin-bottom: 14px; }
        .kayit input { width: 100%; padding: 10px; margin-top: 5px; }
        .kayit button { background: #e63946; color: white; border: 0; padding: 12px 18px; border-radius: 6px; cursor: pointer; }
        .hata { color: #b42318; }
        .basari { color: #137333; }
    </style>
</head>

<body>

<header>
    <h1>Araba Galerisi</h1>
    <a class="ekle" href="ekle.php">+ Araba Ekle</a>
</header>

<?php if (!$mesaj): ?>

<section class="kayit" id="kayit">
    <h2>Kayıt Ol</h2>

    <?php foreach ($hatalar as $hata): ?>
        <p class="hata"><?= e($hata) ?></p>
    <?php endforeach; ?>

    <form method="post" action="#kayit">
        <label>Kullanıcı adı
            <input type="text" name="kullanici" value="<?= e($kullanici) ?>" required>
        </label>
        <label>E-posta
            <input type="text" name="eposta" value="<?= e($eposta) ?>" required>
        </label>
        <label>Şifre
            <input type="password" name="sifre" required>
        </label>
        <button type="submit">Kayıt ol</button>
    </form>

    <?php if ($puan !== null): ?>
        <p>Şifre gücü: <strong><?= sifre_seviyesi($puan) ?></strong> (<?= $puan ?>/5)</p>
    <?php endif; ?>

</section>

<?php else: ?>

<div class="container">
    <p class="basari"><?= e($mesaj) ?></p>
    <p>Şifre gücü: <strong><?= sifre_seviyesi($puan) ?></strong> (<?= $puan ?>/5)</p>
    <h2>Satılık Arabalar</h2>

    <div class="arabalar">
        <?php if ($result && $result->num_rows > 0): ?>

            <?php while ($araba = $result->fetch_assoc()): ?>

                <div class="araba">

                    <?php
                    // Arabanın markasına göre fotoğraf dosyasını belirle.
                    $marka = strtolower(trim($araba["marka"]));
                    $model = strtolower(trim($araba["model"]));

                    $resimler = [
                        "mercedes" => "mercedes_c200.jpg",
                        "renault"  => "renault_clio.jpg",
                        "toyota"   => "toyota_coralla.jpg",
                        "bmw"      => "bmw_320i.jpg"
                    ];

                    $resimDosyasi = $araba["resim"] ?? "";

                    if (empty($resimDosyasi)) {
                        foreach ($resimler as $anahtar => $dosya) {
                            if (strpos($marka, $anahtar) !== false) {
                                $resimDosyasi = $dosya;
                                break;
                            }
                        }
                    }

                    $resimYolu = "resimler/" . basename($resimDosyasi);
                    ?>

                    <?php if (
                        !empty($resimDosyasi) &&
                        file_exists(__DIR__ . "/" . $resimYolu)
                    ): ?>
                        <img
                            src="<?= htmlspecialchars($resimYolu) ?>"
                            alt="<?= htmlspecialchars($araba["marka"] . " " . $araba["model"]) ?>"
                            class="araba-resim"
                        >
                    <?php else: ?>
                        <div class="resim-yok">
                            Fotoğraf bulunamadı
                        </div>
                    <?php endif; ?>

                    <div class="araba-bilgi">
                        <h2>
                            <?= htmlspecialchars($araba["marka"]) ?>
                            <?= htmlspecialchars($araba["model"]) ?>
                        </h2>

                        <p class="yil">
                            Model yılı: <?= (int)$araba["yil"] ?>
                        </p>

                        <p class="fiyat">
                            <?= number_format((float)$araba["fiyat"], 0, ',', '.') ?> TL
                        </p>
                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>
            <p>Henüz galeride araba bulunmuyor.</p>
        <?php endif; ?>
    </div>
</div>

<?php endif; ?>

<footer>
    Araba Galerisi - PHP ve MySQL Ödevi
</footer>

</body>
</html>

<?php
$conn->close();
?>
```
<?php
$conn->close();
?>
