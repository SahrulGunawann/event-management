<?php


namespace Google\Service\Directory;

class Building extends \Google\Collection
{
  protected $collection_key = 'floorNames';
  protected $addressType = BuildingAddress::class;
  protected $addressDataType = '';
  
  public $buildingId;
  
  public $buildingName;
  protected $coordinatesType = BuildingCoordinates::class;
  protected $coordinatesDataType = '';
  
  public $description;
  
  public $etags;
  
  public $floorNames;
  
  public $kind;

  
  public function setAddress(BuildingAddress $address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
  
  public function setBuildingId($buildingId)
  {
    $this->buildingId = $buildingId;
  }
  
  public function getBuildingId()
  {
    return $this->buildingId;
  }
  
  public function setBuildingName($buildingName)
  {
    $this->buildingName = $buildingName;
  }
  
  public function getBuildingName()
  {
    return $this->buildingName;
  }
  
  public function setCoordinates(BuildingCoordinates $coordinates)
  {
    $this->coordinates = $coordinates;
  }
  
  public function getCoordinates()
  {
    return $this->coordinates;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEtags($etags)
  {
    $this->etags = $etags;
  }
  
  public function getEtags()
  {
    return $this->etags;
  }
  
  public function setFloorNames($floorNames)
  {
    $this->floorNames = $floorNames;
  }
  
  public function getFloorNames()
  {
    return $this->floorNames;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(Building::class, 'Google_Service_Directory_Building');
