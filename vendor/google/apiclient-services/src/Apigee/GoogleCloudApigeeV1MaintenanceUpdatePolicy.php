<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1MaintenanceUpdatePolicy extends \Google\Collection
{
  
  public const MAINTENANCE_CHANNEL_MAINTENANCE_CHANNEL_UNSPECIFIED = 'MAINTENANCE_CHANNEL_UNSPECIFIED';
  
  public const MAINTENANCE_CHANNEL_WEEK1 = 'WEEK1';
  
  public const MAINTENANCE_CHANNEL_WEEK2 = 'WEEK2';
  protected $collection_key = 'maintenanceWindows';
  
  public $maintenanceChannel;
  protected $maintenanceWindowsType = GoogleCloudApigeeV1MaintenanceUpdatePolicyMaintenanceWindow::class;
  protected $maintenanceWindowsDataType = 'array';

  
  public function setMaintenanceChannel($maintenanceChannel)
  {
    $this->maintenanceChannel = $maintenanceChannel;
  }
  
  public function getMaintenanceChannel()
  {
    return $this->maintenanceChannel;
  }
  
  public function setMaintenanceWindows($maintenanceWindows)
  {
    $this->maintenanceWindows = $maintenanceWindows;
  }
  
  public function getMaintenanceWindows()
  {
    return $this->maintenanceWindows;
  }
}


class_alias(GoogleCloudApigeeV1MaintenanceUpdatePolicy::class, 'Google_Service_Apigee_GoogleCloudApigeeV1MaintenanceUpdatePolicy');
