<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1ServiceSpec extends \Google\Model
{
  protected $cloudBigtableInstanceSpecType = GoogleCloudDatacatalogV1CloudBigtableInstanceSpec::class;
  protected $cloudBigtableInstanceSpecDataType = '';

  
  public function setCloudBigtableInstanceSpec(GoogleCloudDatacatalogV1CloudBigtableInstanceSpec $cloudBigtableInstanceSpec)
  {
    $this->cloudBigtableInstanceSpec = $cloudBigtableInstanceSpec;
  }
  
  public function getCloudBigtableInstanceSpec()
  {
    return $this->cloudBigtableInstanceSpec;
  }
}


class_alias(GoogleCloudDatacatalogV1ServiceSpec::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1ServiceSpec');
