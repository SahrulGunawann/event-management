<?php


namespace Google\Service\Compute;

class GroupMaintenanceInfo extends \Google\Model
{
  
  public const SCHEDULING_TYPE_GROUPED = 'GROUPED';
  
  public const SCHEDULING_TYPE_GROUP_MAINTENANCE_TYPE_UNSPECIFIED = 'GROUP_MAINTENANCE_TYPE_UNSPECIFIED';
  
  public const SCHEDULING_TYPE_INDEPENDENT = 'INDEPENDENT';
  
  public $instanceMaintenanceOngoingCount;
  
  public $instanceMaintenancePendingCount;
  
  public $maintenanceOngoingCount;
  
  public $maintenancePendingCount;
  
  public $schedulingType;
  
  public $subblockInfraMaintenanceOngoingCount;
  
  public $subblockInfraMaintenancePendingCount;
  protected $upcomingGroupMaintenanceType = UpcomingMaintenance::class;
  protected $upcomingGroupMaintenanceDataType = '';

  
  public function setInstanceMaintenanceOngoingCount($instanceMaintenanceOngoingCount)
  {
    $this->instanceMaintenanceOngoingCount = $instanceMaintenanceOngoingCount;
  }
  
  public function getInstanceMaintenanceOngoingCount()
  {
    return $this->instanceMaintenanceOngoingCount;
  }
  
  public function setInstanceMaintenancePendingCount($instanceMaintenancePendingCount)
  {
    $this->instanceMaintenancePendingCount = $instanceMaintenancePendingCount;
  }
  
  public function getInstanceMaintenancePendingCount()
  {
    return $this->instanceMaintenancePendingCount;
  }
  
  public function setMaintenanceOngoingCount($maintenanceOngoingCount)
  {
    $this->maintenanceOngoingCount = $maintenanceOngoingCount;
  }
  
  public function getMaintenanceOngoingCount()
  {
    return $this->maintenanceOngoingCount;
  }
  
  public function setMaintenancePendingCount($maintenancePendingCount)
  {
    $this->maintenancePendingCount = $maintenancePendingCount;
  }
  
  public function getMaintenancePendingCount()
  {
    return $this->maintenancePendingCount;
  }
  
  public function setSchedulingType($schedulingType)
  {
    $this->schedulingType = $schedulingType;
  }
  
  public function getSchedulingType()
  {
    return $this->schedulingType;
  }
  
  public function setSubblockInfraMaintenanceOngoingCount($subblockInfraMaintenanceOngoingCount)
  {
    $this->subblockInfraMaintenanceOngoingCount = $subblockInfraMaintenanceOngoingCount;
  }
  
  public function getSubblockInfraMaintenanceOngoingCount()
  {
    return $this->subblockInfraMaintenanceOngoingCount;
  }
  
  public function setSubblockInfraMaintenancePendingCount($subblockInfraMaintenancePendingCount)
  {
    $this->subblockInfraMaintenancePendingCount = $subblockInfraMaintenancePendingCount;
  }
  
  public function getSubblockInfraMaintenancePendingCount()
  {
    return $this->subblockInfraMaintenancePendingCount;
  }
  
  public function setUpcomingGroupMaintenance(UpcomingMaintenance $upcomingGroupMaintenance)
  {
    $this->upcomingGroupMaintenance = $upcomingGroupMaintenance;
  }
  
  public function getUpcomingGroupMaintenance()
  {
    return $this->upcomingGroupMaintenance;
  }
}


class_alias(GroupMaintenanceInfo::class, 'Google_Service_Compute_GroupMaintenanceInfo');
