<?php


namespace Google\Service\CloudMemorystoreforMemcached;

class DirectLocationAssignment extends \Google\Collection
{
  protected $collection_key = 'location';
  protected $locationType = LocationAssignment::class;
  protected $locationDataType = 'array';

  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
}


class_alias(DirectLocationAssignment::class, 'Google_Service_CloudMemorystoreforMemcached_DirectLocationAssignment');
