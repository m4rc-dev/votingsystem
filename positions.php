<?php
include 'db.php';

//add
if(isset($_POST['add'])){
    $posName = $_POST['posName'];
    $numOfPositions = $_POST['numOfPositions'];
    $posStat = $_POST['posStat'];
    $conn->query("INSERT INTO Positions (posName, numOfPositions, posStat) VALUES ('$posName', '$numOfPositions', '$posStat')");
}

//edit
if(isset($_POST['edit'])){
    $id = $_POST['id'];
    $posName = $_POST['posName'];
    $numOfPositions = $_POST['numOfPositions'];
    $posStat = $_POST['posStat'];
    $conn->query("UPDATE Positions SET posName='$posName', numOfPositions='$numOfPositions', posStat='$posStat' WHERE posID=$id");
}

//check if editing
$edit_mode = false;
$edit_positions = null;

if(isset($_GET['edit'])){
    $edit_mode = true;
    $edit_id = $_GET['edit'];
    $results = $conn->query("SELECT * FROM Positions WHERE posID=$edit_id");
    $edit_positions = $results->fetch_assoc();
}

//deactivate
if(isset($_GET['deactivate'])){
    $id = $_GET['deactivate'];
    $conn->query("UPDATE Positions SET posStat='closed' WHERE posID=$id");
}

$positions = $conn->query("SELECT * FROM Positions");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VOTING SYSTEM</title>
</head>
<body>
    <h1>POSITIONS MANAGEMENT</h1>

    <!--EDIT POSITIONS-->
    <?php if($edit_mode && $edit_positions):?>
    <form method="post">
        <h2>EDIT POSITIONS</h2>
        <input type="hidden" name="id" value="<?=$edit_positions['posID']?>">
        POSITION NAME : <input type="text" name="posName" value="<?=$edit_positions['posName']?>" required><br>
        NUMBER OF POSITIONS : <input type="number" name="numOfPositions" value="<?=$edit_positions['numOfPositions']?>" required><br>
        STATUS :
        <SELECT name="posStat">
            <option value="open" <?=$edit_positions['posStat'] == 'open' ? 'selected' : ''?>>Open</option>
            <option value="closed" <?=$edit_positions['posStat'] == 'closed' ? 'selected' : ''?>>Closed</option>
        </SELECT><br>
        <button type="submit" name="edit">Update Positions</button>
        <button><a href="positions.php">Cancel</a></button>
    </form>
    <?php else:?>

    <!--ADDING POSITIONS-->
    <form method="post">
        <h2>Adding Positions</h2>
        <input type="hidden" name="id" value="">
        POSITION NAME : <input type="text" name="posName" required><br>
        NUMBER OF POSITIONS : <input type="number" name="numOfPositions" required><br>
        STATUS :
        <select name="posStat">
            <option value="open">open</option>
            <option value="closed">closed</option>
        </select><br>
        <button type="submit" name="add">Add Position</button>
    </form>
    <?php endif;?>
    <table border=1>
        <tr>
            <th>ID</th>
            <th>POSITIONS NAME</th>
            <th>NO. OF POSITIONS</th>
            <th>STATUS</th>
            <th>ACTIONS</th>
        </tr>
        <?php while($row = $positions->fetch_assoc()):?>
            <tr>
                <td><?=$row['posID']?></td>
                <td><?=$row['posName']?></td>
                <td><?=$row['numOfPositions']?></td>
                <td><?=$row['posStat']?></td>
                <td>
                    <a href="?edit=<?=$row['posID']?>">EDIT</a>
                    <?php if($row['posStat'] == 'open'):?>
                        <a href="?deactivate=<?=$row['posID']?>">DEACTIVATE</a>
                    <?php endif;?>
                </td>
            </tr>
        <?php endwhile;?>    
    </table>
</body>
</html>