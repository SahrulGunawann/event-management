<?php


namespace Google\Service\GKEOnPrem;

class VmwareClusterUpgradePolicy extends \Google\Model
{
  
  public $controlPlaneOnly;

  
  public function setControlPlaneOnly($controlPlaneOnly)
  {
    $this->controlPlaneOnly = $controlPlaneOnly;
  }
  
  public function getControlPlaneOnly()
  {
    return $this->controlPlaneOnly;
  }
}


class_alias(VmwareClusterUpgradePolicy::class, 'Google_Service_GKEOnPrem_VmwareClusterUpgradePolicy');
