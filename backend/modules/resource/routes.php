<?php
declare(strict_types=1);
require_once __DIR__ . '/controller.php';
$controller=new ResourceModuleController($GLOBALS['pvctResourceModel'],$GLOBALS['pvctMiddleware']);$route=trim($GLOBALS['pvctRoute']??'','/');$method=pvct_method();
if($method==='GET'&&$route==='admin/resources')$controller->catalog();
if($method==='POST'&&$route==='admin/resources')$controller->create();
if(preg_match('#^admin/resources/(\d+)$#',$route,$m)){if($method==='GET')$controller->get((int)$m[1]);if($method==='PUT')$controller->update((int)$m[1]);if($method==='DELETE')$controller->delete((int)$m[1]);}
if(preg_match('#^admin/resources/(\d+)/permissions$#',$route,$m)){if($method==='GET')$controller->permissions((int)$m[1]);if($method==='PUT')$controller->savePermissions((int)$m[1]);}
if(preg_match('#^admin/users/(\d+)/permissions$#',$route,$m)){if($method==='GET')$controller->userOverrides((int)$m[1]);if($method==='PUT')$controller->saveUserOverrides((int)$m[1]);}
pvct_error('Resource route not found.',404,'ROUTE_NOT_FOUND');
