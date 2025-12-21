<?php


namespace Google\Service\GKEOnPrem;

class UpgradeDependency extends \Google\Model
{
  
  public $currentVersion;
  
  public $membership;
  
  public $resourceName;
  
  public $targetVersion;

  
  public function setCurrentVersion($currentVersion)
  {
    $this->currentVersion = $currentVersion;
  }
  
  public function getCurrentVersion()
  {
    return $this->currentVersion;
  }
  
  public function setMembership($membership)
  {
    $this->membership = $membership;
  }
  
  public function getMembership()
  {
    return $this->membership;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setTargetVersion($targetVersion)
  {
    $this->targetVersion = $targetVersion;
  }
  
  public function getTargetVersion()
  {
    return $this->targetVersion;
  }
}


class_alias(UpgradeDependency::class, 'Google_Service_GKEOnPrem_UpgradeDependency');
