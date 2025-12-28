<?php


namespace Google\Service\PlayableLocations;

class GoogleMapsPlayablelocationsV3SamplePlayableLocationList extends \Google\Collection
{
  protected $collection_key = 'locations';
  protected $locationsType = GoogleMapsPlayablelocationsV3SamplePlayableLocation::class;
  protected $locationsDataType = 'array';

  
  public function setLocations($locations)
  {
    $this->locations = $locations;
  }
  
  public function getLocations()
  {
    return $this->locations;
  }
}


class_alias(GoogleMapsPlayablelocationsV3SamplePlayableLocationList::class, 'Google_Service_PlayableLocations_GoogleMapsPlayablelocationsV3SamplePlayableLocationList');
