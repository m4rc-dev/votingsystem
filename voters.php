<?php
include 'db.php';

//add
if(isset($_POST['add'])){
    $voterID = $_POST['voterID'];
    $voterPass = password_hash($_POST['voterPass'], PASSWORD_DEFAULT);
    $voterFName = $_POST['voterFName'];
    $voterMName = $_POST['voterMName'];
    $voterLName = $_POST['voterLName'];
    $voterStat = $_POST['voterStat'];
    $voted = $_POST['voted'];
    $conn->query("INSERT INTO Voters (voterID, voterPass, voterFName, voterMName, voterLName, voterStat, voted) 
    VALUES ('$voterID', '$voterPass', '$voterFName', '$voterMName', '$voterLName', '$voterStat', '$voted')");
}
//edit
if(isset($_POST['edit'])){
    $id = $_POST['id'];
    $voterPass = password_hash($_POST['voterPass'], PASSWORD_DEFAULT);
    $voterFName = $_POST['voterFName'];
    $voterMName = $_POST['voterMName'];
    $voterLName = $_POST['voterLName'];
    $voterStat = $_POST['voterStat'];
    $voted = $_POST['voted'];
    $conn->query("UPDATE Voters SET voterPass='$voterPass', voterFName='$voterFName', voterMName='$voterMName', voterLName='$voterLName', voterStat='$voterStat', voted='$voted' WHERE voterID='$id'");
}
//check if editing
$edit_mode = false;
$edit_voters = null;
if(isset($_GET['edit'])){
    $edit_mode = true;
    $edit_id = $_GET['edit'];
    $result = $conn->query("SELECT * FROM Voters WHERE voterID=$edit_id");
    $edit_voters = $result->fetch_assoc();
}
//deactivate
if(isset($_GET['deactivate'])){
    $id = $_GET['deactivate'];
    $conn->query("UPDATE Voters SET voterStat='inactive' WHERE voterID=$id");
}


$voters = $conn->query("SELECT * FROM Voters");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VOTING SYSTEM</title>
</head>
<body>
    
    <h1>VOTERS MANAGEMENT</h1>

    <?php if($edit_mode && $edit_voters):?>
    <!--Editing Voters-->
    <form method="post">
        VOTER ID: <input type="text" name="id" value="<?=$edit_voters['voterID']?>" readonly><br>
        PASSWORD: <input type="password" name="voterPass" value="<?=$edit_voters['voterPass']?>" required><br>
        FIRST NAME: <input type="text" name="voterFName" value="<?=$edit_voters['voterFName']?>" required><br>
        MIDDLE NAME: <input type="text" name="voterMName" value="<?=$edit_voters['voterMName']?>"><br>
        LAST NAME: <input type="text" name="voterLName" value="<?=$edit_voters['voterLName']?>" required><br>
        STATUS:
        <SELECT name="voterStat">
            <option value="active" <?=$edit_voters['voterStat'] == 'active' ? 'selected' : ''?>>Active</option>
            <option value="inactive" <?=$edit_voters['voterStat'] == 'inactive' ? 'selected' : ''?>>Inactive</option>
        </SELECT><br>
        VOTED:
        <SELECT name="voted">
            <option value="n" <?=$edit_voters['voted'] == 'n' ? 'selected' : ''?>>N</option>
            <option value="y" <?=$edit_voters['voted'] == 'y' ? 'selected' : ''?>>Y</option>
        </SELECT><br>
        <button type="submit" name="edit">Update Voters</button>
        <button><a href="voters.php">Cancel</a></button>
    </form>
    <?php else: ?>
    <!--Adding Voters-->
    <form method="post">
        <h3>ADDING VOTERS</h3>
        VOTER ID: <input type="text" name="voterID" required><br>
        PASSWORD: <input type="password" name="voterPass" required><br>
        FIRST NAME: <input type="text" name="voterFName" required><br>
        MIDDLE NAME: <input type="text" name="voterMName"><br>
        LAST NAME: <input type="text" name="voterLName" required><br>
        STATUS:
        <SELECT name="voterStat">
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </SELECT><br>
        VOTED:
        <SELECT name="voted">
            <option value="n">N</option>
            <option value="y">Y</option>
        </SELECT><br>
        <button type="submit" name="add">ADD VOTERS</button>
    </form>
    <?php endif;?>
    <table border=1>
        <tr>
            <th>VOTER ID</th>
            <th>FULL NAME</th>
            <th>STATUS</th>
            <th>VOTED</th>
            <th>ACTIONS</th>
        </tr>
        <?php while($row = $voters->fetch_assoc()):?>
            <tr>
                <td><?=$row['voterID']?></td>
                <td><?=$row['voterFName']?> <?=$row['voterMName']?> <?=$row['voterLName']?></td>
                <td><?=$row['voterStat']?></td>
                <td><?=$row['voted']?></td>
                <td>
                    <a href="?edit=<?=$row['voterID']?>">EDIT</a>
                    <?php if($row['voterStat'] == 'active'):?>
                        <a href="?deactivate=<?=$row['voterID']?>">DEACTIVATE</a>
                    <?php endif;?>
                </td>
            </tr>
        <?php endwhile;?>
    </table>
</body>
</html>