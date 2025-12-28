<?php


namespace Google\Service\DisplayVideo;

class LocationList extends \Google\Model
{
  
  public const LOCATION_TYPE_TARGETING_LOCATION_TYPE_UNSPECIFIED = 'TARGETING_LOCATION_TYPE_UNSPECIFIED';
  
  public const LOCATION_TYPE_TARGETING_LOCATION_TYPE_PROXIMITY = 'TARGETING_LOCATION_TYPE_PROXIMITY';
  
  public const LOCATION_TYPE_TARGETING_LOCATION_TYPE_REGIONAL = 'TARGETING_LOCATION_TYPE_REGIONAL';
  
  public $advertiserId;
  
  public $displayName;
  
  public $locationListId;
  
  public $locationType;
  
  public $name;

  
  public function setAdvertiserId($advertiserId)
  {
    $this->advertiserId = $advertiserId;
  }
  
  public function getAdvertiserId()
  {
    return $this->advertiserId;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setLocationListId($locationListId)
  {
    $this->locationListId = $locationListId;
  }
  
  public function getLocationListId()
  {
    return $this->locationListId;
  }
  
  public function setLocationType($locationType)
  {
    $this->locationType = $locationType;
  }
  
  public function getLocationType()
  {
    return $this->locationType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(LocationList::class, 'Google_Service_DisplayVideo_LocationList');
