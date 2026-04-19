<?php 
require_once 'dbConfig.php';
require_once 'models.php';

if (isset($_POST['insertBtn'])) {
    $query = insertApplicant($pdo, $_POST['firstName'], $_POST['lastName'], $_POST['aiSpec'], $_POST['techStack'], $_POST['experience'], $_POST['portfolio']);
    if ($query) {
        header("Location: ../index.php");
    }
}

if (isset($_GET['deleteBtn'])) {
    $query = deleteApplicant($pdo, $_GET['id']);
    
    if ($query) {
        header("Location: ../index.php"); 
        exit();
    } else {
        echo "Deletion failed";
    }
}

if (isset($_POST['editBtn'])) {
    $id = $_GET['id'];
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $aiSpec = $_POST['aiSpec'];
    $techStack = $_POST['techStack'];
    $experience = $_POST['experience'];
    $portfolio = $_POST['portfolio'];

    $sql = "UPDATE ai_fullstack_apps SET first_name=?, last_name=?, ai_specialization=?, tech_stack=?, years_experience=?, portfolio_url=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $executeQuery = $stmt->execute([$firstName, $lastName, $aiSpec, $techStack, $experience, $portfolio, $id]);

    if ($executeQuery) {
        header("Location: ../index.php");
        exit();
    }
}
?>