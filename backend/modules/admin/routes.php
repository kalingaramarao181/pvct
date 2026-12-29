<?php
declare(strict_types=1);
require_once __DIR__ . '/controller.php';
$controller=new AdminModuleController($GLOBALS['pvctAdminModel'],$GLOBALS['pvctMiddleware'],$GLOBALS['pvctTournamentModel'],$GLOBALS['pvctTeamModel'],$GLOBALS['pvctMatchModel']);$route=trim($GLOBALS['pvctRoute']??'','/');$method=pvct_method();
if($method==='GET'&&$route==='admin/overview')$controller->overview();
if($method==='GET'&&$route==='admin/users')$controller->users();
if($method==='GET'&&$route==='admin/roles')$controller->roles();
if($method==='GET'&&$route==='admin/tournaments')$controller->tournaments();
if($method==='POST'&&$route==='admin/tournaments')$controller->createTournament();
if($method==='GET'&&preg_match('#^admin/tournaments/(\d+)$#',$route,$m))$controller->tournamentDetail((int)$m[1]);
if(preg_match('#^admin/tournaments/(\d+)$#',$route,$m)){if($method==='PUT')$controller->updateTournament((int)$m[1]);if($method==='DELETE')$controller->archiveTournament((int)$m[1]);}
if($method==='GET'&&$route==='admin/teams'){$tournamentId=isset($_GET['tournament_id'])?(int)$_GET['tournament_id']:null;$controller->teams($tournamentId);}
if($method==='POST'&&$route==='admin/teams')$controller->createTeam();
if($method==='GET'&&preg_match('#^admin/teams/(\d+)/detail$#',$route,$m))$controller->teamDetail((int)$m[1]);
if(preg_match('#^admin/teams/(\d+)/players$#',$route,$m)&&$method==='POST')$controller->addPlayers((int)$m[1]);
if(preg_match('#^admin/teams/(\d+)/players/(\d+)$#',$route,$m)){if($method==='PUT')$controller->updatePlayer((int)$m[1],(int)$m[2]);if($method==='DELETE')$controller->removePlayer((int)$m[1],(int)$m[2]);}
if(preg_match('#^admin/teams/(\d+)$#',$route,$m)){if($method==='PUT')$controller->updateTeam((int)$m[1]);if($method==='DELETE')$controller->archiveTeam((int)$m[1]);}
if(preg_match('#^admin/teams/(\d+)/approve$#',$route,$m)&&$method==='POST')$controller->approveTeam((int)$m[1]);
if(preg_match('#^admin/tournaments/(\d+)/poster$#',$route,$m)&&$method==='POST')$controller->poster((int)$m[1]);
if(preg_match('#^admin/teams/(\d+)/logo$#',$route,$m)&&$method==='POST')$controller->logo((int)$m[1]);
if($method==='GET'&&$route==='admin/matches')$controller->matches();
if($method==='POST'&&$route==='admin/matches')$controller->createMatch();
if($method==='GET'&&preg_match('#^admin/matches/(\d+)/detail$#',$route,$m))$controller->matchDetail((int)$m[1]);
if($method==='POST'&&preg_match('#^admin/matches/(\d+)/toss$#',$route,$m))$controller->setToss((int)$m[1]);
if($method==='POST'&&preg_match('#^admin/matches/(\d+)/start$#',$route,$m))$controller->startMatch((int)$m[1]);
if($method==='POST'&&preg_match('#^admin/matches/(\d+)/next-innings$#',$route,$m))$controller->nextInnings((int)$m[1]);
if(preg_match('#^admin/matches/(\d+)$#',$route,$m)){if($method==='PUT')$controller->updateMatch((int)$m[1]);if($method==='DELETE')$controller->archiveMatch((int)$m[1]);}
pvct_error('Admin route not found.',404,'ROUTE_NOT_FOUND');
