<?php


namespace Google\Service\Compute;

class InterconnectGroupPhysicalStructureMetrosFacilitiesZones extends \Google\Collection
{
  protected $collection_key = 'interconnects';
  
  public $interconnects;
  
  public $zone;

  
  public function setInterconnects($interconnects)
  {
    $this->interconnects = $interconnects;
  }
  
  public function getInterconnects()
  {
    return $this->interconnects;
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


class_alias(InterconnectGroupPhysicalStructureMetrosFacilitiesZones::class, 'Google_Service_Compute_InterconnectGroupPhysicalStructureMetrosFacilitiesZones');
