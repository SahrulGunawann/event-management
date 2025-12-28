<?php


namespace Google\Service\Compute;

class VpnGateway extends \Google\Collection
{
  
  public const GATEWAY_IP_VERSION_IPV4 = 'IPV4';
  
  public const GATEWAY_IP_VERSION_IPV6 = 'IPV6';
  
  public const STACK_TYPE_IPV4_IPV6 = 'IPV4_IPV6';
  
  public const STACK_TYPE_IPV4_ONLY = 'IPV4_ONLY';
  
  public const STACK_TYPE_IPV6_ONLY = 'IPV6_ONLY';
  protected $collection_key = 'vpnInterfaces';
  
  public $creationTimestamp;
  
  public $description;
  
  public $gatewayIpVersion;
  
  public $id;
  
  public $kind;
  
  public $labelFingerprint;
  
  public $labels;
  
  public $name;
  
  public $network;
  
  public $region;
  
  public $selfLink;
  
  public $stackType;
  protected $vpnInterfacesType = VpnGatewayVpnGatewayInterface::class;
  protected $vpnInterfacesDataType = 'array';

  
  public function setCreationTimestamp($creationTimestamp)
  {
    $this->creationTimestamp = $creationTimestamp;
  }
  
  public function getCreationTimestamp()
  {
    return $this->creationTimestamp;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setGatewayIpVersion($gatewayIpVersion)
  {
    $this->gatewayIpVersion = $gatewayIpVersion;
  }
  
  public function getGatewayIpVersion()
  {
    return $this->gatewayIpVersion;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLabelFingerprint($labelFingerprint)
  {
    $this->labelFingerprint = $labelFingerprint;
  }
  
  public function getLabelFingerprint()
  {
    return $this->labelFingerprint;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setStackType($stackType)
  {
    $this->stackType = $stackType;
  }
  
  public function getStackType()
  {
    return $this->stackType;
  }
  
  public function setVpnInterfaces($vpnInterfaces)
  {
    $this->vpnInterfaces = $vpnInterfaces;
  }
  
  public function getVpnInterfaces()
  {
    return $this->vpnInterfaces;
  }
}


class_alias(VpnGateway::class, 'Google_Service_Compute_VpnGateway');
