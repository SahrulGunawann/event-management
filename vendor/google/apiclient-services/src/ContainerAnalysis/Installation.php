<?php


namespace Google\Service\ContainerAnalysis;

class Installation extends \Google\Collection
{
  protected $collection_key = 'location';
  protected $locationType = Location::class;
  protected $locationDataType = 'array';
  public $name;

  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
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


class_alias(Installation::class, 'Google_Service_ContainerAnalysis_Installation');
