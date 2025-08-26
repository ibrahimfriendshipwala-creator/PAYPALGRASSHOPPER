<?php
/* ================================ db.php ================================ */
session_start();
$DB_HOST = 'localhost';
$DB_NAME = 'dbiglze0tr5aug';
$DB_USER = 'up0ghncfmfakv';
$DB_PASS = 'vznwqmh2glra';
try {
$pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
} catch (Exception $e) {
die('<h2>Database connection failed</h2><pre>' . htmlspecialchars($e->getMessage()) . '</pre>');
}
?>


<?php
/* =============================== utils.php =============================== */
function compute_level_from_xp($xp) {
// Simple leveling curve: every 100 XP = +1 level, min level 1
return max(1, intdiv($xp, 100) + 1);
}
function award_badges_if_eligible($pdo, $userId) {
// Check XP thresholds and first challenge completion
$stmt = $pdo->prepare('SELECT xp FROM users WHERE id = ?');
$stmt->execute([$userId]);
$xp = (int)$stmt->fetchColumn();


$eligible = $pdo->prepare('SELECT id, code, xp_threshold FROM badges');
$eligible->execute();
$toAward = [];
foreach ($eligible as $b) {
if ($xp >= (int)$b['xp_threshold']) {
// Check if already owned
$chk = $pdo->prepare('SELECT 1 FROM user_badges WHERE user_id = ? AND badge_id = ?');
$chk->execute([$userId, $b['id']]);
if (!$chk->fetch()) { $toAward[] = (int)$b['id']; }
}
}
foreach ($toAward as $bid) {
$ins = $pdo->prepare('INSERT IGNORE INTO user_badges (user_id, badge_id) VALUES (?,?)');
$ins->execute([$userId, $bid]);
}
}
?>


<?php
/* ============================== index.php =============================== */
}catch(Exception $e){ echo '<pre>Error: '.htmlspecialchars($e->getMessage()).'</pre>'; }
