<?php
require_once "db.php";

// Get all LGAs for the dropdown
$lga_sql = "SELECT lga_id, lga_name FROM lga ORDER BY lga_name";
$lga_result = $conn->query($lga_sql);

// Get selected LGA 
$selected_lga = $_GET['lga_id'] ?? '';
$results = null;

if ($selected_lga !== '') {
    $sql = "SELECT
                apr.party_abbreviation,
                SUM(apr.party_score) AS total_score
            FROM announced_pu_results apr
            INNER JOIN polling_unit pu
                ON apr.polling_unit_uniqueid = pu.uniqueid
            WHERE pu.lga_id = ?
            GROUP BY apr.party_abbreviation
            ORDER BY apr.party_abbreviation";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $selected_lga);
    $stmt->execute();
    $results = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Total Votes by LGA</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>

        <h2>Total Election Results by LGA</h2>

        <form method="get">
            <label>Select LGA:</label>

            <select name="lga_id" required>
                <option value="">__ Choose LGA __</option>

                <?php while ($lga = $lga_result->fetch_assoc()): ?>
                    <option value="<?php echo $lga['lga_id']; ?>"
                        <?php if ($selected_lga == $lga['lga_id']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($lga['lga_name']); ?>
                    </option>
                <?php endwhile; ?>

            </select>

            <button type="submit">View Total Results</button>
        </form>

        <?php if ($results): ?>

            <h3>Party Totals</h3>

            <table border="1" cellpadding="8">
                <tr>
                    <th>Party</th>
                    <th>Total Votes</th>
                </tr>

                <?php while ($row = $results->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['party_abbreviation']); ?></td>
                        <td><?php echo htmlspecialchars($row['total_score']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>

        <?php endif; ?>
        
    </body>
</html>