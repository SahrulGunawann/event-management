<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1AddressDescriptorLandmark extends \Google\Collection
{
  
  public const SPATIAL_RELATIONSHIP_NEAR = 'NEAR';
  
  public const SPATIAL_RELATIONSHIP_WITHIN = 'WITHIN';
  
  public const SPATIAL_RELATIONSHIP_BESIDE = 'BESIDE';
  
  public const SPATIAL_RELATIONSHIP_ACROSS_THE_ROAD = 'ACROSS_THE_ROAD';
  
  public const SPATIAL_RELATIONSHIP_DOWN_THE_ROAD = 'DOWN_THE_ROAD';
  
  public const SPATIAL_RELATIONSHIP_AROUND_THE_CORNER = 'AROUND_THE_CORNER';
  
  public const SPATIAL_RELATIONSHIP_BEHIND = 'BEHIND';
  protected $collection_key = 'types';
  protected $displayNameType = GoogleTypeLocalizedText::class;
  protected $displayNameDataType = '';
  
  public $name;
  
  public $placeId;
  
  public $spatialRelationship;
  
  public $straightLineDistanceMeters;
  
  public $travelDistanceMeters;
  
  public $types;

  
  public function setDisplayName(GoogleTypeLocalizedText $displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPlaceId($placeId)
  {
    $this->placeId = $placeId;
  }
  
  public function getPlaceId()
  {
    return $this->placeId;
  }
  
  public function setSpatialRelationship($spatialRelationship)
  {
    $this->spatialRelationship = $spatialRelationship;
  }
  
  public function getSpatialRelationship()
  {
    return $this->spatialRelationship;
  }
  
  public function setStraightLineDistanceMeters($straightLineDistanceMeters)
  {
    $this->straightLineDistanceMeters = $straightLineDistanceMeters;
  }
  
  public function getStraightLineDistanceMeters()
  {
    return $this->straightLineDistanceMeters;
  }
  
  public function setTravelDistanceMeters($travelDistanceMeters)
  {
    $this->travelDistanceMeters = $travelDistanceMeters;
  }
  
  public function getTravelDistanceMeters()
  {
    return $this->travelDistanceMeters;
  }
  
  public function setTypes($types)
  {
    $this->types = $types;
  }
  
  public function getTypes()
  {
    return $this->types;
  }
}


class_alias(GoogleMapsPlacesV1AddressDescriptorLandmark::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1AddressDescriptorLandmark');
