<?php
// include("../Backend/conn.php");

include("../Backend/conn.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $questions = $_POST['questions'];
    $totalQuestions = count($questions);

    // Insert quiz
    $quizStmt = $conn->prepare("INSERT INTO quizzes (title, description, total_questions) VALUES (?, ?, ?)");
    $quizStmt->bind_param("ssi", $title, $description, $totalQuestions);
    $quizStmt->execute();
    $quiz_id = $conn->insert_id;

    $questionStmt = $conn->prepare("
        INSERT INTO questions (quiz_id, question_text, option1, option2, option3, option4, correct_option)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    foreach ($questions as $q) {
        $questionStmt->bind_param(
            "issssss",
            $quiz_id,
            $q['text'],
            $q['option1'],
            $q['option2'],
            $q['option3'],
            $q['option4'],
            $q['correct_option']
        );
        $questionStmt->execute();
    }

    echo "<script>alert('Quiz created successfully with all questions!'); window.location='admin.php';</script>";
}

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Quiz | Quiz App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        background-color: #f8f9fa;
    }

    .container {
        max-width: 1100px;
        margin-top: 40px;
    }

    .card {
        border-radius: 10px;
        box-shadow: 0px 3px 10px rgba(0, 0, 0, 0.1);
    }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="admin.php">Quiz Admin</a>
            <div class="d-flex">
                <a href="admin.php" class="btn btn-light btn-sm me-2">🏠 Dashboard</a>
                <a href="logout.php" class="text-white text-decoration-none">🚪 Log out</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card p-4">
            <h3 class="text-center text-primary mb-4">📝 Create New Quiz</h3>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Quiz Title</label>
                    <input type="text" class="form-control" name="title" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="description" required></textarea>
                </div>

                <h5 class="text-success">Add Questions</h5>
                <div id="questions-container">
                    <div class="question-block border rounded p-3 mb-3">
                        <label>Question</label>
                        <input type="text" name="questions[0][text]" class="form-control mb-2" required>

                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" name="questions[0][option1]" class="form-control mb-2"
                                    placeholder="Option 1" required>
                                <input type="text" name="questions[0][option2]" class="form-control mb-2"
                                    placeholder="Option 2" required>
                            </div>
                            <div class="col-md-6">
                                <input type="text" name="questions[0][option3]" class="form-control mb-2"
                                    placeholder="Option 3" required>
                                <input type="text" name="questions[0][option4]" class="form-control mb-2"
                                    placeholder="Option 4" required>
                            </div>
                        </div>

                        <label>Correct Option</label>
                        <select name="questions[0][correct_option]" class="form-control mb-2" required>
                            <option value="">-- Select Correct Option --</option>
                            <option value="option1">Option 1</option>
                            <option value="option2">Option 2</option>
                            <option value="option3">Option 3</option>
                            <option value="option4">Option 4</option>
                        </select>
                    </div>
                </div>

                <div class="text-end mb-3">
                    <button type="button" id="add-question" class="btn btn-success btn-sm">➕ Add Another
                        Question</button>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary px-4">Create Quiz</button>
                    <a href="admin.php" class="btn btn-secondary px-4">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <script>
    let questionIndex = 1;
    document.getElementById('add-question').addEventListener('click', () => {
        const container = document.getElementById('questions-container');
        const newBlock = document.createElement('div');
        newBlock.classList.add('question-block', 'border', 'rounded', 'p-3', 'mb-3');
        newBlock.innerHTML = `
        <label>Question</label>
        <input type="text" name="questions[${questionIndex}][text]" class="form-control mb-2" required>

        <div class="row">
            <div class="col-md-6">
                <input type="text" name="questions[${questionIndex}][option1]" class="form-control mb-2" placeholder="Option 1" required>
                <input type="text" name="questions[${questionIndex}][option2]" class="form-control mb-2" placeholder="Option 2" required>
            </div>
            <div class="col-md-6">
                <input type="text" name="questions[${questionIndex}][option3]" class="form-control mb-2" placeholder="Option 3" required>
                <input type="text" name="questions[${questionIndex}][option4]" class="form-control mb-2" placeholder="Option 4" required>
            </div>
        </div>

        <label>Correct Option</label>
        <select name="questions[${questionIndex}][correct_option]" class="form-control mb-2" required>
            <option value="">-- Select Correct Option --</option>
            <option value="option1">Option 1</option>
            <option value="option2">Option 2</option>
            <option value="option3">Option 3</option>
            <option value="option4">Option 4</option>
        </select>
    `;
        container.appendChild(newBlock);
        questionIndex++;
    });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>