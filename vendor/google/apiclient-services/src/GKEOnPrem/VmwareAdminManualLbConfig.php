<?php


namespace Google\Service\GKEOnPrem;

class VmwareAdminManualLbConfig extends \Google\Model
{
  
  public $addonsNodePort;
  
  public $controlPlaneNodePort;
  
  public $ingressHttpNodePort;
  
  public $ingressHttpsNodePort;
  
  public $konnectivityServerNodePort;

  
  public function setAddonsNodePort($addonsNodePort)
  {
    $this->addonsNodePort = $addonsNodePort;
  }
  
  public function getAddonsNodePort()
  {
    return $this->addonsNodePort;
  }
  
  public function setControlPlaneNodePort($controlPlaneNodePort)
  {
    $this->controlPlaneNodePort = $controlPlaneNodePort;
  }
  
  public function getControlPlaneNodePort()
  {
    return $this->controlPlaneNodePort;
  }
  
  public function setIngressHttpNodePort($ingressHttpNodePort)
  {
    $this->ingressHttpNodePort = $ingressHttpNodePort;
  }
  
  public function getIngressHttpNodePort()
  {
    return $this->ingressHttpNodePort;
  }
  
  public function setIngressHttpsNodePort($ingressHttpsNodePort)
  {
    $this->ingressHttpsNodePort = $ingressHttpsNodePort;
  }
  
  public function getIngressHttpsNodePort()
  {
    return $this->ingressHttpsNodePort;
  }
  
  public function setKonnectivityServerNodePort($konnectivityServerNodePort)
  {
    $this->konnectivityServerNodePort = $konnectivityServerNodePort;
  }
  
  public function getKonnectivityServerNodePort()
  {
    return $this->konnectivityServerNodePort;
  }
}


class_alias(VmwareAdminManualLbConfig::class, 'Google_Service_GKEOnPrem_VmwareAdminManualLbConfig');
