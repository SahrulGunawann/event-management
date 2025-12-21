<?php


namespace Google\Service\GKEHub;

class MembershipFeatureSpec extends \Google\Model
{
  protected $configmanagementType = ConfigManagementMembershipSpec::class;
  protected $configmanagementDataType = '';
  protected $fleetobservabilityType = FleetObservabilityMembershipSpec::class;
  protected $fleetobservabilityDataType = '';
  protected $identityserviceType = IdentityServiceMembershipSpec::class;
  protected $identityserviceDataType = '';
  protected $meshType = ServiceMeshMembershipSpec::class;
  protected $meshDataType = '';
  protected $originType = Origin::class;
  protected $originDataType = '';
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
  
  public function setFleetobservability(FleetObservabilityMembershipSpec $fleetobservability)
  {
    $this->fleetobservability = $fleetobservability;
  }
  
  public function getFleetobservability()
  {
    return $this->fleetobservability;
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
  
  public function setOrigin(Origin $origin)
  {
    $this->origin = $origin;
  }
  
  public function getOrigin()
  {
    return $this->origin;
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


class_alias(MembershipFeatureSpec::class, 'Google_Service_GKEHub_MembershipFeatureSpec');
