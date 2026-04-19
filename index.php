<?php 
require_once 'core/dbConfig.php'; 
require_once 'core/models.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Engineer & Full Stack Dashboard</title>
    <style>
        :root {
            --bg-color: #0d1b2a;
            --sidebar-bg: #16213e;
            --card-bg: #1b263b;
            --text-main: #e0e1dd;
            --text-dim: #778da9;
            --accent-teal: #4cc9f0;
            --accent-green: #06d6a0;
            --accent-red: #ef476f;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-main);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 240px;
            background-color: var(--sidebar-bg);
            padding: 30px 20px;
            border-right: 1px solid rgba(255,255,255,0.1);
        }

        .main-content {
            flex: 1;
            padding: 40px;
        }

        .dashboard-card {
            background-color: var(--card-bg);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        h1 { margin-top: 0; font-weight: 600; }

        .form-section {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 30px;
            background: rgba(255,255,255,0.03);
            padding: 20px;
            border-radius: 10px;
        }

        input {
            background: #0d1b2a;
            border: 1px solid #415a77;
            color: white;
            padding: 12px;
            border-radius: 8px;
            outline: none;
        }

        input:focus { border-color: var(--accent-teal); }

        .submit-btn {
            grid-column: span 3;
            background-color: var(--accent-teal);
            color: #0d1b2a;
            font-weight: bold;
            cursor: pointer;
            border: none;
            transition: 0.3s;
        }

        .submit-btn:hover { background-color: #3aa6c5; }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
        }

        th {
            text-align: left;
            color: var(--text-dim);
            font-size: 12px;
            text-transform: uppercase;
            padding: 0 15px;
        }

        tr.data-row {
            background-color: rgba(255, 255, 255, 0.05);
            transition: 0.3s;
        }

        tr.data-row:hover {
            background-color: rgba(255, 255, 255, 0.08);
        }

        td {
            padding: 15px;
            font-size: 14px;
        }

        td:first-child { border-radius: 10px 0 0 10px; }
        td:last-child { border-radius: 0 10px 10px 0; }

        .badge {
            background: var(--accent-green);
            color: #0d1b2a;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .action-link {
            text-decoration: none;
            font-size: 12px;
            margin-right: 10px;
            font-weight: bold;
        }

        .edit { color: var(--accent-teal); }
        .delete { color: var(--accent-red); }

    </style>
</head>
<body>

    <div class="sidebar">
        <h2 style="color: var(--accent-teal)">DreamJob</h2>
        <p style="color: var(--text-dim); font-size: 14px;">AI & Full Stack Portal</p>
    </div>

    <div class="main-content">
        <div class="dashboard-card">
            <h1>Application System</h1>
            
            <form action="core/handleForms.php" method="POST" class="form-section">
                <input type="text" name="firstName" placeholder="First Name" required>
                <input type="text" name="lastName" placeholder="Last Name" required>
                <input type="email" name="email" placeholder="Email Address" required>
                <input type="text" name="aiSpec" placeholder="AI Specialization">
                <input type="text" name="techStack" placeholder="Full Stack Tech">
                <input type="number" name="experience" placeholder="Years of Exp">
                <input type="text" name="portfolio" placeholder="Portfolio URL" style="grid-column: span 3;">
                <input type="submit" name="insertBtn" value="Add New Applicant" class="submit-btn">
            </form>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Specialization</th>
                        <th>Tech Stack</th>
                        <th>Exp</th>
                        <th>Date Added</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $allApplicants = getAllApplicants($pdo); ?>
                    <?php foreach ($allApplicants as $row) { ?>
                    <tr class="data-row">
                        <td>#<?php echo $row['id']; ?></td>
                        <td><?php echo $row['first_name'] . " " . $row['last_name']; ?></td>
                        <td><span class="badge"><?php echo $row['ai_specialization']; ?></span></td>
                        <td><?php echo $row['tech_stack']; ?></td>
                        <td><?php echo $row['years_experience']; ?> yrs</td>
                        <td style="color: var(--text-dim)"><?php echo $row['date_added']; ?></td>
                        <td>
                            <a href="edit.php?id=<?php echo $row['id']; ?>" class="action-link edit">EDIT</a>
                            <a href="core/handleForms.php?deleteBtn=1&id=<?php echo $row['id']; ?>" class="action-link delete">DELETE</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>