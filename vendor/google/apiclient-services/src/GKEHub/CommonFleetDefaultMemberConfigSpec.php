<?php


namespace Google\Service\GKEHub;

class CommonFleetDefaultMemberConfigSpec extends \Google\Model
{
  protected $configmanagementType = ConfigManagementMembershipSpec::class;
  protected $configmanagementDataType = '';
  protected $identityserviceType = IdentityServiceMembershipSpec::class;
  protected $identityserviceDataType = '';
  protected $meshType = ServiceMeshMembershipSpec::class;
  protected $meshDataType = '';
  protected $policycontrollerType = PolicyControllerMembershipSpec::class;
  protected $policycontrollerDataType = '';

  
  public function setConfigmanagement(ConfigManagementMembershipSpec $configmanagement)
  {
    $this->configmanagement = $configmanagement;
  }
  
  public function getConfigmanagement()
  {
    return $this->configmanagement;
  }
  
  public function setIdentityservice(IdentityServiceMembershipSpec $identityservice)
  {
    $this->identityservice = $identityservice;
  }
  
  public function getIdentityservice()
  {
    return $this->identityservice;
  }
  
  public function setMesh(ServiceMeshMembershipSpec $mesh)
  {
    $this->mesh = $mesh;
  }
  
  public function getMesh()
  {
    return $this->mesh;
  }
  
  public function setPolicycontroller(PolicyControllerMembershipSpec $policycontroller)
  {
    $this->policycontroller = $policycontroller;
  }
  
  public function getPolicycontroller()
  {
    return $this->policycontroller;
  }
}


class_alias(CommonFleetDefaultMemberConfigSpec::class, 'Google_Service_GKEHub_CommonFleetDefaultMemberConfigSpec');
