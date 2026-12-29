<?php
declare(strict_types=1);
require_once __DIR__ . '/controller.php';
$controller=new ScoringModuleController($GLOBALS['pvctScoringService'],$GLOBALS['pvctMiddleware']);$route=trim($GLOBALS['pvctRoute']??'','/');
if(pvct_method()==='POST'&&$route==='admin/scoring/deliveries')$controller->record();
if(pvct_method()==='POST'&&$route==='admin/scoring/deliveries/undo')$controller->undo();
if(pvct_method()==='PUT'&&preg_match('#^admin/scoring/deliveries/(\d+)$#',$route,$m))$controller->edit((int)$m[1]);
if(pvct_method()==='POST'&&preg_match('#^admin/scoring/matches/(\d+)/result$#',$route,$m))$controller->result((int)$m[1]);
pvct_error('Scoring route not found.',404,'ROUTE_NOT_FOUND');
