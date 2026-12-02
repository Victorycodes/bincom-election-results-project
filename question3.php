<?php
require_once "db.php";

$message = "";

// Get polling units
$polling_units = $conn->query(
    "SELECT uniqueid, polling_unit_name, polling_unit_number
     FROM polling_unit
     ORDER BY uniqueid"
);

// Get political parties
$parties = $conn->query(
    "SELECT Id, Partyid, Partyname FROM party ORDER BY Partyname"
);

// Process submitted results
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $polling_unit_id = (int)($_POST["polling_unit_id"] ?? 0);
    $scores = $_POST["scores"] ?? [];

    $check = $conn->prepare(
        "SELECT uniqueid FROM polling_unit WHERE uniqueid = ?"
    );
    $check->bind_param("i", $polling_unit_id);
    $check->execute();

    if ($check->get_result()->num_rows === 0) {

        $message = "Please select a valid polling unit.";

    } else {

        $conn->begin_transaction();

        try {

            $stmt = $conn->prepare(
                "INSERT INTO announced_pu_results
                (polling_unit_uniqueid, party_abbreviation,
                 party_score, entered_by_user, date_entered,
                 user_ip_address)
                VALUES (?, ?, ?, ?, NOW(), ?)"
            );

            $party_lookup = $conn->prepare(
                "SELECT Partyid FROM party WHERE Id = ?"
            );

            $user = "Admin";
            $ip = $_SERVER["REMOTE_ADDR"] ?? "Unknown";
            $saved = 0;

            foreach ($scores as $party_id => $score) {

                if ($score === "") {
                    continue;
                }

                if (!ctype_digit((string)$score)) {
                    throw new Exception("Enter valid whole numbers.");
                }

                $party_id = (int)$party_id;
                $score = (int)$score;

                $party_lookup->bind_param("i", $party_id);
                $party_lookup->execute();

                $party_result = $party_lookup->get_result();
                $party = $party_result->fetch_assoc();

                if (!$party) {
                    throw new Exception("Invalid party.");
                }

                $abbr = strtoupper(trim($party["Partyid"]));

                $stmt->bind_param(
                    "isiss",
                    $polling_unit_id,
                    $abbr,
                    $score,
                    $user,
                    $ip
                );

                $stmt->execute();
                $saved++;
            }

            if ($saved === 0) {
                throw new Exception("Enter at least one score.");
            }

            $conn->commit();

            $message = "Results saved successfully!";

            $stmt->close();
            $party_lookup->close();

        } catch (Exception $e) {

            $conn->rollback();
            $message = "Error: " . $e->getMessage();

        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Enter Polling Unit Results</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h2>Enter Polling Unit Election Results</h2>

<p>
    <?php echo htmlspecialchars($message); ?>
</p>

<form method="POST">

    <h3>Select Polling Unit</h3>

    <select name="polling_unit_id" required>

        <option value="">-- Select Polling Unit --</option>

        <?php while ($unit = $polling_units->fetch_assoc()): ?>

            <?php
            $name = trim($unit['polling_unit_name'] ?? '');
            $number = trim($unit['polling_unit_number'] ?? '');
            ?>

            <option value="<?php echo $unit['uniqueid']; ?>">

                <?php
                if ($name !== '') {

                    echo htmlspecialchars($name);

                } elseif ($number !== '') {

                    echo "Polling Unit " . htmlspecialchars($number);

                } else {

                    echo "Polling Unit ID: " .
                         htmlspecialchars($unit['uniqueid']);
                }
                ?>

            </option>

        <?php endwhile; ?>

    </select>

    <h3>Enter Party Scores</h3>

    <?php while ($party = $parties->fetch_assoc()): ?>

        <p>

            <label>
                <?php echo htmlspecialchars($party['Partyname']); ?>
            </label>

            <input
                type="number"
                name="scores[<?php echo $party['Id']; ?>]"
                min="0"
                step="1"
                placeholder="Enter votes"
            >

        </p>

    <?php endwhile; ?>

    <br>

    <button type="submit">Save Results</button>

</form>

<br>

<a href="index.php">Back to Homepage</a>

</body>
</html>