<?php
    include('uhead.php');
    include('dbconnect.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Page</title>
    <style>
        h1 {
            color: #fff;
        }
        .background-container {
            width: 100%;
            height: 100vh; /* Take full viewport height */
            background-image: url('./assets/images/apply-bg.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            display: flex;
            align-items: flex-start; /* Start content from the top */
            justify-content: center;
            padding-top: 150px; /* Increased space from the top */
            overflow: auto;
        }
        .content {
            width: 100%;
            display: flex;
            justify-content: space-between; /* Align items to left and right */
        }
        .questions-container, .answers-container {
            width: 45%; /* Adjust width as needed */
            background-color: rgba(255, 255, 255, 0); /* Background for readability */
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }
        .questions-container {
            text-align: left;
        }
        .answers-container {
            text-align: left;
        }
        input[type="radio"] {
            margin: 5px;
        }
        h4, h6 {
            color: white !important;
        }
        input[type="submit"] {
            background: #59e552;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        input[type="submit"]:hover {
            background: #45c043;
        }
        .answer-results {
            margin-top: 50px;
            color: white !important;
        }
    </style>
</head>
<body>
    <div class="background-container">
        <div class="content">
            <div class="questions-container">
                <form action="" method="POST">
                    <?php
                        $Test_id = $_GET['id'];
                        $qqqq = "SELECT * FROM questions WHERE testid='$Test_id'";
                        $result = mysql_query($qqqq, $conn);

                        if (!$result) {
                            die('Invalid query: ' . mysql_error());
                        }

                        $questions = array(); // Initialize the array to store questions

                        while ($row = mysql_fetch_assoc($result)) {
                            $questions[] = $row;
                        }
                        
                        foreach ($questions as $key => $question):
                            $questionNumber = $key + 1;
                            $questionText = $question['question'];
                    ?>
                        <h4><?php echo "{$questionNumber}. {$questionText}"; ?></h4>
                        <h6>
                            <input type="radio" name="answers[<?php echo $question['q_no']; ?>]" value="A"> <?php echo $question['optiona']; ?><br>
                            <input type="radio" name="answers[<?php echo $question['q_no']; ?>]" value="B"> <?php echo $question['optionb']; ?><br>
                            <input type="radio" name="answers[<?php echo $question['q_no']; ?>]" value="C"> <?php echo $question['optionc']; ?><br>
                            <input type="radio" name="answers[<?php echo $question['q_no']; ?>]" value="D"> <?php echo $question['optiond']; ?><br><br>
                        </h6>
                    <?php endforeach; ?>
                    <input type="submit" name="submit" value="Submit Answers">
                </form>
            </div>

            <div class="answers-container">
                <?php
                    if (isset($_POST['submit'])) {
                        $answers = $_POST['answers'];
                        $correctAnswers = 0;

                        foreach ($questions as $question) {
                            $q_no = $question['q_no'];
                            $correct_answer = $question['correctans'];
                        
                            echo "<div class='answer-results'>";
                            echo "Correct answer for Q{$q_no}: {$correct_answer}<br>";
                            echo "Selected answer for Q{$q_no}: {$answers[$q_no]}<br>";
                            echo "</div><br><br>"; // Add breaks to separate questions
                        
                            if (isset($answers[$q_no]) && $answers[$q_no] === $correct_answer) {
                                $correctAnswers++;
                            }
                        }

                        echo "<h3 style='color: white;'>Total Correct Answers: {$correctAnswers}</h3>";
                    }
                ?>
            </div>
        </div>
    </div>
</body>
</html>
