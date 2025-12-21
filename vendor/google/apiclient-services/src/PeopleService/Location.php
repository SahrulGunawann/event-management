<?php


namespace Google\Service\PeopleService;

class Location extends \Google\Model
{
  
  public $buildingId;
  
  public $current;
  
  public $deskCode;
  
  public $floor;
  
  public $floorSection;
  protected $metadataType = FieldMetadata::class;
  protected $metadataDataType = '';
  
  public $type;
  
  public $value;

  
  public function setBuildingId($buildingId)
  {
    $this->buildingId = $buildingId;
  }
  
  public function getBuildingId()
  {
    return $this->buildingId;
  }
  
  public function setCurrent($current)
  {
    $this->current = $current;
  }
  
  public function getCurrent()
  {
    return $this->current;
  }
  
  public function setDeskCode($deskCode)
  {
    $this->deskCode = $deskCode;
  }
  
  public function getDeskCode()
  {
    return $this->deskCode;
  }
  
  public function setFloor($floor)
  {
    $this->floor = $floor;
  }
  
  public function getFloor()
  {
    return $this->floor;
  }
  
  public function setFloorSection($floorSection)
  {
    $this->floorSection = $floorSection;
  }
  
  public function getFloorSection()
  {
    return $this->floorSection;
  }
  
  public function setMetadata(FieldMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(Location::class, 'Google_Service_PeopleService_Location');
