<?php


namespace Google\Service\Compute;

class RouterInterface extends \Google\Model
{
  public const IP_VERSION_IPV4 = 'IPV4';
  public const IP_VERSION_IPV6 = 'IPV6';
  
  public const MANAGEMENT_TYPE_MANAGED_BY_ATTACHMENT = 'MANAGED_BY_ATTACHMENT';
  
  public const MANAGEMENT_TYPE_MANAGED_BY_USER = 'MANAGED_BY_USER';
  
  public $ipRange;
  
  public $ipVersion;
  
  public $linkedInterconnectAttachment;
  
  public $linkedVpnTunnel;
  
  public $managementType;
  
  public $name;
  
  public $privateIpAddress;
  
  public $redundantInterface;
  
  public $subnetwork;

  
  public function setIpRange($ipRange)
  {
    $this->ipRange = $ipRange;
  }
  
  public function getIpRange()
  {
    return $this->ipRange;
  }
  
  public function setIpVersion($ipVersion)
  {
    $this->ipVersion = $ipVersion;
  }
  
  public function getIpVersion()
  {
    return $this->ipVersion;
  }
  
  public function setLinkedInterconnectAttachment($linkedInterconnectAttachment)
  {
    $this->linkedInterconnectAttachment = $linkedInterconnectAttachment;
  }
  
  public function getLinkedInterconnectAttachment()
  {
    return $this->linkedInterconnectAttachment;
  }
  
  public function setLinkedVpnTunnel($linkedVpnTunnel)
  {
    $this->linkedVpnTunnel = $linkedVpnTunnel;
  }
  
  public function getLinkedVpnTunnel()
  {
    return $this->linkedVpnTunnel;
  }
  
  public function setManagementType($managementType)
  {
    $this->managementType = $managementType;
  }
  
  public function getManagementType()
  {
    return $this->managementType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPrivateIpAddress($privateIpAddress)
  {
    $this->privateIpAddress = $privateIpAddress;
  }
  
  public function getPrivateIpAddress()
  {
    return $this->privateIpAddress;
  }
  
  public function setRedundantInterface($redundantInterface)
  {
    $this->redundantInterface = $redundantInterface;
  }
  
  public function getRedundantInterface()
  {
    return $this->redundantInterface;
  }
  
  public function setSubnetwork($subnetwork)
  {
    $this->subnetwork = $subnetwork;
  }
  
  public function getSubnetwork()
  {
    return $this->subnetwork;
  }
}


class_alias(RouterInterface::class, 'Google_Service_Compute_RouterInterface');
