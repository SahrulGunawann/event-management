<?php


namespace Google\Service\GKEOnPrem;

class VmwareAdminVipConfig extends \Google\Model
{
  
  public $addonsVip;
  
  public $controlPlaneVip;

  
  public function setAddonsVip($addonsVip)
  {
    $this->addonsVip = $addonsVip;
  }
  
  public function getAddonsVip()
  {
    return $this->addonsVip;
  }
  
  public function setControlPlaneVip($controlPlaneVip)
  {
    $this->controlPlaneVip = $controlPlaneVip;
  }
  
  public function getControlPlaneVip()
  {
    return $this->controlPlaneVip;
  }
}


class_alias(VmwareAdminVipConfig::class, 'Google_Service_GKEOnPrem_VmwareAdminVipConfig');
