<?php


namespace Google\Service\CloudDeploy;

class Canary extends \Google\Model
{
  protected $canaryDeploymentType = CanaryDeployment::class;
  protected $canaryDeploymentDataType = '';
  protected $customCanaryDeploymentType = CustomCanaryDeployment::class;
  protected $customCanaryDeploymentDataType = '';
  protected $runtimeConfigType = RuntimeConfig::class;
  protected $runtimeConfigDataType = '';

  
  public function setCanaryDeployment(CanaryDeployment $canaryDeployment)
  {
    $this->canaryDeployment = $canaryDeployment;
  }
  
  public function getCanaryDeployment()
  {
    return $this->canaryDeployment;
  }
  
  public function setCustomCanaryDeployment(CustomCanaryDeployment $customCanaryDeployment)
  {
    $this->customCanaryDeployment = $customCanaryDeployment;
  }
  
  public function getCustomCanaryDeployment()
  {
    return $this->customCanaryDeployment;
  }
  
  public function setRuntimeConfig(RuntimeConfig $runtimeConfig)
  {
    $this->runtimeConfig = $runtimeConfig;
  }
  
  public function getRuntimeConfig()
  {
    return $this->runtimeConfig;
  }
}


class_alias(Canary::class, 'Google_Service_CloudDeploy_Canary');
