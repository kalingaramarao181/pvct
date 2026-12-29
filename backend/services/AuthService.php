<?php
declare(strict_types=1);

final class AuthService
{
    public function __construct(private UserModel $users, private SessionModel $sessions, private AuthRateLimiter $rateLimiter, private array $config) {}
    public function login(string $email, string $password, string $device, string $ip): array
    {
        $email=strtolower(trim($email));$identity=$email.'|'.$ip;$this->rateLimiter->assertAllowed($identity);if(preg_match('/^\d{6}$/',$email))$this->users->ensurePlayerAccount($email);$user = $this->users->byLogin($email);
        if (!$user || !password_verify($password, $user['password_hash']) || $user['status'] !== 'active') {$this->rateLimiter->failed($identity);pvct_error('Email, phone number or password is incorrect.', 401, 'INVALID_CREDENTIALS');}
        $this->rateLimiter->clear($identity);
        $tokens = $this->sessions->create((int)$user['id'], $device, $this->config['session_minutes'], $this->config['refresh_days']);
        unset($user['password_hash']); return ['user'=>$this->profile($user), 'tokens'=>$tokens];
    }
    public function authenticate(string $access): array
    {
        $user = $this->sessions->userByAccessToken($access);
        if (!$user || $user['status'] !== 'active') pvct_error('Authentication required.', 401, 'UNAUTHENTICATED');
        unset($user['password_hash']); return $this->profile($user);
    }
    public function logout(string $access): void { $this->sessions->revoke($access); }
    public function refresh(string $refresh, string $device): array
    {
        $owner=$this->sessions->refreshOwner($refresh);
        if(!$owner || $owner['status']!=='active') pvct_error('Refresh token is invalid or expired.',401,'INVALID_REFRESH_TOKEN');
        $this->sessions->revokeRefresh($refresh); $this->sessions->revokeSession($owner['session_id']);
        $user=$this->users->byId((int)$owner['user_id']); if(!$user) pvct_error('User account was not found.',401,'UNAUTHENTICATED');
        $tokens=$this->sessions->create((int)$owner['user_id'],$device,$this->config['session_minutes'],$this->config['refresh_days']);
        return ['user'=>$this->profile($user),'tokens'=>$tokens];
    }
    private function profile(array $user): array { $id=(int)$user['id']; return ['id'=>$id,'name'=>$user['name'],'email'=>$user['email'],'phone'=>$user['phone'],'language'=>$user['language'],'roles'=>$this->users->roles($id),'permissions'=>$this->users->permissions($id),'resources'=>$this->users->resources($id)]; }
}
