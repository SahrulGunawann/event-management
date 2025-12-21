<?php


namespace Google\Service\ManagedKafka;

class RebalanceConfig extends \Google\Model
{
  
  public const MODE_MODE_UNSPECIFIED = 'MODE_UNSPECIFIED';
  
  public const MODE_NO_REBALANCE = 'NO_REBALANCE';
  
  public const MODE_AUTO_REBALANCE_ON_SCALE_UP = 'AUTO_REBALANCE_ON_SCALE_UP';
  
  public $mode;

  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
}


class_alias(RebalanceConfig::class, 'Google_Service_ManagedKafka_RebalanceConfig');
