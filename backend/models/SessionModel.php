<?php
declare(strict_types=1);

final class SessionModel
{
    public function __construct(private PDO $db) {}
    public function create(int $userId, string $deviceInfo, int $sessionMinutes, int $refreshDays): array
    {
        $access = bin2hex(random_bytes(32)); $sessionId = substr(hash('sha256', $access), 0, 32); $refresh = bin2hex(random_bytes(48));
        $now = new DateTimeImmutable('now', new DateTimeZone('UTC'));
        $sessionExpires = $now->modify('+' . $sessionMinutes . ' minutes')->format('Y-m-d H:i:s'); $refreshExpires = $now->modify('+' . $refreshDays . ' days')->format('Y-m-d H:i:s');
        $this->db->beginTransaction();
        try {
            $s = $this->db->prepare('INSERT INTO user_sessions (id,user_id,device_info,created_at,last_active_at,expires_at) VALUES (?,?,?,?,?,?)');
            $s->execute([$sessionId, $userId, substr($deviceInfo, 0, 200), $now->format('Y-m-d H:i:s'), $now->format('Y-m-d H:i:s'), $sessionExpires]);
            $r = $this->db->prepare('INSERT INTO refresh_tokens (session_id,token_hash,expires_at,created_at) VALUES (?,?,?,?)');
            $r->execute([$sessionId, hash('sha256', $refresh), $refreshExpires, $now->format('Y-m-d H:i:s')]);
            $this->db->commit();
        } catch (Throwable $e) { $this->db->rollBack(); throw $e; }
        return ['access_token'=>$access,'refresh_token'=>$refresh,'expires_at'=>$sessionExpires,'token_type'=>'Bearer'];
    }
    public function userByAccessToken(string $access): ?array
    {
        $s=$this->db->prepare('SELECT u.*,s.id session_id,s.expires_at session_expires_at FROM user_sessions s JOIN users u ON u.id=s.user_id WHERE s.id=? AND s.revoked_at IS NULL AND s.expires_at>UTC_TIMESTAMP() LIMIT 1');
        $s->execute([substr(hash('sha256', $access), 0, 32)]); $user=$s->fetch() ?: null; if($user){$u=$this->db->prepare('UPDATE user_sessions SET last_active_at=UTC_TIMESTAMP() WHERE id=?');$u->execute([$user['session_id']]);} return $user;
    }
    public function revoke(string $access): void { $sessionId=substr(hash('sha256',$access),0,32);$this->db->beginTransaction();try{$s=$this->db->prepare('UPDATE user_sessions SET revoked_at=UTC_TIMESTAMP() WHERE id=?');$s->execute([$sessionId]);$r=$this->db->prepare('UPDATE refresh_tokens SET revoked_at=UTC_TIMESTAMP() WHERE session_id=? AND revoked_at IS NULL');$r->execute([$sessionId]);$this->db->commit();}catch(Throwable $e){$this->db->rollBack();throw $e;} }
    public function revokeRefresh(string $refresh): void { $s=$this->db->prepare('UPDATE refresh_tokens SET revoked_at=UTC_TIMESTAMP() WHERE token_hash=?'); $s->execute([hash('sha256',$refresh)]); }
    public function refreshOwner(string $refresh): ?array
    {
        $s=$this->db->prepare('SELECT s.id session_id,s.user_id,u.status FROM refresh_tokens r JOIN user_sessions s ON s.id=r.session_id JOIN users u ON u.id=s.user_id WHERE r.token_hash=? AND r.revoked_at IS NULL AND r.expires_at>UTC_TIMESTAMP() AND s.revoked_at IS NULL LIMIT 1');
        $s->execute([hash('sha256',$refresh)]); return $s->fetch() ?: null;
    }
    public function revokeSession(string $sessionId): void { $s=$this->db->prepare('UPDATE user_sessions SET revoked_at=UTC_TIMESTAMP() WHERE id=?'); $s->execute([$sessionId]); }
}
