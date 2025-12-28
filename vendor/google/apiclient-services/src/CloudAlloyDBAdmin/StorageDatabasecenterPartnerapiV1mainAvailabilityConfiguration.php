<?php


namespace Google\Service\CloudAlloyDBAdmin;

class StorageDatabasecenterPartnerapiV1mainAvailabilityConfiguration extends \Google\Model
{
  public const AVAILABILITY_TYPE_AVAILABILITY_TYPE_UNSPECIFIED = 'AVAILABILITY_TYPE_UNSPECIFIED';
  
  public const AVAILABILITY_TYPE_ZONAL = 'ZONAL';
  
  public const AVAILABILITY_TYPE_REGIONAL = 'REGIONAL';
  
  public const AVAILABILITY_TYPE_MULTI_REGIONAL = 'MULTI_REGIONAL';
  
  public const AVAILABILITY_TYPE_AVAILABILITY_TYPE_OTHER = 'AVAILABILITY_TYPE_OTHER';
  
  public $automaticFailoverRoutingConfigured;
  
  public $availabilityType;
  
  public $crossRegionReplicaConfigured;
  
  public $externalReplicaConfigured;
  
  public $promotableReplicaConfigured;

  
  public function setAutomaticFailoverRoutingConfigured($automaticFailoverRoutingConfigured)
  {
    $this->automaticFailoverRoutingConfigured = $automaticFailoverRoutingConfigured;
  }
  
  public function getAutomaticFailoverRoutingConfigured()
  {
    return $this->automaticFailoverRoutingConfigured;
  }
  
  public function setAvailabilityType($availabilityType)
  {
    $this->availabilityType = $availabilityType;
  }
  
  public function getAvailabilityType()
  {
    return $this->availabilityType;
  }
  
  public function setCrossRegionReplicaConfigured($crossRegionReplicaConfigured)
  {
    $this->crossRegionReplicaConfigured = $crossRegionReplicaConfigured;
  }
  
  public function getCrossRegionReplicaConfigured()
  {
    return $this->crossRegionReplicaConfigured;
  }
  
  public function setExternalReplicaConfigured($externalReplicaConfigured)
  {
    $this->externalReplicaConfigured = $externalReplicaConfigured;
  }
  
  public function getExternalReplicaConfigured()
  {
    return $this->externalReplicaConfigured;
  }
  
  public function setPromotableReplicaConfigured($promotableReplicaConfigured)
  {
    $this->promotableReplicaConfigured = $promotableReplicaConfigured;
  }
  
  public function getPromotableReplicaConfigured()
  {
    return $this->promotableReplicaConfigured;
  }
}


class_alias(StorageDatabasecenterPartnerapiV1mainAvailabilityConfiguration::class, 'Google_Service_CloudAlloyDBAdmin_StorageDatabasecenterPartnerapiV1mainAvailabilityConfiguration');
