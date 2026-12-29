<?php
declare(strict_types=1);
final class PublicModuleController
{
    public function __construct(private PublicModel $model, private PublicRegistrationModel $registrationModel) {}
    public function dashboard():void{pvct_response($this->model->dashboard());}
    public function matches():void{pvct_response($this->model->matches());}
    public function match(array $params):void{$match=$this->model->match((int)$params['id']);if(!$match)pvct_error('Published match not found.',404,'NOT_FOUND');pvct_response($match);}
    public function registrationTournament(int $id,?string $key=null):void{$tournament=$this->registrationModel->tournament($id,$key);if(!$tournament)pvct_error('Tournament registration is not available.',404,'NOT_FOUND');pvct_response($tournament);}
    public function registrationDraft(int $id,string $key):void{pvct_response(['draft'=>$this->registrationModel->draft($id,$key)]);}
    public function saveRegistrationDraft(int $id,string $key):void{pvct_response($this->registrationModel->saveDraft($id,$key,pvct_json_body()));}
    public function submitRegistration(int $id,?string $key=null):void{pvct_response($this->registrationModel->submit($id,pvct_json_body(),$key),201);}
    public function player(string $code):void{$player=$this->registrationModel->player($code);if(!$player)pvct_error('Player ID was not found.',404,'NOT_FOUND');pvct_response($player);}
}
