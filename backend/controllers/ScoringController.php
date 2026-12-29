<?php
declare(strict_types=1);
final class ScoringController
{
    public function __construct(private ScoringService $service, private AuthMiddleware $middleware) {}
    public function record(): void { $user=$this->middleware->permission('scoring.write'); pvct_response($this->service->record(pvct_json_body(),(int)$user['id']),201); }
}
