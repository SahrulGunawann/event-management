<?php


namespace Google\Service\MyBusinessBusinessInformation;

class RelationshipData extends \Google\Collection
{
  protected $collection_key = 'childrenLocations';
  protected $childrenLocationsType = RelevantLocation::class;
  protected $childrenLocationsDataType = 'array';
  
  public $parentChain;
  protected $parentLocationType = RelevantLocation::class;
  protected $parentLocationDataType = '';

  
  public function setChildrenLocations($childrenLocations)
  {
    $this->childrenLocations = $childrenLocations;
  }
  
  public function getChildrenLocations()
  {
    return $this->childrenLocations;
  }
  
  public function setParentChain($parentChain)
  {
    $this->parentChain = $parentChain;
  }
  
  public function getParentChain()
  {
    return $this->parentChain;
  }
  
  public function setParentLocation(RelevantLocation $parentLocation)
  {
    $this->parentLocation = $parentLocation;
  }
  
  public function getParentLocation()
  {
    return $this->parentLocation;
  }
}


class_alias(RelationshipData::class, 'Google_Service_MyBusinessBusinessInformation_RelationshipData');
