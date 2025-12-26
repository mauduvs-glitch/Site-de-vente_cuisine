<?php
// ===== affichage des erreurs (temporaire, pour déboguer) =====
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// ===== configuration de la base de données =====
$host = 'localhost';   // à adapter
$user = 'root';        // à adapter
$pass = 'root';        // à adapter
$db   = 'biblio';      // nom de la base

// ===== connexion =====
$conn = new mysqli($host, $user, $pass, $db);

// erreur de connexion
if ($conn->connect_error) {
    die("Erreur de connexion MySQL : " . $conn->connect_error);
}

// ===== requête =====
// ici la requête dit qu'elle prend tous les champs (le SELECT *)
// et elle ne sélectionne que le premier enregistrement (LIMIT 1)
$sql = "SELECT * FROM produit LIMIT 1";
$result = $conn->query($sql);

if (!$result) {
    die("Erreur dans la requête SQL : " . $conn->error);
}

$produit = $result->fetch_assoc();
$conn->close();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Fiche produit</title>
    <style>  
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: #f5f5f7;
            color: #222;
            padding: 40px 10px;
        }
        .page {
            max-width: 900px;
            margin: 0 auto;
        }
        .product-card {
            background: #fff;
            border-radius: 16px;
            padding: 24px 28px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.06);
            display: grid;
            grid-template-columns: minmax(0, 3fr) minmax(260px, 2fr);
            gap: 24px;
        }
        @media (max-width: 750px) {
            .product-card {
                grid-template-columns: 1fr;
            }
        }
        .product-title {
            font-size: 1.6rem;
            font-weight: 600;
            margin-bottom: 12px;
        }
        .product-subtitle {
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: #888;
            margin-bottom: 6px;
        }
        .product-description {
            font-size: 0.98rem;
            line-height: 1.6;
            color: #444;
            text-align: justify;
        }
        .tag {
            display: inline-block;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            padding: 4px 10px;
            border-radius: 999px;
            background: #eee;
            color: #555;
            margin-right: 8px;
            margin-bottom: 8px;
        }
        .tag-primary {
            background: #1e90ff15;
            color: #1e5fff;
        }
        .product-meta {
            margin-top: 10px;
            margin-bottom: 18px;
        }
        .specs-card {
            background: #fafafa;
            border-radius: 14px;
            padding: 18px 20px;
            border: 1px solid #e3e3e3;
        }
        .specs-title {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 10px;
        }
        .specs-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }
        .specs-table tr + tr td {
            border-top: 1px solid #e4e4e4;
        }
        .specs-table td {
            padding: 6px 0;
        }
        .specs-table td:first-child {
            width: 40%;
            color: #555;
        }
        .specs-table td:last-child {
            font-weight: 500;
        }
    </style>
</head>
<body>
<div class="page">
    <!-- On test si la requête retourne un résultat ou rien -->
    <?php if (!$produit): ?>
        <p>Aucun produit trouvé.</p>
    <?php else: ?>
        <article class="product-card">
            <section>
                <div class="product-subtitle">Fiche produit</div>
                <h1 class="product-title">
                    <!-- On affiche le nom du produit -->
                    <?php echo htmlspecialchars($produit['nom']); ?>
                </h1>

                <div class="product-meta">
                    <!-- On pourrait imaginer sotcker ces tags dans la base de données -->
                    <span class="tag tag-primary">Silikomart</span>
                    <span class="tag">Moule 3D</span>
                    <span class="tag">Bûche / Noël</span>
                    <span class="tag">Silicone</span>
                </div>

                <p class="product-description">
                    <!-- On affiche la description du produit -->
                    <?php echo nl2br(htmlspecialchars($produit['description'])); ?>
                </p>
            </section>

            <aside>
                <div class="specs-card">
                    <h2 class="specs-title">Caractéristiques techniques</h2>
                    <table class="specs-table">
                        <!-- On affiche les caractéristiques -->
                        <tr>
                            <td>Matière</td>
                            <td><?php echo htmlspecialchars($produit['matiere']); ?></td>
                        </tr>
                        <tr>
                            <td>Longueur</td>
                            <td><?php echo htmlspecialchars($produit['longueur_cm']); ?> cm</td>
                        </tr>
                        <tr>
                            <td>Largeur</td>
                            <td><?php echo htmlspecialchars($produit['largeur_cm']); ?> cm</td>
                        </tr>
                        <tr>
                            <td>Hauteur</td>
                            <td><?php echo htmlspecialchars($produit['hauteur_cm']); ?> cm</td>
                        </tr>
                        <tr>
                            <td>Capacité</td>
                            <td><?php echo htmlspecialchars($produit['capacite_litre']); ?> L</td>
                        </tr>
                        <tr>
                            <td>Coloris</td>
                            <td><?php echo htmlspecialchars($produit['coloris']); ?></td>
                        </tr>
                        <tr>
                            <td>Poids</td>
                            <td><?php echo htmlspecialchars($produit['poids_kg']); ?> kg</td>
                        </tr>
                    </table>
                </div>
            </aside>
        </article>
    <?php endif; ?>
</div>
</body>
</html>
