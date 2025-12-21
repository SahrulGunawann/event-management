<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1GraphicsInfo extends \Google\Collection
{
  protected $collection_key = 'displayDevices';
  protected $adapterInfoType = GoogleChromeManagementV1GraphicsAdapterInfo::class;
  protected $adapterInfoDataType = '';
  protected $displayDevicesType = GoogleChromeManagementV1DisplayDevice::class;
  protected $displayDevicesDataType = 'array';
  
  public $eprivacySupported;
  protected $touchScreenInfoType = GoogleChromeManagementV1TouchScreenInfo::class;
  protected $touchScreenInfoDataType = '';

  
  public function setAdapterInfo(GoogleChromeManagementV1GraphicsAdapterInfo $adapterInfo)
  {
    $this->adapterInfo = $adapterInfo;
  }
  
  public function getAdapterInfo()
  {
    return $this->adapterInfo;
  }
  
  public function setDisplayDevices($displayDevices)
  {
    $this->displayDevices = $displayDevices;
  }
  
  public function getDisplayDevices()
  {
    return $this->displayDevices;
  }
  
  public function setEprivacySupported($eprivacySupported)
  {
    $this->eprivacySupported = $eprivacySupported;
  }
  
  public function getEprivacySupported()
  {
    return $this->eprivacySupported;
  }
  
  public function setTouchScreenInfo(GoogleChromeManagementV1TouchScreenInfo $touchScreenInfo)
  {
    $this->touchScreenInfo = $touchScreenInfo;
  }
  
  public function getTouchScreenInfo()
  {
    return $this->touchScreenInfo;
  }
}


class_alias(GoogleChromeManagementV1GraphicsInfo::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1GraphicsInfo');
