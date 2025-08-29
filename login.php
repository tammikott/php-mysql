<?php
session_start();
include("config.php");

if (isset($_SESSION['tuvastamine'])) {
    header('Location: admin.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kasutaja = $_POST['kasutaja'];
    $parool = $_POST['parool'];
    
    $paring = "SELECT * FROM kasutajad WHERE kasutaja='$kasutaja'";
    $valjund = mysqli_query($yhendus, $paring);
    
    if (mysqli_num_rows($valjund) == 1) {
        $row = mysqli_fetch_assoc($valjund);
        
        if ($parool == $row['parool']) {
            $_SESSION['tuvastamine'] = 'yes';
            header('Location: admin.php');
            exit();
        } else {
            $veateade = "Vale parool!";
        }
    } else {
        $veateade = "Kasutajat ei leitud!";
    }
}
?>

<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Logi sisse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f8ff; padding: 20px; }
        .login-container { max-width: 400px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <div class="login-container">
        <h2 class="text-center">Logi sisse</h2>
        
        <?php if (isset($veateade)): ?>
            <div class="alert alert-danger"><?php echo $veateade; ?></div>
        <?php endif; ?>
        
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Kasutajanimi</label>
                <input type="text" name="kasutaja" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Parool</label>
                <input type="password" name="parool" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Logi sisse</button>
        </form>
        
        <div class="mt-3 text-center">
            <p>Kasutaja: <strong>admin</strong><br>Parool: <strong>admin123</strong></p>
            <a href="index.php" class="btn btn-secondary">Tagasi</a>
        </div>
    </div>
</body>
</html>