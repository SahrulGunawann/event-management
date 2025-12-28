<?php


namespace Google\Service\Compute;

class InterconnectLocation extends \Google\Collection
{
  public const CONTINENT_AFRICA = 'AFRICA';
  public const CONTINENT_ASIA_PAC = 'ASIA_PAC';
  public const CONTINENT_C_AFRICA = 'C_AFRICA';
  public const CONTINENT_C_ASIA_PAC = 'C_ASIA_PAC';
  public const CONTINENT_C_EUROPE = 'C_EUROPE';
  public const CONTINENT_C_NORTH_AMERICA = 'C_NORTH_AMERICA';
  public const CONTINENT_C_SOUTH_AMERICA = 'C_SOUTH_AMERICA';
  public const CONTINENT_EUROPE = 'EUROPE';
  public const CONTINENT_NORTH_AMERICA = 'NORTH_AMERICA';
  public const CONTINENT_SOUTH_AMERICA = 'SOUTH_AMERICA';
  
  public const STATUS_AVAILABLE = 'AVAILABLE';
  
  public const STATUS_CLOSED = 'CLOSED';
  protected $collection_key = 'singleRegionProductionCriticalPeerLocations';
  
  public $address;
  
  public $availabilityZone;
  
  public $availableFeatures;
  
  public $availableLinkTypes;
  
  public $city;
  
  public $continent;
  
  public $creationTimestamp;
  protected $crossSiteInterconnectInfosType = InterconnectLocationCrossSiteInterconnectInfo::class;
  protected $crossSiteInterconnectInfosDataType = 'array';
  
  public $description;
  
  public $facilityProvider;
  
  public $facilityProviderFacilityId;
  
  public $id;
  
  public $kind;
  
  public $name;
  
  public $peeringdbFacilityId;
  protected $regionInfosType = InterconnectLocationRegionInfo::class;
  protected $regionInfosDataType = 'array';
  
  public $selfLink;
  
  public $singleRegionProductionCriticalPeerLocations;
  
  public $status;
  
  public $supportsPzs;

  
  public function setAddress($address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
  
  public function setAvailabilityZone($availabilityZone)
  {
    $this->availabilityZone = $availabilityZone;
  }
  
  public function getAvailabilityZone()
  {
    return $this->availabilityZone;
  }
  
  public function setAvailableFeatures($availableFeatures)
  {
    $this->availableFeatures = $availableFeatures;
  }
  
  public function getAvailableFeatures()
  {
    return $this->availableFeatures;
  }
  
  public function setAvailableLinkTypes($availableLinkTypes)
  {
    $this->availableLinkTypes = $availableLinkTypes;
  }
  
  public function getAvailableLinkTypes()
  {
    return $this->availableLinkTypes;
  }
  
  public function setCity($city)
  {
    $this->city = $city;
  }
  
  public function getCity()
  {
    return $this->city;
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
  
  public function setCrossSiteInterconnectInfos($crossSiteInterconnectInfos)
  {
    $this->crossSiteInterconnectInfos = $crossSiteInterconnectInfos;
  }
  
  public function getCrossSiteInterconnectInfos()
  {
    return $this->crossSiteInterconnectInfos;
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
  
  public function setRegionInfos($regionInfos)
  {
    $this->regionInfos = $regionInfos;
  }
  
  public function getRegionInfos()
  {
    return $this->regionInfos;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setSingleRegionProductionCriticalPeerLocations($singleRegionProductionCriticalPeerLocations)
  {
    $this->singleRegionProductionCriticalPeerLocations = $singleRegionProductionCriticalPeerLocations;
  }
  
  public function getSingleRegionProductionCriticalPeerLocations()
  {
    return $this->singleRegionProductionCriticalPeerLocations;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setSupportsPzs($supportsPzs)
  {
    $this->supportsPzs = $supportsPzs;
  }
  
  public function getSupportsPzs()
  {
    return $this->supportsPzs;
  }
}


class_alias(InterconnectLocation::class, 'Google_Service_Compute_InterconnectLocation');
