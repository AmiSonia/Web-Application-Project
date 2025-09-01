<?php
include "config.php";

$id = $_GET['id'];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $newGuess = (int) $_POST['guess_number'];
    $result = $_POST['result'];

    $stmt = $conn->prepare("UPDATE guesses SET guess_number=?, result=? WHERE id=?");
    $stmt->bind_param("isi", $newGuess, $result, $id);
    $stmt->execute();
    header("Location: index.php");
}
$record = $conn->query("SELECT * FROM guesses WHERE id=$id")->fetch_assoc();
?>
<form method="POST">
  <h2>Edit Guess</h2>
  <input type="number" name="guess_number" value="<?php echo $record['guess_number']; ?>" required>
  <input type="text" name="result" value="<?php echo $record['result']; ?>" required>
  <button type="submit">Update</button>
</form>