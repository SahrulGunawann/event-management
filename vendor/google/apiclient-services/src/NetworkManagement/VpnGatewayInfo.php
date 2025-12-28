<?php


namespace Google\Service\NetworkManagement;

class VpnGatewayInfo extends \Google\Model
{
  
  public $displayName;
  
  public $ipAddress;
  
  public $networkUri;
  
  public $region;
  
  public $uri;
  
  public $vpnTunnelUri;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
  
  public function setNetworkUri($networkUri)
  {
    $this->networkUri = $networkUri;
  }
  
  public function getNetworkUri()
  {
    return $this->networkUri;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
  
  public function setVpnTunnelUri($vpnTunnelUri)
  {
    $this->vpnTunnelUri = $vpnTunnelUri;
  }
  
  public function getVpnTunnelUri()
  {
    return $this->vpnTunnelUri;
  }
}


class_alias(VpnGatewayInfo::class, 'Google_Service_NetworkManagement_VpnGatewayInfo');
