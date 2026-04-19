<?php 
require_once 'dbConfig.php';

function getAllApplicants($pdo) {
    $sql = "SELECT * FROM ai_fullstack_apps";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

function insertApplicant($pdo, $first_name, $last_name, $ai_spec, $stack, $exp, $portfolio) {
    $sql = "INSERT INTO ai_fullstack_apps (first_name, last_name, ai_specialization, tech_stack, years_experience, portfolio_url) VALUES(?,?,?,?,?,?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$first_name, $last_name, $ai_spec, $stack, $exp, $portfolio]);
}

function deleteApplicant($pdo, $id) {
    $sql = "DELETE FROM ai_fullstack_apps WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$id]);
}
?>