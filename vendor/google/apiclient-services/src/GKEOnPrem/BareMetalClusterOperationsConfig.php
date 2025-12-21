<?php


namespace Google\Service\GKEOnPrem;

class BareMetalClusterOperationsConfig extends \Google\Model
{
  
  public $enableApplicationLogs;

  
  public function setEnableApplicationLogs($enableApplicationLogs)
  {
    $this->enableApplicationLogs = $enableApplicationLogs;
  }
  
  public function getEnableApplicationLogs()
  {
    return $this->enableApplicationLogs;
  }
}


class_alias(BareMetalClusterOperationsConfig::class, 'Google_Service_GKEOnPrem_BareMetalClusterOperationsConfig');
