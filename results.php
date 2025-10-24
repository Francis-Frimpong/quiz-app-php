<?php 
    session_start();
    $session_score = $_SESSION['score'];



?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quiz Result</title>
  <link rel="stylesheet" href="results.css">
</head>
<body>
  <div class="result-container">
    <h1>Quiz Completed 🎉</h1>

    <div class="score-card">
      <h2>Your Score</h2>
      <!-- You can dynamically insert score here with PHP later -->
       
          <p class="score"><?php echo htmlspecialchars($session_score)?> / 10</p>

      

      <div class="feedback">
        <p>Great job! You’re improving fast. Keep practicing and aim for a perfect score next time!</p>
      </div>
    </div>

    <div class="buttons">
      <a href="index.php" class="btn retry">Try Again</a>
      <a href="#" class="btn home">Go Home</a>
    </div>
  </div>
</body>
</html>
