<?php


namespace Google\Service\GKEOnPrem;

class BareMetalLvpConfig extends \Google\Model
{
  
  public $path;
  
  public $storageClass;

  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setStorageClass($storageClass)
  {
    $this->storageClass = $storageClass;
  }
  
  public function getStorageClass()
  {
    return $this->storageClass;
  }
}


class_alias(BareMetalLvpConfig::class, 'Google_Service_GKEOnPrem_BareMetalLvpConfig');
