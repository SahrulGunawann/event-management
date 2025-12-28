<?php


namespace Google\Service\Compute;

class InterconnectAttachmentGroupLogicalStructureRegion extends \Google\Collection
{
  protected $collection_key = 'metros';
  protected $metrosType = InterconnectAttachmentGroupLogicalStructureRegionMetro::class;
  protected $metrosDataType = 'array';
  
  public $region;

  
  public function setMetros($metros)
  {
    $this->metros = $metros;
  }
  
  public function getMetros()
  {
    return $this->metros;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
}


class_alias(InterconnectAttachmentGroupLogicalStructureRegion::class, 'Google_Service_Compute_InterconnectAttachmentGroupLogicalStructureRegion');
