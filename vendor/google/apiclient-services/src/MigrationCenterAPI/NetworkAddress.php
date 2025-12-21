<?php


namespace Google\Service\MigrationCenterAPI;

class NetworkAddress extends \Google\Model
{
  
  public const ASSIGNMENT_ADDRESS_ASSIGNMENT_UNSPECIFIED = 'ADDRESS_ASSIGNMENT_UNSPECIFIED';
  
  public const ASSIGNMENT_ADDRESS_ASSIGNMENT_STATIC = 'ADDRESS_ASSIGNMENT_STATIC';
  
  public const ASSIGNMENT_ADDRESS_ASSIGNMENT_DHCP = 'ADDRESS_ASSIGNMENT_DHCP';
  
  public $assignment;
  
  public $bcast;
  
  public $fqdn;
  
  public $ipAddress;
  
  public $subnetMask;

  
  public function setAssignment($assignment)
  {
    $this->assignment = $assignment;
  }
  
  public function getAssignment()
  {
    return $this->assignment;
  }
  
  public function setBcast($bcast)
  {
    $this->bcast = $bcast;
  }
  
  public function getBcast()
  {
    return $this->bcast;
  }
  
  public function setFqdn($fqdn)
  {
    $this->fqdn = $fqdn;
  }
  
  public function getFqdn()
  {
    return $this->fqdn;
  }
  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
  
  public function setSubnetMask($subnetMask)
  {
    $this->subnetMask = $subnetMask;
  }
  
  public function getSubnetMask()
  {
    return $this->subnetMask;
  }
}


class_alias(NetworkAddress::class, 'Google_Service_MigrationCenterAPI_NetworkAddress');
