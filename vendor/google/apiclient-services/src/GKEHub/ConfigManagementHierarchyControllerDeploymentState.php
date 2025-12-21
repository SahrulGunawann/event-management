<?php


namespace Google\Service\GKEHub;

class ConfigManagementHierarchyControllerDeploymentState extends \Google\Model
{
  
  public const EXTENSION_DEPLOYMENT_STATE_UNSPECIFIED = 'DEPLOYMENT_STATE_UNSPECIFIED';
  
  public const EXTENSION_NOT_INSTALLED = 'NOT_INSTALLED';
  
  public const EXTENSION_INSTALLED = 'INSTALLED';
  
  public const EXTENSION_ERROR = 'ERROR';
  
  public const EXTENSION_PENDING = 'PENDING';
  
  public const HNC_DEPLOYMENT_STATE_UNSPECIFIED = 'DEPLOYMENT_STATE_UNSPECIFIED';
  
  public const HNC_NOT_INSTALLED = 'NOT_INSTALLED';
  
  public const HNC_INSTALLED = 'INSTALLED';
  
  public const HNC_ERROR = 'ERROR';
  
  public const HNC_PENDING = 'PENDING';
  
  public $extension;
  
  public $hnc;

  
  public function setExtension($extension)
  {
    $this->extension = $extension;
  }
  
  public function getExtension()
  {
    return $this->extension;
  }
  
  public function setHnc($hnc)
  {
    $this->hnc = $hnc;
  }
  
  public function getHnc()
  {
    return $this->hnc;
  }
}


class_alias(ConfigManagementHierarchyControllerDeploymentState::class, 'Google_Service_GKEHub_ConfigManagementHierarchyControllerDeploymentState');
