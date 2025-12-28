<?php


namespace Google\Service\SQLAdmin;

class SqlSubOperationType extends \Google\Model
{
  
  public const MAINTENANCE_TYPE_SQL_MAINTENANCE_TYPE_UNSPECIFIED = 'SQL_MAINTENANCE_TYPE_UNSPECIFIED';
  
  public const MAINTENANCE_TYPE_INSTANCE_MAINTENANCE = 'INSTANCE_MAINTENANCE';
  
  public const MAINTENANCE_TYPE_REPLICA_INCLUDED_MAINTENANCE = 'REPLICA_INCLUDED_MAINTENANCE';
  
  public const MAINTENANCE_TYPE_INSTANCE_SELF_SERVICE_MAINTENANCE = 'INSTANCE_SELF_SERVICE_MAINTENANCE';
  
  public const MAINTENANCE_TYPE_REPLICA_INCLUDED_SELF_SERVICE_MAINTENANCE = 'REPLICA_INCLUDED_SELF_SERVICE_MAINTENANCE';
  
  public $maintenanceType;

  
  public function setMaintenanceType($maintenanceType)
  {
    $this->maintenanceType = $maintenanceType;
  }
  
  public function getMaintenanceType()
  {
    return $this->maintenanceType;
  }
}


class_alias(SqlSubOperationType::class, 'Google_Service_SQLAdmin_SqlSubOperationType');
