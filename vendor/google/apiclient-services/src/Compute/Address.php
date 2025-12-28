<?php


namespace Google\Service\Compute;

class Address extends \Google\Collection
{
  
  public const ADDRESS_TYPE_EXTERNAL = 'EXTERNAL';
  
  public const ADDRESS_TYPE_INTERNAL = 'INTERNAL';
  public const ADDRESS_TYPE_UNSPECIFIED_TYPE = 'UNSPECIFIED_TYPE';
  public const IP_VERSION_IPV4 = 'IPV4';
  public const IP_VERSION_IPV6 = 'IPV6';
  public const IP_VERSION_UNSPECIFIED_VERSION = 'UNSPECIFIED_VERSION';
  
  public const IPV6_ENDPOINT_TYPE_NETLB = 'NETLB';
  
  public const IPV6_ENDPOINT_TYPE_VM = 'VM';
  
  public const NETWORK_TIER_FIXED_STANDARD = 'FIXED_STANDARD';
  
  public const NETWORK_TIER_PREMIUM = 'PREMIUM';
  
  public const NETWORK_TIER_STANDARD = 'STANDARD';
  
  public const NETWORK_TIER_STANDARD_OVERRIDES_FIXED_STANDARD = 'STANDARD_OVERRIDES_FIXED_STANDARD';
  
  public const PURPOSE_DNS_RESOLVER = 'DNS_RESOLVER';
  
  public const PURPOSE_GCE_ENDPOINT = 'GCE_ENDPOINT';
  
  public const PURPOSE_IPSEC_INTERCONNECT = 'IPSEC_INTERCONNECT';
  
  public const PURPOSE_NAT_AUTO = 'NAT_AUTO';
  
  public const PURPOSE_PRIVATE_SERVICE_CONNECT = 'PRIVATE_SERVICE_CONNECT';
  
  public const PURPOSE_SERVERLESS = 'SERVERLESS';
  
  public const PURPOSE_SHARED_LOADBALANCER_VIP = 'SHARED_LOADBALANCER_VIP';
  
  public const PURPOSE_VPC_PEERING = 'VPC_PEERING';
  
  public const STATUS_IN_USE = 'IN_USE';
  
  public const STATUS_RESERVED = 'RESERVED';
  
  public const STATUS_RESERVING = 'RESERVING';
  protected $collection_key = 'users';
  
  public $address;
  
  public $addressType;
  
  public $creationTimestamp;
  
  public $description;
  
  public $id;
  
  public $ipCollection;
  
  public $ipVersion;
  
  public $ipv6EndpointType;
  
  public $kind;
  
  public $labelFingerprint;
  
  public $labels;
  
  public $name;
  
  public $network;
  
  public $networkTier;
  
  public $prefixLength;
  
  public $purpose;
  
  public $region;
  
  public $selfLink;
  
  public $status;
  
  public $subnetwork;
  
  public $users;

  
  public function setAddress($address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
  
  public function setAddressType($addressType)
  {
    $this->addressType = $addressType;
  }
  
  public function getAddressType()
  {
    return $this->addressType;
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
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIpCollection($ipCollection)
  {
    $this->ipCollection = $ipCollection;
  }
  
  public function getIpCollection()
  {
    return $this->ipCollection;
  }
  
  public function setIpVersion($ipVersion)
  {
    $this->ipVersion = $ipVersion;
  }
  
  public function getIpVersion()
  {
    return $this->ipVersion;
  }
  
  public function setIpv6EndpointType($ipv6EndpointType)
  {
    $this->ipv6EndpointType = $ipv6EndpointType;
  }
  
  public function getIpv6EndpointType()
  {
    return $this->ipv6EndpointType;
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
  
  public function setNetworkTier($networkTier)
  {
    $this->networkTier = $networkTier;
  }
  
  public function getNetworkTier()
  {
    return $this->networkTier;
  }
  
  public function setPrefixLength($prefixLength)
  {
    $this->prefixLength = $prefixLength;
  }
  
  public function getPrefixLength()
  {
    return $this->prefixLength;
  }
  
  public function setPurpose($purpose)
  {
    $this->purpose = $purpose;
  }
  
  public function getPurpose()
  {
    return $this->purpose;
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
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setSubnetwork($subnetwork)
  {
    $this->subnetwork = $subnetwork;
  }
  
  public function getSubnetwork()
  {
    return $this->subnetwork;
  }
  
  public function setUsers($users)
  {
    $this->users = $users;
  }
  
  public function getUsers()
  {
    return $this->users;
  }
}


class_alias(Address::class, 'Google_Service_Compute_Address');
