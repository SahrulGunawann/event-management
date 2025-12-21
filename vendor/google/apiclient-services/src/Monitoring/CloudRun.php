<?php


namespace Google\Service\Monitoring;

class CloudRun extends \Google\Model
{
  
  public $location;
  
  public $serviceName;

  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setServiceName($serviceName)
  {
    $this->serviceName = $serviceName;
  }
  
  public function getServiceName()
  {
    return $this->serviceName;
  }
}


class_alias(CloudRun::class, 'Google_Service_Monitoring_CloudRun');
