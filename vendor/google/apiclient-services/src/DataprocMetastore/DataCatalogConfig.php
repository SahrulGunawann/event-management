<?php


namespace Google\Service\DataprocMetastore;

class DataCatalogConfig extends \Google\Model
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


class_alias(DataCatalogConfig::class, 'Google_Service_DataprocMetastore_DataCatalogConfig');
