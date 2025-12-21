<?php


namespace Google\Service\BeyondCorp;

class DestinationRoute extends \Google\Model
{
  
  public $address;
  
  public $netmask;

  
  public function setAddress($address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
  
  public function setNetmask($netmask)
  {
    $this->netmask = $netmask;
  }
  
  public function getNetmask()
  {
    return $this->netmask;
  }
}


class_alias(DestinationRoute::class, 'Google_Service_BeyondCorp_DestinationRoute');
