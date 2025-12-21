<?php


namespace Google\Service\GKEOnPrem;

class BareMetalNodePoolUpgradePolicy extends \Google\Model
{
  protected $parallelUpgradeConfigType = BareMetalParallelUpgradeConfig::class;
  protected $parallelUpgradeConfigDataType = '';

  
  public function setParallelUpgradeConfig(BareMetalParallelUpgradeConfig $parallelUpgradeConfig)
  {
    $this->parallelUpgradeConfig = $parallelUpgradeConfig;
  }
  
  public function getParallelUpgradeConfig()
  {
    return $this->parallelUpgradeConfig;
  }
}


class_alias(BareMetalNodePoolUpgradePolicy::class, 'Google_Service_GKEOnPrem_BareMetalNodePoolUpgradePolicy');
