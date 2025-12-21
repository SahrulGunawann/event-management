<?php


namespace Google\Service\Compute;

class InterconnectGroupPhysicalStructureMetrosFacilities extends \Google\Collection
{
  protected $collection_key = 'zones';
  
  public $facility;
  protected $zonesType = InterconnectGroupPhysicalStructureMetrosFacilitiesZones::class;
  protected $zonesDataType = 'array';

  
  public function setFacility($facility)
  {
    $this->facility = $facility;
  }
  
  public function getFacility()
  {
    return $this->facility;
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


class_alias(InterconnectGroupPhysicalStructureMetrosFacilities::class, 'Google_Service_Compute_InterconnectGroupPhysicalStructureMetrosFacilities');
