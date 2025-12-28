<?php


namespace Google\Service\Compute;

class InterconnectAttachmentGroupConfiguredAvailabilitySLAIntendedSlaBlockers extends \Google\Collection
{
  public const BLOCKER_TYPE_BLOCKER_TYPE_UNSPECIFIED = 'BLOCKER_TYPE_UNSPECIFIED';
  public const BLOCKER_TYPE_INCOMPATIBLE_METROS = 'INCOMPATIBLE_METROS';
  public const BLOCKER_TYPE_INCOMPATIBLE_REGIONS = 'INCOMPATIBLE_REGIONS';
  public const BLOCKER_TYPE_MISSING_GLOBAL_ROUTING = 'MISSING_GLOBAL_ROUTING';
  public const BLOCKER_TYPE_NO_ATTACHMENTS = 'NO_ATTACHMENTS';
  public const BLOCKER_TYPE_NO_ATTACHMENTS_IN_METRO_AND_ZONE = 'NO_ATTACHMENTS_IN_METRO_AND_ZONE';
  public const BLOCKER_TYPE_OTHER = 'OTHER';
  protected $collection_key = 'zones';
  
  public $attachments;
  
  public $blockerType;
  
  public $documentationLink;
  
  public $explanation;
  
  public $metros;
  
  public $regions;
  
  public $zones;

  
  public function setAttachments($attachments)
  {
    $this->attachments = $attachments;
  }
  
  public function getAttachments()
  {
    return $this->attachments;
  }
  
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
  
  public function setMetros($metros)
  {
    $this->metros = $metros;
  }
  
  public function getMetros()
  {
    return $this->metros;
  }
  
  public function setRegions($regions)
  {
    $this->regions = $regions;
  }
  
  public function getRegions()
  {
    return $this->regions;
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


class_alias(InterconnectAttachmentGroupConfiguredAvailabilitySLAIntendedSlaBlockers::class, 'Google_Service_Compute_InterconnectAttachmentGroupConfiguredAvailabilitySLAIntendedSlaBlockers');
