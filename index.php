<?php
$conn = new mysqli("localhost", "azr237cercomtr_username01a", "Azrairem.131640", "azr237cercomtr_site1");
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
    </style>
</head>

<body>

<header>
    <h1>Araba Galerisi</h1>
    <a class="ekle" href="ekle.php">+ Araba Ekle</a>
</header>

<div class="container">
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

<footer>
    Araba Galerisi - PHP ve MySQL Ödevi
</footer>

</body>
</html>

<?php
$conn->close();
?>