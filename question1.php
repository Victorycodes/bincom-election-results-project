<?php
require_once "db.php";

$sql = "SELECT
            pu.uniqueid,
            pu.polling_unit_name,
            pu.polling_unit_number,
            lga.lga_name,
            results.party_abbreviation,
            results.party_score
        FROM polling_unit pu
        LEFT JOIN lga 
            ON pu.lga_id = lga.lga_id
        LEFT JOIN announced_pu_results results
            ON pu.uniqueid = results.polling_unit_uniqueid
        WHERE pu.uniqueid = ?
        ORDER BY results.party_abbreviation";

$stmt = $conn->prepare($sql);

$polling_unit_id = $_GET['id'] ?? '';

if ($polling_unit_id !== '') {
    $stmt->bind_param("i", $polling_unit_id);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = false;
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Polling Unit Results</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>

        <h2>Polling Unit Election Result</h2>

        <form method="get">
            <label>Enter Polling Unit ID:</label>
            <input type="number" name="id" required>
            <button type="submit">View Results</button>
        </form>

        <?php if ($result): ?>

            <?php if ($result->num_rows > 0): ?>

                <?php $first = $result->fetch_assoc(); ?>

                <h3><?php echo htmlspecialchars($first['polling_unit_name']); ?></h3>
                <p>Polling Unit ID: <?php echo htmlspecialchars($first['uniqueid']); ?></p>
                <p>LGA: <?php echo htmlspecialchars($first['lga_name'] ?? 'Not available'); ?></p>

                <table border="1" cellpadding="8">
                    <tr>
                        <th>Party</th>
                        <th>Score</th>
                    </tr>

                    <tr>
                        <td><?php echo htmlspecialchars($first['party_abbreviation']); ?></td>
                        <td><?php echo htmlspecialchars($first['party_score']); ?></td>
                    </tr>

                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($first['party_abbreviation']); ?></td>
                            <td><?php echo htmlspecialchars($first['party_score']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            <?php else: ?>
                <p>No results found for this polling unit.</p>
            <?php endif; ?>
        <?php endif; ?>
    </body>
</html>