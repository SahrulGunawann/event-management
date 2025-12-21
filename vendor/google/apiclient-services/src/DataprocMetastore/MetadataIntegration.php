<?php


namespace Google\Service\DataprocMetastore;

class MetadataIntegration extends \Google\Model
{
  protected $dataCatalogConfigType = DataCatalogConfig::class;
  protected $dataCatalogConfigDataType = '';

  
  public function setDataCatalogConfig(DataCatalogConfig $dataCatalogConfig)
  {
    $this->dataCatalogConfig = $dataCatalogConfig;
  }
  
  public function getDataCatalogConfig()
  {
    return $this->dataCatalogConfig;
  }
}


class_alias(MetadataIntegration::class, 'Google_Service_DataprocMetastore_MetadataIntegration');
