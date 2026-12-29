<?php
declare(strict_types=1);
final class PublicController
{
    public function __construct(private PublicModel $model) {}
    public function dashboard(): void { pvct_response($this->model->dashboard()); }
    public function matches(): void { pvct_response($this->model->matches()); }
    public function match(array $params): void { $id=filter_var($params['id']??null,FILTER_VALIDATE_INT); if(!$id)pvct_error('Invalid match id.',422,'VALIDATION_ERROR'); $match=$this->model->match((int)$id); if(!$match)pvct_error('Published match not found.',404,'NOT_FOUND'); pvct_response($match); }
}
