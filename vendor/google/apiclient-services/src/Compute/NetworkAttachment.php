<?php


namespace Google\Service\Compute;

class NetworkAttachment extends \Google\Collection
{
  public const CONNECTION_PREFERENCE_ACCEPT_AUTOMATIC = 'ACCEPT_AUTOMATIC';
  public const CONNECTION_PREFERENCE_ACCEPT_MANUAL = 'ACCEPT_MANUAL';
  public const CONNECTION_PREFERENCE_INVALID = 'INVALID';
  protected $collection_key = 'subnetworks';
  protected $connectionEndpointsType = NetworkAttachmentConnectedEndpoint::class;
  protected $connectionEndpointsDataType = 'array';
  
  public $connectionPreference;
  
  public $creationTimestamp;
  
  public $description;
  
  public $fingerprint;
  
  public $id;
  
  public $kind;
  
  public $name;
  
  public $network;
  
  public $producerAcceptLists;
  
  public $producerRejectLists;
  
  public $region;
  
  public $selfLink;
  
  public $selfLinkWithId;
  
  public $subnetworks;

  
  public function setConnectionEndpoints($connectionEndpoints)
  {
    $this->connectionEndpoints = $connectionEndpoints;
  }
  
  public function getConnectionEndpoints()
  {
    return $this->connectionEndpoints;
  }
  
  public function setConnectionPreference($connectionPreference)
  {
    $this->connectionPreference = $connectionPreference;
  }
  
  public function getConnectionPreference()
  {
    return $this->connectionPreference;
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
  
  public function setFingerprint($fingerprint)
  {
    $this->fingerprint = $fingerprint;
  }
  
  public function getFingerprint()
  {
    return $this->fingerprint;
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
  
  public function setProducerAcceptLists($producerAcceptLists)
  {
    $this->producerAcceptLists = $producerAcceptLists;
  }
  
  public function getProducerAcceptLists()
  {
    return $this->producerAcceptLists;
  }
  
  public function setProducerRejectLists($producerRejectLists)
  {
    $this->producerRejectLists = $producerRejectLists;
  }
  
  public function getProducerRejectLists()
  {
    return $this->producerRejectLists;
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


class_alias(NetworkAttachment::class, 'Google_Service_Compute_NetworkAttachment');
