<?php
declare(strict_types=1);
final class ScoringModuleController
{
    public function __construct(private ScoringService $service, private AuthMiddleware $middleware) {}
    public function record():void{$user=$this->middleware->permission('scoring.write');pvct_response($this->service->record(pvct_json_body(),(int)$user['id']),201);}
    public function undo():void{$user=$this->middleware->permission('scoring.write');$body=pvct_json_body();pvct_response($this->service->undo((int)($body['innings_id']??0),(int)($body['expected_version']??-1),(int)$user['id']));}
    public function edit(int $deliveryId):void{$user=$this->middleware->permission('scoring.write');pvct_response($this->service->edit($deliveryId,pvct_json_body(),(int)$user['id']));}
    public function result(int $matchId):void{$user=$this->middleware->permission('scoring.write');pvct_response($this->service->setResult($matchId,pvct_json_body(),(int)$user['id']));}
}
