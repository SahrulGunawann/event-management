<?php


namespace Google\Service\ManagedServiceforMicrosoftActiveDirectoryConsumerAPI;

class GoogleCloudSaasacceleratorManagementProvidersV1MaintenanceSettings extends \Google\Model
{
  
  public $exclude;
  
  public $isRollback;
  protected $maintenancePoliciesType = MaintenancePolicy::class;
  protected $maintenancePoliciesDataType = 'map';

  
  public function setExclude($exclude)
  {
    $this->exclude = $exclude;
  }
  
  public function getExclude()
  {
    return $this->exclude;
  }
  
  public function setIsRollback($isRollback)
  {
    $this->isRollback = $isRollback;
  }
  
  public function getIsRollback()
  {
    return $this->isRollback;
  }
  
  public function setMaintenancePolicies($maintenancePolicies)
  {
    $this->maintenancePolicies = $maintenancePolicies;
  }
  
  public function getMaintenancePolicies()
  {
    return $this->maintenancePolicies;
  }
}


class_alias(GoogleCloudSaasacceleratorManagementProvidersV1MaintenanceSettings::class, 'Google_Service_ManagedServiceforMicrosoftActiveDirectoryConsumerAPI_GoogleCloudSaasacceleratorManagementProvidersV1MaintenanceSettings');
