<?php


namespace Google\Service\GKEHub;

class ServiceMeshMembershipSpec extends \Google\Model
{
  
  public $controlPlane;
  
  public $management;

  
  public function setControlPlane($controlPlane)
  {
    $this->controlPlane = $controlPlane;
  }
  
  public function getControlPlane()
  {
    return $this->controlPlane;
  }
  
  public function setManagement($management)
  {
    $this->management = $management;
  }
  
  public function getManagement()
  {
    return $this->management;
  }
}


class_alias(ServiceMeshMembershipSpec::class, 'Google_Service_GKEHub_ServiceMeshMembershipSpec');
