<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1DisplayInfo extends \Google\Model
{
  
  public $deviceId;
  
  public $displayName;
  
  public $edidVersion;
  
  public $isInternal;
  
  public $refreshRate;
  
  public $resolutionHeight;
  
  public $resolutionWidth;
  
  public $serialNumber;

  
  public function setDeviceId($deviceId)
  {
    $this->deviceId = $deviceId;
  }
  
  public function getDeviceId()
  {
    return $this->deviceId;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEdidVersion($edidVersion)
  {
    $this->edidVersion = $edidVersion;
  }
  
  public function getEdidVersion()
  {
    return $this->edidVersion;
  }
  
  public function setIsInternal($isInternal)
  {
    $this->isInternal = $isInternal;
  }
  
  public function getIsInternal()
  {
    return $this->isInternal;
  }
  
  public function setRefreshRate($refreshRate)
  {
    $this->refreshRate = $refreshRate;
  }
  
  public function getRefreshRate()
  {
    return $this->refreshRate;
  }
  
  public function setResolutionHeight($resolutionHeight)
  {
    $this->resolutionHeight = $resolutionHeight;
  }
  
  public function getResolutionHeight()
  {
    return $this->resolutionHeight;
  }
  
  public function setResolutionWidth($resolutionWidth)
  {
    $this->resolutionWidth = $resolutionWidth;
  }
  
  public function getResolutionWidth()
  {
    return $this->resolutionWidth;
  }
  
  public function setSerialNumber($serialNumber)
  {
    $this->serialNumber = $serialNumber;
  }
  
  public function getSerialNumber()
  {
    return $this->serialNumber;
  }
}


class_alias(GoogleChromeManagementV1DisplayInfo::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1DisplayInfo');
