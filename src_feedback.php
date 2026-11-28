<?php
require_once __DIR__ . '/src_database.php';

class FeedbackRepository
{
    /**
     * Ambil semua feedback milik satu user di workspace tertentu.
     */
    public static function forUser(int $userId, int $workspaceId): array
    {
        $stmt = Database::conn()->prepare(
            'SELECT * FROM feedbacks
             WHERE workspace_id = :w AND user_id = :u
             ORDER BY created_at DESC'
        );
        $stmt->execute(['w' => $workspaceId, 'u' => $userId]);
        return $stmt->fetchAll();
    }

    /**
     * Ambil semua feedback di satu workspace (untuk admin).
     * Urut: status Baru -> Diproses -> Selesai, lalu terbaru.
     */
    public static function forWorkspace(int $workspaceId): array
    {
        $stmt = Database::conn()->prepare(
            'SELECT f.*, u.name AS user_name
             FROM feedbacks f
             LEFT JOIN users u ON u.id = f.user_id
             WHERE f.workspace_id = :w
             ORDER BY FIELD(f.status, "Baru", "Diproses", "Selesai"), f.created_at DESC'
        );
        $stmt->execute(['w' => $workspaceId]);
        return $stmt->fetchAll();
    }

    /**
     * Ambil satu feedback berdasarkan ID (scoped ke workspace).
     */
    public static function find(int $id, int $workspaceId): ?array
    {
        $stmt = Database::conn()->prepare(
            'SELECT f.*, u.name AS user_name
             FROM feedbacks f
             LEFT JOIN users u ON u.id = f.user_id
             WHERE f.id = :id AND f.workspace_id = :w'
        );
        $stmt->execute(['id' => $id, 'w' => $workspaceId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Hitung feedback berstatus "Baru" (untuk badge notifikasi admin).
     */
    public static function countNew(int $workspaceId): int
    {
        $stmt = Database::conn()->prepare(
            "SELECT COUNT(*) FROM feedbacks WHERE workspace_id = :w AND status = 'Baru'"
        );
        $stmt->execute(['w' => $workspaceId]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Simpan feedback baru dari user.
     */
    public static function create(int $workspaceId, int $userId, array $d): void
    {
        Database::conn()->prepare(
            'INSERT INTO feedbacks (workspace_id, user_id, subject, type, content, rating)
             VALUES (:w, :u, :s, :t, :c, :r)'
        )->execute([
                    'w' => $workspaceId,
                    'u' => $userId,
                    's' => $d['subject'],
                    't' => in_array($d['type'] ?? '', ['Saran', 'Kendala', 'Lainnya'], true) ? $d['type'] : 'Saran',
                    'c' => $d['content'],
                    'r' => max(1, min(5, (int) ($d['rating'] ?? 5))),
                ]);
    }

    /**
     * Balas feedback (admin) + update status.
     */
    public static function reply(int $id, int $workspaceId, string $response, string $status): bool
    {
        if (!in_array($status, ['Baru', 'Diproses', 'Selesai'], true)) {
            return false;
        }
        $stmt = Database::conn()->prepare(
            'UPDATE feedbacks SET admin_response = :r, status = :s
             WHERE id = :id AND workspace_id = :w'
        );
        $stmt->execute(['r' => $response, 's' => $status, 'id' => $id, 'w' => $workspaceId]);
        return $stmt->rowCount() > 0;
    }
}