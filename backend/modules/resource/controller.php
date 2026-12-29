<?php
declare(strict_types=1);
final class ResourceModuleController
{
    public function __construct(private ResourceModel $model,private AuthMiddleware $middleware){}
    private function admin():array{return $this->middleware->permission('permissions.manage');}
    public function catalog():void{$this->admin();pvct_response($this->model->catalog());}
    public function get(int $id):void{$this->admin();$x=$this->model->get($id);if(!$x)pvct_error('Resource not found.',404,'NOT_FOUND');pvct_response($x);}
    public function create():void{$u=$this->admin();pvct_response($this->model->create(pvct_json_body(),(int)$u['id']),201);}
    public function update(int $id):void{$this->admin();pvct_response($this->model->update($id,pvct_json_body()));}
    public function delete(int $id):void{$this->admin();$this->model->delete($id);pvct_response(['archived'=>true]);}
    public function permissions(int $id):void{$this->admin();pvct_response($this->model->permissions($id));}
    public function savePermissions(int $id):void{$u=$this->admin();pvct_response($this->model->savePermissions($id,pvct_json_body(),(int)$u['id']));}
    public function userOverrides(int $id):void{$this->admin();pvct_response($this->model->userOverrides($id));}
    public function saveUserOverrides(int $id):void{$u=$this->admin();pvct_response($this->model->saveUserOverrides($id,pvct_json_body(),(int)$u['id']));}
}
