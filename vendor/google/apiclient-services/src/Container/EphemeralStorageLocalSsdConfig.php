<?php


namespace Google\Service\Container;

class EphemeralStorageLocalSsdConfig extends \Google\Model
{
  
  public $dataCacheCount;
  
  public $localSsdCount;

  
  public function setDataCacheCount($dataCacheCount)
  {
    $this->dataCacheCount = $dataCacheCount;
  }
  
  public function getDataCacheCount()
  {
    return $this->dataCacheCount;
  }
  
  public function setLocalSsdCount($localSsdCount)
  {
    $this->localSsdCount = $localSsdCount;
  }
  
  public function getLocalSsdCount()
  {
    return $this->localSsdCount;
  }
}


class_alias(EphemeralStorageLocalSsdConfig::class, 'Google_Service_Container_EphemeralStorageLocalSsdConfig');
