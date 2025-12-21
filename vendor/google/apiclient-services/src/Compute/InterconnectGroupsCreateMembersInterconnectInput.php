<?php


namespace Google\Service\Compute;

class InterconnectGroupsCreateMembersInterconnectInput extends \Google\Collection
{
  
  public const INTERCONNECT_TYPE_DEDICATED = 'DEDICATED';
  
  public const INTERCONNECT_TYPE_IT_PRIVATE = 'IT_PRIVATE';
  
  public const INTERCONNECT_TYPE_PARTNER = 'PARTNER';
  
  public const LINK_TYPE_LINK_TYPE_ETHERNET_100G_LR = 'LINK_TYPE_ETHERNET_100G_LR';
  
  public const LINK_TYPE_LINK_TYPE_ETHERNET_10G_LR = 'LINK_TYPE_ETHERNET_10G_LR';
  
  public const LINK_TYPE_LINK_TYPE_ETHERNET_400G_LR4 = 'LINK_TYPE_ETHERNET_400G_LR4';
  protected $collection_key = 'requestedFeatures';
  
  public $adminEnabled;
  
  public $customerName;
  
  public $description;
  
  public $facility;
  
  public $interconnectType;
  
  public $linkType;
  
  public $name;
  
  public $nocContactEmail;
  
  public $remoteLocation;
  
  public $requestedFeatures;
  
  public $requestedLinkCount;

  
  public function setAdminEnabled($adminEnabled)
  {
    $this->adminEnabled = $adminEnabled;
  }
  
  public function getAdminEnabled()
  {
    return $this->adminEnabled;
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
  
  public function setFacility($facility)
  {
    $this->facility = $facility;
  }
  
  public function getFacility()
  {
    return $this->facility;
  }
  
  public function setInterconnectType($interconnectType)
  {
    $this->interconnectType = $interconnectType;
  }
  
  public function getInterconnectType()
  {
    return $this->interconnectType;
  }
  
  public function setLinkType($linkType)
  {
    $this->linkType = $linkType;
  }
  
  public function getLinkType()
  {
    return $this->linkType;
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
}


class_alias(InterconnectGroupsCreateMembersInterconnectInput::class, 'Google_Service_Compute_InterconnectGroupsCreateMembersInterconnectInput');
