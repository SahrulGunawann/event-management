<?php


namespace Google\Service\AdMob;

class AdUnit extends \Google\Collection
{
  protected $collection_key = 'adTypes';
  
  public $adFormat;
  
  public $adTypes;
  
  public $adUnitId;
  
  public $appId;
  
  public $displayName;
  
  public $name;

  
  public function setAdFormat($adFormat)
  {
    $this->adFormat = $adFormat;
  }
  
  public function getAdFormat()
  {
    return $this->adFormat;
  }
  
  public function setAdTypes($adTypes)
  {
    $this->adTypes = $adTypes;
  }
  
  public function getAdTypes()
  {
    return $this->adTypes;
  }
  
  public function setAdUnitId($adUnitId)
  {
    $this->adUnitId = $adUnitId;
  }
  
  public function getAdUnitId()
  {
    return $this->adUnitId;
  }
  
  public function setAppId($appId)
  {
    $this->appId = $appId;
  }
  
  public function getAppId()
  {
    return $this->appId;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(AdUnit::class, 'Google_Service_AdMob_AdUnit');
