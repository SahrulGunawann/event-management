<?php


namespace Google\Service\CloudAlloyDBAdmin;

class StorageDatabasecenterPartnerapiV1mainDatabaseResourceId extends \Google\Model
{
  public const PROVIDER_PROVIDER_UNSPECIFIED = 'PROVIDER_UNSPECIFIED';
  
  public const PROVIDER_GCP = 'GCP';
  
  public const PROVIDER_AWS = 'AWS';
  
  public const PROVIDER_AZURE = 'AZURE';
  
  public const PROVIDER_ONPREM = 'ONPREM';
  
  public const PROVIDER_SELFMANAGED = 'SELFMANAGED';
  
  public const PROVIDER_PROVIDER_OTHER = 'PROVIDER_OTHER';
  
  public $provider;
  
  public $providerDescription;
  
  public $resourceType;
  
  public $uniqueId;

  
  public function setProvider($provider)
  {
    $this->provider = $provider;
  }
  
  public function getProvider()
  {
    return $this->provider;
  }
  
  public function setProviderDescription($providerDescription)
  {
    $this->providerDescription = $providerDescription;
  }
  
  public function getProviderDescription()
  {
    return $this->providerDescription;
  }
  
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  
  public function getResourceType()
  {
    return $this->resourceType;
  }
  
  public function setUniqueId($uniqueId)
  {
    $this->uniqueId = $uniqueId;
  }
  
  public function getUniqueId()
  {
    return $this->uniqueId;
  }
}


class_alias(StorageDatabasecenterPartnerapiV1mainDatabaseResourceId::class, 'Google_Service_CloudAlloyDBAdmin_StorageDatabasecenterPartnerapiV1mainDatabaseResourceId');
