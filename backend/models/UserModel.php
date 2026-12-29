<?php
declare(strict_types=1);

final class UserModel
{
    public function __construct(private PDO $db) {}
    public function byEmail(string $email): ?array
    {
        $s = $this->db->prepare('SELECT id,name,email,phone,password_hash,language,status,created_at FROM users WHERE email=? LIMIT 1');
        $s->execute([strtolower(trim($email))]); return $s->fetch() ?: null;
    }
    public function byLogin(string $identity): ?array
    {
        $value=trim($identity);$s=$this->db->prepare('SELECT u.id,u.name,u.email,u.phone,u.password_hash,u.language,u.status,u.created_at FROM users u LEFT JOIN players p ON p.id=u.player_id WHERE u.email=? OR u.phone=? OR p.player_code=? LIMIT 1');$s->execute([strtolower($value),$value,$value]);return$s->fetch()?:null;
    }
    public function ensurePlayerAccount(string $playerCode): void
    {
        if(!preg_match('/^\d{6}$/',$playerCode))return;
        $player=$this->one('SELECT id,player_code,full_name,phone FROM players WHERE player_code=? LIMIT 1',[$playerCode]);if(!$player||trim((string)$player['phone'])==='')return;
        $existing=$this->one('SELECT id FROM users WHERE player_id=? LIMIT 1',[(int)$player['id']]);if($existing)return;
        $email=$playerCode.'@player.pvct.local';$s=$this->db->prepare('INSERT INTO users (player_id,name,email,phone,password_hash,language,status) VALUES (?,?,?,?,?,"en","active")');$s->execute([(int)$player['id'],$player['full_name'],$email,$player['phone'],password_hash((string)$player['phone'],PASSWORD_DEFAULT)]);$userId=(int)$this->db->lastInsertId();$role=$this->one('SELECT id FROM roles WHERE slug="player" LIMIT 1');if($role)$this->db->prepare('INSERT IGNORE INTO user_roles (user_id,role_id,tournament_id) VALUES (?,?,NULL)')->execute([$userId,(int)$role['id']]);
    }
    public function byId(int $id): ?array
    {
        $s = $this->db->prepare('SELECT id,name,email,phone,language,status,created_at FROM users WHERE id=? LIMIT 1');
        $s->execute([$id]); return $s->fetch() ?: null;
    }
    public function roles(int $userId): array
    {
        $s = $this->db->prepare('SELECT r.slug,r.name,ur.tournament_id FROM user_roles ur JOIN roles r ON r.id=ur.role_id WHERE ur.user_id=?');
        $s->execute([$userId]); return $s->fetchAll();
    }
    public function permissions(int $userId): array
    {
        $s = $this->db->prepare('SELECT DISTINCT p.permission_key FROM user_roles ur JOIN role_permissions rp ON rp.role_id=ur.role_id JOIN permissions p ON p.id=rp.permission_id WHERE ur.user_id=? ORDER BY p.permission_key');
        $s->execute([$userId]); return array_column($s->fetchAll(), 'permission_key');
    }
    public function resources(int $userId): array
    {
        try {
            $roleRows=$this->db->prepare('SELECT role_id FROM user_roles WHERE user_id=?');$roleRows->execute([$userId]);$roleIds=array_column($roleRows->fetchAll(),'role_id');if(!$roleIds)return[];$marks=implode(',',array_fill(0,count($roleIds),'?'));$sql="SELECT r.id,r.resource_key resource,r.display_name_en,r.display_name_te,r.icon,r.route,r.component_key,r.resource_type,r.parent_id,r.sort_order,COALESCE(o.can_view,rp.can_view,0) can_view,COALESCE(o.can_create,rp.can_create,0) can_create,COALESCE(o.can_edit,rp.can_edit,0) can_edit,COALESCE(o.can_delete,rp.can_delete,0) can_delete,COALESCE(o.data_scope,rp.data_scope,'OWN') data_scope FROM pvct_resources r LEFT JOIN pvct_resource_permissions rp ON rp.resource_id=r.id AND rp.role_id IN ($marks) LEFT JOIN pvct_user_permission_overrides o ON o.resource_id=r.id AND o.user_id=? WHERE r.status='active' GROUP BY r.id ORDER BY r.sort_order,r.id";$s=$this->db->prepare($sql);$s->execute(array_merge($roleIds,[$userId]));$out=[];foreach($s->fetchAll() as $row){$out[]=['id'=>(int)$row['id'],'resource'=>$row['resource'],'display_name'=>$row['display_name_en'],'display_name_te'=>$row['display_name_te'],'icon'=>$row['icon'],'route'=>$row['route'],'component_key'=>$row['component_key'],'resource_type'=>$row['resource_type'],'parent_id'=>$row['parent_id'],'sort_order'=>(int)$row['sort_order'],'scope'=>$row['data_scope'],'permissions'=>['view'=>(bool)$row['can_view'],'create'=>(bool)$row['can_create'],'edit'=>(bool)$row['can_edit'],'delete'=>(bool)$row['can_delete']]];}return$out;
        } catch (Throwable $e) { return []; }
    }
    private function one(string $sql,array $params=[]):?array{$s=$this->db->prepare($sql);$s->execute($params);return$s->fetch()?:null;}
}
