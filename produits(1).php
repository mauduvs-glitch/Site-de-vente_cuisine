<?php
// ===== debug (à enlever en production) =====
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// ===== connexion DB =====
$host = 'localhost';
$user = 'root';       // adapte si besoin
$pass = 'root';       // idem
$db   = 'biblio';      // nom de ta base

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erreur MySQL : " . $conn->connect_error);
}

$sql = "SELECT * FROM produit ORDER BY nom ASC";
$result = $conn->query($sql);

if (!$result) {
    die("Erreur SQL : " . $conn->error);
}

$produits = $result->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Catalogue produits</title>
<style>
    body {
        font-family: system-ui, sans-serif;
        background: #f5f5f7;
        margin: 0;
        padding: 40px;
        color: #222;
    }

    h1 {
        font-size: 1.9rem;
        margin-bottom: 20px;
        text-align: center;
        font-weight: 600;
    }

    .catalogue {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 24px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .card {
        background: #fff;
        padding: 20px;
        border-radius: 14px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.06);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .card h2 {
        font-size: 1.2rem;
        margin-bottom: 10px;
        font-weight: 600;
        line-height: 1.3;
    }

    .description {
        font-size: 0.9rem;
        color: #444;
        margin-bottom: 14px;
        line-height: 1.5;
    }

    .specs {
        background: #fafafa;
        border: 1px solid #e3e3e3;
        border-radius: 12px;
        padding: 12px;
        font-size: 0.85rem;
    }

    .specs div {
        margin-bottom: 6px;
    }

    .specs div:last-child {
        margin-bottom: 0;
    }

    .specs span {
        font-weight: 600;
    }
</style>
</head>
<body>

<h1>catalogue des produits</h1>

<div class="catalogue">
    <?php foreach ($produits as $p): ?>
        <div class="card">

            <h2><?php echo htmlspecialchars($p['nom']); ?></h2>

            <div class="description">
                <?php echo htmlspecialchars($p['description']); ?>
            </div>

            <div class="specs">
                <div><span>Matière :</span> <?php echo htmlspecialchars($p['matiere']); ?></div>
                <div><span>Dimensions :</span>
                    <?php echo $p['longueur_cm']; ?> ×
                    <?php echo $p['largeur_cm']; ?> ×
                    <?php echo $p['hauteur_cm']; ?> cm
                </div>
                <div><span>Capacité :</span>
                    <?php echo $p['capacite_litre'] ? $p['capacite_litre'].' L' : '—'; ?>
                </div>
                <div><span>Coloris :</span> <?php echo htmlspecialchars($p['coloris']); ?></div>
                <div><span>Poids :</span> <?php echo htmlspecialchars($p['poids_kg']); ?> kg</div>
            </div>

        </div>
    <?php endforeach; ?>
</div>

</body>
</html>
