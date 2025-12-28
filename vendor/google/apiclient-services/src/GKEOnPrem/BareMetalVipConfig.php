<?php


namespace Google\Service\GKEOnPrem;

class BareMetalVipConfig extends \Google\Model
{
  
  public $controlPlaneVip;
  
  public $ingressVip;

  
  public function setControlPlaneVip($controlPlaneVip)
  {
    $this->controlPlaneVip = $controlPlaneVip;
  }
  
  public function getControlPlaneVip()
  {
    return $this->controlPlaneVip;
  }
  
  public function setIngressVip($ingressVip)
  {
    $this->ingressVip = $ingressVip;
  }
  
  public function getIngressVip()
  {
    return $this->ingressVip;
  }
}


class_alias(BareMetalVipConfig::class, 'Google_Service_GKEOnPrem_BareMetalVipConfig');
