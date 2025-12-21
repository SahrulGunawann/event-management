<?php


namespace Google\Service\FirebaseManagement;

class Location extends \Google\Collection
{
  
  public const TYPE_LOCATION_TYPE_UNSPECIFIED = 'LOCATION_TYPE_UNSPECIFIED';
  
  public const TYPE_REGIONAL = 'REGIONAL';
  
  public const TYPE_MULTI_REGIONAL = 'MULTI_REGIONAL';
  protected $collection_key = 'features';
  
  public $features;
  
  public $locationId;
  
  public $type;

  
  public function setFeatures($features)
  {
    $this->features = $features;
  }
  
  public function getFeatures()
  {
    return $this->features;
  }
  
  public function setLocationId($locationId)
  {
    $this->locationId = $locationId;
  }
  
  public function getLocationId()
  {
    return $this->locationId;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(Location::class, 'Google_Service_FirebaseManagement_Location');
