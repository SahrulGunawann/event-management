<?php


namespace Google\Service\NetAppFiles;

class TieringPolicy extends \Google\Model
{
  
  public const TIER_ACTION_TIER_ACTION_UNSPECIFIED = 'TIER_ACTION_UNSPECIFIED';
  
  public const TIER_ACTION_ENABLED = 'ENABLED';
  
  public const TIER_ACTION_PAUSED = 'PAUSED';
  
  public $coolingThresholdDays;
  
  public $hotTierBypassModeEnabled;
  
  public $tierAction;

  
  public function setCoolingThresholdDays($coolingThresholdDays)
  {
    $this->coolingThresholdDays = $coolingThresholdDays;
  }
  
  public function getCoolingThresholdDays()
  {
    return $this->coolingThresholdDays;
  }
  
  public function setHotTierBypassModeEnabled($hotTierBypassModeEnabled)
  {
    $this->hotTierBypassModeEnabled = $hotTierBypassModeEnabled;
  }
  
  public function getHotTierBypassModeEnabled()
  {
    return $this->hotTierBypassModeEnabled;
  }
  
  public function setTierAction($tierAction)
  {
    $this->tierAction = $tierAction;
  }
  
  public function getTierAction()
  {
    return $this->tierAction;
  }
}


class_alias(TieringPolicy::class, 'Google_Service_NetAppFiles_TieringPolicy');
