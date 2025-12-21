<?php


namespace Google\Service\WorkloadManager;

class InstanceProperties extends \Google\Collection
{
  protected $collection_key = 'roles';
  
  public $instanceNumber;
  
  public $machineType;
  
  public $roles;
  protected $sapInstancePropertiesType = SapInstanceProperties::class;
  protected $sapInstancePropertiesDataType = '';
  
  public $status;
  protected $upcomingMaintenanceEventType = UpcomingMaintenanceEvent::class;
  protected $upcomingMaintenanceEventDataType = '';

  
  public function setInstanceNumber($instanceNumber)
  {
    $this->instanceNumber = $instanceNumber;
  }
  
  public function getInstanceNumber()
  {
    return $this->instanceNumber;
  }
  
  public function setMachineType($machineType)
  {
    $this->machineType = $machineType;
  }
  
  public function getMachineType()
  {
    return $this->machineType;
  }
  
  public function setRoles($roles)
  {
    $this->roles = $roles;
  }
  
  public function getRoles()
  {
    return $this->roles;
  }
  
  public function setSapInstanceProperties(SapInstanceProperties $sapInstanceProperties)
  {
    $this->sapInstanceProperties = $sapInstanceProperties;
  }
  
  public function getSapInstanceProperties()
  {
    return $this->sapInstanceProperties;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setUpcomingMaintenanceEvent(UpcomingMaintenanceEvent $upcomingMaintenanceEvent)
  {
    $this->upcomingMaintenanceEvent = $upcomingMaintenanceEvent;
  }
  
  public function getUpcomingMaintenanceEvent()
  {
    return $this->upcomingMaintenanceEvent;
  }
}


class_alias(InstanceProperties::class, 'Google_Service_WorkloadManager_InstanceProperties');
