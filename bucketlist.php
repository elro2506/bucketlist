<?php
//Hämtar klass och databas
require_once "classes/Bucketlist.php";
require_once "/userhome/elro2506/config.local.php";
if ($db->connect_errno > 0) {
    die("Kunde inte ansluta till databasen");
}

//skapar ett objekt av klassen Bucketlist
$bucketlist = new Bucketlist($db);

//Tar emot och kontrollerar datan från formuläret innan det sparas
if ($_SERVER["REQUEST_METHOD"] == "POST" && !isset($_POST["delete_id"])) {
    $name = trim($_POST["name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $priority = trim($_POST["priority"] ?? "");

    if ($name !== "" && $description !== "" && in_array($priority, ["1", "2", "3"], true)) {
        $bucketlist->add($name, $description, $priority);
        header("Location: bucketlist.php");
        exit;
    } else {
        $error = "Fyll i alla fält och välj en prioritet i listan.";
    }
}

//Kontrollerar om man vill radera en önskning
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete_id"])) {
    //Kontrollerar att id är ett heltal (INT)
    $id = filter_input(INPUT_POST, "delete_id", FILTER_VALIDATE_INT);
    if ($id !== false && $id !== null && $id > 0) {
        $bucketlist->delete($id);

        //Laddar om sidan efter ändringen
        header("Location: bucketlist.php");
        exit;
    }
}

//Hämtar de sparade önskningarna från databasen
$result = $bucketlist->getAll();
?>

<!DOCTYPE html>
<html lang="sv">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bucketlist</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header>
        <nav>
            <?php include("menu.php"); ?>
        </nav>
    </header>
    <main>
        <h1>Min bucketlist</h1>
        <div class="bucketlist-items">
            <?php
            while ($row = $result->fetch_assoc()) {
                echo "<article>";
                echo "<h2>" . htmlspecialchars($row['name']) . "</h2>";
                echo "<p>" . htmlspecialchars($row['description']) . "</p>";
                echo "<p>Prioritet: " . htmlspecialchars($row['priority']) . "</p>";
                echo "<p>Tillagd: " . htmlspecialchars($row['created_at']) . "</p>";
                echo "<form action='bucketlist.php' method='post'>";
                echo "<input type='hidden' name='delete_id' value='" . (int)$row['id'] . "'>";
                echo "<button type='submit'>Radera</button>";
                echo "</form>";
                echo "</article>";
            }
            ?>
        </div>
        <?php
        if (isset($error)) {
            echo "<p class='error'>" . htmlspecialchars($error) . "</p>";
        }
        ?>
        <form action="bucketlist.php" method="post">
            <label for="name">Vad vill du göra?</label>
            <input type="text" id="name" name="name" required><br>
            <label for="description">Beskrivning</label>
            <input type="text" id="description" name="description" required><br>
            <label for="priority">Prioritet</label>
            <select id="priority" name="priority" required>
                <option value="">Välj prioritet</option>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
            </select><br>
            <button type="submit">Lägg till</button>
        </form>
    </main>
    <footer>
        <div class="footer-size">
            <p>Laboration 2 - Webbutveckling för Wordpress</p>
        </div>
    </footer>
</body>

</html>