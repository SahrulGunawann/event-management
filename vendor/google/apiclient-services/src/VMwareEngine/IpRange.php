<?php


namespace Google\Service\VMwareEngine;

class IpRange extends \Google\Model
{
  
  public $externalAddress;
  
  public $ipAddress;
  
  public $ipAddressRange;

  
  public function setExternalAddress($externalAddress)
  {
    $this->externalAddress = $externalAddress;
  }
  
  public function getExternalAddress()
  {
    return $this->externalAddress;
  }
  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
  
  public function setIpAddressRange($ipAddressRange)
  {
    $this->ipAddressRange = $ipAddressRange;
  }
  
  public function getIpAddressRange()
  {
    return $this->ipAddressRange;
  }
}


class_alias(IpRange::class, 'Google_Service_VMwareEngine_IpRange');
