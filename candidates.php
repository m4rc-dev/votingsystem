<?php
include 'db.php';

// ADD CANDIDATE
if(isset($_POST['add'])){
    $candFName = $_POST['candFName'];
    $candMName = $_POST['candMName'];
    $candLName = $_POST['candLName'];
    $posID = $_POST['posID'];
    $candStat = $_POST['candStat'];

    $conn->query("INSERT INTO Candidates (candFName, candMName, candLName, posID, candStat)
                  VALUES ('$candFName', '$candMName', '$candLName', '$posID', '$candStat')");
    header("Location: candidates.php");
    exit;
}

// EDIT CANDIDATE
if(isset($_POST['edit'])){
    $id = $_POST['id'];
    $candFName = $_POST['candFName'];
    $candMName = $_POST['candMName'];
    $candLName = $_POST['candLName'];
    $posID = $_POST['posID'];
    $candStat = $_POST['candStat'];

    $conn->query("UPDATE Candidates 
                  SET candFName='$candFName', candMName='$candMName', candLName='$candLName',
                      posID='$posID', candStat='$candStat'
                  WHERE candID='$id'");
}

// CHECK IF EDITING
$edit_mode = false;
$edit_candidates = null;

if(isset($_GET['edit'])){
    $edit_mode = true;
    $edit_id = $_GET['edit'];

    $result = $conn->query("
        SELECT c.*, p.posName 
        FROM Candidates c
        JOIN Positions p ON c.posID = p.posID
        WHERE c.candID = $edit_id
    ");

    $edit_candidates = $result->fetch_assoc();
}

// DEACTIVATE
if(isset($_GET['deactivate'])){
    $id = $_GET['deactivate'];
    $conn->query("UPDATE Candidates SET candStat='inactive' WHERE candID=$id");
}

// GET POSITIONS (for dropdown)
$positions = $conn->query("SELECT * FROM Positions");

// GET ALL CANDIDATES
$candidates = $conn->query("
    SELECT c.*, p.posName
    FROM Candidates c
    JOIN Positions p ON c.posID = p.posID
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>VOTING SYSTEM</title>
</head>
<body>
    <h1>CANDIDATES MANAGEMENT</h1>

    <!-- IF EDIT MODE -->
    <?php if($edit_mode && $edit_candidates): ?>
    <form method="post">
        <h3>EDIT CANDIDATE</h3>
        <input type="hidden" name="id" value="<?= $edit_candidates['candID'] ?>">

        FIRST NAME:
        <input type="text" name="candFName" value="<?= $edit_candidates['candFName'] ?>" required><br>

        MIDDLE NAME:
        <input type="text" name="candMName" value="<?= $edit_candidates['candMName'] ?>" required><br>

        LAST NAME:
        <input type="text" name="candLName" value="<?= $edit_candidates['candLName'] ?>" required><br>

        POSITION:
        <select name="posID" required>
            <?php 
            $posResult = $conn->query("SELECT * FROM Positions"); 
            while($p = $posResult->fetch_assoc()): 
            ?>
                <option value="<?= $p['posID'] ?>"
                    <?= $p['posID'] == $edit_candidates['posID'] ? 'selected' : '' ?>>
                    <?= $p['posName'] ?>
                </option>
            <?php endwhile; ?>
        </select><br>

        STATUS:
        <select name="candStat">
            <option value="active" <?= $edit_candidates['candStat'] == 'active' ? 'selected' : '' ?>>Active</option>
            <option value="inactive" <?= $edit_candidates['candStat'] == 'inactive' ? 'selected' : '' ?>>Inactive</option>
        </select><br>

        <button type="submit" name="edit">Update Candidate</button>
        <a href="candidates.php"><button type="button">Cancel</button></a>
    </form>

    <?php else: ?>

    <!-- ADD CANDIDATE -->
    <form method="post">
        <h3>ADD CANDIDATE</h3>

        FIRST NAME: <input type="text" name="candFName" required><br>
        MIDDLE NAME: <input type="text" name="candMName" required><br>
        LAST NAME: <input type="text" name="candLName" required><br>

        POSITION:
        <select name="posID" required>
            <?php while($p = $positions->fetch_assoc()): ?>
                <option value="<?= $p['posID'] ?>"><?= $p['posName'] ?></option>
            <?php endwhile; ?>
        </select><br>

        STATUS:
        <select name="candStat">
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </select><br>

        <button type="submit" name="add">Add Candidate</button>
    </form>

    <?php endif; ?>

    <!-- CANDIDATES TABLE -->
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>FULL NAME</th>
            <th>POSITION</th>
            <th>STATUS</th>
            <th>ACTIONS</th>
        </tr>

        <?php while($row = $candidates->fetch_assoc()): ?>
        <tr>
            <td><?= $row['candID'] ?></td>
            <td><?= $row['candFName'] ?> <?= $row['candMName'] ?> <?= $row['candLName'] ?></td>
            <td><?= $row['posName'] ?></td>
            <td><?= $row['candStat'] ?></td>
            <td>
                <a href="?edit=<?= $row['candID'] ?>">EDIT</a>

                <?php if($row['candStat'] == 'active'): ?>
                    | <a href="?deactivate=<?= $row['candID'] ?>">DEACTIVATE</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

</body>
</html>
