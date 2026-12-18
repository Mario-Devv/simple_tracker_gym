<?php
require __DIR__ . "/functions/log/title.php";
require __DIR__ . "/functions/log/showRutines.php";
require __DIR__ . "/functions/log/saveSession.php";
require __DIR__ . "/functions/log/showRutine.php";


$rutinas = getRutine();

$rutinaId = $_GET['rutina'] ?? 1;
$allRutinas = showRutine($rutinaId);
$elmentRutine = showElementsOfRutine($rutinaId);

if (isset($_POST['end_session'])) {
    saveSession($_POST['date_routine'], $_POST['start'], $_POST['end'], 1);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rutina</title>
</head>

<body>
    <header class="header">
        <div class="header__logo">
            <h1 class="header__logo_title">reps</h1>
        </div>

        <div class="header__list_box">
            <nav>
                <ul class="header__list">
                    <li class="header__list_element"><a href="log.php"></a>Log</li>
                    <li class="header__list_element"><a href="routines.php">Routines</a></li>
                    <li class="header__list_element"><a href="#"></a>Exercises</li>
                    <li class="header__list_element"><a href="#"></a>History</li>
                    <li class="header__list_element"><a href="#"></a>Progress</li>
                </ul>
            </nav>
        </div>

        <div>
            <img src="" alt="avatar">
        </div>
    </header>

    <main>

        <h2>Log Sesion</h2>
        <div>
            <?= welcome()[0] . ", " . welcome()[1] . " " . welcome()[2] ?>
        </div>
        <div>
            <div>
                <form method="get">
                    <p>Routine</p>
                    <select name="rutina" onchange="this.form.submit()">
                        <?php foreach ($rutinas as $rutines): ?>
                            <option value="<?= $rutines['id'] ?>" <?= $rutines['id'] == $rutinaId ? 'selected' : '' ?>>
                                <?= htmlspecialchars($rutines['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>


            </div>

            <form method="post">
                <div>
                    <input type="hidden" name="rutina" value="<?= htmlspecialchars($rutinaId) ?>">
                    <label for="date_routine">Date</label>
                    <input type="text" name="date_routine" id="date_routine" value="<?= date('d-m-Y') ?>">
                    <label for="start">Start</label>
                    <input type="text" id="start" name="start" placeholder="00:00">
                    <label for="end">End</label>
                    <input type="text" id="end" name="end" placeholder="00:00">

                    <input type="submit" name="end_session">
                </div>

                <section>
                    
                    <?php foreach ($allRutinas as $allRutine): ?>
                        <p><?= $allRutine['orden']; ?></p>
                        <p><?= $allRutine['nombre']; ?></p>
                        <p><?= "Target ".$allRutine['n_series_objetivo'] . " x " . $allRutine['repeticiones_objetivo']?></p>
                        <div>
                        </div>
                    <?php endforeach; ?>
                </section>
            </form>
        </div>
    </main>
</body>

</html>