<?php
declare(strict_types=1);

function ticket_status_label(string $status): string {
    return ['pendente'=>'Pendente','em_atendimento'=>'Em atendimento','resolvido'=>'Resolvido'][$status] ?? $status;
}
function ticket_priority_label(string $p): string {
    return ['baixa'=>'Baixa','media'=>'Média','alta'=>'Alta'][$p] ?? $p;
}
function ticket_category_label(string $c): string {
    return ['hardware'=>'Hardware','software'=>'Software','rede'=>'Rede','outros'=>'Outros'][$c] ?? $c;
}
function status_badge_class(string $status): string {
    return ['pendente'=>'text-bg-warning','em_atendimento'=>'text-bg-info','resolvido'=>'text-bg-success'][$status] ?? 'text-bg-secondary';
}
function priority_badge_class(string $p): string {
    return ['baixa'=>'text-bg-secondary','media'=>'text-bg-primary','alta'=>'text-bg-danger'][$p] ?? 'text-bg-secondary';
}

function can_edit_ticket(array $user, array $ticket): bool {
    return $user['perfil'] === 'funcionario' && (int)$ticket['user_id'] === (int)$user['id'] && $ticket['status'] === 'pendente';
}
function can_delete_ticket(array $user, array $ticket): bool {
    if ($user['perfil'] === 'admin') return true;
    return can_edit_ticket($user, $ticket);
}
