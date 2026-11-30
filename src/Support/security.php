<?php
declare(strict_types=1);

function audit_log(?int $userId, string $acao, string $entidade, ?int $entidadeId = null, ?string $detalhes = null): void {
    try {
        $stmt = db()->prepare('INSERT INTO audit_logs (user_id, acao, entidade, entidade_id, detalhes, ip) VALUES (?,?,?,?,?,?)');
        $stmt->execute([$userId, $acao, $entidade, $entidadeId, $detalhes, $_SERVER['REMOTE_ADDR'] ?? null]);
    } catch (Throwable $e) {
        // Auditoria não deve quebrar fluxo principal; logar em arquivo seria ideal.
    }
}

function login_throttled(string $email, string $ip, int $limit = 5, int $windowMinutes = 15): bool {
    $stmt = db()->prepare('SELECT COUNT(*) c FROM login_attempts WHERE success = 0 AND attempted_at >= (NOW() - INTERVAL ? MINUTE) AND (email = ? OR ip = ?)');
    $stmt->execute([$windowMinutes, $email, $ip]);
    $row = $stmt->fetch();
    return ((int)($row['c'] ?? 0)) >= $limit;
}

function record_login_attempt(string $email, string $ip, bool $success): void {
    $stmt = db()->prepare('INSERT INTO login_attempts (email, ip, success) VALUES (?,?,?)');
    $stmt->execute([$email, $ip, $success ? 1 : 0]);
}
