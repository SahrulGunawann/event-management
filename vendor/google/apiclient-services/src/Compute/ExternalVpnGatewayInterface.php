<?php


namespace Google\Service\Compute;

class ExternalVpnGatewayInterface extends \Google\Model
{
  
  public $id;
  
  public $ipAddress;
  
  public $ipv6Address;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
  
  public function setIpv6Address($ipv6Address)
  {
    $this->ipv6Address = $ipv6Address;
  }
  
  public function getIpv6Address()
  {
    return $this->ipv6Address;
  }
}


class_alias(ExternalVpnGatewayInterface::class, 'Google_Service_Compute_ExternalVpnGatewayInterface');
