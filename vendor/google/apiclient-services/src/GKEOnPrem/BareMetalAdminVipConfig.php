<?php


namespace Google\Service\GKEOnPrem;

class BareMetalAdminVipConfig extends \Google\Model
{
  
  public $controlPlaneVip;

  
  public function setControlPlaneVip($controlPlaneVip)
  {
    $this->controlPlaneVip = $controlPlaneVip;
  }
  
  public function getControlPlaneVip()
  {
    return $this->controlPlaneVip;
  }
}


class_alias(BareMetalAdminVipConfig::class, 'Google_Service_GKEOnPrem_BareMetalAdminVipConfig');
