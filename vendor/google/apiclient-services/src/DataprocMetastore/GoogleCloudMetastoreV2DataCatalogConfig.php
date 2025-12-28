<?php


namespace Google\Service\DataprocMetastore;

class GoogleCloudMetastoreV2DataCatalogConfig extends \Google\Model
{
  
  public $enabled;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
}


class_alias(GoogleCloudMetastoreV2DataCatalogConfig::class, 'Google_Service_DataprocMetastore_GoogleCloudMetastoreV2DataCatalogConfig');
