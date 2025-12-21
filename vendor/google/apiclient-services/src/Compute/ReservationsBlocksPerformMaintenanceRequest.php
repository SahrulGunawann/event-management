<?php


namespace Google\Service\Compute;

class ReservationsBlocksPerformMaintenanceRequest extends \Google\Model
{
  
  public const MAINTENANCE_SCOPE_ALL = 'ALL';
  
  public const MAINTENANCE_SCOPE_MAINTENANCE_SCOPE_UNSPECIFIED = 'MAINTENANCE_SCOPE_UNSPECIFIED';
  
  public const MAINTENANCE_SCOPE_RUNNING_VMS = 'RUNNING_VMS';
  
  public const MAINTENANCE_SCOPE_UNUSED_CAPACITY = 'UNUSED_CAPACITY';
  
  public $maintenanceScope;

  
  public function setMaintenanceScope($maintenanceScope)
  {
    $this->maintenanceScope = $maintenanceScope;
  }
  
  public function getMaintenanceScope()
  {
    return $this->maintenanceScope;
  }
}


class_alias(ReservationsBlocksPerformMaintenanceRequest::class, 'Google_Service_Compute_ReservationsBlocksPerformMaintenanceRequest');
