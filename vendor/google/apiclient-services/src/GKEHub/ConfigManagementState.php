<?php


namespace Google\Service\GKEHub;

class ConfigManagementState extends \Google\Model
{
  protected $binauthzStateType = ConfigManagementBinauthzState::class;
  protected $binauthzStateDataType = '';
  
  public $clusterName;
  protected $configSyncStateType = ConfigManagementConfigSyncState::class;
  protected $configSyncStateDataType = '';
  protected $hierarchyControllerStateType = ConfigManagementHierarchyControllerState::class;
  protected $hierarchyControllerStateDataType = '';
  
  public $kubernetesApiServerVersion;
  protected $membershipSpecType = ConfigManagementSpec::class;
  protected $membershipSpecDataType = '';
  protected $operatorStateType = ConfigManagementOperatorState::class;
  protected $operatorStateDataType = '';
  protected $policyControllerStateType = ConfigManagementPolicyControllerState::class;
  protected $policyControllerStateDataType = '';

  
  public function setBinauthzState(ConfigManagementBinauthzState $binauthzState)
  {
    $this->binauthzState = $binauthzState;
  }
  
  public function getBinauthzState()
  {
    return $this->binauthzState;
  }
  
  public function setClusterName($clusterName)
  {
    $this->clusterName = $clusterName;
  }
  
  public function getClusterName()
  {
    return $this->clusterName;
  }
  
  public function setConfigSyncState(ConfigManagementConfigSyncState $configSyncState)
  {
    $this->configSyncState = $configSyncState;
  }
  
  public function getConfigSyncState()
  {
    return $this->configSyncState;
  }
  
  public function setHierarchyControllerState(ConfigManagementHierarchyControllerState $hierarchyControllerState)
  {
    $this->hierarchyControllerState = $hierarchyControllerState;
  }
  
  public function getHierarchyControllerState()
  {
    return $this->hierarchyControllerState;
  }
  
  public function setKubernetesApiServerVersion($kubernetesApiServerVersion)
  {
    $this->kubernetesApiServerVersion = $kubernetesApiServerVersion;
  }
  
  public function getKubernetesApiServerVersion()
  {
    return $this->kubernetesApiServerVersion;
  }
  
  public function setMembershipSpec(ConfigManagementSpec $membershipSpec)
  {
    $this->membershipSpec = $membershipSpec;
  }
  
  public function getMembershipSpec()
  {
    return $this->membershipSpec;
  }
  
  public function setOperatorState(ConfigManagementOperatorState $operatorState)
  {
    $this->operatorState = $operatorState;
  }
  
  public function getOperatorState()
  {
    return $this->operatorState;
  }
  
  public function setPolicyControllerState(ConfigManagementPolicyControllerState $policyControllerState)
  {
    $this->policyControllerState = $policyControllerState;
  }
  
  public function getPolicyControllerState()
  {
    return $this->policyControllerState;
  }
}


class_alias(ConfigManagementState::class, 'Google_Service_GKEHub_ConfigManagementState');
