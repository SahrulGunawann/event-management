<?php


namespace Google\Service\CloudLocationFinder;

class CloudLocation extends \Google\Model
{
  
  public const CLOUD_LOCATION_TYPE_CLOUD_LOCATION_TYPE_UNSPECIFIED = 'CLOUD_LOCATION_TYPE_UNSPECIFIED';
  
  public const CLOUD_LOCATION_TYPE_CLOUD_LOCATION_TYPE_REGION = 'CLOUD_LOCATION_TYPE_REGION';
  
  public const CLOUD_LOCATION_TYPE_CLOUD_LOCATION_TYPE_ZONE = 'CLOUD_LOCATION_TYPE_ZONE';
  
  public const CLOUD_LOCATION_TYPE_CLOUD_LOCATION_TYPE_REGION_EXTENSION = 'CLOUD_LOCATION_TYPE_REGION_EXTENSION';
  
  public const CLOUD_LOCATION_TYPE_CLOUD_LOCATION_TYPE_GDCC_ZONE = 'CLOUD_LOCATION_TYPE_GDCC_ZONE';
  
  public const CLOUD_PROVIDER_CLOUD_PROVIDER_UNSPECIFIED = 'CLOUD_PROVIDER_UNSPECIFIED';
  
  public const CLOUD_PROVIDER_CLOUD_PROVIDER_GCP = 'CLOUD_PROVIDER_GCP';
  
  public const CLOUD_PROVIDER_CLOUD_PROVIDER_AWS = 'CLOUD_PROVIDER_AWS';
  
  public const CLOUD_PROVIDER_CLOUD_PROVIDER_AZURE = 'CLOUD_PROVIDER_AZURE';
  
  public const CLOUD_PROVIDER_CLOUD_PROVIDER_OCI = 'CLOUD_PROVIDER_OCI';
  
  public $carbonFreeEnergyPercentage;
  
  public $cloudLocationType;
  
  public $cloudProvider;
  
  public $containingCloudLocation;
  
  public $displayName;
  
  public $name;
  
  public $territoryCode;

  
  public function setCarbonFreeEnergyPercentage($carbonFreeEnergyPercentage)
  {
    $this->carbonFreeEnergyPercentage = $carbonFreeEnergyPercentage;
  }
  
  public function getCarbonFreeEnergyPercentage()
  {
    return $this->carbonFreeEnergyPercentage;
  }
  
  public function setCloudLocationType($cloudLocationType)
  {
    $this->cloudLocationType = $cloudLocationType;
  }
  
  public function getCloudLocationType()
  {
    return $this->cloudLocationType;
  }
  
  public function setCloudProvider($cloudProvider)
  {
    $this->cloudProvider = $cloudProvider;
  }
  
  public function getCloudProvider()
  {
    return $this->cloudProvider;
  }
  
  public function setContainingCloudLocation($containingCloudLocation)
  {
    $this->containingCloudLocation = $containingCloudLocation;
  }
  
  public function getContainingCloudLocation()
  {
    return $this->containingCloudLocation;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTerritoryCode($territoryCode)
  {
    $this->territoryCode = $territoryCode;
  }
  
  public function getTerritoryCode()
  {
    return $this->territoryCode;
  }
}


class_alias(CloudLocation::class, 'Google_Service_CloudLocationFinder_CloudLocation');
