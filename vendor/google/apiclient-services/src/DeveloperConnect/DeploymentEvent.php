<?php


namespace Google\Service\DeveloperConnect;

class DeploymentEvent extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_STATE_ACTIVE = 'STATE_ACTIVE';
  
  public const STATE_STATE_INACTIVE = 'STATE_INACTIVE';
  protected $collection_key = 'artifactDeployments';
  protected $artifactDeploymentsType = ArtifactDeployment::class;
  protected $artifactDeploymentsDataType = 'array';
  
  public $createTime;
  
  public $deployTime;
  
  public $name;
  protected $runtimeConfigType = RuntimeConfig::class;
  protected $runtimeConfigDataType = '';
  
  public $runtimeDeploymentUri;
  
  public $state;
  
  public $undeployTime;
  
  public $updateTime;

  
  public function setArtifactDeployments($artifactDeployments)
  {
    $this->artifactDeployments = $artifactDeployments;
  }
  
  public function getArtifactDeployments()
  {
    return $this->artifactDeployments;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDeployTime($deployTime)
  {
    $this->deployTime = $deployTime;
  }
  
  public function getDeployTime()
  {
    return $this->deployTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRuntimeConfig(RuntimeConfig $runtimeConfig)
  {
    $this->runtimeConfig = $runtimeConfig;
  }
  
  public function getRuntimeConfig()
  {
    return $this->runtimeConfig;
  }
  
  public function setRuntimeDeploymentUri($runtimeDeploymentUri)
  {
    $this->runtimeDeploymentUri = $runtimeDeploymentUri;
  }
  
  public function getRuntimeDeploymentUri()
  {
    return $this->runtimeDeploymentUri;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUndeployTime($undeployTime)
  {
    $this->undeployTime = $undeployTime;
  }
  
  public function getUndeployTime()
  {
    return $this->undeployTime;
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


class_alias(DeploymentEvent::class, 'Google_Service_DeveloperConnect_DeploymentEvent');
