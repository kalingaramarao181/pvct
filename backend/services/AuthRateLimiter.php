<?php
declare(strict_types=1);
final class AuthRateLimiter
{
    public function __construct(private PDO $db, private int $maxAttempts = 5, private int $windowMinutes = 15) {}
    public function assertAllowed(string $identity): void
    {
        $row=$this->row($identity); $expires=$row ? DateTimeImmutable::createFromFormat('Y-m-d H:i:s',(string)$row['expires_at'],new DateTimeZone('UTC')) : false; if(!$row || !$expires || $expires->getTimestamp()<=time()) return; if((int)$row['attempts'] >= $this->maxAttempts) pvct_error('Too many login attempts. Try again later.',429,'AUTH_RATE_LIMITED',['retry_after_seconds'=>max(1,$expires->getTimestamp()-time())]);
    }
    public function failed(string $identity): void
    {
        $hash=hash('sha256',$identity);$expires=(new DateTimeImmutable('now',new DateTimeZone('UTC')))->modify('+'.$this->windowMinutes.' minutes')->format('Y-m-d H:i:s');$row=$this->row($identity);
        $rowExpires=$row ? DateTimeImmutable::createFromFormat('Y-m-d H:i:s',(string)$row['expires_at'],new DateTimeZone('UTC')) : false; if(!$row || !$rowExpires || $rowExpires->getTimestamp()<=time()){$s=$this->db->prepare('INSERT INTO auth_rate_limits (bucket_hash,attempts,expires_at) VALUES (?,?,?) ON DUPLICATE KEY UPDATE attempts=VALUES(attempts),expires_at=VALUES(expires_at)');$s->execute([$hash,1,$expires]);return;}
        $s=$this->db->prepare('UPDATE auth_rate_limits SET attempts=attempts+1 WHERE bucket_hash=?');$s->execute([$hash]);
    }
    public function clear(string $identity): void {$s=$this->db->prepare('DELETE FROM auth_rate_limits WHERE bucket_hash=?');$s->execute([hash('sha256',$identity)]);}
    private function row(string $identity):?array{$s=$this->db->prepare('SELECT attempts,expires_at FROM auth_rate_limits WHERE bucket_hash=? LIMIT 1');$s->execute([hash('sha256',$identity)]);return $s->fetch()?:null;}
}
