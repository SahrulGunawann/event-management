<?php


namespace Google\Service\Compute;

class InterconnectGroupPhysicalStructureMetros extends \Google\Collection
{
  protected $collection_key = 'facilities';
  protected $facilitiesType = InterconnectGroupPhysicalStructureMetrosFacilities::class;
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


class_alias(InterconnectGroupPhysicalStructureMetros::class, 'Google_Service_Compute_InterconnectGroupPhysicalStructureMetros');
