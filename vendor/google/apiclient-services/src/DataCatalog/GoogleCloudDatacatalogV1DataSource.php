<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1DataSource extends \Google\Model
{
  
  public const SERVICE_SERVICE_UNSPECIFIED = 'SERVICE_UNSPECIFIED';
  
  public const SERVICE_CLOUD_STORAGE = 'CLOUD_STORAGE';
  
  public const SERVICE_BIGQUERY = 'BIGQUERY';
  
  public $resource;
  
  public $service;
  
  public $sourceEntry;
  protected $storagePropertiesType = GoogleCloudDatacatalogV1StorageProperties::class;
  protected $storagePropertiesDataType = '';

  
  public function setResource($resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
  
  public function setSourceEntry($sourceEntry)
  {
    $this->sourceEntry = $sourceEntry;
  }
  
  public function getSourceEntry()
  {
    return $this->sourceEntry;
  }
  
  public function setStorageProperties(GoogleCloudDatacatalogV1StorageProperties $storageProperties)
  {
    $this->storageProperties = $storageProperties;
  }
  
  public function getStorageProperties()
  {
    return $this->storageProperties;
  }
}


class_alias(GoogleCloudDatacatalogV1DataSource::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1DataSource');
