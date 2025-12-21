<?php


namespace Google\Service\Compute;

class InterconnectRemoteLocation extends \Google\Collection
{
  public const CONTINENT_AFRICA = 'AFRICA';
  public const CONTINENT_ASIA_PAC = 'ASIA_PAC';
  public const CONTINENT_EUROPE = 'EUROPE';
  public const CONTINENT_NORTH_AMERICA = 'NORTH_AMERICA';
  public const CONTINENT_SOUTH_AMERICA = 'SOUTH_AMERICA';
  
  public const LACP_LACP_SUPPORTED = 'LACP_SUPPORTED';
  
  public const LACP_LACP_UNSUPPORTED = 'LACP_UNSUPPORTED';
  
  public const STATUS_AVAILABLE = 'AVAILABLE';
  
  public const STATUS_CLOSED = 'CLOSED';
  protected $collection_key = 'permittedConnections';
  
  public $address;
  protected $attachmentConfigurationConstraintsType = InterconnectAttachmentConfigurationConstraints::class;
  protected $attachmentConfigurationConstraintsDataType = '';
  
  public $city;
  protected $constraintsType = InterconnectRemoteLocationConstraints::class;
  protected $constraintsDataType = '';
  
  public $continent;
  
  public $creationTimestamp;
  
  public $description;
  
  public $facilityProvider;
  
  public $facilityProviderFacilityId;
  
  public $id;
  
  public $kind;
  
  public $lacp;
  
  public $maxLagSize100Gbps;
  
  public $maxLagSize10Gbps;
  
  public $maxLagSize400Gbps;
  
  public $name;
  
  public $peeringdbFacilityId;
  protected $permittedConnectionsType = InterconnectRemoteLocationPermittedConnections::class;
  protected $permittedConnectionsDataType = 'array';
  
  public $remoteService;
  
  public $selfLink;
  
  public $status;

  
  public function setAddress($address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
  
  public function setAttachmentConfigurationConstraints(InterconnectAttachmentConfigurationConstraints $attachmentConfigurationConstraints)
  {
    $this->attachmentConfigurationConstraints = $attachmentConfigurationConstraints;
  }
  
  public function getAttachmentConfigurationConstraints()
  {
    return $this->attachmentConfigurationConstraints;
  }
  
  public function setCity($city)
  {
    $this->city = $city;
  }
  
  public function getCity()
  {
    return $this->city;
  }
  
  public function setConstraints(InterconnectRemoteLocationConstraints $constraints)
  {
    $this->constraints = $constraints;
  }
  
  public function getConstraints()
  {
    return $this->constraints;
  }
  
  public function setContinent($continent)
  {
    $this->continent = $continent;
  }
  
  public function getContinent()
  {
    return $this->continent;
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
  
  public function setFacilityProvider($facilityProvider)
  {
    $this->facilityProvider = $facilityProvider;
  }
  
  public function getFacilityProvider()
  {
    return $this->facilityProvider;
  }
  
  public function setFacilityProviderFacilityId($facilityProviderFacilityId)
  {
    $this->facilityProviderFacilityId = $facilityProviderFacilityId;
  }
  
  public function getFacilityProviderFacilityId()
  {
    return $this->facilityProviderFacilityId;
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
  
  public function setLacp($lacp)
  {
    $this->lacp = $lacp;
  }
  
  public function getLacp()
  {
    return $this->lacp;
  }
  
  public function setMaxLagSize100Gbps($maxLagSize100Gbps)
  {
    $this->maxLagSize100Gbps = $maxLagSize100Gbps;
  }
  
  public function getMaxLagSize100Gbps()
  {
    return $this->maxLagSize100Gbps;
  }
  
  public function setMaxLagSize10Gbps($maxLagSize10Gbps)
  {
    $this->maxLagSize10Gbps = $maxLagSize10Gbps;
  }
  
  public function getMaxLagSize10Gbps()
  {
    return $this->maxLagSize10Gbps;
  }
  
  public function setMaxLagSize400Gbps($maxLagSize400Gbps)
  {
    $this->maxLagSize400Gbps = $maxLagSize400Gbps;
  }
  
  public function getMaxLagSize400Gbps()
  {
    return $this->maxLagSize400Gbps;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPeeringdbFacilityId($peeringdbFacilityId)
  {
    $this->peeringdbFacilityId = $peeringdbFacilityId;
  }
  
  public function getPeeringdbFacilityId()
  {
    return $this->peeringdbFacilityId;
  }
  
  public function setPermittedConnections($permittedConnections)
  {
    $this->permittedConnections = $permittedConnections;
  }
  
  public function getPermittedConnections()
  {
    return $this->permittedConnections;
  }
  
  public function setRemoteService($remoteService)
  {
    $this->remoteService = $remoteService;
  }
  
  public function getRemoteService()
  {
    return $this->remoteService;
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
}


class_alias(InterconnectRemoteLocation::class, 'Google_Service_Compute_InterconnectRemoteLocation');
