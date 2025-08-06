<?php include 'db.php'; ?>
<?php
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// Delete the complaint
$stmt = $pdo->prepare("DELETE FROM complaints WHERE id = ?");
$stmt->execute([$id]);

header("Location: index.php");
exit;
?>