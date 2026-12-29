<?php
declare(strict_types=1);
final class TournamentController
{
    public function __construct(private TournamentModel $model, private AuthMiddleware $middleware) {}
    public function create(): void { $user=$this->middleware->permission('tournaments.manage'); pvct_response($this->model->create(pvct_json_body(),(int)$user['id']),201); }
}
