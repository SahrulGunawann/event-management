<?php


namespace Google\Service\GKEHub;

class ConfigManagementOperatorState extends \Google\Collection
{
  
  public const DEPLOYMENT_STATE_DEPLOYMENT_STATE_UNSPECIFIED = 'DEPLOYMENT_STATE_UNSPECIFIED';
  
  public const DEPLOYMENT_STATE_NOT_INSTALLED = 'NOT_INSTALLED';
  
  public const DEPLOYMENT_STATE_INSTALLED = 'INSTALLED';
  
  public const DEPLOYMENT_STATE_ERROR = 'ERROR';
  
  public const DEPLOYMENT_STATE_PENDING = 'PENDING';
  protected $collection_key = 'errors';
  
  public $deploymentState;
  protected $errorsType = ConfigManagementInstallError::class;
  protected $errorsDataType = 'array';
  
  public $version;

  
  public function setDeploymentState($deploymentState)
  {
    $this->deploymentState = $deploymentState;
  }
  
  public function getDeploymentState()
  {
    return $this->deploymentState;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(ConfigManagementOperatorState::class, 'Google_Service_GKEHub_ConfigManagementOperatorState');
