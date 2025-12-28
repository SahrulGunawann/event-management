<?php


namespace Google\Service\Compute;

class InterconnectAttachmentGroupLogicalStructureRegionMetroFacilityZone extends \Google\Collection
{
  protected $collection_key = 'attachments';
  
  public $attachments;
  
  public $zone;

  
  public function setAttachments($attachments)
  {
    $this->attachments = $attachments;
  }
  
  public function getAttachments()
  {
    return $this->attachments;
  }
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(InterconnectAttachmentGroupLogicalStructureRegionMetroFacilityZone::class, 'Google_Service_Compute_InterconnectAttachmentGroupLogicalStructureRegionMetroFacilityZone');
