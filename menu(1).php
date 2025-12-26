<?php
// ===== affichage des erreurs (pratique pour apprendre) =====
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// ===== connexion base de données =====
$host = 'localhost';
$user = 'root';
$pass = 'root';    // adapte si besoin
$db   = 'biblio';   // adapte si besoin

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erreur MySQL : " . $conn->connect_error);
}

// ===== 1. récupérer la liste de tous les produits =====
$sqlListe = "SELECT id, nom FROM produit ORDER BY nom ASC";
$resultListe = $conn->query($sqlListe);

if (!$resultListe) {
    die("Erreur SQL (liste) : " . $conn->error);
}

$produits = $resultListe->fetch_all(MYSQLI_ASSOC);

// ===== 2. si un id est passé dans l'URL, on va chercher ce produit =====
$produitSelectionne = null;

if (isset($_GET['id']) && ctype_digit($_GET['id'])) {
    $id = (int) $_GET['id'];

    $sqlProd = "SELECT * FROM produit WHERE id = $id";
    $resultProd = $conn->query($sqlProd);

    if ($resultProd && $resultProd->num_rows === 1) {
        $produitSelectionne = $resultProd->fetch_assoc();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>choix d’un produit</title>
    <style>
        body {
            font-family: system-ui, sans-serif;
            background: #f5f5f7;
            margin: 0;
            padding: 40px 20px;
            color: #222;
        }

        .page {
            max-width: 900px;
            margin: 0 auto;
        }

        h1 {
            font-size: 1.8rem;
            margin-bottom: 20px;
            text-align: center;
        }

        form {
            margin-bottom: 24px;
            display: flex;
            gap: 10px;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
        }

        select {
            padding: 6px 10px;
            font-size: 1rem;
            border-radius: 6px;
            border: 1px solid #ccc;
            min-width: 260px;
        }

        button {
            padding: 6px 14px;
            font-size: 0.95rem;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            background: #2563eb;
            color: #fff;
        }

        button:hover {
            background: #1d4ed8;
        }

        .card {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.06);
            padding: 20px 24px;
        }

        .subtitle {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: #888;
            margin-bottom: 6px;
        }

        .title {
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .description {
            font-size: 0.95rem;
            line-height: 1.6;
            color: #444;
            margin-bottom: 16px;
        }

        .specs {
            background: #fafafa;
            border-radius: 12px;
            border: 1px solid #e3e3e3;
            padding: 12px 14px;
            font-size: 0.9rem;
        }

        .specs div {
            margin-bottom: 6px;
        }

        .specs span {
            font-weight: 600;
        }

        .empty {
            text-align: center;
            color: #666;
            font-size: 0.95rem;
            margin-top: 20px;
        }
    </style>
</head>
<body>
<div class="page">
    <h1>choisir un produit</h1>

    <!-- formulaire avec liste déroulante -->
    <form method="get" action="">
        <label for="id">produit :</label>
        <select name="id" id="id">
            <option value="">-- sélectionner un produit --</option>
            <?php foreach ($produits as $p): ?>
                <option value="<?php echo $p['id']; ?>"
                    <?php if (isset($id) && $id == $p['id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($p['nom']); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">afficher la fiche</button>
    </form>

    <!-- fiche du produit sélectionné -->
    <?php if ($produitSelectionne): ?>
        <div class="card">
            <div class="subtitle">fiche produit</div>
            <div class="title">
                <?php echo htmlspecialchars($produitSelectionne['nom']); ?>
            </div>
            <div class="description">
                <?php echo nl2br(htmlspecialchars($produitSelectionne['description'])); ?>
            </div>

            <div class="specs">
                <div><span>Matière :</span>
                    <?php echo htmlspecialchars($produitSelectionne['matiere']); ?>
                </div>
                <div><span>Dimensions :</span>
                    <?php echo $produitSelectionne['longueur_cm']; ?> ×
                    <?php echo $produitSelectionne['largeur_cm']; ?> ×
                    <?php echo $produitSelectionne['hauteur_cm']; ?> cm
                </div>
                <div><span>Capacité :</span>
                    <?php
                    echo $produitSelectionne['capacite_litre']
                        ? $produitSelectionne['capacite_litre'] . ' L'
                        : '—';
                    ?>
                </div>
                <div><span>Coloris :</span>
                    <?php echo htmlspecialchars($produitSelectionne['coloris']); ?>
                </div>
                <div><span>Poids :</span>
                    <?php echo htmlspecialchars($produitSelectionne['poids_kg']); ?> kg
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="empty">
            choisis un produit dans la liste pour afficher sa fiche.
        </div>
    <?php endif; ?>
</div>
</body>
</html>
