<?php


namespace Google\Service\GameServices;

class GameServerConfigOverride extends \Google\Model
{
  
  public $configVersion;
  protected $realmsSelectorType = RealmSelector::class;
  protected $realmsSelectorDataType = '';

  
  public function setConfigVersion($configVersion)
  {
    $this->configVersion = $configVersion;
  }
  
  public function getConfigVersion()
  {
    return $this->configVersion;
  }
  
  public function setRealmsSelector(RealmSelector $realmsSelector)
  {
    $this->realmsSelector = $realmsSelector;
  }
  
  public function getRealmsSelector()
  {
    return $this->realmsSelector;
  }
}


class_alias(GameServerConfigOverride::class, 'Google_Service_GameServices_GameServerConfigOverride');
