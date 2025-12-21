<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementVersionsV1alpha1ChromeOsDevice extends \Google\Model
{
  
  public $deviceDirectoryApiId;
  
  public $serialNumber;

  
  public function setDeviceDirectoryApiId($deviceDirectoryApiId)
  {
    $this->deviceDirectoryApiId = $deviceDirectoryApiId;
  }
  
  public function getDeviceDirectoryApiId()
  {
    return $this->deviceDirectoryApiId;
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


class_alias(GoogleChromeManagementVersionsV1alpha1ChromeOsDevice::class, 'Google_Service_ChromeManagement_GoogleChromeManagementVersionsV1alpha1ChromeOsDevice');
