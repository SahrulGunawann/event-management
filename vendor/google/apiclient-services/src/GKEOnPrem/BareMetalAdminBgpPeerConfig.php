<?php


namespace Google\Service\GKEOnPrem;

class BareMetalAdminBgpPeerConfig extends \Google\Collection
{
  protected $collection_key = 'controlPlaneNodes';
  
  public $asn;
  
  public $controlPlaneNodes;
  
  public $ipAddress;

  
  public function setAsn($asn)
  {
    $this->asn = $asn;
  }
  
  public function getAsn()
  {
    return $this->asn;
  }
  
  public function setControlPlaneNodes($controlPlaneNodes)
  {
    $this->controlPlaneNodes = $controlPlaneNodes;
  }
  
  public function getControlPlaneNodes()
  {
    return $this->controlPlaneNodes;
  }
  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
}


class_alias(BareMetalAdminBgpPeerConfig::class, 'Google_Service_GKEOnPrem_BareMetalAdminBgpPeerConfig');
