<?php


namespace Google\Service\SQLAdmin;

class DataCacheConfig extends \Google\Model
{
  
  public $dataCacheEnabled;

  
  public function setDataCacheEnabled($dataCacheEnabled)
  {
    $this->dataCacheEnabled = $dataCacheEnabled;
  }
  
  public function getDataCacheEnabled()
  {
    return $this->dataCacheEnabled;
  }
}


class_alias(DataCacheConfig::class, 'Google_Service_SQLAdmin_DataCacheConfig');
