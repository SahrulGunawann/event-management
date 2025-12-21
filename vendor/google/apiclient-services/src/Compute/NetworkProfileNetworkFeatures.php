<?php


namespace Google\Service\Compute;

class NetworkProfileNetworkFeatures extends \Google\Collection
{
  public const ALLOW_ALIAS_IP_RANGES_ALIAS_IP_RANGES_ALLOWED = 'ALIAS_IP_RANGES_ALLOWED';
  public const ALLOW_ALIAS_IP_RANGES_ALIAS_IP_RANGES_BLOCKED = 'ALIAS_IP_RANGES_BLOCKED';
  public const ALLOW_AUTO_MODE_SUBNET_AUTO_MODE_SUBNET_ALLOWED = 'AUTO_MODE_SUBNET_ALLOWED';
  public const ALLOW_AUTO_MODE_SUBNET_AUTO_MODE_SUBNET_BLOCKED = 'AUTO_MODE_SUBNET_BLOCKED';
  public const ALLOW_CLASS_DF_IREWALLS_CLASS_D_FIREWALLS_ALLOWED = 'CLASS_D_FIREWALLS_ALLOWED';
  public const ALLOW_CLASS_DF_IREWALLS_CLASS_D_FIREWALLS_BLOCKED = 'CLASS_D_FIREWALLS_BLOCKED';
  public const ALLOW_CLOUD_NAT_CLOUD_NAT_ALLOWED = 'CLOUD_NAT_ALLOWED';
  public const ALLOW_CLOUD_NAT_CLOUD_NAT_BLOCKED = 'CLOUD_NAT_BLOCKED';
  public const ALLOW_CLOUD_ROUTER_CLOUD_ROUTER_ALLOWED = 'CLOUD_ROUTER_ALLOWED';
  public const ALLOW_CLOUD_ROUTER_CLOUD_ROUTER_BLOCKED = 'CLOUD_ROUTER_BLOCKED';
  public const ALLOW_DEFAULT_NIC_ATTACHMENT_DEFAULT_NIC_ATTACHMENT_ALLOWED = 'DEFAULT_NIC_ATTACHMENT_ALLOWED';
  public const ALLOW_DEFAULT_NIC_ATTACHMENT_DEFAULT_NIC_ATTACHMENT_BLOCKED = 'DEFAULT_NIC_ATTACHMENT_BLOCKED';
  public const ALLOW_EXTERNAL_IP_ACCESS_EXTERNAL_IP_ACCESS_ALLOWED = 'EXTERNAL_IP_ACCESS_ALLOWED';
  public const ALLOW_EXTERNAL_IP_ACCESS_EXTERNAL_IP_ACCESS_BLOCKED = 'EXTERNAL_IP_ACCESS_BLOCKED';
  public const ALLOW_INTERCONNECT_INTERCONNECT_ALLOWED = 'INTERCONNECT_ALLOWED';
  public const ALLOW_INTERCONNECT_INTERCONNECT_BLOCKED = 'INTERCONNECT_BLOCKED';
  public const ALLOW_IP_FORWARDING_IP_FORWARDING_ALLOWED = 'IP_FORWARDING_ALLOWED';
  public const ALLOW_IP_FORWARDING_IP_FORWARDING_BLOCKED = 'IP_FORWARDING_BLOCKED';
  public const ALLOW_LOAD_BALANCING_LOAD_BALANCING_ALLOWED = 'LOAD_BALANCING_ALLOWED';
  public const ALLOW_LOAD_BALANCING_LOAD_BALANCING_BLOCKED = 'LOAD_BALANCING_BLOCKED';
  public const ALLOW_MULTI_NIC_IN_SAME_NETWORK_MULTI_NIC_IN_SAME_NETWORK_ALLOWED = 'MULTI_NIC_IN_SAME_NETWORK_ALLOWED';
  public const ALLOW_MULTI_NIC_IN_SAME_NETWORK_MULTI_NIC_IN_SAME_NETWORK_BLOCKED = 'MULTI_NIC_IN_SAME_NETWORK_BLOCKED';
  public const ALLOW_MULTICAST_MULTICAST_ALLOWED = 'MULTICAST_ALLOWED';
  public const ALLOW_MULTICAST_MULTICAST_BLOCKED = 'MULTICAST_BLOCKED';
  public const ALLOW_NCC_NCC_ALLOWED = 'NCC_ALLOWED';
  public const ALLOW_NCC_NCC_BLOCKED = 'NCC_BLOCKED';
  public const ALLOW_NETWORK_MIGRATION_NETWORK_MIGRATION_ALLOWED = 'NETWORK_MIGRATION_ALLOWED';
  public const ALLOW_NETWORK_MIGRATION_NETWORK_MIGRATION_BLOCKED = 'NETWORK_MIGRATION_BLOCKED';
  public const ALLOW_PACKET_MIRRORING_PACKET_MIRRORING_ALLOWED = 'PACKET_MIRRORING_ALLOWED';
  public const ALLOW_PACKET_MIRRORING_PACKET_MIRRORING_BLOCKED = 'PACKET_MIRRORING_BLOCKED';
  public const ALLOW_PRIVATE_GOOGLE_ACCESS_PRIVATE_GOOGLE_ACCESS_ALLOWED = 'PRIVATE_GOOGLE_ACCESS_ALLOWED';
  public const ALLOW_PRIVATE_GOOGLE_ACCESS_PRIVATE_GOOGLE_ACCESS_BLOCKED = 'PRIVATE_GOOGLE_ACCESS_BLOCKED';
  public const ALLOW_PSC_PSC_ALLOWED = 'PSC_ALLOWED';
  public const ALLOW_PSC_PSC_BLOCKED = 'PSC_BLOCKED';
  public const ALLOW_SAME_NETWORK_UNICAST_SAME_NETWORK_UNICAST_ALLOWED = 'SAME_NETWORK_UNICAST_ALLOWED';
  public const ALLOW_SAME_NETWORK_UNICAST_SAME_NETWORK_UNICAST_BLOCKED = 'SAME_NETWORK_UNICAST_BLOCKED';
  public const ALLOW_STATIC_ROUTES_STATIC_ROUTES_ALLOWED = 'STATIC_ROUTES_ALLOWED';
  public const ALLOW_STATIC_ROUTES_STATIC_ROUTES_BLOCKED = 'STATIC_ROUTES_BLOCKED';
  public const ALLOW_SUB_INTERFACES_SUBINTERFACES_ALLOWED = 'SUBINTERFACES_ALLOWED';
  public const ALLOW_SUB_INTERFACES_SUBINTERFACES_BLOCKED = 'SUBINTERFACES_BLOCKED';
  public const ALLOW_VPC_PEERING_VPC_PEERING_ALLOWED = 'VPC_PEERING_ALLOWED';
  public const ALLOW_VPC_PEERING_VPC_PEERING_BLOCKED = 'VPC_PEERING_BLOCKED';
  public const ALLOW_VPN_VPN_ALLOWED = 'VPN_ALLOWED';
  public const ALLOW_VPN_VPN_BLOCKED = 'VPN_BLOCKED';
  public const MULTICAST_MULTICAST_SDN = 'MULTICAST_SDN';
  public const MULTICAST_MULTICAST_ULL = 'MULTICAST_ULL';
  public const UNICAST_UNICAST_SDN = 'UNICAST_SDN';
  public const UNICAST_UNICAST_ULL = 'UNICAST_ULL';
  protected $collection_key = 'subnetworkStackTypes';
  
  public $addressPurposes;
  
  public $allowAliasIpRanges;
  
  public $allowAutoModeSubnet;
  
  public $allowClassDFirewalls;
  
  public $allowCloudNat;
  
  public $allowCloudRouter;
  
  public $allowDefaultNicAttachment;
  
  public $allowExternalIpAccess;
  
  public $allowInterconnect;
  
  public $allowIpForwarding;
  
  public $allowLoadBalancing;
  
  public $allowMultiNicInSameNetwork;
  
  public $allowMulticast;
  
  public $allowNcc;
  
  public $allowNetworkMigration;
  
  public $allowPacketMirroring;
  
  public $allowPrivateGoogleAccess;
  
  public $allowPsc;
  
  public $allowSameNetworkUnicast;
  
  public $allowStaticRoutes;
  
  public $allowSubInterfaces;
  
  public $allowVpcPeering;
  
  public $allowVpn;
  
  public $interfaceTypes;
  
  public $multicast;
  
  public $subnetPurposes;
  
  public $subnetStackTypes;
  
  public $subnetworkPurposes;
  
  public $subnetworkStackTypes;
  
  public $unicast;

  
  public function setAddressPurposes($addressPurposes)
  {
    $this->addressPurposes = $addressPurposes;
  }
  
  public function getAddressPurposes()
  {
    return $this->addressPurposes;
  }
  
  public function setAllowAliasIpRanges($allowAliasIpRanges)
  {
    $this->allowAliasIpRanges = $allowAliasIpRanges;
  }
  
  public function getAllowAliasIpRanges()
  {
    return $this->allowAliasIpRanges;
  }
  
  public function setAllowAutoModeSubnet($allowAutoModeSubnet)
  {
    $this->allowAutoModeSubnet = $allowAutoModeSubnet;
  }
  
  public function getAllowAutoModeSubnet()
  {
    return $this->allowAutoModeSubnet;
  }
  
  public function setAllowClassDFirewalls($allowClassDFirewalls)
  {
    $this->allowClassDFirewalls = $allowClassDFirewalls;
  }
  
  public function getAllowClassDFirewalls()
  {
    return $this->allowClassDFirewalls;
  }
  
  public function setAllowCloudNat($allowCloudNat)
  {
    $this->allowCloudNat = $allowCloudNat;
  }
  
  public function getAllowCloudNat()
  {
    return $this->allowCloudNat;
  }
  
  public function setAllowCloudRouter($allowCloudRouter)
  {
    $this->allowCloudRouter = $allowCloudRouter;
  }
  
  public function getAllowCloudRouter()
  {
    return $this->allowCloudRouter;
  }
  
  public function setAllowDefaultNicAttachment($allowDefaultNicAttachment)
  {
    $this->allowDefaultNicAttachment = $allowDefaultNicAttachment;
  }
  
  public function getAllowDefaultNicAttachment()
  {
    return $this->allowDefaultNicAttachment;
  }
  
  public function setAllowExternalIpAccess($allowExternalIpAccess)
  {
    $this->allowExternalIpAccess = $allowExternalIpAccess;
  }
  
  public function getAllowExternalIpAccess()
  {
    return $this->allowExternalIpAccess;
  }
  
  public function setAllowInterconnect($allowInterconnect)
  {
    $this->allowInterconnect = $allowInterconnect;
  }
  
  public function getAllowInterconnect()
  {
    return $this->allowInterconnect;
  }
  
  public function setAllowIpForwarding($allowIpForwarding)
  {
    $this->allowIpForwarding = $allowIpForwarding;
  }
  
  public function getAllowIpForwarding()
  {
    return $this->allowIpForwarding;
  }
  
  public function setAllowLoadBalancing($allowLoadBalancing)
  {
    $this->allowLoadBalancing = $allowLoadBalancing;
  }
  
  public function getAllowLoadBalancing()
  {
    return $this->allowLoadBalancing;
  }
  
  public function setAllowMultiNicInSameNetwork($allowMultiNicInSameNetwork)
  {
    $this->allowMultiNicInSameNetwork = $allowMultiNicInSameNetwork;
  }
  
  public function getAllowMultiNicInSameNetwork()
  {
    return $this->allowMultiNicInSameNetwork;
  }
  
  public function setAllowMulticast($allowMulticast)
  {
    $this->allowMulticast = $allowMulticast;
  }
  
  public function getAllowMulticast()
  {
    return $this->allowMulticast;
  }
  
  public function setAllowNcc($allowNcc)
  {
    $this->allowNcc = $allowNcc;
  }
  
  public function getAllowNcc()
  {
    return $this->allowNcc;
  }
  
  public function setAllowNetworkMigration($allowNetworkMigration)
  {
    $this->allowNetworkMigration = $allowNetworkMigration;
  }
  
  public function getAllowNetworkMigration()
  {
    return $this->allowNetworkMigration;
  }
  
  public function setAllowPacketMirroring($allowPacketMirroring)
  {
    $this->allowPacketMirroring = $allowPacketMirroring;
  }
  
  public function getAllowPacketMirroring()
  {
    return $this->allowPacketMirroring;
  }
  
  public function setAllowPrivateGoogleAccess($allowPrivateGoogleAccess)
  {
    $this->allowPrivateGoogleAccess = $allowPrivateGoogleAccess;
  }
  
  public function getAllowPrivateGoogleAccess()
  {
    return $this->allowPrivateGoogleAccess;
  }
  
  public function setAllowPsc($allowPsc)
  {
    $this->allowPsc = $allowPsc;
  }
  
  public function getAllowPsc()
  {
    return $this->allowPsc;
  }
  
  public function setAllowSameNetworkUnicast($allowSameNetworkUnicast)
  {
    $this->allowSameNetworkUnicast = $allowSameNetworkUnicast;
  }
  
  public function getAllowSameNetworkUnicast()
  {
    return $this->allowSameNetworkUnicast;
  }
  
  public function setAllowStaticRoutes($allowStaticRoutes)
  {
    $this->allowStaticRoutes = $allowStaticRoutes;
  }
  
  public function getAllowStaticRoutes()
  {
    return $this->allowStaticRoutes;
  }
  
  public function setAllowSubInterfaces($allowSubInterfaces)
  {
    $this->allowSubInterfaces = $allowSubInterfaces;
  }
  
  public function getAllowSubInterfaces()
  {
    return $this->allowSubInterfaces;
  }
  
  public function setAllowVpcPeering($allowVpcPeering)
  {
    $this->allowVpcPeering = $allowVpcPeering;
  }
  
  public function getAllowVpcPeering()
  {
    return $this->allowVpcPeering;
  }
  
  public function setAllowVpn($allowVpn)
  {
    $this->allowVpn = $allowVpn;
  }
  
  public function getAllowVpn()
  {
    return $this->allowVpn;
  }
  
  public function setInterfaceTypes($interfaceTypes)
  {
    $this->interfaceTypes = $interfaceTypes;
  }
  
  public function getInterfaceTypes()
  {
    return $this->interfaceTypes;
  }
  
  public function setMulticast($multicast)
  {
    $this->multicast = $multicast;
  }
  
  public function getMulticast()
  {
    return $this->multicast;
  }
  
  public function setSubnetPurposes($subnetPurposes)
  {
    $this->subnetPurposes = $subnetPurposes;
  }
  
  public function getSubnetPurposes()
  {
    return $this->subnetPurposes;
  }
  
  public function setSubnetStackTypes($subnetStackTypes)
  {
    $this->subnetStackTypes = $subnetStackTypes;
  }
  
  public function getSubnetStackTypes()
  {
    return $this->subnetStackTypes;
  }
  
  public function setSubnetworkPurposes($subnetworkPurposes)
  {
    $this->subnetworkPurposes = $subnetworkPurposes;
  }
  
  public function getSubnetworkPurposes()
  {
    return $this->subnetworkPurposes;
  }
  
  public function setSubnetworkStackTypes($subnetworkStackTypes)
  {
    $this->subnetworkStackTypes = $subnetworkStackTypes;
  }
  
  public function getSubnetworkStackTypes()
  {
    return $this->subnetworkStackTypes;
  }
  
  public function setUnicast($unicast)
  {
    $this->unicast = $unicast;
  }
  
  public function getUnicast()
  {
    return $this->unicast;
  }
}


class_alias(NetworkProfileNetworkFeatures::class, 'Google_Service_Compute_NetworkProfileNetworkFeatures');
