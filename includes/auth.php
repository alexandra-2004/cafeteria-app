<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}
require_once __DIR__ . '/../config/db.php';

const ROLES = ['gerant' => 'Gérant', 'caissier' => 'Caissier', 'etudiant' => 'Étudiant', 'professeur' => 'Professeur'];

function e(?string $v): string { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
function gdes(float $m): string { return number_format($m, 2, ',', ' ') . ' HTG'; }
function isLoggedIn(): bool { return isset($_SESSION['user_id']); }
function role(): string { return $_SESSION['role'] ?? ''; }

function requireLogin(): void {
    if (!isLoggedIn()) { header('Location: login.php'); exit; }
}
// Autorise un ou plusieurs rôles ; sinon 403.
function requireRole(string ...$roles): void {
    requireLogin();
    if (!in_array(role(), $roles, true)) {
        http_response_code(403);
        exit('Accès refusé : vous n\'avez pas les droits nécessaires.');
    }
}
function csrfToken(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrfField(): string { return '<input type="hidden" name="csrf" value="' . csrfToken() . '">'; }
function checkCsrf(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(400);
        exit('Requête invalide (jeton CSRF).');
    }
}
function flash(string $type, string $msg): void { $_SESSION['flash'] = [$type, $msg]; }
function lowStockCount(PDO $pdo): int {
    return (int) $pdo->query('SELECT COUNT(*) FROM produits WHERE stock <= seuil_min')->fetchColumn();
}
