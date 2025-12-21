<?php


namespace Google\Service\Baremetalsolution;

class InstanceQuota extends \Google\Model
{
  
  public $availableMachineCount;
  
  public $gcpService;
  
  public $instanceType;
  
  public $location;
  
  public $name;

  
  public function setAvailableMachineCount($availableMachineCount)
  {
    $this->availableMachineCount = $availableMachineCount;
  }
  
  public function getAvailableMachineCount()
  {
    return $this->availableMachineCount;
  }
  
  public function setGcpService($gcpService)
  {
    $this->gcpService = $gcpService;
  }
  
  public function getGcpService()
  {
    return $this->gcpService;
  }
  
  public function setInstanceType($instanceType)
  {
    $this->instanceType = $instanceType;
  }
  
  public function getInstanceType()
  {
    return $this->instanceType;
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
}


class_alias(InstanceQuota::class, 'Google_Service_Baremetalsolution_InstanceQuota');
