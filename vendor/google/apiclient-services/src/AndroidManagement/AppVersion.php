<?php


namespace Google\Service\AndroidManagement;

class AppVersion extends \Google\Collection
{
  protected $collection_key = 'trackIds';
  
  public $production;
  
  public $trackIds;
  
  public $versionCode;
  
  public $versionString;

  
  public function setProduction($production)
  {
    $this->production = $production;
  }
  
  public function getProduction()
  {
    return $this->production;
  }
  
  public function setTrackIds($trackIds)
  {
    $this->trackIds = $trackIds;
  }
  
  public function getTrackIds()
  {
    return $this->trackIds;
  }
  
  public function setVersionCode($versionCode)
  {
    $this->versionCode = $versionCode;
  }
  
  public function getVersionCode()
  {
    return $this->versionCode;
  }
  
  public function setVersionString($versionString)
  {
    $this->versionString = $versionString;
  }
  
  public function getVersionString()
  {
    return $this->versionString;
  }
}


class_alias(AppVersion::class, 'Google_Service_AndroidManagement_AppVersion');
