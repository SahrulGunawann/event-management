<?php


namespace Google\Service\DataManager;

class AdIdentifiers extends \Google\Model
{
  
  public $gbraid;
  
  public $gclid;
  protected $landingPageDeviceInfoType = DeviceInfo::class;
  protected $landingPageDeviceInfoDataType = '';
  
  public $sessionAttributes;
  
  public $wbraid;

  
  public function setGbraid($gbraid)
  {
    $this->gbraid = $gbraid;
  }
  
  public function getGbraid()
  {
    return $this->gbraid;
  }
  
  public function setGclid($gclid)
  {
    $this->gclid = $gclid;
  }
  
  public function getGclid()
  {
    return $this->gclid;
  }
  
  public function setLandingPageDeviceInfo(DeviceInfo $landingPageDeviceInfo)
  {
    $this->landingPageDeviceInfo = $landingPageDeviceInfo;
  }
  
  public function getLandingPageDeviceInfo()
  {
    return $this->landingPageDeviceInfo;
  }
  
  public function setSessionAttributes($sessionAttributes)
  {
    $this->sessionAttributes = $sessionAttributes;
  }
  
  public function getSessionAttributes()
  {
    return $this->sessionAttributes;
  }
  
  public function setWbraid($wbraid)
  {
    $this->wbraid = $wbraid;
  }
  
  public function getWbraid()
  {
    return $this->wbraid;
  }
}


class_alias(AdIdentifiers::class, 'Google_Service_DataManager_AdIdentifiers');
