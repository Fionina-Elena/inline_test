<?php
require_once 'db.php';

$results = [];
$search = $_GET['search'] ?? '';

if (strlen($search) >= 3) {
  $stmt = $pdo->prepare("
        SELECT 
          `posts`.`title`,
          `comments`.`body`
        FROM 
          `posts`
        INNER JOIN 
          `comments` 
          ON `posts`.`id` = `comments`.`postId`
        WHERE 
          `comments`.`body`
        LIKE ?
    ");
  $stmt->execute(["%$search%"]);
  $results = $stmt->fetchAll();
}
