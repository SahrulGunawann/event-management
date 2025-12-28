<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1CloudBigtableInstanceSpec extends \Google\Collection
{
  protected $collection_key = 'cloudBigtableClusterSpecs';
  protected $cloudBigtableClusterSpecsType = GoogleCloudDatacatalogV1CloudBigtableInstanceSpecCloudBigtableClusterSpec::class;
  protected $cloudBigtableClusterSpecsDataType = 'array';

  
  public function setCloudBigtableClusterSpecs($cloudBigtableClusterSpecs)
  {
    $this->cloudBigtableClusterSpecs = $cloudBigtableClusterSpecs;
  }
  
  public function getCloudBigtableClusterSpecs()
  {
    return $this->cloudBigtableClusterSpecs;
  }
}


class_alias(GoogleCloudDatacatalogV1CloudBigtableInstanceSpec::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1CloudBigtableInstanceSpec');
