<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementVersionsV1alpha1ChromeOsUserSession extends \Google\Model
{
  protected $chromeOsDeviceType = GoogleChromeManagementVersionsV1alpha1ChromeOsDevice::class;
  protected $chromeOsDeviceDataType = '';
  
  public $userDirectoryApiId;
  
  public $userPrimaryEmail;

  
  public function setChromeOsDevice(GoogleChromeManagementVersionsV1alpha1ChromeOsDevice $chromeOsDevice)
  {
    $this->chromeOsDevice = $chromeOsDevice;
  }
  
  public function getChromeOsDevice()
  {
    return $this->chromeOsDevice;
  }
  
  public function setUserDirectoryApiId($userDirectoryApiId)
  {
    $this->userDirectoryApiId = $userDirectoryApiId;
  }
  
  public function getUserDirectoryApiId()
  {
    return $this->userDirectoryApiId;
  }
  
  public function setUserPrimaryEmail($userPrimaryEmail)
  {
    $this->userPrimaryEmail = $userPrimaryEmail;
  }
  
  public function getUserPrimaryEmail()
  {
    return $this->userPrimaryEmail;
  }
}


class_alias(GoogleChromeManagementVersionsV1alpha1ChromeOsUserSession::class, 'Google_Service_ChromeManagement_GoogleChromeManagementVersionsV1alpha1ChromeOsUserSession');
