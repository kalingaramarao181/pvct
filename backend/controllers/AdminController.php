<?php
declare(strict_types=1);
final class AdminController
{
    public function __construct(private AdminModel $model, private AuthMiddleware $middleware) {}
    public function overview(): void { $this->middleware->permission('reports.view'); pvct_response($this->model->overview()); }
    public function users(): void { $this->middleware->permission('users.manage'); pvct_response($this->model->users()); }
    public function tournaments(): void { $this->middleware->permission('tournaments.manage'); pvct_response($this->model->tournaments()); }
    public function teams(): void { $this->middleware->permission('tournaments.manage'); pvct_response($this->model->teams()); }
    public function matches(): void { $this->middleware->permission('fixtures.manage'); pvct_response($this->model->matches()); }
}
