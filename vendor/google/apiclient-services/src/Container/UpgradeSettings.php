<?php


namespace Google\Service\Container;

class UpgradeSettings extends \Google\Model
{
  
  public const STRATEGY_NODE_POOL_UPDATE_STRATEGY_UNSPECIFIED = 'NODE_POOL_UPDATE_STRATEGY_UNSPECIFIED';
  
  public const STRATEGY_BLUE_GREEN = 'BLUE_GREEN';
  
  public const STRATEGY_SURGE = 'SURGE';
  protected $blueGreenSettingsType = BlueGreenSettings::class;
  protected $blueGreenSettingsDataType = '';
  
  public $maxSurge;
  
  public $maxUnavailable;
  
  public $strategy;

  
  public function setBlueGreenSettings(BlueGreenSettings $blueGreenSettings)
  {
    $this->blueGreenSettings = $blueGreenSettings;
  }
  
  public function getBlueGreenSettings()
  {
    return $this->blueGreenSettings;
  }
  
  public function setMaxSurge($maxSurge)
  {
    $this->maxSurge = $maxSurge;
  }
  
  public function getMaxSurge()
  {
    return $this->maxSurge;
  }
  
  public function setMaxUnavailable($maxUnavailable)
  {
    $this->maxUnavailable = $maxUnavailable;
  }
  
  public function getMaxUnavailable()
  {
    return $this->maxUnavailable;
  }
  
  public function setStrategy($strategy)
  {
    $this->strategy = $strategy;
  }
  
  public function getStrategy()
  {
    return $this->strategy;
  }
}


class_alias(UpgradeSettings::class, 'Google_Service_Container_UpgradeSettings');
