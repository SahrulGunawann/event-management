<?php


namespace Google\Service\Script;

class Deployment extends \Google\Collection
{
  protected $collection_key = 'entryPoints';
  protected $deploymentConfigType = DeploymentConfig::class;
  protected $deploymentConfigDataType = '';
  
  public $deploymentId;
  protected $entryPointsType = EntryPoint::class;
  protected $entryPointsDataType = 'array';
  
  public $updateTime;

  
  public function setDeploymentConfig(DeploymentConfig $deploymentConfig)
  {
    $this->deploymentConfig = $deploymentConfig;
  }
  
  public function getDeploymentConfig()
  {
    return $this->deploymentConfig;
  }
  
  public function setDeploymentId($deploymentId)
  {
    $this->deploymentId = $deploymentId;
  }
  
  public function getDeploymentId()
  {
    return $this->deploymentId;
  }
  
  public function setEntryPoints($entryPoints)
  {
    $this->entryPoints = $entryPoints;
  }
  
  public function getEntryPoints()
  {
    return $this->entryPoints;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(Deployment::class, 'Google_Service_Script_Deployment');
