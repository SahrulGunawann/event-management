<?php


namespace Google\Service\GameServices;

class ListGameServerDeploymentsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $gameServerDeploymentsType = GameServerDeployment::class;
  protected $gameServerDeploymentsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setGameServerDeployments($gameServerDeployments)
  {
    $this->gameServerDeployments = $gameServerDeployments;
  }
  
  public function getGameServerDeployments()
  {
    return $this->gameServerDeployments;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListGameServerDeploymentsResponse::class, 'Google_Service_GameServices_ListGameServerDeploymentsResponse');
