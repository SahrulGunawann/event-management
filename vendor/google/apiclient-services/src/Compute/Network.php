<?php


namespace Google\Service\Compute;

class Network extends \Google\Collection
{
  public const NETWORK_FIREWALL_POLICY_ENFORCEMENT_ORDER_AFTER_CLASSIC_FIREWALL = 'AFTER_CLASSIC_FIREWALL';
  public const NETWORK_FIREWALL_POLICY_ENFORCEMENT_ORDER_BEFORE_CLASSIC_FIREWALL = 'BEFORE_CLASSIC_FIREWALL';
  protected $collection_key = 'subnetworks';
  protected $internal_gapi_mappings = [
        "iPv4Range" => "IPv4Range",
  ];
  
  public $iPv4Range;
  
  public $autoCreateSubnetworks;
  
  public $creationTimestamp;
  
  public $description;
  
  public $enableUlaInternalIpv6;
  
  public $firewallPolicy;
  
  public $gatewayIPv4;
  
  public $id;
  
  public $internalIpv6Range;
  
  public $kind;
  
  public $mtu;
  
  public $name;
  
  public $networkFirewallPolicyEnforcementOrder;
  
  public $networkProfile;
  protected $paramsType = NetworkParams::class;
  protected $paramsDataType = '';
  protected $peeringsType = NetworkPeering::class;
  protected $peeringsDataType = 'array';
  protected $routingConfigType = NetworkRoutingConfig::class;
  protected $routingConfigDataType = '';
  
  public $selfLink;
  
  public $selfLinkWithId;
  
  public $subnetworks;

  
  public function setIPv4Range($iPv4Range)
  {
    $this->iPv4Range = $iPv4Range;
  }
  
  public function getIPv4Range()
  {
    return $this->iPv4Range;
  }
  
  public function setAutoCreateSubnetworks($autoCreateSubnetworks)
  {
    $this->autoCreateSubnetworks = $autoCreateSubnetworks;
  }
  
  public function getAutoCreateSubnetworks()
  {
    return $this->autoCreateSubnetworks;
  }
  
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
  
  public function setEnableUlaInternalIpv6($enableUlaInternalIpv6)
  {
    $this->enableUlaInternalIpv6 = $enableUlaInternalIpv6;
  }
  
  public function getEnableUlaInternalIpv6()
  {
    return $this->enableUlaInternalIpv6;
  }
  
  public function setFirewallPolicy($firewallPolicy)
  {
    $this->firewallPolicy = $firewallPolicy;
  }
  
  public function getFirewallPolicy()
  {
    return $this->firewallPolicy;
  }
  
  public function setGatewayIPv4($gatewayIPv4)
  {
    $this->gatewayIPv4 = $gatewayIPv4;
  }
  
  public function getGatewayIPv4()
  {
    return $this->gatewayIPv4;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInternalIpv6Range($internalIpv6Range)
  {
    $this->internalIpv6Range = $internalIpv6Range;
  }
  
  public function getInternalIpv6Range()
  {
    return $this->internalIpv6Range;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMtu($mtu)
  {
    $this->mtu = $mtu;
  }
  
  public function getMtu()
  {
    return $this->mtu;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetworkFirewallPolicyEnforcementOrder($networkFirewallPolicyEnforcementOrder)
  {
    $this->networkFirewallPolicyEnforcementOrder = $networkFirewallPolicyEnforcementOrder;
  }
  
  public function getNetworkFirewallPolicyEnforcementOrder()
  {
    return $this->networkFirewallPolicyEnforcementOrder;
  }
  
  public function setNetworkProfile($networkProfile)
  {
    $this->networkProfile = $networkProfile;
  }
  
  public function getNetworkProfile()
  {
    return $this->networkProfile;
  }
  
  public function setParams(NetworkParams $params)
  {
    $this->params = $params;
  }
  
  public function getParams()
  {
    return $this->params;
  }
  
  public function setPeerings($peerings)
  {
    $this->peerings = $peerings;
  }
  
  public function getPeerings()
  {
    return $this->peerings;
  }
  
  public function setRoutingConfig(NetworkRoutingConfig $routingConfig)
  {
    $this->routingConfig = $routingConfig;
  }
  
  public function getRoutingConfig()
  {
    return $this->routingConfig;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setSelfLinkWithId($selfLinkWithId)
  {
    $this->selfLinkWithId = $selfLinkWithId;
  }
  
  public function getSelfLinkWithId()
  {
    return $this->selfLinkWithId;
  }
  
  public function setSubnetworks($subnetworks)
  {
    $this->subnetworks = $subnetworks;
  }
  
  public function getSubnetworks()
  {
    return $this->subnetworks;
  }
}


class_alias(Network::class, 'Google_Service_Compute_Network');
