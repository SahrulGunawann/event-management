<?php


namespace Google\Service\Compute;

class PreservedStatePreservedNetworkIpIpAddress extends \Google\Model
{
  
  public $address;
  
  public $literal;

  
  public function setAddress($address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
  
  public function setLiteral($literal)
  {
    $this->literal = $literal;
  }
  
  public function getLiteral()
  {
    return $this->literal;
  }
}


class_alias(PreservedStatePreservedNetworkIpIpAddress::class, 'Google_Service_Compute_PreservedStatePreservedNetworkIpIpAddress');
