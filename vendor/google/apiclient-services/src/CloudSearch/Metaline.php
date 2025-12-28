<?php


namespace Google\Service\CloudSearch;

class Metaline extends \Google\Collection
{
  protected $collection_key = 'properties';
  protected $propertiesType = DisplayedProperty::class;
  protected $propertiesDataType = 'array';

  
  public function setProperties($properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
}


class_alias(Metaline::class, 'Google_Service_CloudSearch_Metaline');
