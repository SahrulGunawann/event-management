<?php


namespace Google\Service\GKEOnPrem;

class BareMetalAdminClusterOperationsConfig extends \Google\Model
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


class_alias(BareMetalAdminClusterOperationsConfig::class, 'Google_Service_GKEOnPrem_BareMetalAdminClusterOperationsConfig');
