<?php
// admin.php
session_start();
include("config.php");

if (!isset($_SESSION['tuvastamine'])) {
    header('Location: login.php');
    exit();
}

if (isset($_GET['kustuta']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $kustuta_paring = "DELETE FROM spot2025 WHERE id = $id";
    mysqli_query($yhendus, $kustuta_paring);
    header("Location: admin.php");
    exit();
}

$otsing_tingimus = "";
if (isset($_GET["otsi"]) && !empty($_GET["otsi"])){
    $s = mysqli_real_escape_string($yhendus, $_GET["otsi"]);
    $cat = $_GET["cat"];
    $otsing_tingimus = "WHERE $cat LIKE '%$s%'";
}

$paring = "SELECT * FROM spot2025 $otsing_tingimus ORDER BY reg_time DESC";
$saada_paring = mysqli_query($yhendus, $paring);
?>

<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administraator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f8ff; padding: 20px; }
        .container { max-width: 1200px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>HKHK spordipäev 2025 - Administreerimine</h1>
            <div>
                <a href="index.php" class="btn btn-secondary">Avalehele</a>
                <a href="logout.php" class="btn btn-danger">Logi välja</a>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <h3>Otsi osalejaid</h3>
                <form method="get" class="row g-3">
                    <div class="col-md-6">
                        <input type="text" name="otsi" class="form-control" placeholder="Otsi..." 
                               value="<?php echo isset($_GET['otsi']) ? $_GET['otsi'] : ''; ?>">
                    </div>
                    <div class="col-md-4">
                        <select name="cat" class="form-select">
                            <option value="fullname" <?php if (isset($_GET['cat']) && $_GET['cat'] == 'fullname') echo 'selected'; ?>>Nimi</option>
                            <option value="category" <?php if (isset($_GET['cat']) && $_GET['cat'] == 'category') echo 'selected'; ?>>Spordiala</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Otsi</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h3>Kõik registreerunud</h3>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <tr>
                            <th>ID</th>
                            <th>Nimi</th>
                            <th>Email</th>
                            <th>Vanus</th>
                            <th>Sugu</th>
                            <th>Spordiala</th>
                            <th>Registreerunud</th>
                            <th>Tegevus</th>
                        </tr>
                        <?php
                        while ($rida = mysqli_fetch_assoc($saada_paring)) {
                            echo "<tr>
                                    <td>{$rida['id']}</td>
                                    <td>{$rida['fullname']}</td>
                                    <td>{$rida['email']}</td>
                                    <td>{$rida['age']}</td>
                                    <td>{$rida['gender']}</td>
                                    <td>{$rida['category']}</td>
                                    <td>{$rida['reg_time']}</td>
                                    <td>
                                        <a href='?kustuta=jah&id={$rida['id']}' class='btn btn-sm btn-danger' 
                                           onclick=\"return confirm('Kas olete kindel, et soovite kustutada?')\">Kustuta</a>
                                    </td>
                                  </tr>";
                        }
                        ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>