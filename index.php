<?php
include "config.php";
$secretNumber = 7; 
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $guess = (int) $_POST['guess'];
    if ($guess == $secretNumber) {
        $message = " Correct! You guessed it!";
        $result = "Correct";
    } elseif ($guess < $secretNumber) {
        $message = "Too Low!";
        $result = "Too Low";
    } else {
        $message = "Too High!";
        $result = "Too High";
    }
    $stmt = $conn->prepare("INSERT INTO guesses (guess_number, result) VALUES (?, ?)");
    $stmt->bind_param("is", $guess, $result);
    $stmt->execute();
    $stmt->close();
}
$guesses = $conn->query("SELECT * FROM guesses ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Number Guessing Game</title>
  <style>
    body { font-family: Arial; background: #f4f6f9; text-align: center; }
    .box { margin: 50px auto; background: #fff; padding: 20px; width: 400px; border-radius: 12px; box-shadow: 0 4px 8px rgba(0,0,0,0.2); }
    table { width: 100%; margin-top: 20px; border-collapse: collapse; }
    table, th, td { border: 1px solid #ccc; }
    th, td { padding: 8px; text-align: center; }
    .btn { padding: 6px 10px; text-decoration: none; background: red; color: #fff; border-radius: 6px; }
  </style>
</head>
<body>
  <div class="box">
    <h2>Number Guessing Game (1-20)</h2>
    <form method="POST">
      <input type="number" name="guess" min="1" max="20" required>
      <button type="submit">Guess</button>
    </form>
    <p><b><?php echo $message; ?></b></p>

    <h3> Guess History</h3>
    <table>
      <tr>
        <th>ID</th>
        <th>Guess</th>
        <th>Result</th>
        <th>Action</th>
      </tr>
      <?php while($row = $guesses->fetch_assoc()): ?>
      <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['guess_number']; ?></td>
        <td><?php echo $row['result']; ?></td>
        <td>
          <a href="update.php?id=<?php echo $row['id']; ?>">Edit</a> | 
          <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn">Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
</body>
</html>