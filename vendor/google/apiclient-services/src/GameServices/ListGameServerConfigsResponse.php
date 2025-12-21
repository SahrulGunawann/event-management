<?php


namespace Google\Service\GameServices;

class ListGameServerConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $gameServerConfigsType = GameServerConfig::class;
  protected $gameServerConfigsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setGameServerConfigs($gameServerConfigs)
  {
    $this->gameServerConfigs = $gameServerConfigs;
  }
  
  public function getGameServerConfigs()
  {
    return $this->gameServerConfigs;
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


class_alias(ListGameServerConfigsResponse::class, 'Google_Service_GameServices_ListGameServerConfigsResponse');
