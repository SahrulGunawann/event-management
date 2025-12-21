<?php


namespace Google\Service\Compute;

class InterconnectGroupConfiguredTopologyCapabilityIntendedCapabilityBlockers extends \Google\Collection
{
  public const BLOCKER_TYPE_INCOMPATIBLE_METROS = 'INCOMPATIBLE_METROS';
  public const BLOCKER_TYPE_NOT_AVAILABLE = 'NOT_AVAILABLE';
  public const BLOCKER_TYPE_NO_INTERCONNECTS = 'NO_INTERCONNECTS';
  public const BLOCKER_TYPE_NO_INTERCONNECTS_IN_METRO_AND_ZONE = 'NO_INTERCONNECTS_IN_METRO_AND_ZONE';
  public const BLOCKER_TYPE_OTHER = 'OTHER';
  public const BLOCKER_TYPE_UNSPECIFIED = 'UNSPECIFIED';
  protected $collection_key = 'zones';
  
  public $blockerType;
  
  public $documentationLink;
  
  public $explanation;
  
  public $facilities;
  
  public $interconnects;
  
  public $metros;
  
  public $zones;

  
  public function setBlockerType($blockerType)
  {
    $this->blockerType = $blockerType;
  }
  
  public function getBlockerType()
  {
    return $this->blockerType;
  }
  
  public function setDocumentationLink($documentationLink)
  {
    $this->documentationLink = $documentationLink;
  }
  
  public function getDocumentationLink()
  {
    return $this->documentationLink;
  }
  
  public function setExplanation($explanation)
  {
    $this->explanation = $explanation;
  }
  
  public function getExplanation()
  {
    return $this->explanation;
  }
  
  public function setFacilities($facilities)
  {
    $this->facilities = $facilities;
  }
  
  public function getFacilities()
  {
    return $this->facilities;
  }
  
  public function setInterconnects($interconnects)
  {
    $this->interconnects = $interconnects;
  }
  
  public function getInterconnects()
  {
    return $this->interconnects;
  }
  
  public function setMetros($metros)
  {
    $this->metros = $metros;
  }
  
  public function getMetros()
  {
    return $this->metros;
  }
  
  public function setZones($zones)
  {
    $this->zones = $zones;
  }
  
  public function getZones()
  {
    return $this->zones;
  }
}


class_alias(InterconnectGroupConfiguredTopologyCapabilityIntendedCapabilityBlockers::class, 'Google_Service_Compute_InterconnectGroupConfiguredTopologyCapabilityIntendedCapabilityBlockers');
