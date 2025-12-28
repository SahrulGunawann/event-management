<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1Deployment extends \Google\Collection
{
  
  public const PROXY_DEPLOYMENT_TYPE_PROXY_DEPLOYMENT_TYPE_UNSPECIFIED = 'PROXY_DEPLOYMENT_TYPE_UNSPECIFIED';
  
  public const PROXY_DEPLOYMENT_TYPE_STANDARD = 'STANDARD';
  
  public const PROXY_DEPLOYMENT_TYPE_EXTENSIBLE = 'EXTENSIBLE';
  
  public const STATE_RUNTIME_STATE_UNSPECIFIED = 'RUNTIME_STATE_UNSPECIFIED';
  
  public const STATE_READY = 'READY';
  
  public const STATE_PROGRESSING = 'PROGRESSING';
  
  public const STATE_ERROR = 'ERROR';
  protected $collection_key = 'routeConflicts';
  
  public $apiProxy;
  
  public $deployStartTime;
  
  public $environment;
  protected $errorsType = GoogleRpcStatus::class;
  protected $errorsDataType = 'array';
  protected $instancesType = GoogleCloudApigeeV1InstanceDeploymentStatus::class;
  protected $instancesDataType = 'array';
  protected $podsType = GoogleCloudApigeeV1PodStatus::class;
  protected $podsDataType = 'array';
  
  public $proxyDeploymentType;
  
  public $revision;
  protected $routeConflictsType = GoogleCloudApigeeV1DeploymentChangeReportRoutingConflict::class;
  protected $routeConflictsDataType = 'array';
  
  public $serviceAccount;
  
  public $state;

  
  public function setApiProxy($apiProxy)
  {
    $this->apiProxy = $apiProxy;
  }
  
  public function getApiProxy()
  {
    return $this->apiProxy;
  }
  
  public function setDeployStartTime($deployStartTime)
  {
    $this->deployStartTime = $deployStartTime;
  }
  
  public function getDeployStartTime()
  {
    return $this->deployStartTime;
  }
  
  public function setEnvironment($environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setInstances($instances)
  {
    $this->instances = $instances;
  }
  
  public function getInstances()
  {
    return $this->instances;
  }
  
  public function setPods($pods)
  {
    $this->pods = $pods;
  }
  
  public function getPods()
  {
    return $this->pods;
  }
  
  public function setProxyDeploymentType($proxyDeploymentType)
  {
    $this->proxyDeploymentType = $proxyDeploymentType;
  }
  
  public function getProxyDeploymentType()
  {
    return $this->proxyDeploymentType;
  }
  
  public function setRevision($revision)
  {
    $this->revision = $revision;
  }
  
  public function getRevision()
  {
    return $this->revision;
  }
  
  public function setRouteConflicts($routeConflicts)
  {
    $this->routeConflicts = $routeConflicts;
  }
  
  public function getRouteConflicts()
  {
    return $this->routeConflicts;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GoogleCloudApigeeV1Deployment::class, 'Google_Service_Apigee_GoogleCloudApigeeV1Deployment');
