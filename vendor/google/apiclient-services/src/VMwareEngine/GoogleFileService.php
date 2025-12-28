<?php


namespace Google\Service\VMwareEngine;

class GoogleFileService extends \Google\Model
{
  
  public $filestoreInstance;
  
  public $netappVolume;

  
  public function setFilestoreInstance($filestoreInstance)
  {
    $this->filestoreInstance = $filestoreInstance;
  }
  
  public function getFilestoreInstance()
  {
    return $this->filestoreInstance;
  }
  
  public function setNetappVolume($netappVolume)
  {
    $this->netappVolume = $netappVolume;
  }
  
  public function getNetappVolume()
  {
    return $this->netappVolume;
  }
}


class_alias(GoogleFileService::class, 'Google_Service_VMwareEngine_GoogleFileService');
