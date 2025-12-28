<?php


namespace Google\Service\Directory;

class ChromeOsDeviceLastKnownNetwork extends \Google\Model
{
  
  public $ipAddress;
  
  public $wanIpAddress;

  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
  
  public function setWanIpAddress($wanIpAddress)
  {
    $this->wanIpAddress = $wanIpAddress;
  }
  
  public function getWanIpAddress()
  {
    return $this->wanIpAddress;
  }
}


class_alias(ChromeOsDeviceLastKnownNetwork::class, 'Google_Service_Directory_ChromeOsDeviceLastKnownNetwork');
