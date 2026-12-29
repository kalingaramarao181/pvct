<?php
declare(strict_types=1);
final class AdminModuleController
{
    public function __construct(private AdminModel $model,private AuthMiddleware $middleware,private TournamentModel $tournamentsModel,private TeamModel $teamModel,private MatchModel $matchModel){}
    private function actor():array{return$this->middleware->user();}
    private function scope(array $user):?int{foreach($user['roles']??[] as$role)if($role['slug']==='tournament-admin'&&!empty($role['tournament_id']))return(int)$role['tournament_id'];return null;}
    private function scopedId(array $user,int $id):void{$scope=$this->scope($user);if($scope!==null&&$scope!==$id)pvct_error('This tournament is outside your assigned scope.',403,'OUT_OF_SCOPE');}
    private function scopedTeam(array $user,int $teamId):void{$scope=$this->scope($user);if($scope!==null){$team=$this->model->teamDetail($teamId);if((int)($team['tournament_id']??0)!==$scope)pvct_error('This team is outside your assigned tournament.',403,'OUT_OF_SCOPE');}}
    public function overview():void{$u=$this->middleware->permission('reports.view');pvct_response($this->model->overview($this->scope($u)));}
    public function users():void{$this->middleware->permission('users.manage');pvct_response($this->model->users());}
    public function roles():void{$this->middleware->permission('users.manage');pvct_response($this->model->roles());}
    public function tournaments():void{$u=$this->middleware->permission('tournaments.manage');$scope=$this->scope($u);pvct_response($scope!==null?[$this->model->tournamentDetail($scope)]:$this->model->tournaments());}
    public function tournamentDetail(int $id):void{$u=$this->middleware->permission('tournaments.manage');$this->scopedId($u,$id);pvct_response($this->model->tournamentDetail($id));}
    public function createTournament():void{$u=$this->middleware->permission('tournaments.manage');if($this->scope($u)!==null)pvct_error('Tournament Admin cannot create another tournament.',403,'OUT_OF_SCOPE');pvct_response($this->tournamentsModel->create(pvct_json_body(),(int)$u['id']),201);}
    public function updateTournament(int $id):void{$u=$this->middleware->permission('tournaments.manage');$this->scopedId($u,$id);$result=$this->tournamentsModel->update($id,pvct_json_body(),(int)$u['id']);if(!$result)pvct_error('Tournament not found.',404,'NOT_FOUND');pvct_response($result);}
    public function archiveTournament(int $id):void{$u=$this->middleware->permission('tournaments.manage');$this->scopedId($u,$id);$this->tournamentsModel->archive($id,(int)$u['id']);pvct_response(['archived'=>true]);}
    public function teams(?int $tournamentId=null):void{$u=$this->middleware->permission('tournaments.manage');$scope=$this->scope($u);if($scope!==null)$tournamentId=$scope;pvct_response($this->teamModel->list($tournamentId));}
    public function teamDetail(int $id):void{$u=$this->middleware->permission('tournaments.manage');$team=$this->model->teamDetail($id);$scope=$this->scope($u);if($scope!==null&&(int)$team['tournament_id']!==$scope)pvct_error('This team is outside your assigned tournament.',403,'OUT_OF_SCOPE');pvct_response($team);}
    public function matches():void{$u=$this->middleware->permission('fixtures.manage');$scope=$this->scope($u);pvct_response($scope!==null?$this->model->matchesForTournament($scope):$this->model->matches());}
    public function createMatch():void{$u=$this->middleware->permission('fixtures.manage');pvct_response($this->matchModel->create(pvct_json_body(),(int)$u['id']),201);}
    public function updateMatch(int $id):void{$this->middleware->permission('fixtures.manage');pvct_response($this->matchModel->update($id,pvct_json_body()));}
    public function archiveMatch(int $id):void{$this->middleware->permission('fixtures.manage');pvct_response($this->matchModel->archive($id));}
    public function matchDetail(int $id):void{$u=$this->middleware->permission('fixtures.manage');$match=$this->matchModel->detail($id);$this->scopedId($u,(int)$match['tournament_id']);pvct_response($match);}
    public function setToss(int $id):void{$this->middleware->permission('fixtures.manage');pvct_response($this->matchModel->setToss($id,pvct_json_body()));}
    public function startMatch(int $id):void{$this->middleware->permission('fixtures.manage');pvct_response($this->matchModel->start($id,pvct_json_body()));}
    public function nextInnings(int $id):void{$this->middleware->permission('fixtures.manage');pvct_response($this->matchModel->nextInnings($id,pvct_json_body()));}
    public function createTeam():void{$u=$this->middleware->permission('tournaments.manage');$body=pvct_json_body();$scope=$this->scope($u);if($scope!==null)$body['tournament_id']=$scope;pvct_response($this->teamModel->create($body,(int)$u['id']),201);}
    public function addPlayers(int $id):void{$u=$this->middleware->permission('tournaments.manage');$this->scopedTeam($u,$id);pvct_response($this->teamModel->addPlayers($id,pvct_json_body()['members']??[],(int)$u['id']),201);}
    public function updatePlayer(int $teamId,int $playerId):void{$u=$this->middleware->permission('tournaments.manage');$this->scopedTeam($u,$teamId);pvct_response($this->teamModel->updatePlayer($teamId,$playerId,pvct_json_body(),(int)$u['id']));}
    public function removePlayer(int $teamId,int $playerId):void{$u=$this->middleware->permission('tournaments.manage');$this->scopedTeam($u,$teamId);pvct_response($this->teamModel->removePlayer($teamId,$playerId,(int)$u['id']));}
    public function updateTeam(int $id):void{$u=$this->middleware->permission('tournaments.manage');$this->scopedTeam($u,$id);pvct_response($this->teamModel->update($id,pvct_json_body(),(int)$u['id']));}
    public function archiveTeam(int $id):void{$u=$this->middleware->permission('tournaments.manage');$this->scopedTeam($u,$id);$this->teamModel->archive($id,(int)$u['id']);pvct_response(['archived'=>true]);}
    public function approveTeam(int $id):void{$u=$this->middleware->permission('tournaments.manage');$this->scopedTeam($u,$id);pvct_response($this->teamModel->approve($id,(int)$u['id']));}
    public function poster(int $id):void{$u=$this->middleware->permission('tournaments.manage');$this->scopedId($u,$id);pvct_response($this->tournamentsModel->poster($id,$_FILES['poster']??[],(int)$u['id']));}
    public function logo(int $id):void{$u=$this->middleware->permission('tournaments.manage');$this->scopedTeam($u,$id);pvct_response($this->teamModel->logo($id,$_FILES['logo']??[],(int)$u['id']));}
}
