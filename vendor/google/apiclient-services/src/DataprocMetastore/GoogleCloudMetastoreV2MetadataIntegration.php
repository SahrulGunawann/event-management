<?php


namespace Google\Service\DataprocMetastore;

class GoogleCloudMetastoreV2MetadataIntegration extends \Google\Model
{
  protected $dataCatalogConfigType = GoogleCloudMetastoreV2DataCatalogConfig::class;
  protected $dataCatalogConfigDataType = '';

  
  public function setDataCatalogConfig(GoogleCloudMetastoreV2DataCatalogConfig $dataCatalogConfig)
  {
    $this->dataCatalogConfig = $dataCatalogConfig;
  }
  
  public function getDataCatalogConfig()
  {
    return $this->dataCatalogConfig;
  }
}


class_alias(GoogleCloudMetastoreV2MetadataIntegration::class, 'Google_Service_DataprocMetastore_GoogleCloudMetastoreV2MetadataIntegration');
