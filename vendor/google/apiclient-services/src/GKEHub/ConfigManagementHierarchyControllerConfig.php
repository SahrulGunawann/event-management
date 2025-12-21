<?php


namespace Google\Service\GKEHub;

class ConfigManagementHierarchyControllerConfig extends \Google\Model
{
  
  public $enableHierarchicalResourceQuota;
  
  public $enablePodTreeLabels;
  
  public $enabled;

  
  public function setEnableHierarchicalResourceQuota($enableHierarchicalResourceQuota)
  {
    $this->enableHierarchicalResourceQuota = $enableHierarchicalResourceQuota;
  }
  
  public function getEnableHierarchicalResourceQuota()
  {
    return $this->enableHierarchicalResourceQuota;
  }
  
  public function setEnablePodTreeLabels($enablePodTreeLabels)
  {
    $this->enablePodTreeLabels = $enablePodTreeLabels;
  }
  
  public function getEnablePodTreeLabels()
  {
    return $this->enablePodTreeLabels;
  }
  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
}


class_alias(ConfigManagementHierarchyControllerConfig::class, 'Google_Service_GKEHub_ConfigManagementHierarchyControllerConfig');
