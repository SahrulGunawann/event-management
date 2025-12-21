<?php


namespace Google\Service\PlayableLocations;

class GoogleMapsPlayablelocationsV3SamplePlayableLocation extends \Google\Collection
{
  protected $collection_key = 'types';
  protected $centerPointType = GoogleTypeLatLng::class;
  protected $centerPointDataType = '';
  public $name;
  public $placeId;
  public $plusCode;
  protected $snappedPointType = GoogleTypeLatLng::class;
  protected $snappedPointDataType = '';
  public $types;

  
  public function setCenterPoint(GoogleTypeLatLng $centerPoint)
  {
    $this->centerPoint = $centerPoint;
  }
  
  public function getCenterPoint()
  {
    return $this->centerPoint;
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
  public function setPlusCode($plusCode)
  {
    $this->plusCode = $plusCode;
  }
  public function getPlusCode()
  {
    return $this->plusCode;
  }
  
  public function setSnappedPoint(GoogleTypeLatLng $snappedPoint)
  {
    $this->snappedPoint = $snappedPoint;
  }
  
  public function getSnappedPoint()
  {
    return $this->snappedPoint;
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


class_alias(GoogleMapsPlayablelocationsV3SamplePlayableLocation::class, 'Google_Service_PlayableLocations_GoogleMapsPlayablelocationsV3SamplePlayableLocation');
