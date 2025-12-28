<?php


namespace Google\Service\GameServices;

class SpecSource extends \Google\Model
{
  
  public $gameServerConfigName;
  
  public $name;

  
  public function setGameServerConfigName($gameServerConfigName)
  {
    $this->gameServerConfigName = $gameServerConfigName;
  }
  
  public function getGameServerConfigName()
  {
    return $this->gameServerConfigName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(SpecSource::class, 'Google_Service_GameServices_SpecSource');
