<?php


namespace Google\Service\GKEOnPrem;

class BareMetalParallelUpgradeConfig extends \Google\Model
{
  
  public $concurrentNodes;
  
  public $minimumAvailableNodes;

  
  public function setConcurrentNodes($concurrentNodes)
  {
    $this->concurrentNodes = $concurrentNodes;
  }
  
  public function getConcurrentNodes()
  {
    return $this->concurrentNodes;
  }
  
  public function setMinimumAvailableNodes($minimumAvailableNodes)
  {
    $this->minimumAvailableNodes = $minimumAvailableNodes;
  }
  
  public function getMinimumAvailableNodes()
  {
    return $this->minimumAvailableNodes;
  }
}


class_alias(BareMetalParallelUpgradeConfig::class, 'Google_Service_GKEOnPrem_BareMetalParallelUpgradeConfig');
