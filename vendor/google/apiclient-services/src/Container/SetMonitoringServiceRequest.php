<?php


namespace Google\Service\Container;

class SetMonitoringServiceRequest extends \Google\Model
{
  
  public $clusterId;
  
  public $monitoringService;
  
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
  
  public function setMonitoringService($monitoringService)
  {
    $this->monitoringService = $monitoringService;
  }
  
  public function getMonitoringService()
  {
    return $this->monitoringService;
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


class_alias(SetMonitoringServiceRequest::class, 'Google_Service_Container_SetMonitoringServiceRequest');
