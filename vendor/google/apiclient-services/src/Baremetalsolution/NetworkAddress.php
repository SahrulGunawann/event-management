<?php


namespace Google\Service\Baremetalsolution;

class NetworkAddress extends \Google\Model
{
  
  public $address;
  
  public $existingNetworkId;
  
  public $networkId;

  
  public function setAddress($address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
  
  public function setExistingNetworkId($existingNetworkId)
  {
    $this->existingNetworkId = $existingNetworkId;
  }
  
  public function getExistingNetworkId()
  {
    return $this->existingNetworkId;
  }
  
  public function setNetworkId($networkId)
  {
    $this->networkId = $networkId;
  }
  
  public function getNetworkId()
  {
    return $this->networkId;
  }
}


class_alias(NetworkAddress::class, 'Google_Service_Baremetalsolution_NetworkAddress');
