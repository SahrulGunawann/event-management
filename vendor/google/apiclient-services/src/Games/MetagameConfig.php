<?php


namespace Google\Service\Games;

class MetagameConfig extends \Google\Collection
{
  protected $collection_key = 'playerLevels';
  
  public $currentVersion;
  
  public $kind;
  protected $playerLevelsType = PlayerLevel::class;
  protected $playerLevelsDataType = 'array';

  
  public function setCurrentVersion($currentVersion)
  {
    $this->currentVersion = $currentVersion;
  }
  
  public function getCurrentVersion()
  {
    return $this->currentVersion;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPlayerLevels($playerLevels)
  {
    $this->playerLevels = $playerLevels;
  }
  
  public function getPlayerLevels()
  {
    return $this->playerLevels;
  }
}


class_alias(MetagameConfig::class, 'Google_Service_Games_MetagameConfig');
