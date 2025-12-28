<?php


namespace Google\Service\GKEHub;

class FeatureState extends \Google\Model
{
  protected $appdevexperienceType = AppDevExperienceState::class;
  protected $appdevexperienceDataType = '';
  protected $clusterupgradeType = ClusterUpgradeState::class;
  protected $clusterupgradeDataType = '';
  protected $configmanagementType = ConfigManagementState::class;
  protected $configmanagementDataType = '';
  protected $identityserviceType = IdentityServiceState::class;
  protected $identityserviceDataType = '';
  protected $meteringType = MeteringState::class;
  protected $meteringDataType = '';
  protected $policycontrollerType = PolicyControllerState::class;
  protected $policycontrollerDataType = '';
  protected $rbacrolebindingactuationType = RBACRoleBindingActuationState::class;
  protected $rbacrolebindingactuationDataType = '';
  protected $servicemeshType = ServiceMeshState::class;
  protected $servicemeshDataType = '';
  protected $stateType = State::class;
  protected $stateDataType = '';

  
  public function setAppdevexperience(AppDevExperienceState $appdevexperience)
  {
    $this->appdevexperience = $appdevexperience;
  }
  
  public function getAppdevexperience()
  {
    return $this->appdevexperience;
  }
  
  public function setClusterupgrade(ClusterUpgradeState $clusterupgrade)
  {
    $this->clusterupgrade = $clusterupgrade;
  }
  
  public function getClusterupgrade()
  {
    return $this->clusterupgrade;
  }
  
  public function setConfigmanagement(ConfigManagementState $configmanagement)
  {
    $this->configmanagement = $configmanagement;
  }
  
  public function getConfigmanagement()
  {
    return $this->configmanagement;
  }
  
  public function setIdentityservice(IdentityServiceState $identityservice)
  {
    $this->identityservice = $identityservice;
  }
  
  public function getIdentityservice()
  {
    return $this->identityservice;
  }
  
  public function setMetering(MeteringState $metering)
  {
    $this->metering = $metering;
  }
  
  public function getMetering()
  {
    return $this->metering;
  }
  
  public function setPolicycontroller(PolicyControllerState $policycontroller)
  {
    $this->policycontroller = $policycontroller;
  }
  
  public function getPolicycontroller()
  {
    return $this->policycontroller;
  }
  
  public function setRbacrolebindingactuation(RBACRoleBindingActuationState $rbacrolebindingactuation)
  {
    $this->rbacrolebindingactuation = $rbacrolebindingactuation;
  }
  
  public function getRbacrolebindingactuation()
  {
    return $this->rbacrolebindingactuation;
  }
  
  public function setServicemesh(ServiceMeshState $servicemesh)
  {
    $this->servicemesh = $servicemesh;
  }
  
  public function getServicemesh()
  {
    return $this->servicemesh;
  }
  
  public function setState(State $state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(FeatureState::class, 'Google_Service_GKEHub_FeatureState');
