<?php


namespace Google\Service\GameServices;

class GameServerDeploymentRollout extends \Google\Collection
{
  protected $collection_key = 'gameServerConfigOverrides';
  
  public $createTime;
  
  public $defaultGameServerConfig;
  
  public $etag;
  protected $gameServerConfigOverridesType = GameServerConfigOverride::class;
  protected $gameServerConfigOverridesDataType = 'array';
  
  public $name;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDefaultGameServerConfig($defaultGameServerConfig)
  {
    $this->defaultGameServerConfig = $defaultGameServerConfig;
  }
  
  public function getDefaultGameServerConfig()
  {
    return $this->defaultGameServerConfig;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setGameServerConfigOverrides($gameServerConfigOverrides)
  {
    $this->gameServerConfigOverrides = $gameServerConfigOverrides;
  }
  
  public function getGameServerConfigOverrides()
  {
    return $this->gameServerConfigOverrides;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GameServerDeploymentRollout::class, 'Google_Service_GameServices_GameServerDeploymentRollout');
