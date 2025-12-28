<?php


namespace Google\Service\GKEHub;

class ConfigManagementHierarchyControllerState extends \Google\Model
{
  protected $stateType = ConfigManagementHierarchyControllerDeploymentState::class;
  protected $stateDataType = '';
  protected $versionType = ConfigManagementHierarchyControllerVersion::class;
  protected $versionDataType = '';

  
  public function setState(ConfigManagementHierarchyControllerDeploymentState $state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setVersion(ConfigManagementHierarchyControllerVersion $version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(ConfigManagementHierarchyControllerState::class, 'Google_Service_GKEHub_ConfigManagementHierarchyControllerState');
