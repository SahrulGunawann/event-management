<?php


namespace Google\Service\Clouderrorreporting;

class ServiceContext extends \Google\Model
{
  
  public $resourceType;
  
  public $service;
  
  public $version;

  
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  
  public function getResourceType()
  {
    return $this->resourceType;
  }
  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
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


class_alias(ServiceContext::class, 'Google_Service_Clouderrorreporting_ServiceContext');
