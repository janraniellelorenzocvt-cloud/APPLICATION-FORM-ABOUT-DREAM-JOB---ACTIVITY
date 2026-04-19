<?php 
require_once 'core/dbConfig.php'; 
require_once 'core/models.php'; 

// Fetch the existing data for this specific applicant
$stmt = $pdo->prepare("SELECT * FROM ai_fullstack_apps WHERE id = ?");
$stmt->execute([$_GET['id']]);
$user = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Applicant</title>
    <style>
        body { background-color: #0d1b2a; color: #e0e1dd; font-family: sans-serif; padding: 50px; }
        .edit-container { background: #1b263b; padding: 30px; border-radius: 15px; max-width: 500px; margin: auto; }
        input { display: block; width: 100%; margin-bottom: 15px; padding: 10px; background: #0d1b2a; border: 1px solid #415a77; color: white; border-radius: 8px; }
        .save-btn { background: #4cc9f0; color: #0d1b2a; font-weight: bold; cursor: pointer; border: none; }
    </style>
</head>
<body>
    <div class="edit-container">
        <h1>Edit Application</h1>
        <form action="core/handleForms.php?id=<?php echo $_GET['id']; ?>" method="POST">
            <input type="text" name="firstName" value="<?php echo $user['first_name']; ?>">
            <input type="text" name="lastName" value="<?php echo $user['last_name']; ?>">
            <input type="text" name="aiSpec" value="<?php echo $user['ai_specialization']; ?>">
            <input type="text" name="techStack" value="<?php echo $user['tech_stack']; ?>">
            <input type="number" name="experience" value="<?php echo $user['years_experience']; ?>">
            <input type="text" name="portfolio" value="<?php echo $user['portfolio_url']; ?>">
            <input type="submit" name="editBtn" value="Save Changes" class="save-btn">
        </form>
    </div>
</body>
</html>