<?php


namespace Google\Service\Script;

class UpdateDeploymentRequest extends \Google\Model
{
  protected $deploymentConfigType = DeploymentConfig::class;
  protected $deploymentConfigDataType = '';

  
  public function setDeploymentConfig(DeploymentConfig $deploymentConfig)
  {
    $this->deploymentConfig = $deploymentConfig;
  }
  
  public function getDeploymentConfig()
  {
    return $this->deploymentConfig;
  }
}


class_alias(UpdateDeploymentRequest::class, 'Google_Service_Script_UpdateDeploymentRequest');
