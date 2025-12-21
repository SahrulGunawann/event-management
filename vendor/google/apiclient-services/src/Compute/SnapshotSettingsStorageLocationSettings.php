<?php


namespace Google\Service\Compute;

class SnapshotSettingsStorageLocationSettings extends \Google\Model
{
  
  public const POLICY_LOCAL_REGION = 'LOCAL_REGION';
  
  public const POLICY_NEAREST_MULTI_REGION = 'NEAREST_MULTI_REGION';
  
  public const POLICY_SPECIFIC_LOCATIONS = 'SPECIFIC_LOCATIONS';
  public const POLICY_STORAGE_LOCATION_POLICY_UNSPECIFIED = 'STORAGE_LOCATION_POLICY_UNSPECIFIED';
  protected $locationsType = SnapshotSettingsStorageLocationSettingsStorageLocationPreference::class;
  protected $locationsDataType = 'map';
  
  public $policy;

  
  public function setLocations($locations)
  {
    $this->locations = $locations;
  }
  
  public function getLocations()
  {
    return $this->locations;
  }
  
  public function setPolicy($policy)
  {
    $this->policy = $policy;
  }
  
  public function getPolicy()
  {
    return $this->policy;
  }
}


class_alias(SnapshotSettingsStorageLocationSettings::class, 'Google_Service_Compute_SnapshotSettingsStorageLocationSettings');
