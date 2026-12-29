<?php
declare(strict_types=1);
require_once __DIR__ . '/controller.php';
$controller=new PublicModuleController($GLOBALS['pvctPublicModel'],$GLOBALS['pvctPublicRegistrationModel']);$route=trim($GLOBALS['pvctRoute']??'','/');$method=pvct_method();
if($method==='GET'&&$route==='public/dashboard')$controller->dashboard();
if($method==='GET'&&$route==='public/matches')$controller->matches();
if($method==='GET'&&preg_match('#^public/matches/(\d+)$#',$route,$m))$controller->match(['id'=>$m[1]]);
if(preg_match('#^public/tournaments/(\d+)/registration$#',$route,$m)){if($method==='GET')$controller->registrationTournament((int)$m[1]);if($method==='POST')$controller->submitRegistration((int)$m[1]);}
if(preg_match('#^public/tournaments/(\d+)/registration/([a-f0-9]{64})$#',$route,$m)&&$method==='GET')$controller->registrationTournament((int)$m[1],$m[2]);
if(preg_match('#^public/tournaments/(\d+)/registration/([a-f0-9]{64})/submit$#',$route,$m)&&$method==='POST')$controller->submitRegistration((int)$m[1],$m[2]);
if(preg_match('#^public/players/(\d{6})$#',$route,$m)&&$method==='GET')$controller->player($m[1]);
if(preg_match('#^public/tournaments/(\d+)/registration/draft/([a-f0-9]{32,64})$#',$route,$m)){if($method==='GET')$controller->registrationDraft((int)$m[1],$m[2]);if($method==='PUT'||$method==='POST')$controller->saveRegistrationDraft((int)$m[1],$m[2]);}
pvct_error('Public route not found.',404,'ROUTE_NOT_FOUND');
