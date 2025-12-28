<?php


namespace Google\Service\Compute;

class Interconnect extends \Google\Collection
{
  
  public const INTERCONNECT_TYPE_DEDICATED = 'DEDICATED';
  
  public const INTERCONNECT_TYPE_IT_PRIVATE = 'IT_PRIVATE';
  
  public const INTERCONNECT_TYPE_PARTNER = 'PARTNER';
  
  public const LINK_TYPE_LINK_TYPE_ETHERNET_100G_LR = 'LINK_TYPE_ETHERNET_100G_LR';
  
  public const LINK_TYPE_LINK_TYPE_ETHERNET_10G_LR = 'LINK_TYPE_ETHERNET_10G_LR';
  
  public const LINK_TYPE_LINK_TYPE_ETHERNET_400G_LR4 = 'LINK_TYPE_ETHERNET_400G_LR4';
  
  public const OPERATIONAL_STATUS_OS_ACTIVE = 'OS_ACTIVE';
  
  public const OPERATIONAL_STATUS_OS_UNPROVISIONED = 'OS_UNPROVISIONED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_UNPROVISIONED = 'UNPROVISIONED';
  
  public const SUBZONE_SUBZONE_A = 'SUBZONE_A';
  
  public const SUBZONE_SUBZONE_B = 'SUBZONE_B';
  protected $collection_key = 'wireGroups';
  
  public $aaiEnabled;
  
  public $adminEnabled;
  protected $applicationAwareInterconnectType = InterconnectApplicationAwareInterconnect::class;
  protected $applicationAwareInterconnectDataType = '';
  
  public $availableFeatures;
  protected $circuitInfosType = InterconnectCircuitInfo::class;
  protected $circuitInfosDataType = 'array';
  
  public $creationTimestamp;
  
  public $customerName;
  
  public $description;
  protected $expectedOutagesType = InterconnectOutageNotification::class;
  protected $expectedOutagesDataType = 'array';
  
  public $googleIpAddress;
  
  public $googleReferenceId;
  
  public $id;
  
  public $interconnectAttachments;
  
  public $interconnectGroups;
  
  public $interconnectType;
  
  public $kind;
  
  public $labelFingerprint;
  
  public $labels;
  
  public $linkType;
  
  public $location;
  protected $macsecType = InterconnectMacsec::class;
  protected $macsecDataType = '';
  
  public $macsecEnabled;
  
  public $name;
  
  public $nocContactEmail;
  
  public $operationalStatus;
  protected $paramsType = InterconnectParams::class;
  protected $paramsDataType = '';
  
  public $peerIpAddress;
  
  public $provisionedLinkCount;
  
  public $remoteLocation;
  
  public $requestedFeatures;
  
  public $requestedLinkCount;
  
  public $satisfiesPzs;
  
  public $selfLink;
  
  public $state;
  
  public $subzone;
  
  public $wireGroups;

  
  public function setAaiEnabled($aaiEnabled)
  {
    $this->aaiEnabled = $aaiEnabled;
  }
  
  public function getAaiEnabled()
  {
    return $this->aaiEnabled;
  }
  
  public function setAdminEnabled($adminEnabled)
  {
    $this->adminEnabled = $adminEnabled;
  }
  
  public function getAdminEnabled()
  {
    return $this->adminEnabled;
  }
  
  public function setApplicationAwareInterconnect(InterconnectApplicationAwareInterconnect $applicationAwareInterconnect)
  {
    $this->applicationAwareInterconnect = $applicationAwareInterconnect;
  }
  
  public function getApplicationAwareInterconnect()
  {
    return $this->applicationAwareInterconnect;
  }
  
  public function setAvailableFeatures($availableFeatures)
  {
    $this->availableFeatures = $availableFeatures;
  }
  
  public function getAvailableFeatures()
  {
    return $this->availableFeatures;
  }
  
  public function setCircuitInfos($circuitInfos)
  {
    $this->circuitInfos = $circuitInfos;
  }
  
  public function getCircuitInfos()
  {
    return $this->circuitInfos;
  }
  
  public function setCreationTimestamp($creationTimestamp)
  {
    $this->creationTimestamp = $creationTimestamp;
  }
  
  public function getCreationTimestamp()
  {
    return $this->creationTimestamp;
  }
  
  public function setCustomerName($customerName)
  {
    $this->customerName = $customerName;
  }
  
  public function getCustomerName()
  {
    return $this->customerName;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setExpectedOutages($expectedOutages)
  {
    $this->expectedOutages = $expectedOutages;
  }
  
  public function getExpectedOutages()
  {
    return $this->expectedOutages;
  }
  
  public function setGoogleIpAddress($googleIpAddress)
  {
    $this->googleIpAddress = $googleIpAddress;
  }
  
  public function getGoogleIpAddress()
  {
    return $this->googleIpAddress;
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
  
  public function setInterconnectAttachments($interconnectAttachments)
  {
    $this->interconnectAttachments = $interconnectAttachments;
  }
  
  public function getInterconnectAttachments()
  {
    return $this->interconnectAttachments;
  }
  
  public function setInterconnectGroups($interconnectGroups)
  {
    $this->interconnectGroups = $interconnectGroups;
  }
  
  public function getInterconnectGroups()
  {
    return $this->interconnectGroups;
  }
  
  public function setInterconnectType($interconnectType)
  {
    $this->interconnectType = $interconnectType;
  }
  
  public function getInterconnectType()
  {
    return $this->interconnectType;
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
  
  public function setLinkType($linkType)
  {
    $this->linkType = $linkType;
  }
  
  public function getLinkType()
  {
    return $this->linkType;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setMacsec(InterconnectMacsec $macsec)
  {
    $this->macsec = $macsec;
  }
  
  public function getMacsec()
  {
    return $this->macsec;
  }
  
  public function setMacsecEnabled($macsecEnabled)
  {
    $this->macsecEnabled = $macsecEnabled;
  }
  
  public function getMacsecEnabled()
  {
    return $this->macsecEnabled;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNocContactEmail($nocContactEmail)
  {
    $this->nocContactEmail = $nocContactEmail;
  }
  
  public function getNocContactEmail()
  {
    return $this->nocContactEmail;
  }
  
  public function setOperationalStatus($operationalStatus)
  {
    $this->operationalStatus = $operationalStatus;
  }
  
  public function getOperationalStatus()
  {
    return $this->operationalStatus;
  }
  
  public function setParams(InterconnectParams $params)
  {
    $this->params = $params;
  }
  
  public function getParams()
  {
    return $this->params;
  }
  
  public function setPeerIpAddress($peerIpAddress)
  {
    $this->peerIpAddress = $peerIpAddress;
  }
  
  public function getPeerIpAddress()
  {
    return $this->peerIpAddress;
  }
  
  public function setProvisionedLinkCount($provisionedLinkCount)
  {
    $this->provisionedLinkCount = $provisionedLinkCount;
  }
  
  public function getProvisionedLinkCount()
  {
    return $this->provisionedLinkCount;
  }
  
  public function setRemoteLocation($remoteLocation)
  {
    $this->remoteLocation = $remoteLocation;
  }
  
  public function getRemoteLocation()
  {
    return $this->remoteLocation;
  }
  
  public function setRequestedFeatures($requestedFeatures)
  {
    $this->requestedFeatures = $requestedFeatures;
  }
  
  public function getRequestedFeatures()
  {
    return $this->requestedFeatures;
  }
  
  public function setRequestedLinkCount($requestedLinkCount)
  {
    $this->requestedLinkCount = $requestedLinkCount;
  }
  
  public function getRequestedLinkCount()
  {
    return $this->requestedLinkCount;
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
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setSubzone($subzone)
  {
    $this->subzone = $subzone;
  }
  
  public function getSubzone()
  {
    return $this->subzone;
  }
  
  public function setWireGroups($wireGroups)
  {
    $this->wireGroups = $wireGroups;
  }
  
  public function getWireGroups()
  {
    return $this->wireGroups;
  }
}


class_alias(Interconnect::class, 'Google_Service_Compute_Interconnect');
