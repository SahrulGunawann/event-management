<?php


namespace Google\Service\Compute;

class InterconnectAttachment extends \Google\Collection
{
  
  public const BANDWIDTH_BPS_100G = 'BPS_100G';
  
  public const BANDWIDTH_BPS_100M = 'BPS_100M';
  
  public const BANDWIDTH_BPS_10G = 'BPS_10G';
  
  public const BANDWIDTH_BPS_1G = 'BPS_1G';
  
  public const BANDWIDTH_BPS_200M = 'BPS_200M';
  
  public const BANDWIDTH_BPS_20G = 'BPS_20G';
  
  public const BANDWIDTH_BPS_2G = 'BPS_2G';
  
  public const BANDWIDTH_BPS_300M = 'BPS_300M';
  
  public const BANDWIDTH_BPS_400M = 'BPS_400M';
  
  public const BANDWIDTH_BPS_500M = 'BPS_500M';
  
  public const BANDWIDTH_BPS_50G = 'BPS_50G';
  
  public const BANDWIDTH_BPS_50M = 'BPS_50M';
  
  public const BANDWIDTH_BPS_5G = 'BPS_5G';
  public const EDGE_AVAILABILITY_DOMAIN_AVAILABILITY_DOMAIN_1 = 'AVAILABILITY_DOMAIN_1';
  public const EDGE_AVAILABILITY_DOMAIN_AVAILABILITY_DOMAIN_2 = 'AVAILABILITY_DOMAIN_2';
  public const EDGE_AVAILABILITY_DOMAIN_AVAILABILITY_DOMAIN_ANY = 'AVAILABILITY_DOMAIN_ANY';
  
  public const ENCRYPTION_IPSEC = 'IPSEC';
  
  public const ENCRYPTION_NONE = 'NONE';
  
  public const OPERATIONAL_STATUS_OS_ACTIVE = 'OS_ACTIVE';
  
  public const OPERATIONAL_STATUS_OS_UNPROVISIONED = 'OS_UNPROVISIONED';
  
  public const STACK_TYPE_IPV4_IPV6 = 'IPV4_IPV6';
  
  public const STACK_TYPE_IPV4_ONLY = 'IPV4_ONLY';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DEFUNCT = 'DEFUNCT';
  
  public const STATE_PARTNER_REQUEST_RECEIVED = 'PARTNER_REQUEST_RECEIVED';
  
  public const STATE_PENDING_CUSTOMER = 'PENDING_CUSTOMER';
  
  public const STATE_PENDING_PARTNER = 'PENDING_PARTNER';
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_UNPROVISIONED = 'UNPROVISIONED';
  
  public const TYPE_DEDICATED = 'DEDICATED';
  
  public const TYPE_L2_DEDICATED = 'L2_DEDICATED';
  
  public const TYPE_PARTNER = 'PARTNER';
  
  public const TYPE_PARTNER_PROVIDER = 'PARTNER_PROVIDER';
  protected $collection_key = 'ipsecInternalAddresses';
  
  public $adminEnabled;
  
  public $attachmentGroup;
  
  public $bandwidth;
  
  public $candidateCloudRouterIpAddress;
  
  public $candidateCloudRouterIpv6Address;
  
  public $candidateCustomerRouterIpAddress;
  
  public $candidateCustomerRouterIpv6Address;
  
  public $candidateIpv6Subnets;
  
  public $candidateSubnets;
  
  public $cloudRouterIpAddress;
  
  public $cloudRouterIpv6Address;
  
  public $cloudRouterIpv6InterfaceId;
  protected $configurationConstraintsType = InterconnectAttachmentConfigurationConstraints::class;
  protected $configurationConstraintsDataType = '';
  
  public $creationTimestamp;
  
  public $customerRouterIpAddress;
  
  public $customerRouterIpv6Address;
  
  public $customerRouterIpv6InterfaceId;
  
  public $dataplaneVersion;
  
  public $description;
  
  public $edgeAvailabilityDomain;
  
  public $encryption;
  
  public $googleReferenceId;
  
  public $id;
  
  public $interconnect;
  
  public $ipsecInternalAddresses;
  
  public $kind;
  protected $l2ForwardingType = InterconnectAttachmentL2Forwarding::class;
  protected $l2ForwardingDataType = '';
  
  public $labelFingerprint;
  
  public $labels;
  
  public $mtu;
  
  public $name;
  
  public $operationalStatus;
  
  public $pairingKey;
  protected $paramsType = InterconnectAttachmentParams::class;
  protected $paramsDataType = '';
  
  public $partnerAsn;
  protected $partnerMetadataType = InterconnectAttachmentPartnerMetadata::class;
  protected $partnerMetadataDataType = '';
  protected $privateInterconnectInfoType = InterconnectAttachmentPrivateInfo::class;
  protected $privateInterconnectInfoDataType = '';
  
  public $region;
  
  public $remoteService;
  
  public $router;
  
  public $satisfiesPzs;
  
  public $selfLink;
  
  public $stackType;
  
  public $state;
  
  public $subnetLength;
  
  public $type;
  
  public $vlanTag8021q;

  
  public function setAdminEnabled($adminEnabled)
  {
    $this->adminEnabled = $adminEnabled;
  }
  
  public function getAdminEnabled()
  {
    return $this->adminEnabled;
  }
  
  public function setAttachmentGroup($attachmentGroup)
  {
    $this->attachmentGroup = $attachmentGroup;
  }
  
  public function getAttachmentGroup()
  {
    return $this->attachmentGroup;
  }
  
  public function setBandwidth($bandwidth)
  {
    $this->bandwidth = $bandwidth;
  }
  
  public function getBandwidth()
  {
    return $this->bandwidth;
  }
  
  public function setCandidateCloudRouterIpAddress($candidateCloudRouterIpAddress)
  {
    $this->candidateCloudRouterIpAddress = $candidateCloudRouterIpAddress;
  }
  
  public function getCandidateCloudRouterIpAddress()
  {
    return $this->candidateCloudRouterIpAddress;
  }
  
  public function setCandidateCloudRouterIpv6Address($candidateCloudRouterIpv6Address)
  {
    $this->candidateCloudRouterIpv6Address = $candidateCloudRouterIpv6Address;
  }
  
  public function getCandidateCloudRouterIpv6Address()
  {
    return $this->candidateCloudRouterIpv6Address;
  }
  
  public function setCandidateCustomerRouterIpAddress($candidateCustomerRouterIpAddress)
  {
    $this->candidateCustomerRouterIpAddress = $candidateCustomerRouterIpAddress;
  }
  
  public function getCandidateCustomerRouterIpAddress()
  {
    return $this->candidateCustomerRouterIpAddress;
  }
  
  public function setCandidateCustomerRouterIpv6Address($candidateCustomerRouterIpv6Address)
  {
    $this->candidateCustomerRouterIpv6Address = $candidateCustomerRouterIpv6Address;
  }
  
  public function getCandidateCustomerRouterIpv6Address()
  {
    return $this->candidateCustomerRouterIpv6Address;
  }
  
  public function setCandidateIpv6Subnets($candidateIpv6Subnets)
  {
    $this->candidateIpv6Subnets = $candidateIpv6Subnets;
  }
  
  public function getCandidateIpv6Subnets()
  {
    return $this->candidateIpv6Subnets;
  }
  
  public function setCandidateSubnets($candidateSubnets)
  {
    $this->candidateSubnets = $candidateSubnets;
  }
  
  public function getCandidateSubnets()
  {
    return $this->candidateSubnets;
  }
  
  public function setCloudRouterIpAddress($cloudRouterIpAddress)
  {
    $this->cloudRouterIpAddress = $cloudRouterIpAddress;
  }
  
  public function getCloudRouterIpAddress()
  {
    return $this->cloudRouterIpAddress;
  }
  
  public function setCloudRouterIpv6Address($cloudRouterIpv6Address)
  {
    $this->cloudRouterIpv6Address = $cloudRouterIpv6Address;
  }
  
  public function getCloudRouterIpv6Address()
  {
    return $this->cloudRouterIpv6Address;
  }
  
  public function setCloudRouterIpv6InterfaceId($cloudRouterIpv6InterfaceId)
  {
    $this->cloudRouterIpv6InterfaceId = $cloudRouterIpv6InterfaceId;
  }
  
  public function getCloudRouterIpv6InterfaceId()
  {
    return $this->cloudRouterIpv6InterfaceId;
  }
  
  public function setConfigurationConstraints(InterconnectAttachmentConfigurationConstraints $configurationConstraints)
  {
    $this->configurationConstraints = $configurationConstraints;
  }
  
  public function getConfigurationConstraints()
  {
    return $this->configurationConstraints;
  }
  
  public function setCreationTimestamp($creationTimestamp)
  {
    $this->creationTimestamp = $creationTimestamp;
  }
  
  public function getCreationTimestamp()
  {
    return $this->creationTimestamp;
  }
  
  public function setCustomerRouterIpAddress($customerRouterIpAddress)
  {
    $this->customerRouterIpAddress = $customerRouterIpAddress;
  }
  
  public function getCustomerRouterIpAddress()
  {
    return $this->customerRouterIpAddress;
  }
  
  public function setCustomerRouterIpv6Address($customerRouterIpv6Address)
  {
    $this->customerRouterIpv6Address = $customerRouterIpv6Address;
  }
  
  public function getCustomerRouterIpv6Address()
  {
    return $this->customerRouterIpv6Address;
  }
  
  public function setCustomerRouterIpv6InterfaceId($customerRouterIpv6InterfaceId)
  {
    $this->customerRouterIpv6InterfaceId = $customerRouterIpv6InterfaceId;
  }
  
  public function getCustomerRouterIpv6InterfaceId()
  {
    return $this->customerRouterIpv6InterfaceId;
  }
  
  public function setDataplaneVersion($dataplaneVersion)
  {
    $this->dataplaneVersion = $dataplaneVersion;
  }
  
  public function getDataplaneVersion()
  {
    return $this->dataplaneVersion;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEdgeAvailabilityDomain($edgeAvailabilityDomain)
  {
    $this->edgeAvailabilityDomain = $edgeAvailabilityDomain;
  }
  
  public function getEdgeAvailabilityDomain()
  {
    return $this->edgeAvailabilityDomain;
  }
  
  public function setEncryption($encryption)
  {
    $this->encryption = $encryption;
  }
  
  public function getEncryption()
  {
    return $this->encryption;
  }
  
  public function setGoogleReferenceId($googleReferenceId)
  {
    $this->googleReferenceId = $googleReferenceId;
  }
  
  public function getGoogleReferenceId()
  {
    return $this->googleReferenceId;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInterconnect($interconnect)
  {
    $this->interconnect = $interconnect;
  }
  
  public function getInterconnect()
  {
    return $this->interconnect;
  }
  
  public function setIpsecInternalAddresses($ipsecInternalAddresses)
  {
    $this->ipsecInternalAddresses = $ipsecInternalAddresses;
  }
  
  public function getIpsecInternalAddresses()
  {
    return $this->ipsecInternalAddresses;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setL2Forwarding(InterconnectAttachmentL2Forwarding $l2Forwarding)
  {
    $this->l2Forwarding = $l2Forwarding;
  }
  
  public function getL2Forwarding()
  {
    return $this->l2Forwarding;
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
  
  public function setOperationalStatus($operationalStatus)
  {
    $this->operationalStatus = $operationalStatus;
  }
  
  public function getOperationalStatus()
  {
    return $this->operationalStatus;
  }
  
  public function setPairingKey($pairingKey)
  {
    $this->pairingKey = $pairingKey;
  }
  
  public function getPairingKey()
  {
    return $this->pairingKey;
  }
  
  public function setParams(InterconnectAttachmentParams $params)
  {
    $this->params = $params;
  }
  
  public function getParams()
  {
    return $this->params;
  }
  
  public function setPartnerAsn($partnerAsn)
  {
    $this->partnerAsn = $partnerAsn;
  }
  
  public function getPartnerAsn()
  {
    return $this->partnerAsn;
  }
  
  public function setPartnerMetadata(InterconnectAttachmentPartnerMetadata $partnerMetadata)
  {
    $this->partnerMetadata = $partnerMetadata;
  }
  
  public function getPartnerMetadata()
  {
    return $this->partnerMetadata;
  }
  
  public function setPrivateInterconnectInfo(InterconnectAttachmentPrivateInfo $privateInterconnectInfo)
  {
    $this->privateInterconnectInfo = $privateInterconnectInfo;
  }
  
  public function getPrivateInterconnectInfo()
  {
    return $this->privateInterconnectInfo;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setRemoteService($remoteService)
  {
    $this->remoteService = $remoteService;
  }
  
  public function getRemoteService()
  {
    return $this->remoteService;
  }
  
  public function setRouter($router)
  {
    $this->router = $router;
  }
  
  public function getRouter()
  {
    return $this->router;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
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
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setSubnetLength($subnetLength)
  {
    $this->subnetLength = $subnetLength;
  }
  
  public function getSubnetLength()
  {
    return $this->subnetLength;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setVlanTag8021q($vlanTag8021q)
  {
    $this->vlanTag8021q = $vlanTag8021q;
  }
  
  public function getVlanTag8021q()
  {
    return $this->vlanTag8021q;
  }
}


class_alias(InterconnectAttachment::class, 'Google_Service_Compute_InterconnectAttachment');
