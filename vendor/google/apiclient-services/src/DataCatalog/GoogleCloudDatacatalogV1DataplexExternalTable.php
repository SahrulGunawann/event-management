<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1DataplexExternalTable extends \Google\Model
{
  
  public const SYSTEM_INTEGRATED_SYSTEM_UNSPECIFIED = 'INTEGRATED_SYSTEM_UNSPECIFIED';
  
  public const SYSTEM_BIGQUERY = 'BIGQUERY';
  
  public const SYSTEM_CLOUD_PUBSUB = 'CLOUD_PUBSUB';
  
  public const SYSTEM_DATAPROC_METASTORE = 'DATAPROC_METASTORE';
  
  public const SYSTEM_DATAPLEX = 'DATAPLEX';
  
  public const SYSTEM_CLOUD_SPANNER = 'CLOUD_SPANNER';
  
  public const SYSTEM_CLOUD_BIGTABLE = 'CLOUD_BIGTABLE';
  
  public const SYSTEM_CLOUD_SQL = 'CLOUD_SQL';
  
  public const SYSTEM_LOOKER = 'LOOKER';
  
  public const SYSTEM_VERTEX_AI = 'VERTEX_AI';
  
  public $dataCatalogEntry;
  
  public $fullyQualifiedName;
  
  public $googleCloudResource;
  
  public $system;

  
  public function setDataCatalogEntry($dataCatalogEntry)
  {
    $this->dataCatalogEntry = $dataCatalogEntry;
  }
  
  public function getDataCatalogEntry()
  {
    return $this->dataCatalogEntry;
  }
  
  public function setFullyQualifiedName($fullyQualifiedName)
  {
    $this->fullyQualifiedName = $fullyQualifiedName;
  }
  
  public function getFullyQualifiedName()
  {
    return $this->fullyQualifiedName;
  }
  
  public function setGoogleCloudResource($googleCloudResource)
  {
    $this->googleCloudResource = $googleCloudResource;
  }
  
  public function getGoogleCloudResource()
  {
    return $this->googleCloudResource;
  }
  
  public function setSystem($system)
  {
    $this->system = $system;
  }
  
  public function getSystem()
  {
    return $this->system;
  }
}


class_alias(GoogleCloudDatacatalogV1DataplexExternalTable::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1DataplexExternalTable');
