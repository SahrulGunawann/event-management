<?php


namespace Google\Service\Container;

class SetLoggingServiceRequest extends \Google\Model
{
  
  public $clusterId;
  
  public $loggingService;
  
  public $name;
  
  public $projectId;
  
  public $zone;

  
  public function setClusterId($clusterId)
  {
    $this->clusterId = $clusterId;
  }
  
  public function getClusterId()
  {
    return $this->clusterId;
  }
  
  public function setLoggingService($loggingService)
  {
    $this->loggingService = $loggingService;
  }
  
  public function getLoggingService()
  {
    return $this->loggingService;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(SetLoggingServiceRequest::class, 'Google_Service_Container_SetLoggingServiceRequest');
