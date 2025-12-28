<?php


namespace Google\Service\GKEHub;

class ConfigManagementDeploymentOverride extends \Google\Collection
{
  protected $collection_key = 'containers';
  protected $containersType = ConfigManagementContainerOverride::class;
  protected $containersDataType = 'array';
  
  public $deploymentName;
  
  public $deploymentNamespace;

  
  public function setContainers($containers)
  {
    $this->containers = $containers;
  }
  
  public function getContainers()
  {
    return $this->containers;
  }
  
  public function setDeploymentName($deploymentName)
  {
    $this->deploymentName = $deploymentName;
  }
  
  public function getDeploymentName()
  {
    return $this->deploymentName;
  }
  
  public function setDeploymentNamespace($deploymentNamespace)
  {
    $this->deploymentNamespace = $deploymentNamespace;
  }
  
  public function getDeploymentNamespace()
  {
    return $this->deploymentNamespace;
  }
}


class_alias(ConfigManagementDeploymentOverride::class, 'Google_Service_GKEHub_ConfigManagementDeploymentOverride');
