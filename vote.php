<?php
include 'db.php';

session_start();

if (!isset($_SESSION['voterID']) && isset($_POST['login'])) {
    $voterID = $_POST['voterID'];
    $voterPass = $_POST['voterPass'];

    $result = $conn->query("SELECT voterPass FROM Voters WHERE voterID='$voterID' AND voterStat='active' AND voted='n'");

    if ($result && $result->num_rows) {
        $row = $result->fetch_assoc();
        if (password_verify($voterPass, $row['voterPass'])) {
            $_SESSION['voterID'] = $voterID;
            header("Location: vote.php");
            exit;
        } else {
            $error = "Invalid password or already voted.";
        }
    } else {
        $error = "Voter not found, inactive, or already voted.";
    }
    
}

// LOGOUT
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: vote.php");
    exit;
}

// SUBMIT VOTE
if (isset($_SESSION['voterID']) && isset($_POST['submit_vote'])) {
    $voterID = $_SESSION['voterID'];

    foreach ($_POST['votes'] as $posID => $candID) {
        if (!empty($candID)) {
            $conn->query("INSERT IGNORE INTO Votes (posID, voterID, candID) VALUES ('$posID', '$voterID', '$candID')");
        }
    }
    $conn->query("UPDATE Voters SET voted='y' WHERE voterID='$voterID'");
    header("Location: results.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<?php if (!isset($_SESSION['voterID'])): ?>
    <h2>Login to Vote</h2>
    <?php if (isset($error)): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>
    
    <form method="post">
        <input type="text" name="voterID" placeholder="Voter ID" required><br><br>
        <input type="password" name="voterPass" placeholder="Password" required><br><br>
        <button type="submit" name="login">Login</button>
    </form>

<?php else: ?>
    <form method="post" class="logout">
        <button type="submit" name="logout">Logout</button>
    </form>

    <h2>Voting Interface</h2>
    <p>Welcome, <?= $_SESSION['voterID'] ?>! Please select your candidates.</p>

    <form method="post">
        <?php
        $positions = $conn->query("SELECT * FROM Positions WHERE posStat='open'");
        while ($pos = $positions->fetch_assoc()):
        ?>
            <h3><?= $pos['posName'] ?></h3>
            <select name="votes[<?= $pos['posID'] ?>]">
                <option value="">-- Select Candidate --</option>
                <?php
                $candidates = $conn->query("SELECT * FROM Candidates WHERE posID={$pos['posID']} AND candStat='active'");
                while ($cand = $candidates->fetch_assoc()):
                ?>
                    <option value="<?= $cand['candID'] ?>">
                        <?=$cand['candFName']?> <?=$cand['candMName']?> <?=$cand['candLName']?>
                    </option>
                <?php endwhile; ?>
            </select>
            <br><br>
        <?php endwhile; ?>
        <button type="submit" name="submit_vote">Submit Vote</button>
    </form>
<?php endif; ?>

</body>
</html>
