<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1RoutingRule extends \Google\Collection
{
  protected $collection_key = 'otherTargets';
  
  public $basepath;
  
  public $deploymentGroup;
  
  public $envGroupRevision;
  
  public $environment;
  
  public $otherTargets;
  
  public $receiver;
  
  public $updateTime;

  
  public function setBasepath($basepath)
  {
    $this->basepath = $basepath;
  }
  
  public function getBasepath()
  {
    return $this->basepath;
  }
  
  public function setDeploymentGroup($deploymentGroup)
  {
    $this->deploymentGroup = $deploymentGroup;
  }
  
  public function getDeploymentGroup()
  {
    return $this->deploymentGroup;
  }
  
  public function setEnvGroupRevision($envGroupRevision)
  {
    $this->envGroupRevision = $envGroupRevision;
  }
  
  public function getEnvGroupRevision()
  {
    return $this->envGroupRevision;
  }
  
  public function setEnvironment($environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
  }
  
  public function setOtherTargets($otherTargets)
  {
    $this->otherTargets = $otherTargets;
  }
  
  public function getOtherTargets()
  {
    return $this->otherTargets;
  }
  
  public function setReceiver($receiver)
  {
    $this->receiver = $receiver;
  }
  
  public function getReceiver()
  {
    return $this->receiver;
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


class_alias(GoogleCloudApigeeV1RoutingRule::class, 'Google_Service_Apigee_GoogleCloudApigeeV1RoutingRule');
