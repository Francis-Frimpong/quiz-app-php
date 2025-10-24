<?php
    session_start();
    $score = 0;
// quiz questions and answers
$quiz = [
    [
        "question" => "What is the capital city of France?",
        "options" => ["Paris", "Berlin", "Madrid", "Rome"],
        "answer" => "Paris"
    ],
    [
        "question" => "Which planet is known as the Red Planet?",
        "options" => ["Earth", "Venus", "Mars", "Jupiter"],
        "answer" => "Mars"
    ],
    [
        "question" => "Who wrote the play 'Romeo and Juliet'?",
        "options" => ["William Shakespeare", "Charles Dickens", "Jane Austen", "Mark Twain"],
        "answer" => "William Shakespeare"
    ],
    [
        "question" => "What is the largest mammal on Earth?",
        "options" => ["Elephant", "Blue Whale", "Giraffe", "Hippopotamus"],
        "answer" => "Blue Whale"
    ],
    [
        "question" => "Which language is primarily used to build web pages?",
        "options" => ["Python", "HTML", "C++", "Swift"],
        "answer" => "HTML"
    ],
    [
        "question" => "Which ocean is the largest on Earth?",
        "options" => ["Atlantic Ocean", "Indian Ocean", "Arctic Ocean", "Pacific Ocean"],
        "answer" => "Pacific Ocean"
    ],
    [
        "question" => "How many continents are there in the world?",
        "options" => ["5", "6", "7", "8"],
        "answer" => "7"
    ],
    [
        "question" => "What gas do plants absorb from the atmosphere?",
        "options" => ["Oxygen", "Carbon Dioxide", "Nitrogen", "Helium"],
        "answer" => "Carbon Dioxide"
    ],
    [
        "question" => "Which instrument is used to measure temperature?",
        "options" => ["Barometer", "Thermometer", "Hygrometer", "Anemometer"],
        "answer" => "Thermometer"
    ],
    [
        "question" => "What is the process by which plants make their food called?",
        "options" => ["Respiration", "Photosynthesis", "Fermentation", "Transpiration"],
        "answer" => "Photosynthesis"
    ],
];

if(isset($_POST['submit'])){

    foreach($quiz AS $index => $question){
        $clickedAnswer = htmlspecialchars( $_POST["question_$index"] ?? '');

        if($clickedAnswer === $question['answer']){
            $score++;
        }
    }

    $_SESSION['score'] = $score;

    header("Location: results.php");
    exit;
}






?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="quiz-container">
        <h1>General Knowledge Quiz</h1>

        <form action="index.php" method="POST" class="quiz-form">
            <?php foreach($quiz as $index => $q): ?>
                <div class="question-block">
                    <h3><?php echo ($index + 1) . ". " . htmlspecialchars($q['question']); ?></h3>
                    <?php foreach($q['options'] as $option): ?>
                        <label class="option">
                            <input 
                                type="radio" 
                                name="question_<?php echo $index; ?>" 
                                value="<?php echo htmlspecialchars($option); ?>" 
                                required
                            >
                            <?php echo htmlspecialchars($option); ?>
                        </label><br>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>

            <button type="submit" name="submit">Submit Quiz</button>
        </form>
    </div>
</body>
</html>
