<?php
// login.php
session_start();
require_once 'config/database.php';

// Si l'utilisateur est déjà connecté, on le redirige direct sur l'accueil
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($username) && !empty($password)) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE nom_utilisateur = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['mot_de_passe'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['nom_utilisateur'];
                $_SESSION['role'] = $user['role'];

                header('Location: index.php');
                exit;
            } else {
                $erreur = "Identifiant ou mot de passe incorrect.";
            }
        } catch (PDOException $e) {
            $erreur = "Erreur technique : " . $e->getMessage();
        }
    } else {
        $erreur = "Veuillez remplir tous les champs.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Stock Quincaillerie</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #0f172a; /* Slate foncé pro */
            --accent-color: #f59e0b;  /* Ambre/Orange Quincaillerie */
            --bg-color: #f1f5f9;      /* Gris clair moderne */
        }

        body { 
            font-family: 'Inter', sans-serif; 
            background: radial-gradient(circle at top right, #e2e8f0 0%, var(--bg-color) 100%);
            min-height: 100vh;
        }

        .login-container {
            max-width: 420px;
            width: 100%;
            padding: 20px;
        }

        .card-login { 
            border: none;
            border-radius: 16px;
            background: #ffffff;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.03);
            overflow: hidden;
            position: relative;
        }

        /* Barre d'accentuation supérieure style "chantier/outil" discret */
        .card-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--primary-color) 0%, var(--accent-color) 100%);
        }

        .brand-title {
            font-weight: 700;
            color: var(--primary-color);
            letter-spacing: -0.5px;
        }

        .brand-icon {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            margin: 0 auto 15px auto;
            font-size: 22px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        /* Customisation des champs du formulaire */
        .form-control {
            border-radius: 10px;
            padding: 11px 14px;
            border: 1px solid #cbd5e1;
            font-size: 15px;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.15);
            color: #0f172a;
        }

        /* Bouton de connexion premium */
        .btn-login {
            background-color: var(--primary-color);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.2s ease;
        }

        .btn-login:hover {
            background-color: #1e293b;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.15);
            color: #ffffff;
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .alert-custom {
            background-color: #fef2f2;
            border: 1px solid #fee2e2;
            color: #991b1b;
            border-radius: 10px;
            font-size: 14px;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center">

    <div class="login-container">
        <div class="card card-login p-4 p-sm-5">
            
            <div class="text-center mb-4 mt-2">
                <div class="brand-icon">🛠️</div>
                <h2 class="brand-title mb-1">Stock Quincaillerie<span style="color: var(--accent-color);"></span></h2>
                <p class="text-muted small">Gestion des stocks & flux d'inventaire</p>
            </div>

            <?php if (!empty($erreur)): ?>
                <div class="alert alert-custom d-flex align-items-center py-2 px-3 mb-4" role="alert">
                    <span class="me-2">⚠️</span>
                    <div><?= htmlspecialchars($erreur) ?></div>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <div class="mb-3">
                    <label class="form-label text-secondary small fw-semibold">Nom d'utilisateur</label>
                    <input type="text" name="username" class="form-control" placeholder="Entrez votre identifiant" required autofocus>
                </div>
                
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <label class="form-label text-secondary small fw-semibold mb-0">Mot de passe</label>
                    </div>
                    <input type="password" name="password" class="form-control mt-1" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn btn-login w-100">Se connecter au tableau de bord</button>
            </form>

        </div>
        
        <div class="text-center mt-4">
            <p class="text-muted xs-text small" style="font-size: 12px;">&copy; 2026 StockQuincaillerie v2.0 - Tous droits réservés.</p>
        </div>
    </div>

</body>
</html>  
<?php // Authentification securisee par Babacar Diagne ?> 
