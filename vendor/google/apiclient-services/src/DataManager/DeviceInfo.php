<?php


namespace Google\Service\DataManager;

class DeviceInfo extends \Google\Model
{
  
  public $ipAddress;
  
  public $userAgent;

  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
  
  public function setUserAgent($userAgent)
  {
    $this->userAgent = $userAgent;
  }
  
  public function getUserAgent()
  {
    return $this->userAgent;
  }
}


class_alias(DeviceInfo::class, 'Google_Service_DataManager_DeviceInfo');
