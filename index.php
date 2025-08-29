<?php
include("config.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['salvesta'])) {
    $fullname = htmlspecialchars(trim($_POST['fullname']));
    $email = htmlspecialchars(trim($_POST['email']));
    $age = intval($_POST['age']);
    $gender = $_POST['gender'];
    $category = $_POST['category'];
    
    $lisa_paring = "INSERT INTO spot2025 (fullname, email, age, gender, category) 
                    VALUES ('$fullname', '$email', $age, '$gender', '$category')";
    
    if (mysqli_query($yhendus, $lisa_paring)) {
        header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
        exit();
    } else {
        $veateade = "Viga registreerimisel: " . mysqli_error($yhendus);
    }
}
?>

<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HKHK spordipäev 2025</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .alert { margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container mt-4">
        <h1 class="text-center">HKHK spordipäev 2025</h1>
        
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">Registreerimine õnnestus!</div>
        <?php endif; ?>
        
        <?php if (isset($veateade)): ?>
            <div class="alert alert-danger"><?php echo $veateade; ?></div>
        <?php endif; ?>

        <div class="row mt-4">
            <div class="col-md-6">
                <h2>Registreerimisvorm</h2>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Nimi</label>
                        <input type="text" name="fullname" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Vanus</label>
                        <input type="number" name="age" class="form-control" min="16" max="88" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sugu</label>
                        <select name="gender" class="form-select" required>
                            <option value="">Vali sugu</option>
                            <option value="mees">Mees</option>
                            <option value="naine">Naine</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Spordiala</label>
                        <select name="category" class="form-select" required>
                            <option value="">Vali spordiala</option>
                            <option value="jooks">Jooks</option>
                            <option value="ujumine">Ujumine</option>
                            <option value="körgpall">Körgpall</option>
                            <option value="jalgpall">Jalgpall</option>
                            <option value="vorkpall">Võrkpall</option>
                        </select>
                    </div>
                    <button type="submit" name="salvesta" class="btn btn-primary">Registreeri</button>
                </form>
            </div>
            
            <div class="col-md-6">
                <h2>Viimati registreerunud</h2>
                <table class="table table-striped">
                    <tr>
                        <th>Nimi</th>
                        <th>Spordiala</th>
                        <th>Vanus</th>
                    </tr>
                    <?php
                    $paring = "SELECT fullname, category, age FROM spot2025 ORDER BY reg_time DESC LIMIT 5";
                    $valjund = mysqli_query($yhendus, $paring);
                    
                    while ($rida = mysqli_fetch_assoc($valjund)) {
                        echo "<tr>
                                <td>{$rida['fullname']}</td>
                                <td>{$rida['category']}</td>
                                <td>{$rida['age']}</td>
                              </tr>";
                    }
                    ?>
                </table>
                
                <div class="mt-3">
                    <a href="login.php" class="btn btn-secondary">Administraatorile</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>