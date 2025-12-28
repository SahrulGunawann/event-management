<?php


namespace Google\Service\GKEHub;

class MembershipFeatureState extends \Google\Model
{
  protected $appdevexperienceType = AppDevExperienceFeatureState::class;
  protected $appdevexperienceDataType = '';
  protected $clusterupgradeType = ClusterUpgradeMembershipState::class;
  protected $clusterupgradeDataType = '';
  protected $configmanagementType = ConfigManagementMembershipState::class;
  protected $configmanagementDataType = '';
  protected $fleetobservabilityType = FleetObservabilityMembershipState::class;
  protected $fleetobservabilityDataType = '';
  protected $identityserviceType = IdentityServiceMembershipState::class;
  protected $identityserviceDataType = '';
  protected $policycontrollerType = PolicyControllerMembershipState::class;
  protected $policycontrollerDataType = '';
  protected $servicemeshType = ServiceMeshMembershipState::class;
  protected $servicemeshDataType = '';
  protected $stateType = FeatureState::class;
  protected $stateDataType = '';

  
  public function setAppdevexperience(AppDevExperienceFeatureState $appdevexperience)
  {
    $this->appdevexperience = $appdevexperience;
  }
  
  public function getAppdevexperience()
  {
    return $this->appdevexperience;
  }
  
  public function setClusterupgrade(ClusterUpgradeMembershipState $clusterupgrade)
  {
    $this->clusterupgrade = $clusterupgrade;
  }
  
  public function getClusterupgrade()
  {
    return $this->clusterupgrade;
  }
  
  public function setConfigmanagement(ConfigManagementMembershipState $configmanagement)
  {
    $this->configmanagement = $configmanagement;
  }
  
  public function getConfigmanagement()
  {
    return $this->configmanagement;
  }
  
  public function setFleetobservability(FleetObservabilityMembershipState $fleetobservability)
  {
    $this->fleetobservability = $fleetobservability;
  }
  
  public function getFleetobservability()
  {
    return $this->fleetobservability;
  }
  
  public function setIdentityservice(IdentityServiceMembershipState $identityservice)
  {
    $this->identityservice = $identityservice;
  }
  
  public function getIdentityservice()
  {
    return $this->identityservice;
  }
  
  public function setPolicycontroller(PolicyControllerMembershipState $policycontroller)
  {
    $this->policycontroller = $policycontroller;
  }
  
  public function getPolicycontroller()
  {
    return $this->policycontroller;
  }
  
  public function setServicemesh(ServiceMeshMembershipState $servicemesh)
  {
    $this->servicemesh = $servicemesh;
  }
  
  public function getServicemesh()
  {
    return $this->servicemesh;
  }
  
  public function setState(FeatureState $state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(MembershipFeatureState::class, 'Google_Service_GKEHub_MembershipFeatureState');
