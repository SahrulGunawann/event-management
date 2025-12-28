<?php


namespace Google\Service\AndroidManagement;

class ConnectEvent extends \Google\Model
{
  
  public $destinationIpAddress;
  
  public $destinationPort;
  
  public $packageName;

  
  public function setDestinationIpAddress($destinationIpAddress)
  {
    $this->destinationIpAddress = $destinationIpAddress;
  }
  
  public function getDestinationIpAddress()
  {
    return $this->destinationIpAddress;
  }
  
  public function setDestinationPort($destinationPort)
  {
    $this->destinationPort = $destinationPort;
  }
  
  public function getDestinationPort()
  {
    return $this->destinationPort;
  }
  
  public function setPackageName($packageName)
  {
    $this->packageName = $packageName;
  }
  
  public function getPackageName()
  {
    return $this->packageName;
  }
}


class_alias(ConnectEvent::class, 'Google_Service_AndroidManagement_ConnectEvent');
