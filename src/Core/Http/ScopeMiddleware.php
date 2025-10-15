<?php
declare(strict_types=1);
namespace app\Core\Http;
use Core\Auth\ActorContext; use PDO;
final class ScopeMiddleware {
    private PDO $db; public function __construct(PDO $db){$this->db=$db;}
    public function handle(callable $next){
        $userId=$_SESSION['user_id']??null; if(!$userId){return $next();}
        $stmt=$this->db->prepare("SELECT id_empresa FROM usuarios WHERE id=?");$stmt->execute([$userId]);
        $empresaId=(int)($stmt->fetchColumn()?:0);
        $rs=$this->db->prepare("SELECT p.nome FROM user_roles ur JOIN perfis p ON p.id=ur.role_id WHERE ur.user_id=? AND (ur.expires_at IS NULL OR ur.expires_at>NOW())");
        $rs->execute([$userId]); $roles=$rs->fetchAll(PDO::FETCH_COLUMN)?:[];
        $ss=$this->db->prepare("SELECT type,ref_id FROM role_scopes WHERE user_id=?");$ss->execute([$userId]);
        $scopesByType=[]; 
        foreach($ss->fetchAll(PDO::FETCH_ASSOC) as $row){$t=$row['type'];$scopesByType[$t]=$scopesByType[$t]??[]; if($row['ref_id']!==null)$scopesByType[$t][]=(int)$row['ref_id'];}
        $GLOBALS['actor']=new ActorContext((int)$userId,$empresaId,$roles,$scopesByType); return $next();
    }
}
