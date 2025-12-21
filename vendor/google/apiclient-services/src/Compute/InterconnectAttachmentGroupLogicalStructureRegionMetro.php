<?php


namespace Google\Service\Compute;

class InterconnectAttachmentGroupLogicalStructureRegionMetro extends \Google\Collection
{
  protected $collection_key = 'facilities';
  protected $facilitiesType = InterconnectAttachmentGroupLogicalStructureRegionMetroFacility::class;
  protected $facilitiesDataType = 'array';
  
  public $metro;

  
  public function setFacilities($facilities)
  {
    $this->facilities = $facilities;
  }
  
  public function getFacilities()
  {
    return $this->facilities;
  }
  
  public function setMetro($metro)
  {
    $this->metro = $metro;
  }
  
  public function getMetro()
  {
    return $this->metro;
  }
}


class_alias(InterconnectAttachmentGroupLogicalStructureRegionMetro::class, 'Google_Service_Compute_InterconnectAttachmentGroupLogicalStructureRegionMetro');
