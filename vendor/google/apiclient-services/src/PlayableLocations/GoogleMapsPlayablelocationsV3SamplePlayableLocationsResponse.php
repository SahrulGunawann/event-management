<?php


namespace Google\Service\PlayableLocations;

class GoogleMapsPlayablelocationsV3SamplePlayableLocationsResponse extends \Google\Model
{
  protected $locationsPerGameObjectTypeType = GoogleMapsPlayablelocationsV3SamplePlayableLocationList::class;
  protected $locationsPerGameObjectTypeDataType = 'map';
  public $ttl;

  
  public function setLocationsPerGameObjectType($locationsPerGameObjectType)
  {
    $this->locationsPerGameObjectType = $locationsPerGameObjectType;
  }
  
  public function getLocationsPerGameObjectType()
  {
    return $this->locationsPerGameObjectType;
  }
  public function setTtl($ttl)
  {
    $this->ttl = $ttl;
  }
  public function getTtl()
  {
    return $this->ttl;
  }
}


class_alias(GoogleMapsPlayablelocationsV3SamplePlayableLocationsResponse::class, 'Google_Service_PlayableLocations_GoogleMapsPlayablelocationsV3SamplePlayableLocationsResponse');
