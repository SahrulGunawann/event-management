<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1FeatureOnlineStoreSpec extends \Google\Model
{
  
  public const STORAGE_TYPE_STORAGE_TYPE_UNSPECIFIED = 'STORAGE_TYPE_UNSPECIFIED';
  
  public const STORAGE_TYPE_BIGTABLE = 'BIGTABLE';
  
  public const STORAGE_TYPE_OPTIMIZED = 'OPTIMIZED';
  
  public $storageType;

  
  public function setStorageType($storageType)
  {
    $this->storageType = $storageType;
  }
  
  public function getStorageType()
  {
    return $this->storageType;
  }
}


class_alias(GoogleCloudDatacatalogV1FeatureOnlineStoreSpec::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1FeatureOnlineStoreSpec');
