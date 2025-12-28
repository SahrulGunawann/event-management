<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1DeploymentConfig extends \Google\Collection
{
  protected $collection_key = 'deploymentGroups';
  
  public $attributes;
  
  public $basePath;
  
  public $deploymentGroups;
  
  public $endpoints;
  
  public $location;
  
  public $name;
  
  public $proxyUid;
  
  public $serviceAccount;
  
  public $uid;

  
  public function setAttributes($attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setBasePath($basePath)
  {
    $this->basePath = $basePath;
  }
  
  public function getBasePath()
  {
    return $this->basePath;
  }
  
  public function setDeploymentGroups($deploymentGroups)
  {
    $this->deploymentGroups = $deploymentGroups;
  }
  
  public function getDeploymentGroups()
  {
    return $this->deploymentGroups;
  }
  
  public function setEndpoints($endpoints)
  {
    $this->endpoints = $endpoints;
  }
  
  public function getEndpoints()
  {
    return $this->endpoints;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProxyUid($proxyUid)
  {
    $this->proxyUid = $proxyUid;
  }
  
  public function getProxyUid()
  {
    return $this->proxyUid;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
}


class_alias(GoogleCloudApigeeV1DeploymentConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1DeploymentConfig');
