<?php
declare(strict_types=1);

/* PVCT API front controller. Every request is normalized here and dispatched
 * to a module routes.php file. Controllers contain HTTP logic, models contain
 * PDO queries, services contain business rules, and middleware owns access. */
require_once __DIR__.'/utils/response.php';
require_once __DIR__.'/utils/request.php';
$config=require __DIR__.'/config/app.php';
date_default_timezone_set($config['timezone']);
require_once __DIR__.'/config/database.php';
require_once __DIR__.'/core/Router.php';
require_once __DIR__.'/models/UserModel.php';
require_once __DIR__.'/models/SessionModel.php';
require_once __DIR__.'/models/PublicModel.php';
require_once __DIR__.'/models/AdminModel.php';
require_once __DIR__.'/models/TournamentModel.php';
require_once __DIR__.'/models/TeamModel.php';
require_once __DIR__.'/models/MatchModel.php';
require_once __DIR__.'/models/PublicRegistrationModel.php';
require_once __DIR__.'/models/ResourceModel.php';
require_once __DIR__.'/services/AuthRateLimiter.php';
require_once __DIR__.'/services/AuthService.php';
require_once __DIR__.'/services/ScoringService.php';
require_once __DIR__.'/middleware/AuthMiddleware.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
$origin=$_SERVER['HTTP_ORIGIN']??'';
$requestedHeaders=strtolower($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']??'');
$mobileOrigin=$origin==='null'&&(($_SERVER['HTTP_X_PVCT_MOBILE']??'')==='1'||str_contains($requestedHeaders,'x-pvct-mobile'));
if($origin&&($mobileOrigin||in_array($origin,$config['cors_origins'],true))){header('Access-Control-Allow-Origin: '.$origin);header('Vary: Origin');}
header('Access-Control-Allow-Headers: Content-Type, Accept, Authorization, X-Expected-Version, Idempotency-Key, X-PVCT-Mobile');
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
if(pvct_method()==='OPTIONS'){http_response_code(204);exit;}

try {
    $db=Database::connection($config['db']);
    $users=new UserModel($db);$sessions=new SessionModel($db);$auth=new AuthService($users,$sessions,new AuthRateLimiter($db),$config);$middleware=new AuthMiddleware($auth);
    $GLOBALS['pvctAuthService']=$auth;$GLOBALS['pvctMiddleware']=$middleware;$GLOBALS['pvctPublicModel']=new PublicModel($db);$GLOBALS['pvctPublicRegistrationModel']=new PublicRegistrationModel($db);$GLOBALS['pvctAdminModel']=new AdminModel($db);$GLOBALS['pvctTournamentModel']=new TournamentModel($db);$GLOBALS['pvctTeamModel']=new TeamModel($db);$GLOBALS['pvctMatchModel']=new MatchModel($db);$GLOBALS['pvctScoringService']=new ScoringService($db);$GLOBALS['pvctResourceModel']=new ResourceModel($db);
    $request=parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH)?:'/';$request=str_replace('\\','/',$request);
    $scriptDir=str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME']??''));
    if($scriptDir&&$scriptDir!=='.'&&$scriptDir!=='/'&&($request===$scriptDir||str_starts_with($request,$scriptDir.'/')))$request=substr($request,strlen($scriptDir));
    $request=preg_replace('#^/index\.php#','',$request);$request=$request===''?'/':$request;
    if(str_starts_with($request,'/api/v1'))$request=substr($request,7); if($request==='')$request='/';
    $GLOBALS['pvctRoute']=trim($request,'/');$_SERVER['REQUEST_URI']=$request;
    if($request==='/health'){pvct_response(['status'=>'ok','database'=>'connected','runtime'=>PHP_VERSION]);}
    if(str_starts_with($request,'/auth')){require __DIR__.'/modules/auth/routes.php';exit;}
    if(str_starts_with($request,'/public')){require __DIR__.'/modules/public/routes.php';exit;}
    if(str_starts_with($request,'/admin/scoring')){require __DIR__.'/modules/scoring/routes.php';exit;}
    if(str_starts_with($request,'/admin/resources')||preg_match('#^/admin/users/\d+/permissions#',$request)){require __DIR__.'/modules/resource/routes.php';exit;}
    if(str_starts_with($request,'/admin')){require __DIR__.'/modules/admin/routes.php';exit;}
    pvct_error('Route not found.',404,'ROUTE_NOT_FOUND');
} catch(Throwable $e) { error_log($e->getMessage()); if($e instanceof RuntimeException) throw $e; pvct_error('Internal server error.',500,'INTERNAL_ERROR'); }
