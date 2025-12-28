<?php


namespace Google\Service\ServiceNetworking;

class GoogleCloudServicenetworkingV1ConsumerConfigReservedRange extends \Google\Model
{
  
  public $address;
  
  public $ipPrefixLength;
  
  public $name;

  
  public function setAddress($address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
  
  public function setIpPrefixLength($ipPrefixLength)
  {
    $this->ipPrefixLength = $ipPrefixLength;
  }
  
  public function getIpPrefixLength()
  {
    return $this->ipPrefixLength;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudServicenetworkingV1ConsumerConfigReservedRange::class, 'Google_Service_ServiceNetworking_GoogleCloudServicenetworkingV1ConsumerConfigReservedRange');
