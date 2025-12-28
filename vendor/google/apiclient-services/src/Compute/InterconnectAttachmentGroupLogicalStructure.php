<?php


namespace Google\Service\Compute;

class InterconnectAttachmentGroupLogicalStructure extends \Google\Collection
{
  protected $collection_key = 'regions';
  protected $regionsType = InterconnectAttachmentGroupLogicalStructureRegion::class;
  protected $regionsDataType = 'array';

  
  public function setRegions($regions)
  {
    $this->regions = $regions;
  }
  
  public function getRegions()
  {
    return $this->regions;
  }
}


class_alias(InterconnectAttachmentGroupLogicalStructure::class, 'Google_Service_Compute_InterconnectAttachmentGroupLogicalStructure');
