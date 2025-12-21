<?php


namespace Google\Service\GameServices;

class ListGameServerClustersResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $gameServerClustersType = GameServerCluster::class;
  protected $gameServerClustersDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setGameServerClusters($gameServerClusters)
  {
    $this->gameServerClusters = $gameServerClusters;
  }
  
  public function getGameServerClusters()
  {
    return $this->gameServerClusters;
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


class_alias(ListGameServerClustersResponse::class, 'Google_Service_GameServices_ListGameServerClustersResponse');
